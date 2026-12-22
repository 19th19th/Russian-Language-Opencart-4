<?php
// LiveOpencart Russian language.
$_['heading_title'] = 'Профиль';
$_['text_success'] = 'Настройки успешно изменены!';
$_['text_edit'] = 'Редактирование';
$_['text_user'] = 'Сведения о пользователе';
$_['text_password'] = 'Пароль';
$_['entry_username'] = 'Логин';
$_['entry_password'] = 'Пароль';
$_['entry_confirm'] = 'Подтвердите пароль';
$_['entry_firstname'] = 'Имя';
$_['entry_lastname'] = 'Фамилия';
$_['entry_email'] = 'Электронная почта';
$_['entry_image'] = 'Изображение';
$_['error_permission'] = 'У вас недостаточно прав для внесения изменений!';
$_['error_username_exists'] = 'Имя пользователя уже используется!';
$_['error_username'] = 'Логин должен содержать от 3 до 20 символов!';
$_['error_password'] = 'Пароль должен содержать %s, а его длина должна составлять от %d до 20 символов!';
$_['error_confirm'] = 'Пароли не совпадают!';
$_['error_firstname'] = 'Имя должно содержать от 1 до 32 символов!';
$_['error_lastname'] = 'Фамилия должна содержать от 1 до 32 символов!';
$_['error_email'] = 'E-Mail адрес введен неверно!';
$_['error_email_exists'] = 'Такой E-Mail уже зарегистрирован!';
$_['error_password_uppercase'] = 'прописную букву';
$_['error_password_lowercase'] = 'строчную букву';
$_['error_password_number'] = 'цифру';
$_['error_password_symbol'] = 'специальный символ';
$_['error_password_length'] = 'Пароль должен содержать от %d до 20 символов!';

if (defined('VERSION') && version_compare(VERSION, '4.1.0.0', '<')) {
    $_['error_password'] = 'Пароль должен содержать от 4 до 20 символов!';
}
