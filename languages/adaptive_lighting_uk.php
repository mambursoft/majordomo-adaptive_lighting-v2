<?php
$dictionary=array(
'ADAPTIVE_LIGHTING_ENDPOINT'=>'Адреса API',
'ADAPTIVE_LIGHTING_METHOD'=>'HTTP-метод',
'ADAPTIVE_LIGHTING_TOKEN'=>'Токен доступу',
'ADAPTIVE_LIGHTING_REGION'=>'Регіон / маршрут',
'ADAPTIVE_LIGHTING_TRACKING'=>'Номер відправлення',
'ADAPTIVE_LIGHTING_PAYLOAD'=>'Шаблон POST-запиту',
'ADAPTIVE_LIGHTING_HINT'=>'Локальний модуль. Дані не надсилаються, доки сценарій не викличе api().',
'ADAPTIVE_LIGHTING_LAST'=>'Останній результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}