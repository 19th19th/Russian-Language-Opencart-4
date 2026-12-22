<?php
// LiveOpencart Russian language.
$_['heading_title'] = 'Пользователи';
$_['text_success'] = 'Настройки успешно изменены!';
$_['text_list'] = 'Список пользователей';
$_['text_add'] = 'Добавить';
$_['text_edit'] = 'Редактирование';
$_['text_user'] = 'Сведения о пользователе';
$_['text_password'] = 'Пароль';
$_['text_other'] = 'Прочее';
$_['text_login'] = 'История входов';
$_['text_authorize'] = 'История авторизаций';
$_['column_username'] = 'Логин';
$_['column_status'] = 'Статус';
$_['column_ip'] = 'IP';
$_['column_user_agent'] = 'Броузер (User Agent)';
$_['column_date_added'] = 'Дата добавления';
$_['column_action'] = 'Действие';
$_['entry_username'] = 'Логин';
$_['entry_user_group'] = 'Группа пользователей';
$_['entry_password'] = 'Пароль';
$_['entry_confirm'] = 'Подтвердить';
$_['entry_firstname'] = 'Имя';
$_['entry_lastname'] = 'Фамилия';
$_['entry_email'] = 'Электронная почта';
$_['entry_image'] = 'Изображение';
$_['entry_status'] = 'Статус';
$_['tab_authorize'] = 'Авторизация';
$_['tab_login'] = 'Войти';
$_['error_permission'] = 'У вас недостаточно прав для внесения изменений!';
$_['error_account'] = 'Внимание: нельзя удалить свою учётную запись!';
$_['error_login'] = 'Внимание: указанное имя пользователя не существует!';
$_['error_username'] = 'Логин должен содержать от 4 до 20 символов!';
$_['error_username_exists'] = 'Имя пользователя уже используется!';
$_['error_firstname'] = 'Имя должно содержать от 1 до 32 символов!';
$_['error_lastname'] = 'Фамилия должна содержать от 1 до 32 символов!';
$_['error_email'] = 'E-Mail не верный!';
$_['error_email_exists'] = 'Такой E-Mail уже зарегистрирован!';
$_['error_password'] = 'Пароль должен содержать %s, а его длина должна составлять от %d до 20 символов!';
$_['error_confirm'] = 'Пароли не совпадают!';
$_['text_filter'] = 'Фильтр';
$_['column_name'] = 'Название';
$_['column_email'] = 'Электронная почта';
$_['column_user_group'] = 'Группа пользователей';
$_['column_date_expire'] = 'Дата окончания';
$_['entry_name'] = 'Название';
$_['entry_ip'] = 'IP';
$_['entry_date_from'] = 'Дата начала';
$_['entry_date_to'] = 'Дата окончания';
$_['error_password_uppercase'] = 'прописную букву';
$_['error_password_lowercase'] = 'строчную букву';
$_['error_password_number'] = 'цифру';
$_['error_password_symbol'] = 'специальный символ';
$_['error_password_length'] = 'Пароль должен содержать от %d до 20 символов!';

if (defined('VERSION') && version_compare(VERSION, '4.1.0.0', '<')) {
    $_['error_password'] = 'Пароль должен содержать от 4 до 20 символов!';
}
