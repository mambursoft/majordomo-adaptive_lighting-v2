<?php
$dictionary=array(
'ADAPTIVE_LIGHTING_ENDPOINT'=>'API endpoint',
'ADAPTIVE_LIGHTING_METHOD'=>'HTTP method',
'ADAPTIVE_LIGHTING_TOKEN'=>'Access token',
'ADAPTIVE_LIGHTING_REGION'=>'Region / route',
'ADAPTIVE_LIGHTING_TRACKING'=>'Tracking number',
'ADAPTIVE_LIGHTING_PAYLOAD'=>'POST payload template',
'ADAPTIVE_LIGHTING_HINT'=>'Local-first module. No data leaves the system until api() is called.',
'ADAPTIVE_LIGHTING_LAST'=>'Last result'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}