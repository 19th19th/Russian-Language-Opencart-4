<?php
// LiveOpencart Russian language.
$_['heading_title'] = 'Смена пароля';
$_['text_account'] = 'Личный кабинет';
$_['text_password'] = 'Ваш пароль';
$_['text_success'] = 'Ваш пароль успешно изменен!';
$_['entry_password'] = 'Пароль';
$_['entry_confirm'] = 'Подтвердите пароль';
$_['error_token'] = 'Внимание: некорректный токен пароля!';
$_['error_password'] = 'Пароль должен содержать %s, а его длина должна составлять от %d до 40 символов!';
$_['error_confirm'] = 'Пароли не совпадают!';
$_['error_password_uppercase'] = 'прописную букву';
$_['error_password_lowercase'] = 'строчную букву';
$_['error_password_number'] = 'цифру';
$_['error_password_symbol'] = 'специальный символ';
$_['error_password_length'] = 'Пароль должен содержать от %d до 40 символов!';

if (defined('VERSION') && version_compare(VERSION, '4.1.0.0', '<')) {
    $_['error_password'] = 'Пароль должен содержать от 4 до 20 символов!';
}
