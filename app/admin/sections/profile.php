<?php
/* Own profile: name, login, password. The role is set in Users by an administrator. */
$me = current_admin();

if (is_post() && $action === 'save') {
    $full = row('SELECT * FROM admins WHERE id = ?', [$me['id']]);
    $email = mb_strtolower(post('email')); // the login: an e-mail or a short latin name
    $new = (string) ($_POST['new_password'] ?? '');
    if (!password_verify((string) ($_POST['current_password'] ?? ''), $full['password_hash'])) flash('error', __('Текущий пароль указан неверно.'));
    elseif (!valid_login($email)) flash('error', __('Логин: латинские буквы, цифры, точка, дефис или e-mail — от 3 символов.'));
    elseif (val('SELECT COUNT(*) FROM admins WHERE LOWER(email) = ? AND id <> ?', [$email, $me['id']])) flash('error', __('Такой логин уже занят.'));
    elseif ($new !== '' && mb_strlen($new) < 8) flash('error', __('Пароль должен быть не короче 8 символов.'));
    elseif ($new !== ($_POST['new_password2'] ?? '')) flash('error', __('Новые пароли не совпадают.'));
    else {
        $data = ['email' => $email, 'name' => str_cut(post('name'), 120)];
        if ($new !== '') $data['password_hash'] = password_hash($new, PASSWORD_DEFAULT);
        update('admins', $data, (int) $me['id']);
        if ($new !== '') session_regenerate_id(true);
        flash('success', __('Профиль сохранён.'));
    }
    back_to('profile');
}

admin_header(__('Мой профиль'));
?>
<form method="post" action="<?= e(aurl('profile', ['action' => 'save'])) ?>" class="form card card-narrow" autocomplete="off">
  <?= csrf_field() ?>
  <?= field_text('name', __('Имя'), $me['name']) ?>
  <div class="cols-2">
    <?= field_text('email', __('Логин'), $me['email'], ['required' => true, 'maxlength' => 100, 'autocapitalize' => 'none', 'spellcheck' => 'false'], e(__('Латинскими буквами или e-mail. С ним вы входите в панель.'))) ?>
    <div class="field"><span><?= e(__('Роль')) ?></span><p class="field-static"><b><?= e(__(ADMIN_ROLES[$me['role']])) ?></b><?php if ($me['role'] !== 'admin'): ?> <small class="muted"><?= e(__('меняет администратор')) ?></small><?php endif; ?></p></div>
  </div>
  <div class="cols-2">
    <?= field_text('new_password', __('Новый пароль'), '', ['type' => 'password', 'minlength' => 8, 'autocomplete' => 'new-password'], e(__('Оставьте пустым, чтобы не менять.'))) ?>
    <?= field_text('new_password2', __('Повторите новый пароль'), '', ['type' => 'password', 'autocomplete' => 'new-password']) ?>
  </div>
  <?= field_text('current_password', __('Текущий пароль (для подтверждения)'), '', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
  <button class="btn btn-primary" type="submit"><?= icon('check') ?><span><?= e(__('Сохранить')) ?></span></button>
</form>
<?php admin_footer();
