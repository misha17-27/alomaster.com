<?php
/*
 * Sending e-mail: through the SMTP server from Admin → Mail (SMTP), or with the server's mail() function
 * when no SMTP server is set. Plain text letters in UTF-8.
 *
 *   send_mail('info@alomaster.com', 'Subject', "Text…", 'client@example.com')  ->  ['ok' => bool, 'error' => string]
 */

/* How letters are sent now: 'smtp' or 'mail'. */
function mail_mode(): string
{
    return trim(setting('smtp_host')) !== '' ? 'smtp' : 'mail';
}

function mail_from(): array
{
    $host = preg_replace('/[^a-z0-9.-]/i', '', (string) parse_url(config('site_url', '') ?: 'https://alomaster.com', PHP_URL_HOST)) ?: 'alomaster.com';
    $from = trim(setting('mail_from'));
    if (!filter_var($from, FILTER_VALIDATE_EMAIL)) $from = filter_var(setting('smtp_user'), FILTER_VALIDATE_EMAIL) ? setting('smtp_user') : 'no-reply@' . preg_replace('/^www\./', '', $host);
    $name = trim(setting('mail_from_name')) ?: setting('site_name', 'ALOMaster.com');
    return [$from, $name];
}

function mail_header_word(string $s): string
{
    return preg_match('/[^\x20-\x7E]/', $s) ? '=?UTF-8?B?' . base64_encode($s) . '?=' : $s;
}

function send_mail(string $to, string $subject, string $text, string $replyTo = ''): array
{
    $to = trim($to);
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) return ['ok' => false, 'error' => 'Wrong recipient address.'];
    [$from, $name] = mail_from();
    $subject = str_replace(["\r", "\n"], ' ', $subject);
    $headers = [
        'Date: ' . date('r'),
        'From: ' . mail_header_word($name) . " <$from>",
        "To: <$to>",
        'Subject: ' . mail_header_word($subject),
        'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . substr(strrchr($from, '@'), 1) . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
    ];
    if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) $headers[] = "Reply-To: <$replyTo>";
    $body = chunk_split(base64_encode(str_replace(["\r\n", "\r"], "\n", $text)), 76, "\r\n");

    if (mail_mode() === 'mail') {
        if (!function_exists('mail')) return ['ok' => false, 'error' => 'mail() is disabled on this server: set an SMTP server.'];
        // mail() adds To and Subject itself
        $extra = array_values(array_filter($headers, fn($h) => !preg_match('/^(To|Subject):/', $h)));
        $ok = @mail($to, mail_header_word($subject), $body, implode("\r\n", $extra), '-f' . $from);
        return ['ok' => $ok, 'error' => $ok ? '' : 'mail() returned an error.'];
    }
    return smtp_send($from, $to, implode("\r\n", $headers) . "\r\n\r\n" . $body);
}

/* Minimal SMTP client: SSL/TLS (port 465), STARTTLS (587) or no encryption, AUTH LOGIN. */
function smtp_send(string $from, string $to, string $message): array
{
    $host = trim(setting('smtp_host'));
    $secure = setting('smtp_secure', 'ssl');
    $port = (int) setting('smtp_port') ?: ($secure === 'ssl' ? 465 : ($secure === 'tls' ? 587 : 25));
    $user = setting('smtp_user');
    $pass = setting('smtp_pass');
    $ctx = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'peer_name' => $host, 'SNI_enabled' => true]]);
    $errno = 0;
    $errstr = '';
    $fp = @stream_socket_client(($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) return ['ok' => false, 'error' => "No connection to $host:$port" . ($errstr !== '' ? " ($errstr)" : '') . '.'];
    stream_set_timeout($fp, 20);

    $read = function () use ($fp): string {
        $out = '';
        while (($line = fgets($fp, 1024)) !== false) {
            $out .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') break;   // the last line of a reply: "250 text"
        }
        return $out;
    };
    $cmd = function (?string $line, array $expect) use ($fp, $read): string {
        if ($line !== null) fwrite($fp, $line . "\r\n");
        $reply = $read();
        if (!in_array((int) substr($reply, 0, 3), $expect, true)) {
            throw new RuntimeException(trim($reply) !== '' ? trim(preg_replace('/\s+/', ' ', $reply)) : 'The server did not answer.');
        }
        return $reply;
    };
    $me = preg_replace('/[^a-z0-9.-]/i', '', (string) parse_url(config('site_url', '') ?: 'https://alomaster.com', PHP_URL_HOST)) ?: 'localhost';
    try {
        $cmd(null, [220]);
        $ehlo = $cmd("EHLO $me", [250]);
        if ($secure === 'tls') {
            $cmd('STARTTLS', [220]);
            if (!@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
                throw new RuntimeException('STARTTLS failed: the server certificate was not accepted.');
            }
            $ehlo = $cmd("EHLO $me", [250]);
        }
        if ($user !== '') {
            if (!preg_match('/AUTH[ =][^\r\n]*LOGIN/i', $ehlo) && preg_match('/AUTH[ =][^\r\n]*PLAIN/i', $ehlo)) {
                $cmd('AUTH PLAIN ' . base64_encode("\0$user\0$pass"), [235]);
            } else {
                $cmd('AUTH LOGIN', [334]);
                $cmd(base64_encode($user), [334]);
                $cmd(base64_encode($pass), [235]);
            }
        }
        $cmd("MAIL FROM:<$from>", [250]);
        $cmd("RCPT TO:<$to>", [250, 251]);
        $cmd('DATA', [354]);
        // a line starting with a dot gets a second dot (SMTP rule)
        $cmd(preg_replace('/^\./m', '..', $message) . "\r\n.", [250]);
        @fwrite($fp, "QUIT\r\n");
        fclose($fp);
        return ['ok' => true, 'error' => ''];
    } catch (RuntimeException $ex) {
        @fwrite($fp, "QUIT\r\n");
        @fclose($fp);
        return ['ok' => false, 'error' => $ex->getMessage()];
    }
}
