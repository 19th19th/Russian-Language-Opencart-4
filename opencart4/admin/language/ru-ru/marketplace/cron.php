<?php
// LiveOpencart Russian language.
$_['heading_title'] = 'Задания CRON';
$_['text_success'] = 'Задания CRON изменены!';
$_['text_instruction'] = 'Настройка CRON';
$_['text_list'] = 'Список заданий CRON';
$_['text_cron_1'] = 'Задания CRON — это задачи, выполняемые по расписанию. О настройке сервера для их запуска читайте в <a href="https://docs.opencart.com/developer-guide/cron-jobs" target="_blank" class="alert-link">документации OpenCart</a>.';
$_['text_cron_2'] = 'Настройте выполнение задания CRON каждый час.';
$_['text_info'] = 'Информация о CRON';
$_['text_hour'] = 'Час';
$_['text_day'] = 'День';
$_['text_month'] = 'Месяц';
$_['column_code'] = 'Код задания CRON';
$_['column_cycle'] = 'Цикл';
$_['column_date_added'] = 'Дата добавления';
$_['column_date_modified'] = 'Дата обновления';
$_['column_action'] = 'Действие';
$_['entry_cron'] = 'Адрес CRON';
$_['entry_description'] = 'Описание';
$_['error_permission'] = 'Внимание: у вас нет прав для изменения заданий CRON!';

if (defined('VERSION') && version_compare(VERSION, '4.1.0.0', '<')) {
    $_['text_cron_1'] = 'Задания CRON — это задачи, выполняемые по расписанию. О настройке сервера для их запуска читайте в <a href="http://docs.opencart.com/extension/cron/" target="_blank" class="alert-link">документации OpenCart</a>.';
}
