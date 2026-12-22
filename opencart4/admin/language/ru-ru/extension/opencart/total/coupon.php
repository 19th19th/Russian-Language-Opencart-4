<?php
// LiveOpencart Russian language.
$_['heading_title'] = 'Купоны';
$_['text_extension'] = 'Учитывать в заказе';
$_['text_success'] = 'Настройки успешно изменены!';
$_['text_edit'] = 'Редактирование учёта купонов';
$_['entry_status'] = 'Статус';
$_['entry_sort_order'] = 'Порядок сортировки';
$_['error_permission'] = 'У вас недостаточно прав для внесения изменений!';
$_['entry_coupon'] = 'Купоны';

if (defined('VERSION') && version_compare(VERSION, '4.1.0.0', '<')) {
    $_['text_edit'] = 'Редактирование';
}
