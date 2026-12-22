<?php
// LiveOpencart Russian language.
$_['heading_title'] = 'Доставка в зависимости от веса';
$_['text_extension'] = 'Доставка';
$_['text_success'] = 'Настройки успешно изменены!';
$_['text_edit'] = 'Редактирование';
$_['entry_rate'] = 'Тарифы доставки';
$_['entry_tax_class'] = 'Класс налога';
$_['entry_geo_zone'] = 'Географическая зона';
$_['entry_status'] = 'Статус';
$_['entry_sort_order'] = 'Порядок сортировки';
$_['help_rate'] = 'Пример: 5:10.00,7:12.00 — вес:стоимость,вес:стоимость и т. д.';
$_['error_permission'] = 'У вас недостаточно прав для внесения изменений!';

if (defined('VERSION') && version_compare(VERSION, '4.1.0.0', '<')) {
    $_['help_rate'] = 'Например: 5:10.00,7:12.00 Вес:Цена,Вес:Цена, и т.д.';
}
