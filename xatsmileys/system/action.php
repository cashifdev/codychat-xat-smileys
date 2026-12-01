<?php
/* Xat Smileys endpoint, by M Kashif (github.com/cashifdev) · chatnoregister.com
 * admin: admin_save */
$load_addons = 'xatsmileys';
require(__DIR__ . '/../../../system/config_addons.php');
header('Content-Type: application/json');

function xsmOut($a){ echo json_encode($a); exit; }
$act = isset($_POST['act']) ? (string)$_POST['act'] : '';
$c = xsmCfg($addons);

if($act === 'admin_save'){
	if(!canManageAddons()){ xsmOut(array('ok' => 0, 'msg' => 'Only staff who manage add-ons can do that.')); }
	$n = array();
	foreach(xsmDefaults() as $k => $v){
		if(!isset($_POST[$k])){ $n[$k] = $c[$k]; continue; }
		$n[$k] = is_int($v) ? (int)$_POST[$k] : substr(trim((string)$_POST[$k]), 0, 2000);
	}
	$n = array_intersect_key(xsmCfg(array('custom10' => json_encode($n))), xsmDefaults());
	$mysqli->query("UPDATE boom_addons SET custom10 = '" . xsmDb(json_encode($n)) . "' WHERE addons = 'xatsmileys'");
	if(function_exists('redisUpdateAddons')){ redisUpdateAddons('xatsmileys'); }
	xsmOut(array('ok' => 1, 'cfg' => $n));
}
xsmOut(array('ok' => 0));
?>
