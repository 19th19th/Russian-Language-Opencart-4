<?php
// LiveOpencart Russian language.
$_['heading_title'] = 'Почта';
$_['text_mail'] = 'Отправлять письма покупателям';
$_['text_success'] = 'Ваше сообщение отправлено!';
$_['text_sent'] = 'Ваше сообщение отправлено получателям с %s по %s из %s!';
$_['text_default'] = 'По умолчанию';
$_['text_newsletter'] = 'Подписчики на новости';
$_['text_customer_all'] = 'Все покупатели';
$_['text_customer_group'] = 'Группа покупателей';
$_['text_customer'] = 'Покупатели';
$_['text_affiliate_all'] = 'Все партнёры';
$_['text_affiliate'] = 'Партнёры';
$_['text_product'] = 'Товары';
$_['entry_store'] = 'От';
$_['entry_to'] = 'Кому';
$_['entry_customer_group'] = 'Группа покупателей';
$_['entry_customer'] = 'Покупатель';
$_['entry_affiliate'] = 'Партнёр';
$_['entry_product'] = 'Товары';
$_['entry_subject'] = 'Тема';
$_['entry_message'] = 'Сообщение';
$_['help_customer'] = '(Автозаполнение)';
$_['help_affiliate'] = '(Автозаполнение)';
$_['help_product'] = 'Отправить покупателям, которые уже заказали товары из списка. (Автодополнение)';
$_['error_permission'] = 'У Вас нет прав для отправки сообщений!';
$_['error_subject'] = 'Необходимо указать тему письма!';
$_['error_message'] = 'Необходим текст сообщения!';
$_['error_email'] = 'Не указаны получатели писем!';

if (defined('VERSION') && version_compare(VERSION, '4.1.0.0', '<')) {
    $_['text_sent'] = 'Ваше сообщение было успешно отправлено %s из %s получателям!';
}
