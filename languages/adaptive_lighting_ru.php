<?php
$dictionary=array(
'ADAPTIVE_LIGHTING_ENDPOINT'=>'Адрес API',
'ADAPTIVE_LIGHTING_METHOD'=>'HTTP-метод',
'ADAPTIVE_LIGHTING_TOKEN'=>'Токен доступа',
'ADAPTIVE_LIGHTING_REGION'=>'Регион / маршрут',
'ADAPTIVE_LIGHTING_TRACKING'=>'Номер отправления',
'ADAPTIVE_LIGHTING_PAYLOAD'=>'Шаблон POST-запроса',
'ADAPTIVE_LIGHTING_HINT'=>'Локальный модуль. Данные не отправляются, пока сценарий не вызовет api().',
'ADAPTIVE_LIGHTING_LAST'=>'Последний результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}