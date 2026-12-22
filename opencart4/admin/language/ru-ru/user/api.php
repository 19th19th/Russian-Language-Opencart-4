<?php
// LiveOpencart Russian language.
$_['heading_title'] = 'Учётные записи API';
$_['text_success'] = 'Настройки успешно изменены!';
$_['text_list'] = 'Список API';
$_['text_add'] = 'Добавить';
$_['text_edit'] = 'Редактирование';
$_['text_ip'] = 'Вы можете создать список IP которым разрешен доступ к API, Ваш текущий IP %s';
$_['column_username'] = 'Имя пользователя API';
$_['column_status'] = 'Статус';
$_['column_token'] = 'Токен';
$_['column_ip'] = 'IP';
$_['column_date_added'] = 'Дата добавления';
$_['column_date_modified'] = 'Дата изменения';
$_['column_action'] = 'Действие';
$_['entry_username'] = 'Имя пользователя API';
$_['entry_key'] = 'Ключ API';
$_['entry_status'] = 'Статус';
$_['entry_ip'] = 'IP';
$_['error_permission'] = 'У вас недостаточно прав для внесения изменений!';
$_['error_username'] = 'Имя пользователя API должно содержать от 3 до 20 символов!';
$_['error_key'] = 'Ключ API должен содержать от 3 до 256 символов!';
$_['error_ip'] = 'Добавьте хотя бы один IP-адрес в список разрешённых!';
$_['text_history'] = 'История';
$_['column_call'] = 'Вызов';

if (defined('VERSION') && version_compare(VERSION, '4.1.0.0', '<')) {
    $_['column_date_modified'] = 'Дата обновления';
}
