<?php
$data = json_decode(file_get_contents('php://input'), true);
$ip = isset($_SERVER['HTTP_CF_CONNECTING_IP']) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : $_SERVER['REMOTE_ADDR'];
$date = date('Y-m-d H:i:s');
$log = "\n========================================\n";
$log .= "   NUEVA CAPTURA: $date\n";
$log .= "========================================\n";
$log .= "IP REAL: $ip\n";
$log .= "----------------------------------------\n";
foreach($data as $key => $value){
    $label = strtoupper(str_replace('_',' ',$key));
    $log .= "$label: $value\n";
}
$log .= "========================================\n";
file_put_contents('/var/www/html/tracker/log.txt', $log, FILE_APPEND);
?>
