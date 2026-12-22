<?php
// LiveOpencart Russian language.
$_['heading_title'] = 'Настройки разработчика';
$_['text_success'] = 'Настройки успешно изменены!';
$_['text_theme'] = 'Шаблон';
$_['text_sass'] = 'SASS';
$_['text_cache'] = 'Кэш';
$_['column_component'] = 'Компонент';
$_['column_action'] = 'Действие';
$_['entry_theme'] = 'Шаблон';
$_['entry_sass'] = 'SASS';
$_['entry_cache'] = 'Кэш';
$_['button_on'] = 'Вкл';
$_['button_off'] = 'Выкл';
$_['error_permission'] = 'У вас недостаточно прав для внесения изменений!';
$_['text_developer_success'] = 'Настройки успешно изменены!';
$_['text_cache_success'] = 'Кеш очищен!';
$_['text_theme_success'] = 'Кеш шаблона очищен!';
$_['text_sass_success'] = 'Кеш SASS очищен!';

if (defined('VERSION') && version_compare(VERSION, '4.1.0.0', '<')) {
    $_['text_cache'] = 'Вы очистили %s кэш!';
}
