<?php
/* Admin accounts. */
$me = current_admin();

if (is_post() && $action === 'create') {
    $email = mb_strtolower(post('email'));
    $pass = (string) ($_POST['password'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) flash('error', __('Неверный e-mail.'));
    elseif (mb_strlen($pass) < 8) flash('error', __('Пароль должен быть не короче 8 символов.'));
    elseif (val('SELECT COUNT(*) FROM admins WHERE LOWER(email) = ?', [$email])) flash('error', __('Администратор с таким e-mail уже есть.'));
    else {
        insert('admins', ['email' => $email, 'name' => str_cut(post('name'), 120), 'password_hash' => password_hash($pass, PASSWORD_DEFAULT), 'created_at' => now()]);
        flash('success', __('Администратор добавлен.'));
    }
    back_to('admins');
}

if (is_post() && $action === 'delete' && $id) {
    if ($id === (int) $me['id']) flash('error', __('Нельзя удалить самого себя.'));
    elseif ((int) val('SELECT COUNT(*) FROM admins') <= 1) flash('error', __('Нельзя удалить последнего администратора.'));
    else {
        delete_row('admins', $id);
        flash('success', __('Администратор удалён.'));
    }
    back_to('admins');
}

$list = rows('SELECT id, email, name, created_at, last_login_at FROM admins ORDER BY id');
admin_header(__('Администраторы'), '', e(__('Кто может входить в панель управления.')));
?>
<div class="grid-main">
  <section class="card">
    <div class="table-wrap"><table class="table">
      <thead><tr><th><?= e(__('Имя')) ?></th><th>E-mail</th><th class="hide-md"><?= e(__('Последний вход')) ?></th><th></th></tr></thead>
      <tbody>
      <?php foreach ($list as $a): ?>
        <tr>
          <td><span class="person-sm"><span class="avatar"><?= e(mb_strtoupper(mb_substr($a['name'] ?: $a['email'], 0, 1))) ?></span><b><?= e($a['name'] ?: '—') ?></b><?php if ($a['id'] == $me['id']): ?> <span class="pill"><?= e(__('это вы')) ?></span><?php endif; ?></span></td>
          <td><?= e($a['email']) ?></td>
          <td class="hide-md"><?= e(fmt_date($a['last_login_at'], true)) ?></td>
          <td class="row-actions"><?php if ($a['id'] != $me['id']): ?><?= post_btn(aurl('admins', ['action' => 'delete', 'id' => $a['id']]), __('Удалить'), 'trash', 'btn-ghost btn-sm btn-danger btn-icon', __('Удалить администратора :e?', ['e' => $a['email']])) ?><?php endif; ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </section>
  <section class="card">
    <div class="card-head"><h2><?= e(__('Добавить администратора')) ?></h2></div>
    <form method="post" action="<?= e(aurl('admins', ['action' => 'create'])) ?>" class="form" autocomplete="off">
      <?= csrf_field() ?>
      <?= field_text('name', __('Имя'), '') ?>
      <?= field_text('email', 'E-mail', '', ['type' => 'email', 'required' => true, 'autocomplete' => 'off']) ?>
      <?= field_text('password', __('Пароль (мин. 8 символов)'), '', ['type' => 'password', 'required' => true, 'minlength' => 8, 'autocomplete' => 'new-password']) ?>
      <button class="btn btn-primary btn-block" type="submit"><?= icon('plus') ?><span><?= e(__('Добавить')) ?></span></button>
    </form>
  </section>
</div>
<?php admin_footer();
