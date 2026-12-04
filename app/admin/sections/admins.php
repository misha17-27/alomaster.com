<?php
/*
 * Users of the admin panel and their roles (only the administrator opens this section):
 *   admin   — everything;
 *   manager — orders, customers, price requests and the site content;
 *   editor  — the site content only (pages, images, slider, services, partners, texts).
 * The login is kept in the "email" column: an e-mail or a short latin name like "anar".
 * Every change needs the password of the person making it.
 */
$me = current_admin();

const ROLE_BADGE = ['admin' => 'violet', 'manager' => 'sky', 'editor' => 'green'];

function role_names(): array
{
    return array_map('__', ADMIN_ROLES);
}

function role_badge(string $role): string
{
    return '<span class="badge badge-' . (ROLE_BADGE[$role] ?? 'gray') . '"><i></i>' . e(role_names()[$role] ?? $role) . '</span>';
}

/* Checks the confirming password and the fields shared by "add" and "edit". Returns an error or ''. */
function user_form_error(array $me, string $login, string $role, string $pass, bool $passRequired, int $id = 0): string
{
    $hash = (string) val('SELECT password_hash FROM admins WHERE id = ?', [$me['id']]);
    $mine = (string) ($_POST['my_password'] ?? '');
    if (!password_verify($mine, $hash)) {
        // the usual slip: the new user's password typed once more, as in a "repeat password" field
        if ($pass !== '' && hash_equals($pass, $mine)) return __('В поле «Ваш собственный пароль» введён пароль нового пользователя. Там нужен ваш пароль — тот, с которым вы вошли в панель.');
        return __('Ваш пароль неверный. Введите пароль, с которым вы сами входите в панель.');
    }
    if (!valid_login($login)) return __('Логин: латинские буквы, цифры, точка, дефис или e-mail — от 3 символов.');
    if (!isset(ADMIN_ROLES[$role])) return __('Выберите роль.');
    if (($passRequired || $pass !== '') && mb_strlen($pass) < 8) return __('Пароль должен быть не короче 8 символов.');
    if (val('SELECT COUNT(*) FROM admins WHERE LOWER(email) = ? AND id <> ?', [$login, $id])) return __('Такой логин уже занят.');
    return '';
}

function keep_old(): void
{
    $_SESSION['_old'] = array_diff_key($_POST, ['_csrf' => 1, 'password' => 1, 'my_password' => 1]);
}

if (is_post() && $action === 'create') {
    $login = mb_strtolower(post('login'));
    $role = post('role');
    $pass = (string) ($_POST['password'] ?? '');
    $err = user_form_error($me, $login, $role, $pass, true);
    if ($err) {
        flash('error', $err);
        keep_old();
    } else {
        insert('admins', ['email' => $login, 'name' => str_cut(post('name'), 120), 'role' => $role, 'password_hash' => password_hash($pass, PASSWORD_DEFAULT), 'created_at' => now()]);
        flash('success', __('Пользователь :l добавлен. Передайте ему логин и пароль.', ['l' => $login]));
    }
    back_to('admins');
}

$user = $id ? row('SELECT * FROM admins WHERE id = ?', [$id]) : null;
if ($id && !$user && $action !== '') {
    flash('error', __('Такого пользователя уже нет.'));
    back_to('admins');
}
$isMe = $user && (int) $user['id'] === (int) $me['id'];

if (is_post() && $action === 'save' && $user) {
    $login = mb_strtolower(post('login'));
    $role = $isMe ? 'admin' : post('role'); // nobody changes their own role: the panel always keeps an administrator
    $pass = (string) ($_POST['password'] ?? '');
    $err = user_form_error($me, $login, $role, $pass, false, $id);
    if ($err) {
        flash('error', $err);
        keep_old();
        back_to('admins', ['action' => 'edit', 'id' => $id]);
    }
    $data = ['email' => $login, 'name' => str_cut(post('name'), 120), 'role' => $role];
    if ($pass !== '') $data['password_hash'] = password_hash($pass, PASSWORD_DEFAULT);
    update('admins', $data, $id);
    flash('success', __('Сохранено.') . ($pass !== '' && !$isMe ? ' ' . __('Новый пароль начнёт действовать при следующем входе.') : ''));
    back_to('admins');
}

if (is_post() && $action === 'delete' && $user) {
    if ($isMe) flash('error', __('Нельзя удалить самого себя.'));
    elseif (($user['role'] ?: 'admin') === 'admin' && (int) val("SELECT COUNT(*) FROM admins WHERE role = 'admin' OR role IS NULL OR role = ''") <= 1) flash('error', __('Нельзя удалить последнего администратора.'));
    else {
        delete_row('admins', $id);
        flash('success', __('Пользователь удалён.'));
    }
    back_to('admins');
}

$old = $_SESSION['_old'] ?? [];
unset($_SESSION['_old']);
$roles = role_names();
$loginHint = e(__('Латинскими буквами, например anar или anar@alomaster.com. С ним входят в панель.'));
$myPass = fn() => '<div class="confirm-box">' . field_text('my_password', __('Ваш собственный пароль — для подтверждения'), '', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password'],
    e(__('Пароль, с которым вы сами вошли в панель (:l), — не пароль пользователя, которого добавляете или меняете.', ['l' => $me['email']]))) . '</div>';

