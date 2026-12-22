<?php
// LiveOpencart Russian language.
$_['heading_title'] = 'Заказы';
$_['text_account'] = 'Личный кабинет';
$_['text_order'] = 'Заказ № %s';
$_['text_invoice_no'] = '№ Счета:';
$_['text_order_id'] = '№ Заказа';
$_['text_order_status'] = 'Статус заказа после оплаты';
$_['text_shipping_method'] = 'Способ доставки';
$_['text_payment_method'] = 'Способ оплаты';
$_['text_date_added'] = 'Дата добавления';
$_['text_shipping_address'] = 'Адрес доставки';
$_['text_payment_address'] = 'Платёжный адрес';
$_['text_subscription'] = 'Подписка';
$_['text_subscription_trial'] = 'Стоимость: %s; Периодичность: %d %s; Кол-во платежей: %d;  Далее,  ';
$_['text_subscription_duration'] = 'Стоимость: %s; Периодичность: %d %s; Кол-во платежей: %d';
$_['text_subscription_cancel'] = '%s каждые %d %s до отмены';
$_['text_day'] = 'День';
$_['text_week'] = 'Неделя';
$_['text_semi_month'] = 'Полмесяца';
$_['text_month'] = 'Месяц';
$_['text_year'] = 'Год';
$_['text_comment'] = 'Примечание';
$_['text_history'] = 'История заказа';
$_['text_success'] = 'Товары из заказа <a href="%s">%s</a> успешно добавлены <a href="%s">в вашу корзину</a>!';
$_['text_no_results'] = 'Вы еще не совершали покупок!';
$_['text_error'] = 'Запрошенный заказ не найден!';
$_['column_order_id'] = '№ Заказа';
$_['column_customer'] = 'Покупатель';
$_['column_product'] = 'Товар';
$_['column_name'] = 'Название товара';
$_['column_model'] = 'Код товара';
$_['column_quantity'] = 'Количество';
$_['column_price'] = 'Цена';
$_['column_total'] = 'Всего';
$_['column_action'] = 'Действие';
$_['column_status'] = 'Статус';
$_['column_comment'] = 'Комментарий';
$_['column_date_added'] = 'Дата добавления';
$_['error_reorder'] = 'Невозможно повторить покупку некоторых товаров. Проверьте сообщения об ошибках ниже.';
$_['text_tbc'] = 'Уточняется';
$_['text_model'] = 'Код товара';
$_['text_points'] = 'Бонусные баллы';
$_['text_date_next'] = 'Следующая дата';
$_['text_remaining'] = 'Осталось';
$_['column_product_total'] = 'Количество Товаров';

if (defined('VERSION') && version_compare(VERSION, '4.1.0.0', '<')) {
    $_['text_comment'] = 'Комментарий к заказу';
    $_['column_product'] = 'Количество Товаров';
    $_['error_reorder'] = '%s в настоящее время не доступны для заказана.';
}
