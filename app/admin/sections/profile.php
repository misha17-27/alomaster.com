<?php
/* Own profile: name, e-mail, password. */
$me = current_admin();

if (is_post() && $action === 'save') {
    $full = row('SELECT * FROM admins WHERE id = ?', [$me['id']]);
    $email = mb_strtolower(post('email'));
    $new = (string) ($_POST['new_password'] ?? '');
    if (!password_verify((string) ($_POST['current_password'] ?? ''), $full['password_hash'])) flash('error', __('Текущий пароль указан неверно.'));
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) flash('error', __('Неверный e-mail.'));
    elseif (val('SELECT COUNT(*) FROM admins WHERE LOWER(email) = ? AND id <> ?', [$email, $me['id']])) flash('error', __('Администратор с таким e-mail уже есть.'));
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
  <?= field_text('email', 'E-mail', $me['email'], ['type' => 'email', 'required' => true]) ?>
  <div class="cols-2">
    <?= field_text('new_password', __('Новый пароль'), '', ['type' => 'password', 'minlength' => 8, 'autocomplete' => 'new-password'], e(__('Оставьте пустым, чтобы не менять.'))) ?>
    <?= field_text('new_password2', __('Повторите новый пароль'), '', ['type' => 'password', 'autocomplete' => 'new-password']) ?>
  </div>
  <?= field_text('current_password', __('Текущий пароль (для подтверждения)'), '', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
  <button class="btn btn-primary" type="submit"><?= icon('check') ?><span><?= e(__('Сохранить')) ?></span></button>
</form>
<?php admin_footer();
