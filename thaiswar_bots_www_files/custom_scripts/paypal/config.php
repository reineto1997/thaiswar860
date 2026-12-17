<?php
$paypal_report_url = 'http://warots.net/paypal_report.php';
$paypal_return_url = 'http://warots.net/?subtopic=shopsystem';
$paypal_image = 'https://www.paypal.com/en_US/i/btn/btn_donate_LG.gif';
$paypal_payment_type = '_xclick'; // '_xclick' (Buy Now) or '_donations'

$paypals[0]['mail'] = 'jerzy@skalski.at'; // your paypal login
$paypals[0]['name'] = '1500 premium points on server WarOTS.net for 3 EURO';
$paypals[0]['money_amount'] = '3.00';
$paypals[0]['money_currency'] = 'EUR'; // USD, EUR, more codes: https://cms.paypal.com/us/cgi-bin/?cmd=_render-content&content_ID=developer/e_howto_api_nvp_currency_codes
$paypals[0]['premium_points'] = 1500;

$paypals[1]['mail'] = 'jerzy@skalski.at'; // your paypal login
$paypals[1]['name'] = 'GUILD PACK! 6000 premium points on server WarOTS.net for 10 EURO';
$paypals[1]['money_amount'] = '10.00';
$paypals[1]['money_currency'] = 'EUR'; // USD, EUR, more codes: https://cms.paypal.com/us/cgi-bin/?cmd=_render-content&content_ID=developer/e_howto_api_nvp_currency_codes
$paypals[1]['premium_points'] = 6000;