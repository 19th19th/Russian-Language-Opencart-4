<?php
// LiveOpencart Russian language.
$_['heading_title'] = 'Редактор шаблонов';
$_['text_success'] = 'Настройки успешно изменены!';
$_['text_edit'] = 'Редактирование';
$_['text_store'] = 'Магазин';
$_['text_template'] = 'Шаблон';
$_['text_default'] = 'По умолчанию';
$_['text_extension'] = 'Модули';
$_['text_history'] = 'История Шаблона';
$_['text_twig'] = 'Редактор темы использует язык шаблонов Twig. <a href="https://twig.symfony.com/doc/" target="_blank" class="alert-link">Документация по синтаксису Twig</a>.';
$_['column_store'] = 'Магазин';
$_['column_route'] = 'Путь';
$_['column_date_added'] = 'Дата добавления';
$_['column_action'] = 'Действие';
$_['error_permission'] = 'У вас недостаточно прав для внесения изменений!';
$_['error_twig'] = 'Вы можете сохранять только файлы .twig!';
$_['text_add'] = 'Добавление темы';
$_['text_code'] = 'Редактор кода шаблона';
$_['column_status'] = 'Статус';
$_['entry_store'] = 'Магазин';
$_['entry_route'] = 'Выберите шаблон';
$_['entry_code'] = 'Код';
$_['entry_status'] = 'Статус';
$_['error_file'] = 'Внимание: файл шаблона не существует!';

if (defined('VERSION') && version_compare(VERSION, '4.1.0.0', '<')) {
    $_['text_extension'] = 'Расширение';
}
