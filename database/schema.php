<?php
/* Database schema. One definition, generated for MySQL/MariaDB or SQLite. "str!" = unique, "short" = VARCHAR(64) (indexable). */

/* Version of the built-in content: a new value makes upgrade_content() (database/seed.php) run once. */
const CONTENT_REV = '2026-12-06';

const LANGS = ['az', 'ru', 'en']; // site languages, in the order of the switcher; the first one is the main language

const ORDER_STATUSES = ['received', 'repair', 'waiting', 'returned', 'delivered'];

const REQUEST_STATUSES = ['new', 'progress', 'done'];

function schema(): array
{
    $ml = function (string $name, string $type = 'text'): array {
        $out = [];
        foreach (LANGS as $l) $out["{$name}_{$l}"] = $type;
        return $out;
    };
    $stamps = ['created_at' => 'dt', 'updated_at' => 'dt'];

    return [
        // email = login: an e-mail or a short Latin name; role: admin | manager | editor (ADMIN_ROLES)
        'admins' => ['id' => 'pk', 'email' => 'str!', 'name' => 'str', 'password_hash' => 'str', 'role' => 'short', 'created_at' => 'dt', 'last_login_at' => 'dt'],
        'login_attempts' => ['id' => 'pk', 'ip' => 'short', 'email' => 'str', 'success' => 'bool', 'created_at' => 'dt'],
        'hits' => ['id' => 'pk', 'ip' => 'short', 'action' => 'short', 'created_at' => 'dt'],
        'settings' => ['id' => 'pk', 'skey' => 'str!', 'value' => 'text'],
        'texts' => ['id' => 'pk', 'tkey' => 'str!', 'grp' => 'str', 'sort' => 'int', 'az' => 'text', 'en' => 'text', 'ru' => 'text'],
        'slides' => ['id' => 'pk', 'image' => 'str']
            + $ml('eyebrow', 'str') + $ml('title') + $ml('text')
            + $ml('btn1_text', 'str') + ['btn1_url' => 'str']
            + $ml('btn2_text', 'str') + ['btn2_url' => 'str']
            + ['sort' => 'int', 'is_active' => 'bool'] + $stamps,
        'services' => ['id' => 'pk', 'slug' => 'str!', 'icon' => 'str']
            + $ml('title', 'str') + $ml('intro') + $ml('body')
            + ['sort' => 'int', 'is_active' => 'bool', 'show_home' => 'bool'] + $stamps,
        'partners' => ['id' => 'pk', 'name' => 'str', 'logo' => 'str', 'url' => 'str', 'sort' => 'int', 'is_active' => 'bool'] + $stamps,
        'customers' => ['id' => 'pk', 'name' => 'str', 'phone' => 'str', 'phone_norm' => 'short', 'note' => 'text',
            'email' => 'str', 'lang' => 'short'] + $stamps,   // e-mail and the language of the letters about their orders
        'orders' => ['id' => 'pk', 'code' => 'str!', 'customer_id' => 'int', 'device' => 'str', 'received_at' => 'date',
            'problem' => 'text', 'services_done' => 'text', 'parts_replaced' => 'text', 'total_cost' => 'dec',
            'delivered_at' => 'date', 'status' => 'short', 'wait_reason' => 'text', 'admin_note' => 'text'] + $stamps
            + ['wait_reason_en' => 'text', 'wait_reason_ru' => 'text']   // the waiting reason in EN and RU; wait_reason holds AZ
            + ['deleted_at' => 'dt'],   // set = the order is in the trash (Admin -> Orders -> Trash)
        'order_logs' => ['id' => 'pk', 'order_id' => 'int', 'status' => 'short', 'note' => 'text', 'admin_id' => 'int', 'created_at' => 'dt'],
        'price_requests' => ['id' => 'pk', 'device' => 'str', 'problem' => 'text', 'name' => 'str', 'phone' => 'str', 'message' => 'text',
            'lang' => 'short', 'status' => 'short', 'admin_note' => 'text', 'ip' => 'short', 'order_id' => 'int', 'created_at' => 'dt'],
    ];
}

const SCHEMA_INDEXES = [
    ['customers', 'phone_norm'], ['orders', 'customer_id'], ['orders', 'status'], ['orders', 'deleted_at'], ['order_logs', 'order_id'],
    ['price_requests', 'status'], ['login_attempts', 'ip'], ['hits', 'ip'],
];

function schema_types(): array
{
    return db_driver() === 'mysql'
        ? ['pk' => 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY', 'str' => 'VARCHAR(255) NULL', 'short' => 'VARCHAR(64) NULL', 'ustr' => 'VARCHAR(191) NOT NULL', 'text' => 'TEXT NULL',
           'int' => 'INT NOT NULL DEFAULT 0', 'bool' => 'TINYINT(1) NOT NULL DEFAULT 0', 'dec' => 'DECIMAL(10,2) NULL', 'date' => 'DATE NULL', 'dt' => 'DATETIME NULL']
        : ['pk' => 'INTEGER PRIMARY KEY AUTOINCREMENT', 'str' => 'TEXT NULL', 'short' => 'TEXT NULL', 'ustr' => 'TEXT NOT NULL', 'text' => 'TEXT NULL',
           'int' => 'INTEGER NOT NULL DEFAULT 0', 'bool' => 'INTEGER NOT NULL DEFAULT 0', 'dec' => 'NUMERIC NULL', 'date' => 'TEXT NULL', 'dt' => 'TEXT NULL'];
}

/* Columns added to the schema after the site was installed are added to the existing tables (never removed or changed). */
function update_schema(): void
{
    create_schema();
    $mysql = db_driver() === 'mysql';
    $types = schema_types();
    foreach (schema() as $table => $cols) {
        $have = $mysql
            ? array_column(rows("SHOW COLUMNS FROM $table"), 'Field')
            : array_column(rows("PRAGMA table_info($table)"), 'name');
        foreach ($cols as $col => $type) {
            if (in_array($col, $have, true) || $type === 'pk' || str_ends_with($type, '!')) continue;
            db()->exec("ALTER TABLE $table ADD COLUMN $col {$types[$type]}");
        }
    }
    create_indexes(); // indexes on the columns just added
    // accounts made before roles existed keep full access
    q("UPDATE admins SET role = 'admin' WHERE role IS NULL OR role = ''");
}

function create_schema(): void
{
    $mysql = db_driver() === 'mysql';
    $types = schema_types();

    foreach (schema() as $table => $cols) {
        $defs = [];
        $unique = [];
        foreach ($cols as $col => $type) {
            if (str_ends_with($type, '!')) { $unique[] = $col; $type = 'ustr'; }
            $defs[] = "$col {$types[$type]}";
        }
        foreach ($unique as $col) $defs[] = "UNIQUE ($col)";
        $sql = "CREATE TABLE IF NOT EXISTS $table (" . implode(', ', $defs) . ')'
            . ($mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '');
        db()->exec($sql);
    }
    create_indexes();
}

function create_indexes(): void
{
    $mysql = db_driver() === 'mysql';
    foreach (SCHEMA_INDEXES as [$table, $col]) {
        try {
            db()->exec($mysql ? "CREATE INDEX idx_{$table}_{$col} ON $table ($col)" : "CREATE INDEX IF NOT EXISTS idx_{$table}_{$col} ON $table ($col)");
        } catch (PDOException $e) {
            // index already exists (or its column is added only afterwards by update_schema)
        }
    }
}

function is_installed(): bool
{
    return is_file(ROOT . '/storage/installed.lock');
}
