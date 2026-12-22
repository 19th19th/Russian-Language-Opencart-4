<?php
// LiveOpencart Russian language.
$_['heading_title'] = 'Ваша учетная запись';
$_['text_login'] = 'Если у вас уже есть учётная запись, <a href="%s"><strong>войдите в неё</strong></a>.';
$_['text_register'] = 'Регистрация';
$_['text_guest'] = 'Оформить заказ без регистрации';
$_['text_payment_address'] = 'Платёжный адрес';
$_['text_shipping_address'] = 'Адрес доставки';
$_['text_your_password'] = 'Ваш пароль';
$_['text_agree'] = 'Я прочитал и согласен с <a href="%s" class="modal-link"><b>%s</b></a>';
$_['text_success_add'] = 'Ваша учётная запись создана!';
$_['text_success_guest'] = 'Данные гостевого покупателя сохранены!';
$_['text_success_edit'] = 'Ваша учетная запись была успешно обновлена.';
$_['entry_customer_group'] = 'Тип покупателя';
$_['entry_firstname'] = 'Имя';
$_['entry_lastname'] = 'Фамилия';
$_['entry_email'] = 'Электронная почта';
$_['entry_telephone'] = 'Телефон';
$_['entry_password'] = 'Пароль';
$_['entry_confirm'] = 'Подтвердите пароль';
$_['entry_company'] = 'Компания';
$_['entry_address_1'] = 'Адрес 1';
$_['entry_address_2'] = 'Адрес 2';
$_['entry_postcode'] = 'Почтовый индекс';
$_['entry_city'] = 'Город';
$_['entry_country'] = 'Страна';
$_['entry_zone'] = 'Регион / Область';
$_['entry_match'] = 'Мой адрес доставки совпадает с платёжным.';
$_['entry_newsletter'] = 'Я хочу подписаться на рассылку новостей %s.';
$_['error_guest'] = 'Внимание: для покупки товаров в корзине необходимо зарегистрироваться!';
$_['error_firstname'] = 'Имя должно содержать от 1 до 32 символов!';
$_['error_lastname'] = 'Фамилия должна содержать от 1 до 32 символов!';
$_['error_customer_group'] = 'Указана некорректная группа покупателей!';
$_['error_customer_approval'] = 'Внимание: эта группа покупателей требует одобрения и недоступна для гостевого оформления заказа.';
$_['error_email'] = 'E-Mail адрес введен неверно!';
$_['error_exists'] = 'Такой E-Mail уже зарегистрирован!';
$_['error_telephone'] = 'Номер телефона должен содержать от 3 до 32 символов!';
$_['error_password'] = 'Пароль должен содержать %s, а его длина должна составлять от %d до 40 символов!';
$_['error_confirm'] = 'Пароли не совпадают!';
$_['error_address_1'] = 'Адрес должен содержать от 3 до 128 символов!';
$_['error_city'] = 'Название города должно содержать от 2 до 128 символов!';
$_['error_postcode'] = 'Индекс должен содержать от 2 до 10 символов!';
$_['error_country'] = 'Пожалуйста, укажите страну!';
$_['error_zone'] = 'Пожалуйста, укажите регион / область!';
$_['error_agree'] = 'Вы должны прочитать и согласится с %s!';
$_['error_custom_field'] = '%s необходим!';
$_['error_regex'] = 'Некорректное значение поля «%s»!';
$_['error_password_uppercase'] = 'прописную букву';
$_['error_password_lowercase'] = 'строчную букву';
$_['error_password_number'] = 'цифру';
$_['error_password_symbol'] = 'специальный символ';
$_['error_password_length'] = 'Пароль должен содержать от %d до 40 символов!';

if (defined('VERSION') && version_compare(VERSION, '4.1.0.0', '<')) {
    $_['error_password'] = 'Пароль должен содержать от 4 до 20 символов!';
}
