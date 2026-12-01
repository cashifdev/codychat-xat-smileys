<?php if(boomAllow($addons['addons_access'])){
	require_once(BOOM_PATH . '/addons/xatsmileys/system/addons_function.php');
	$xsm_c = xsmCfg($addons);
	if($xsm_c['on']){
		$xsm_js = array('room' => $xsm_c['room'], 'priv' => $xsm_c['priv'], 'mix' => $xsm_c['mix'], 'size' => $xsm_c['size'], 'max' => $xsm_c['max'], 'block' => $xsm_c['blockList']);
		$xsm_v = @filemtime(__DIR__ . '/xatsmileys.js') . '-' . @filemtime(__DIR__ . '/xatsmileys.css');
?>
<script data-cfasync="false">
window.XATSMILEYS_CFG = <?php echo json_encode($xsm_js); ?>;
boomAddCss('addons/xatsmileys/files/xatsmileys.css?v=<?php echo $xsm_v; ?>');
</script>
<script data-cfasync="false" src="addons/xatsmileys/files/xatsmileys.js?v=<?php echo $xsm_v; ?>"></script>
<?php } } ?>