/* ---------- edit one user ---------- */
if ($action === 'edit' && $user) {
    $v = fn($k, $db) => $old[$k] ?? $db;
    admin_header(__('Пользователь: :n', ['n' => $user['name'] ?: $user['email']]), btn(aurl('admins'), __('К списку'), 'back'));
    ?>
    <form method="post" action="<?= e(aurl('admins', ['action' => 'save', 'id' => $id])) ?>" class="form card card-narrow" autocomplete="off">
      <?= csrf_field() ?>
      <div class="cols-2">
        <?= field_text('name', __('Имя'), $v('name', $user['name']), ['maxlength' => 120]) ?>
        <?= field_text('login', __('Логин'), $v('login', $user['email']), ['required' => true, 'maxlength' => 100, 'autocapitalize' => 'none', 'spellcheck' => 'false'], $loginHint) ?>
      </div>
      <?php if ($isMe): ?>
        <div class="field"><span><?= e(__('Роль')) ?></span><p class="field-static"><?= role_badge('admin') ?> <small class="muted"><?= e(__('Свою роль поменять нельзя — так в панели всегда остаётся администратор.')) ?></small></p></div>
      <?php else: ?>
        <?= field_select('role', __('Роль'), $roles, $v('role', $user['role'] ?: 'admin')) ?>
      <?php endif; ?>
      <?= field_text('password', __('Новый пароль'), '', ['type' => 'password', 'minlength' => 8, 'autocomplete' => 'new-password'], e(__('Оставьте пустым, чтобы не менять. Не короче 8 символов.'))) ?>
      <?= $myPass() ?>
      <div class="form-bar">
        <button class="btn btn-primary" type="submit"><?= icon('check') ?><span><?= e(__('Сохранить')) ?></span></button>
        <a class="btn btn-ghost" href="<?= e(aurl('admins')) ?>"><?= e(__('Отмена')) ?></a>
      </div>
    </form>
    <?php
    admin_footer();
    return;
}

/* ---------- list + add ---------- */
$list = rows('SELECT * FROM admins ORDER BY id');
admin_header(__('Пользователи'), '', e(__('Кто может входить в панель управления и что ему доступно.')));
?>
<div class="grid-main">
  <div class="stack">
    <section class="card">
      <div class="table-wrap"><table class="table table-fit">
        <thead><tr><th><?= e(__('Имя и логин')) ?></th><th><?= e(__('Роль')) ?></th><th class="hide-md"><?= e(__('Последний вход')) ?></th><th></th></tr></thead>
        <tbody>
        <?php foreach ($list as $a): $mine = (int) $a['id'] === (int) $me['id']; ?>
          <tr>
            <td><span class="person-sm"><span class="avatar"><?= e(mb_strtoupper(mb_substr($a['name'] ?: $a['email'], 0, 1))) ?></span>
              <span><b><?= e($a['name'] ?: '—') ?></b><?php if ($mine): ?> <span class="pill"><?= e(__('это вы')) ?></span><?php endif; ?><small><?= e($a['email']) ?></small></span></span></td>
            <td><?= role_badge($a['role'] ?: 'admin') ?></td>
            <td class="hide-md"><?= e($a['last_login_at'] ? fmt_date($a['last_login_at'], true) : __('ещё не входил')) ?></td>
            <td class="row-actions">
              <?= btn(aurl('admins', ['action' => 'edit', 'id' => $a['id']]), __('Изменить'), 'edit', 'btn-ghost btn-sm btn-icon') ?>
              <?php if (!$mine): ?><?= post_btn(aurl('admins', ['action' => 'delete', 'id' => $a['id']]), __('Удалить'), 'trash', 'btn-ghost btn-sm btn-danger btn-icon', __('Удалить пользователя :e? Он больше не сможет войти.', ['e' => $a['email']])) ?><?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </section>

    <section class="card">
      <div class="card-head"><h2><?= e(__('Роли')) ?></h2></div>
      <ul class="role-list">
        <li><?= role_badge('admin') ?><span><?= e(__('полный доступ: всё, включая настройки, почту, безопасность и пользователей.')) ?></span></li>
        <li><?= role_badge('manager') ?><span><?= e(__('заказы, клиенты, запросы цены и содержимое сайта.')) ?></span></li>
        <li><?= role_badge('editor') ?><span><?= e(__('только содержимое: страницы, фото, слайдер, услуги, партнёры, тексты.')) ?></span></li>
      </ul>
    </section>
  </div>

  <section class="card">
    <div class="card-head"><h2><?= e(__('Добавить пользователя')) ?></h2></div>
    <form method="post" action="<?= e(aurl('admins', ['action' => 'create'])) ?>" class="form" autocomplete="off">
      <?= csrf_field() ?>
      <?= field_text('name', __('Имя'), $old['name'] ?? '', ['maxlength' => 120, 'placeholder' => __('Например, Анар')]) ?>
      <?= field_text('login', __('Логин'), $old['login'] ?? '', ['required' => true, 'maxlength' => 100, 'autocomplete' => 'off', 'autocapitalize' => 'none', 'spellcheck' => 'false'], $loginHint) ?>
      <?= field_text('password', __('Пароль (мин. 8 символов)'), '', ['type' => 'password', 'required' => true, 'minlength' => 8, 'autocomplete' => 'new-password']) ?>
      <?= field_select('role', __('Роль'), $roles, $old['role'] ?? 'editor') ?>
      <?= $myPass() ?>
      <button class="btn btn-primary btn-block" type="submit"><?= icon('plus') ?><span><?= e(__('Добавить')) ?></span></button>
    </form>
  </section>
</div>
<?php admin_footer();
