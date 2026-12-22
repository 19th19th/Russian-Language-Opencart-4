<?php
// LiveOpencart Russian language.
$_['heading_title'] = 'Бэкап / Восстановление';
$_['text_success'] = 'База данных успешно изменена!';
$_['text_backup'] = 'Резервное копирование таблицы %s: записи с %s по %s';
$_['text_restore'] = 'Восстановление %s из %s';
$_['text_option'] = 'Параметры резервного копирования';
$_['text_history'] = 'История резервного копирования';
$_['text_progress'] = 'Ход резервного копирования';
$_['text_import'] = 'Большие резервные копии рекомендуется загружать по FTP в виде SQL-файла в каталог <strong>~/storage/backup/</strong>.';
$_['column_filename'] = 'Имя файла';
$_['column_size'] = 'Размер';
$_['column_date_added'] = 'Дата добавления';
$_['column_action'] = 'Действие';
$_['entry_progress'] = 'Процесс';
$_['entry_export'] = 'Экспорт';
$_['error_permission'] = 'У вас недостаточно прав для внесения изменений!';
$_['error_export'] = 'Внимание: выберите хотя бы одну таблицу для экспорта!';
$_['error_table'] = 'Таблица %s не входит в список разрешённых!';
$_['error_file'] = 'Файл не найден!';
$_['error_directory'] = 'Каталог не найден!';
$_['error_not_found'] = 'Ошибка: файл %s не найден!';
$_['error_headers_sent'] = 'Ошибка: заголовки уже отправлены!';
$_['error_upload_size'] = 'Размер загружаемого файла не должен превышать %s!';
$_['error_file_type'] = 'Неправильный тип файла!';

if (defined('VERSION') && version_compare(VERSION, '4.1.0.0', '<')) {
    $_['text_progress'] = 'Процесс';
}
