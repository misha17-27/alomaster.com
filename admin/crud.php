<?php
/*
 * Small generic CRUD used by Slider, Services and Partners.
 * $cfg = [
 *   'section' => 'services', 'table' => 'services', 'title' => '…', 'add' => '…', 'folder' => 'services',
 *   'fields'  => [ ['name', 'type', 'Label', [options]] … ],   types: ml, ml_area, text, area, url, image, check, number, icon
 *   'columns' => fn(array $row): array — [thumbHtml, titleHtml, metaHtml]
 * ]
 */

function crud(array $cfg): void
{
    global $action, $id;
    $table = $cfg['table'];
    $sec = $cfg['section'];

    if (is_post()) {
        if ($action === 'sort') {
            $ids = array_map('intval', json_decode((string) file_get_contents('php://input'), true)['ids'] ?? []);
            foreach ($ids as $i => $rid) q("UPDATE $table SET sort = ? WHERE id = ?", [$i + 1, $rid]);
            json_out(['ok' => true]);
        }
        if ($action === 'toggle' && $id) {
            q("UPDATE $table SET is_active = 1 - is_active WHERE id = ?", [$id]);
            flash('success', __('Сохранено.'));
            back_to($sec);
        }
        if ($action === 'delete' && $id) {
            $r = row("SELECT * FROM $table WHERE id = ?", [$id]);
            if ($r) {
                foreach ($cfg['fields'] as $f) if ($f[1] === 'image') delete_upload($r[$f[0]] ?? '');
                delete_row($table, $id);
                flash('success', __('Удалено.'));
            }
            back_to($sec);
        }
        if ($action === 'save') {
            $old = $id ? row("SELECT * FROM $table WHERE id = ?", [$id]) : null;
            $data = [];
            $errors = [];
            $images = [];
            foreach ($cfg['fields'] as $f) {
                [$name, $type] = $f;
                $opt = $f[3] ?? [];
                switch ($type) {
                    case 'ml': $data += post_ml($name, 1000); break;
                    case 'ml_area': $data += post_ml($name); break;
                    case 'check': $data[$name] = post($name) === '1' ? 1 : 0; break;
                    case 'number': $data[$name] = (int) post($name); break;
                    case 'image': $images[] = $f; continue 2;
                    case 'slug': $data[$name] = slugify(post($name) ?: post($opt['from'] ?? 'title_az')); break;
                    case 'url': $data[$name] = safe_link(str_cut(post($name), 1000)); break;
                    default: $data[$name] = str_cut(post($name), $type === 'area' ? 20000 : 1000);
                }
                $key = in_array($type, ['ml', 'ml_area'], true) ? "{$name}_az" : $name;
                if (!empty($opt['required']) && ($data[$key] ?? '') === '') $errors[] = __('Заполните поле «:f».', ['f' => $f[2]]);
            }
            foreach ($images as $f) {
                $sent = ($_FILES[$f[0]]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
                $keeps = !empty($old[$f[0]]) && empty($_POST[$f[0] . '_remove']);
                if (!empty($f[3]['required']) && !$sent && !$keeps) $errors[] = __('Загрузите изображение «:f».', ['f' => $f[2]]);
            }
            if (isset($data['slug'])) {
                $base = $data['slug'];
                for ($n = 2; val("SELECT COUNT(*) FROM $table WHERE slug = ? AND id <> ?", [$data['slug'], $id]); $n++) $data['slug'] = "$base-$n";
            }
            if (!$errors) {
                try {
                    foreach ($images as $f) $data[$f[0]] = handle_image($f[0], $cfg['folder'], $old[$f[0]] ?? null) ?? '';
                } catch (RuntimeException $ex) {
                    $errors[] = $ex->getMessage();
                }
            }
            if ($errors) {
                foreach ($errors as $er) flash('error', $er);
                $_SESSION['_old'] = array_diff_key($_POST, ['_csrf' => 1]);
                back_to($sec, ['action' => $id ? 'edit' : 'new', 'id' => $id ?: null]);
            }
            $data['updated_at'] = now();
            if ($old) {
                update($table, $data, $id);
            } else {
                $data['created_at'] = now();
                if (empty($data['sort'])) $data['sort'] = (int) val("SELECT COALESCE(MAX(sort), 0) + 1 FROM $table");
                $id = insert($table, $data);
            }
            flash('success', __('Сохранено.'));
            back_to($sec, post('_stay') ? ['action' => 'edit', 'id' => $id] : []);
        }
    }

    if ($action === 'new' || ($action === 'edit' && $id)) {
        crud_form($cfg, $action === 'edit' ? row("SELECT * FROM $table WHERE id = ?", [$id]) : null);
        return;
    }
    crud_list($cfg);
}

function crud_list(array $cfg): void
{
    $sec = $cfg['section'];
    $items = rows("SELECT * FROM {$cfg['table']} ORDER BY sort, id");
    admin_header($cfg['title'], btn(aurl($sec, ['action' => 'new']), $cfg['add'], 'plus', 'btn-primary'), $cfg['subtitle'] ?? '');
    ?>
    <section class="card">
      <?php if (!$items): ?>
        <?= empty_state(__('Пока пусто.'), btn(aurl($sec, ['action' => 'new']), $cfg['add'], 'plus', 'btn-primary btn-sm')) ?>
      <?php else: ?>
      <p class="hint"><?= icon('grip') ?> <?= e(__('Перетаскивайте строки, чтобы изменить порядок на сайте.')) ?></p>
      <ul class="sortable" data-sort-url="<?= e(aurl($sec, ['action' => 'sort'])) ?>">
        <?php foreach ($items as $r): [$thumb, $title, $meta] = $cfg['columns']($r); ?>
          <li class="sort-row<?= $r['is_active'] ? '' : ' is-off' ?>" draggable="true" data-id="<?= (int) $r['id'] ?>">
            <span class="grip" title="<?= e(__('Перетащить')) ?>"><?= icon('grip') ?></span>
            <span class="sort-thumb"><?= $thumb ?></span>
            <a class="sort-main" href="<?= e(aurl($sec, ['action' => 'edit', 'id' => $r['id']])) ?>"><b><?= $title ?></b><small><?= $meta ?></small></a>
            <span class="sort-actions">
              <?= post_btn(aurl($sec, ['action' => 'toggle', 'id' => $r['id']]), $r['is_active'] ? __('Скрыть') : __('Показать'), $r['is_active'] ? 'eye' : 'x', 'btn-ghost btn-sm' . ($r['is_active'] ? '' : ' is-muted')) ?>
              <?= btn(aurl($sec, ['action' => 'edit', 'id' => $r['id']]), __('Изменить'), 'edit', 'btn-ghost btn-sm') ?>
              <?= post_btn(aurl($sec, ['action' => 'delete', 'id' => $r['id']]), __('Удалить'), 'trash', 'btn-ghost btn-sm btn-danger', __('Удалить безвозвратно?')) ?>
            </span>
          </li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </section>
    <?php
    admin_footer();
}

function crud_form(array $cfg, ?array $row): void
{
    $sec = $cfg['section'];
    $old = $_SESSION['_old'] ?? null;
    unset($_SESSION['_old']);
    $v = $old ? array_merge($row ?? [], $old) : ($row ?? ($cfg['defaults'] ?? []));
    $hasMl = (bool) array_filter($cfg['fields'], fn($f) => str_starts_with($f[1], 'ml'));

    admin_header($row ? $cfg['edit'] : $cfg['add'], btn(aurl($sec), __('Назад к списку'), 'back'));
    ?>
    <form method="post" enctype="multipart/form-data" action="<?= e(aurl($sec, ['action' => 'save', 'id' => $row['id'] ?? null])) ?>" class="form form-cols" data-dirty>
      <?= csrf_field() ?>
      <section class="card form-main">
        <?php if ($hasMl): ?><div class="card-head"><h2><?= e(__('Содержимое')) ?></h2><?= lang_tabs() ?></div><?php endif; ?>
        <?php foreach ($cfg['fields'] as $f):
            [$name, $type, $label] = $f;
            $opt = $f[3] ?? [];
            if (in_array($type, ['image', 'check', 'number'], true) || !empty($opt['side'])) continue;
            $a = ['required' => !empty($opt['required']), 'placeholder' => $opt['ph'] ?? null, 'rows' => $opt['rows'] ?? null];
            $hint = $opt['hint'] ?? '';
            echo match ($type) {
                'ml' => field_ml($name, $label, $v, 'text', $a, $hint),
                'ml_area' => field_ml($name, $label, $v, 'textarea', $a, $hint),
                'area' => field_textarea($name, $label, $v[$name] ?? '', $a, $hint),
                'icon' => icon_picker($name, $label, $v[$name] ?? ''),
                default => field_text($name, $label, $v[$name] ?? '', $a, $hint),
            };
        endforeach; ?>
      </section>
      <aside class="form-side">
        <section class="card">
          <?php foreach ($cfg['fields'] as $f):
              [$name, $type, $label] = $f;
              $opt = $f[3] ?? [];
              if (!in_array($type, ['image', 'check', 'number'], true) && empty($opt['side'])) continue;
              echo match ($type) {
                  'image' => field_image($name, $label, $v[$name] ?? '', $opt['hint'] ?? ''),
                  'check' => field_check($name, $label, $v[$name] ?? ($opt['default'] ?? 1)),
                  'number' => field_text($name, $label, $v[$name] ?? '', ['type' => 'number', 'min' => 0]),
                  default => field_text($name, $label, $v[$name] ?? '', ['placeholder' => $opt['ph'] ?? null], $opt['hint'] ?? ''),
              };
          endforeach; ?>
        </section>
        <div class="form-bar">
          <button class="btn btn-primary" type="submit"><?= icon('check') ?><span><?= e(__('Сохранить')) ?></span></button>
          <button class="btn btn-ghost" type="submit" name="_stay" value="1"><?= e(__('Сохранить и остаться')) ?></button>
        </div>
      </aside>
    </form>
    <?php
    admin_footer();
}

function icon_picker(string $name, string $label, string $value): string
{
    $out = '<div class="field"><span>' . e($label) . '</span><div class="icon-pick">';
    foreach (array_keys(SERVICE_ICONS) as $k) {
        $out .= '<label title="' . e($k) . '"><input type="radio" name="' . e($name) . '" value="' . e($k) . '"' . ($k === $value ? ' checked' : '') . '>' . icon($k) . '</label>';
    }
    return $out . '</div></div>';
}
