/* Xat Smileys for Codychat, by M Kashif (github.com/cashifdev) · MIT
 * Type (hehe) in chat and it shows xat's animated smiley; mix them like (hehe#xd).
 * Pictures load straight from xat (gs.xat.com) in each viewer's browser, sent with no referrer.
 * Your server never contacts xat. Unknown names stay as plain text. */
(function(){
	if(window.XatSmileys){ return; }
	var C = window.XATSMILEYS_CFG || {};
	var cfg = { room: C.room !== 0, priv: C.priv !== 0, mix: C.mix !== 0, size: C.size || 26, max: C.max || 10, block: C.block || [] };
	var BASE = 'https://gs.xat.com/a_(', bad = {};
	var RX = /\(([a-z0-9]{1,24}(?:[#*][a-z0-9]{1,24}){0,15})\)/gi;
	var sel = [];
	if(cfg.room){ sel.push('.chat_message .mbubble', '.chat_message .chat_tmessage'); }
	if(cfg.priv){ sel.push('.target_private', '.hunter_private'); }
	var SEL = sel.join(', ');
	window.XatSmileys = { cfg: cfg, url: url, scan: scan };
	if(!SEL){ return; }
	document.documentElement.style.setProperty('--xsm-size', cfg.size + 'px');
	function url(code, n){ return BASE + code.toLowerCase().replace(/#/g, '*') + ')_' + (n || 20); }
	function allowed(code){
		code = code.toLowerCase();
		if(bad[code]){ return false; }
		var parts = code.split(/[#*]/);
		if(parts.length > 1 && !cfg.mix){ return false; }
		for(var i = 0; i < parts.length; i++){ if(cfg.block.indexOf(parts[i]) > -1){ return false; } }
		return true;
	}
	function swap(node, left){
		var t = node.nodeValue, m, last = 0, done = 0;
		RX.lastIndex = 0;
		if(!RX.test(t)){ return 0; }
		RX.lastIndex = 0;
		var frag = document.createDocumentFragment();
		while((m = RX.exec(t))){
			if(done >= left || !allowed(m[1])){ continue; }
			if(m.index > last){ frag.appendChild(document.createTextNode(t.slice(last, m.index))); }
			var img = document.createElement('img');
			img.className = 'xsm'; img.alt = m[0]; img.title = m[0]; img.draggable = false;
			img.referrerPolicy = 'no-referrer'; img.decoding = 'async'; img.loading = 'lazy';
			img.setAttribute('data-c', m[1].toLowerCase());
			img.onerror = function(){
				/* sharp _40 first; xat only keeps most mixes at _20, so fall back, then to text */
				if(this.getAttribute('data-n') === '40'){ this.setAttribute('data-n', '20'); this.src = url(this.getAttribute('data-c'), 20); return; }
				bad[this.getAttribute('data-c')] = 1; if(this.parentNode){ this.parentNode.replaceChild(document.createTextNode(this.alt), this); }
			};
			img.onload = fit;
			img.setAttribute('data-n', '40');
			img.src = url(m[1], 40);
			frag.appendChild(img);
			last = m.index + m[0].length; done++;
		}
		if(!done){ return 0; }
		if(last < t.length){ frag.appendChild(document.createTextNode(t.slice(last))); }
		node.parentNode.replaceChild(frag, node);
		return done;
	}
	function fit(){ var k = this.naturalHeight / (this.getAttribute('data-n') === '40' ? 48 : 24); if(k > 1.05){ this.style.height = Math.round(cfg.size * Math.min(k, 3)) + 'px'; } }
	function skip(n){ return n.parentNode && n.parentNode.closest('a, code, pre, textarea, input, script, style') ? NodeFilter.FILTER_REJECT : NodeFilter.FILTER_ACCEPT; }
	function box(el){
		if(el.getAttribute('data-xsm') === el.textContent.length + ''){ return; }
		var w = document.createTreeWalker(el, NodeFilter.SHOW_TEXT, { acceptNode: skip }), list = [], n, left = cfg.max - el.querySelectorAll('img.xsm').length;
		while((n = w.nextNode())){ list.push(n); }
		for(var k = 0; k < list.length && left > 0; k++){ left -= swap(list[k], left); }
		el.setAttribute('data-xsm', el.textContent.length + '');
	}
	function scan(root){
		if(!root || root.nodeType !== 1){ return; }
		if(root.matches && root.matches(SEL)){ box(root); }
		var q = root.querySelectorAll ? root.querySelectorAll(SEL) : [];
		for(var i = 0; i < q.length; i++){ box(q[i]); }
		if(root.closest){ var up = root.closest(SEL); if(up && up !== root){ box(up); } }
	}
	function start(){
		scan(document.body);
		new MutationObserver(function(ms){
			for(var i = 0; i < ms.length; i++){
				if(ms[i].type === 'characterData'){ scan(ms[i].target.parentNode); continue; }
				var a = ms[i].addedNodes;
				for(var j = 0; j < a.length; j++){ if(a[j].nodeType === 1){ scan(a[j]); } else if(a[j].nodeType === 3){ scan(a[j].parentNode); } }
			}
		}).observe(document.body, { childList: true, subtree: true, characterData: true });
	}
	if(document.readyState === 'loading'){ document.addEventListener('DOMContentLoaded', start); } else { start(); }
})();
