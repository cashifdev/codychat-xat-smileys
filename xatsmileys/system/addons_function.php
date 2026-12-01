<?php
if(!defined('BOOM')){ die(); }
/* Xat Smileys for Codychat, by M Kashif (github.com/cashifdev) · chatnoregister.com */

function xsmDefaults(){
	return array(
		'on' => 1,      /* add-on on or off */
		'room' => 1,    /* smileys in room messages */
		'priv' => 1,    /* smileys in private chat */
		'mix' => 1,     /* allow mixes like (hehe#xd) */
		'size' => 22,   /* picture size in px, 16 to 48 */
		'max' => 10,    /* most smileys turned into pictures in one message */
		'block' => '',  /* names never turned into pictures, comma separated */
	);
}
function xsmCfg($a){
	$d = xsmDefaults();
	$j = json_decode(isset($a['custom10']) ? (string)$a['custom10'] : '', true);
	if(!is_array($j)){ $j = array(); }
	$c = array();
	foreach($d as $k => $v){ $c[$k] = array_key_exists($k, $j) ? (is_int($v) ? (int)$j[$k] : (string)$j[$k]) : $v; }
	foreach(array('on', 'room', 'priv', 'mix') as $k){ $c[$k] = $c[$k] ? 1 : 0; }
	$c['size'] = min(48, max(16, $c['size']));
	$c['max'] = min(50, max(1, $c['max']));
	$b = array();
	foreach(preg_split('/[^a-z0-9]+/', strtolower($c['block'])) as $w){ if($w !== '' && count($b) < 200){ $b[] = $w; } }
	$c['blockList'] = array_values(array_unique($b));
	$c['block'] = implode(',', $c['blockList']);
	return $c;
}
function xsmTxt($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function xsmDb($s){ global $mysqli; return $mysqli->real_escape_string((string)$s); }
?>
