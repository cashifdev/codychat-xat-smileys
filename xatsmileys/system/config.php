<?php
$load_addons = 'xatsmileys';
require(__DIR__ . '/../../../system/config_addons.php');
if(!canManageAddons()){ die(); }
$c = xsmCfg($addons);
function xsmaSel($k, $v, $opts){
	$h = '<select id="xsma_' . $k . '" data-k="' . $k . '" class="full_input xsma_f">';
	foreach($opts as $o => $label){ $h .= '<option value="' . xsmTxt($o) . '"' . ((string)$v === (string)$o ? ' selected' : '') . '>' . xsmTxt($label) . '</option>'; }
	return $h . '</select>';
}
function xsmaIn($k, $v, $ph = ''){ return '<input id="xsma_' . $k . '" data-k="' . $k . '" class="full_input xsma_f" value="' . xsmTxt($v) . '" placeholder="' . xsmTxt($ph) . '"/>'; }
function xsmaRow($label, $help, $field){ return '<div class="setting_element"><p class="label">' . $label . '</p>' . ($help ? '<p class="sub_text text_xsmall">' . $help . '</p>' : '') . $field . '</div>'; }
$onoff = array(1 => 'On', 0 => 'Off');
$sizes = array(); foreach(array(16, 18, 20, 22, 24, 26, 28, 32, 36, 40, 48) as $s){ $sizes[$s] = $s . ' px'; }
$v = @filemtime(BOOM_PATH . '/addons/xatsmileys/files/xatsmileys.css');
echo elementTitle('Xat Smileys', "loadLob('admin/setting_addons.php');");
?>
<link rel="stylesheet" href="addons/xatsmileys/files/xatsmileys.css?v=<?php echo $v; ?>">
<style>
.xsma_prev{display:flex;flex-wrap:wrap;gap:14px;align-items:center;padding:12px;border:1px solid rgba(128,128,128,.25);border-radius:14px;margin:8px 0}
.xsma_prev div{display:flex;flex-direction:column;align-items:center;gap:4px;font-size:11px;opacity:.9}
.xsma_try{display:flex;gap:8px;align-items:center}
.xsma_out{min-height:34px;padding:8px 0;font-size:15px}
.xsma_h{margin-top:22px}
</style>
<div class="page_full"><div class="page_element"><div class="tpad15">
	<p class="sub_text">Members type a xat smiley name in brackets, like <b>(hehe)</b>, and it shows as the animated xat smiley. Mixes work too: <b>(hehe#xd)</b>. Pictures load straight from xat in each member's browser, so your server never contacts xat. Names xat doesn't know stay as plain text.</p>
	<div class="xsma_prev" id="xsma_prev"></div>

	<p class="label xsma_h"><b>Settings</b></p>
	<?php
	echo xsmaRow('Xat Smileys', '', xsmaSel('on', $c['on'], $onoff));
	echo xsmaRow('In room messages', '', xsmaSel('room', $c['room'], $onoff));
	echo xsmaRow('In private chat', '', xsmaSel('priv', $c['priv'], $onoff));
	echo xsmaRow('Mixes', 'Two or more smileys in one, like (hehe#xd), with colours too. Up to 16 parts.', xsmaSel('mix', $c['mix'], $onoff));
	echo xsmaRow('Size', '', xsmaSel('size', $c['size'], $sizes));
	echo xsmaRow('Most smileys in one message', 'The rest stay as text. 1 to 50.', xsmaIn('max', $c['max'], '10'));
	echo xsmaRow('Never turn these into pictures', 'Names, comma separated. Example: hi,ok', xsmaIn('block', $c['block'], ''));
	?>
	<button class="reg_button theme_btn tmargin10" onclick="xsmaSave()">Save</button>

	<p class="label xsma_h"><b>Try it</b></p>
	<div class="xsma_try"><input id="xsma_text" class="full_input" value="hello (hehe) and (hehe#xd)"/></div>
	<div class="xsma_out" id="xsma_out"></div>
	<p class="sub_text text_xsmall tmargin15">Xat Smileys add-on by <a href="https://github.com/cashifdev" target="_blank">M Kashif</a> · see it live at <a href="https://chatnoregister.com" target="_blank">chatnoregister.com</a> · smiley pictures © xat.com</p>
</div></div></div>
<script>
function xsmaUrl(c){ return 'https://gs.xat.com/a_(' + c.toLowerCase().replace(/#/g, '*') + ')_40'; }
function xsmaImg(c){ return '<img class="xsm" referrerpolicy="no-referrer" style="width:' + $('#xsma_size').val() + 'px;height:' + $('#xsma_size').val() + 'px" onload="var k=this.naturalHeight/48;this.style.width=\'auto\';if(k>1.05){this.style.height=Math.round($(\'#xsma_size\').val()*Math.min(k,3))+\'px\'}" src="' + xsmaUrl(c) + '" alt="(' + c + ')" title="(' + c + ')" onerror="this.outerHTML=this.alt">'; }
function xsmaPreview(){
	var h = '';
	['hehe', 'smile', 'biggrin', 'wink', 'cry', 'mad', 'hehe#xd'].forEach(function(c){ h += '<div>' + xsmaImg(c) + '(' + c + ')</div>'; });
	$('#xsma_prev').html(h);
	var t = $('<div>').text($('#xsma_text').val()).html();
	$('#xsma_out').html(t.replace(/\(([a-z0-9]{1,24}(?:[#*][a-z0-9]{1,24}){0,15})\)/gi, function(a, c){ return xsmaImg(c); }));
}
function xsmaSave(){
	var d = { act: 'admin_save', token: typeof utk !== 'undefined' ? utk : '' };
	$('select.xsma_f, input.xsma_f').each(function(){ d[$(this).attr('data-k')] = $(this).val(); });
	$.post('addons/xatsmileys/system/action.php', d, function(r){ callSaved(r && r.ok ? 'Saved. Members see it after a page refresh.' : ((r && r.msg) || 'Not saved'), r && r.ok ? 1 : 3); if(r && r.ok){ $('#xsma_max').val(r.cfg.max); $('#xsma_block').val(r.cfg.block); } }, 'json');
}
$(document).on('input change', '#xsma_text, #xsma_size', xsmaPreview);
xsmaPreview();
</script>
