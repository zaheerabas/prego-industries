/* Prego Industries theme — main.js (no dependencies) */
(function () {
	'use strict';
	var d = document, cfg = window.PREGO || {};

	/* Sticky header shadow */
	var header = d.querySelector('[data-pg-header]');
	if (header) {
		var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
		window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
	}

	/* Mobile nav */
	var nav = d.querySelector('[data-pg-nav]'), navBtn = d.querySelector('[data-pg-nav-toggle]'), backdrop = null;
	function setNav(open) {
		if (!nav || !navBtn) return;
		nav.classList.toggle('is-open', open);
		navBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		d.body.classList.toggle('pg-lock', open);
		if (open) {
			backdrop = d.createElement('div'); backdrop.className = 'pg-nav-backdrop';
			backdrop.addEventListener('click', function () { setNav(false); });
			d.body.appendChild(backdrop);
			var f = nav.querySelector('a,button'); if (f) f.focus();
		} else if (backdrop) { backdrop.remove(); backdrop = null; }
	}
	if (navBtn) navBtn.addEventListener('click', function () { setNav(!nav.classList.contains('is-open')); });
	if (nav) {
		nav.querySelectorAll('.menu-item-has-children > a').forEach(function (a) {
			a.addEventListener('click', function (e) {
				if (window.matchMedia('(max-width:1024px)').matches) {
					var li = a.parentElement;
					if (!li.classList.contains('is-open')) { e.preventDefault(); li.classList.add('is-open'); a.setAttribute('aria-expanded', 'true'); }
				}
			});
		});
	}

	/* Search toggle */
	var sBtn = d.querySelector('[data-pg-search-toggle]'), sBox = d.getElementById('pg-search');
	if (sBtn && sBox) sBtn.addEventListener('click', function () {
		var open = sBox.hasAttribute('hidden');
		if (open) { sBox.removeAttribute('hidden'); var i = sBox.querySelector('input[type=search]'); if (i) i.focus(); } else { sBox.setAttribute('hidden', ''); }
		sBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
	});

	/* Quote modal */
	var modal = d.getElementById('pg-quote-modal'), lastFocus = null;
	function openModal(product) {
		if (!modal) return;
		lastFocus = d.activeElement;
		var p = modal.querySelector('[data-pg-product]');
		if (p) p.value = product || '';
		modal.removeAttribute('hidden'); d.body.classList.add('pg-lock');
		var first = modal.querySelector('input:not([type=hidden]):not([tabindex="-1"])'); if (first) first.focus();
	}
	function closeModal() {
		if (!modal || modal.hasAttribute('hidden')) return;
		modal.setAttribute('hidden', ''); d.body.classList.remove('pg-lock');
		if (lastFocus && lastFocus.focus) lastFocus.focus();
	}
	d.addEventListener('click', function (e) {
		var t = e.target.closest('[data-pg-quote-open]');
		if (t) { e.preventDefault(); setNav(false); openModal(t.getAttribute('data-product') || ''); return; }
		if (e.target.closest('[data-pg-close]')) closeModal();
	});
	d.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') { closeModal(); if (nav && nav.classList.contains('is-open')) setNav(false); }
		if (e.key === 'Tab' && modal && !modal.hasAttribute('hidden')) {
			var f = modal.querySelectorAll('a[href],button,input:not([tabindex="-1"]),textarea,select');
			if (!f.length) return;
			var first = f[0], last = f[f.length - 1];
			if (e.shiftKey && d.activeElement === first) { e.preventDefault(); last.focus(); }
			else if (!e.shiftKey && d.activeElement === last) { e.preventDefault(); first.focus(); }
		}
	});

	/* Quote forms (multi-instance) */
	function fieldError(input, msg) {
		var wrap = input.closest('.pg-field'); if (!wrap) return;
		var err = wrap.querySelector('.pg-field__err');
		wrap.classList.toggle('is-invalid', !!msg);
		input.setAttribute('aria-invalid', msg ? 'true' : 'false');
		if (msg) {
			if (!err) { err = d.createElement('p'); err.className = 'pg-field__err'; err.id = input.id + '-err'; wrap.appendChild(err); input.setAttribute('aria-describedby', err.id); }
			err.textContent = msg;
		} else if (err) { err.remove(); input.removeAttribute('aria-describedby'); }
	}
	function validate(input) {
		var v = input.value.trim();
		if (input.required && !v) { fieldError(input, 'Please fill in this field.'); return false; }
		if (input.type === 'email' && v && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { fieldError(input, 'Enter an email like name@company.com.'); return false; }
		fieldError(input, ''); return true;
	}
	d.querySelectorAll('[data-pg-quote]').forEach(function (form) {
		form.querySelectorAll('input[required],textarea[required],input[type=email]').forEach(function (i) {
			i.addEventListener('blur', function () { validate(i); });
		});
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			var ok = true, firstBad = null;
			form.querySelectorAll('input[required],textarea[required],input[type=email]').forEach(function (i) { if (!validate(i)) { ok = false; firstBad = firstBad || i; } });
			if (!ok) { firstBad.focus(); return; }
			var btn = form.querySelector('button[type=submit]'), status = form.querySelector('.pg-form__status');
			var label = btn.textContent;
			btn.disabled = true; btn.textContent = (cfg.i18n && cfg.i18n.sending) || 'Sending…';
			status.className = 'pg-form__status'; status.textContent = '';
			var fd = new FormData(form);
			fd.append('action', 'prego_quote'); fd.append('nonce', cfg.nonce || ''); fd.append('page', location.href);
			fetch(cfg.ajax, { method: 'POST', body: fd, credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (res) {
					var msg = res && res.data && res.data.message;
					status.classList.add(res && res.success ? 'is-ok' : 'is-err');
					status.textContent = msg || (cfg.i18n && cfg.i18n.error);
					if (res && res.success) form.reset();
				})
				.catch(function () { status.classList.add('is-err'); status.textContent = cfg.i18n && cfg.i18n.error; })
				.then(function () { btn.disabled = false; btn.textContent = label; });
		});
	});

	/* Reveal on scroll */
	if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		var els = d.querySelectorAll('.pg-cat, .pg-method, .pg-steps li, .pg-markets li');
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
		}, { rootMargin: '0px 0px -40px 0px' });
		els.forEach(function (el, i) { el.classList.add('pg-reveal'); el.style.transitionDelay = (i % 4) * 60 + 'ms'; io.observe(el); });
	}
})();

/* Header v3: drawer, accordion, all-categories panel, live search */
(function () {
	'use strict';
	var d = document, cfg = window.PREGO || {};

	/* Off-canvas drawer */
	var drawer = d.getElementById('pg-drawer'), opener = d.querySelector('[data-pg-drawer-open]'), lastFocus = null;
	function setDrawer(open) {
		if (!drawer) return;
		if (open) { lastFocus = d.activeElement; drawer.hidden = false; requestAnimationFrame(function () { drawer.classList.add('is-open'); }); d.body.classList.add('pg-lock'); var f = drawer.querySelector('input,button,a'); if (f) f.focus(); }
		else { drawer.classList.remove('is-open'); d.body.classList.remove('pg-lock'); setTimeout(function () { drawer.hidden = true; }, 260); if (lastFocus) lastFocus.focus(); }
		if (opener) opener.setAttribute('aria-expanded', open ? 'true' : 'false');
	}
	if (opener) opener.addEventListener('click', function () { setDrawer(true); });
	d.addEventListener('click', function (e) {
		if (e.target.closest('[data-pg-drawer-close]')) setDrawer(false);
		if (drawer && drawer.classList.contains('is-open') && e.target.closest('[data-pg-quote-open]')) setDrawer(false);
	});

	/* Accordions (mobile categories + drawer sub-menus) */
	d.addEventListener('click', function (e) {
		var b = e.target.closest('.pg-acc__btn');
		if (!b) return;
		var sub = d.getElementById(b.getAttribute('aria-controls')), open = b.getAttribute('aria-expanded') !== 'true';
		b.setAttribute('aria-expanded', open ? 'true' : 'false');
		if (sub) sub.hidden = !open;
	});
	if (drawer) drawer.querySelectorAll('.pg-drawer__menu .menu-item-has-children').forEach(function (li, i) {
		var sub = li.querySelector('.sub-menu'); if (!sub) return;
		var id = 'pg-dsub-' + i; sub.id = id; sub.hidden = true;
		var btn = d.createElement('button'); btn.type = 'button'; btn.className = 'pg-acc__btn'; btn.setAttribute('aria-expanded', 'false'); btn.setAttribute('aria-controls', id); btn.setAttribute('aria-label', 'Show sub-menu');
		btn.innerHTML = '<svg class="pg-chev" viewBox="0 0 24 24" width="12" height="12" aria-hidden="true"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		var a = li.querySelector('a'); var row = d.createElement('div'); row.className = 'pg-acc__row'; li.insertBefore(row, a); row.appendChild(a); row.appendChild(btn);
	});

	/* All Categories panel */
	var acBtn = d.querySelector('[data-pg-allcats]'), acPanel = d.getElementById('pg-allcats-panel');
	function setAc(open) { if (!acBtn) return; acPanel.hidden = !open; acBtn.setAttribute('aria-expanded', open ? 'true' : 'false'); acBtn.parentElement.classList.toggle('is-open', open); }
	if (acBtn) {
		acBtn.addEventListener('click', function (e) { e.stopPropagation(); setAc(acPanel.hidden); });
		d.addEventListener('click', function (e) { if (!acPanel.hidden && !e.target.closest('.pg-allcats')) setAc(false); });
	}

	/* Mega dropdowns: keyboard + touch friendly */
	d.querySelectorAll('.pg-catbar__item.has-kids > a').forEach(function (a) {
		a.addEventListener('keydown', function (e) { if (e.key === 'ArrowDown') { e.preventDefault(); var f = a.parentElement.querySelector('.pg-mega a'); if (f) f.focus(); } });
	});

	d.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') return;
		if (drawer && drawer.classList.contains('is-open')) setDrawer(false);
		if (acPanel && !acPanel.hidden) { setAc(false); acBtn.focus(); }
		d.querySelectorAll('.pg-hsearch__results').forEach(function (r) { r.hidden = true; });
	});

	/* Live product search (WooCommerce Store API) */
	d.querySelectorAll('[data-pg-livesearch]').forEach(function (form) {
		var input = form.querySelector('input[type=search]'), box = form.querySelector('.pg-hsearch__results'), timer = null, ctrl = null, active = -1;
		if (!input || !box) return;
		function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
		function close() { box.hidden = true; input.setAttribute('aria-expanded', 'false'); active = -1; }
		function render(items, q) {
			if (!items.length) { box.innerHTML = '<p class="pg-hsearch__empty">No styles found for “' + esc(q) + '”. <button type="button" data-pg-quote-open data-product="' + esc(q) + '">Request it as a custom order</button></p>'; }
			else {
				box.innerHTML = items.map(function (p, i) {
					var img = p.images && p.images[0] ? (p.images[0].thumbnail || p.images[0].src) : '';
					var cat = p.categories && p.categories[0] ? p.categories[0].name : '';
					return '<a class="pg-hsearch__item" role="option" id="pg-hs-' + i + '" href="' + esc(p.permalink) + '">' + (img ? '<img src="' + esc(img) + '" alt="" width="48" height="48" loading="lazy">' : '') + '<span><strong>' + esc(p.name.replace(/&#8217;/g, '’').replace(/&amp;/g, '&')) + '</strong><small>' + esc(cat.replace(/&amp;/g, '&')) + (p.sku ? ' · ' + esc(p.sku) : '') + '</small></span></a>';
				}).join('') + '<a class="pg-hsearch__all" href="' + esc(form.action + '?s=' + encodeURIComponent(q) + '&post_type=product') + '">See all results for “' + esc(q) + '” →</a>';
			}
			box.hidden = false; input.setAttribute('aria-expanded', 'true');
		}
		input.addEventListener('input', function () {
			var q = input.value.trim(); clearTimeout(timer);
			if (q.length < 2) { close(); return; }
			timer = setTimeout(function () {
				if (ctrl) ctrl.abort(); ctrl = 'AbortController' in window ? new AbortController() : null;
				box.innerHTML = '<p class="pg-hsearch__empty">Searching…</p>'; box.hidden = false;
				fetch('/wp-json/wc/store/v1/products?per_page=6&search=' + encodeURIComponent(q), ctrl ? { signal: ctrl.signal } : {})
					.then(function (r) { return r.json(); }).then(function (items) { render(Array.isArray(items) ? items : [], q); })
					.catch(function () {});
			}, 220);
		});
		input.addEventListener('keydown', function (e) {
			var items = box.querySelectorAll('.pg-hsearch__item, .pg-hsearch__all');
			if (box.hidden || !items.length) return;
			if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
				e.preventDefault(); active = (active + (e.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length;
				items.forEach(function (it, i) { it.classList.toggle('is-active', i === active); }); input.setAttribute('aria-activedescendant', items[active].id || '');
			} else if (e.key === 'Enter' && active > -1) { e.preventDefault(); items[active].click(); }
		});
		d.addEventListener('click', function (e) { if (!form.contains(e.target)) close(); });
		input.addEventListener('focus', function () { if (box.innerHTML && input.value.trim().length > 1) { box.hidden = false; } });
	});
})();

/* Drawer tabs */
(function(){var d=document;var tabs=d.querySelectorAll('[data-pg-tab]');if(!tabs.length)return;function sel(t){tabs.forEach(function(b){var on=b===t;b.classList.toggle('is-active',on);b.setAttribute('aria-selected',on?'true':'false');b.tabIndex=on?0:-1;var p=d.getElementById(b.getAttribute('aria-controls'));if(p)p.hidden=!on;});t.focus();}tabs.forEach(function(b,i){b.addEventListener('click',function(){sel(b);});b.addEventListener('keydown',function(e){if(e.key==='ArrowRight'||e.key==='ArrowLeft'){e.preventDefault();sel(tabs[(i+(e.key==='ArrowRight'?1:-1)+tabs.length)%tabs.length]);}});});})();

/* Mark the current product line in the navbar */
(function(){var p=location.pathname.replace(/\/+$/,'/');document.querySelectorAll('.pg-navbar .pg-catbar__item>a').forEach(function(a){try{var h=new URL(a.href).pathname;if(p.indexOf(h)===0){a.parentElement.classList.add('is-current');a.setAttribute('aria-current','page');}}catch(e){}});})();

/* Rail: back to top */
(function(){var t=document.querySelector('[data-pg-top]');if(!t)return;t.addEventListener('click',function(){window.scrollTo({top:0,behavior:'smooth'});});var r=document.querySelector('.pg-rail');var on=function(){r.classList.toggle('is-scrolled',window.scrollY>600);};window.addEventListener('scroll',on,{passive:true});on();})();
/* Category sidebar: click a line to open its sub-categories (one open at a time) */
(function(){var lis=[].slice.call(document.querySelectorAll('.pg-cat-tree>li')).filter(function(li){return li.querySelector(':scope>ul.children');});
lis.forEach(function(li,i){var a=li.querySelector(':scope>a'),sub=li.querySelector(':scope>ul.children');if(!a)return;
li.classList.add('has-drop');if(!sub.id)sub.id='pg-cat-sub-'+i;
var all=document.createElement('li'),l=document.createElement('a');all.className='cat-item pg-cat-all';l.href=a.href;l.textContent='All '+a.textContent.trim();all.appendChild(l);sub.insertBefore(all,sub.firstChild);
a.setAttribute('role','button');a.setAttribute('aria-controls',sub.id);
var open=/current-cat/.test(li.className)||!!li.querySelector('.current-cat');li.classList.toggle('is-open',open);a.setAttribute('aria-expanded',open?'true':'false');
a.addEventListener('click',function(e){if(e.metaKey||e.ctrlKey||e.shiftKey||e.button)return;e.preventDefault();var o=!li.classList.contains('is-open');
lis.forEach(function(x){if(x!==li){x.classList.remove('is-open');var xa=x.querySelector(':scope>a');if(xa)xa.setAttribute('aria-expanded','false');}});
li.classList.toggle('is-open',o);a.setAttribute('aria-expanded',o?'true':'false');});
a.addEventListener('keydown',function(e){if(e.key===' '){e.preventDefault();a.click();}});});})();

/* Collapse the shop filter on small screens */
(function(){var f=document.querySelector('.pg-shop__filters');if(f&&window.matchMedia('(max-width:1024px)').matches){f.removeAttribute('open');}})();

/* Product bar: "priority+" — lines that don't fit move into "More" */
(function () {
	var nav = document.querySelector('.pg-navbar .pg-catbar');
	var list = nav && nav.querySelector('.pg-catbar__list');
	if (!list) return;
	var items = [].slice.call(list.children);
	var more = document.createElement('li');
	more.className = 'pg-catbar__item has-kids pg-catbar__more';
	more.innerHTML = '<button type="button" aria-haspopup="true" aria-expanded="false">More<svg class="pg-chev" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button><div class="pg-mega pg-mega--right pg-mega--more"><ul class="pg-mega__list"></ul><a class="pg-mega__all" href="/catalog/">See every product line</a></div>';
	list.appendChild(more);
	var ml = more.querySelector('ul'), btn = more.querySelector('button');
	function fit() {
		items.forEach(function (i) { i.hidden = false; });
		more.hidden = false; ml.innerHTML = '';
		var avail = nav.clientWidth, used = more.offsetWidth, cut = false;
		items.forEach(function (i) {
			used += i.offsetWidth;
			if (cut || used > avail) {
				cut = true; i.hidden = true;
				var a = i.querySelector('a');
				var li = document.createElement('li'), l = document.createElement('a');
				l.href = a.href; l.textContent = a.textContent.trim(); li.appendChild(l); ml.appendChild(li);
			}
		});
	}
	btn.addEventListener('click', function () { var o = !more.classList.contains('is-open'); more.classList.toggle('is-open', o); btn.setAttribute('aria-expanded', o ? 'true' : 'false'); });
	document.addEventListener('click', function (e) { if (!more.contains(e.target)) { more.classList.remove('is-open'); btn.setAttribute('aria-expanded', 'false'); } });
	if ('ResizeObserver' in window) { new ResizeObserver(fit).observe(nav); } else { window.addEventListener('resize', fit); }
	if (document.fonts && document.fonts.ready) { document.fonts.ready.then(fit); }
	fit();
})();

/* Mega v5: load tile images on first open; All Categories pane switching */
(function () {
	function wake(root) {
		[].forEach.call(root.querySelectorAll('img[data-src]'), function (i) {
			if (i.dataset.srcset) { i.srcset = i.dataset.srcset; i.removeAttribute('data-srcset'); }
			if (i.dataset.sizes) { i.sizes = i.dataset.sizes; i.removeAttribute('data-sizes'); }
			i.src = i.dataset.src; i.removeAttribute('data-src');
		});
	}
	[].forEach.call(document.querySelectorAll('.pg-navbar .pg-catbar__item.has-kids'), function (li) {
		var go = function () { var m = li.querySelector('.pg-mega'); if (m) wake(m); };
		li.addEventListener('mouseenter', go, { once: true });
		li.addEventListener('focusin', go, { once: true });
	});
	var ac = document.querySelector('.pg-ac');
	if (!ac) return;
	var links = ac.querySelectorAll('[data-pg-ac]'), panes = ac.querySelectorAll('[data-pg-ac-pane]'), timer;
	function show(i) {
		[].forEach.call(links, function (l) { l.classList.toggle('is-active', l.dataset.pgAc === i); });
		[].forEach.call(panes, function (p) { var on = p.dataset.pgAcPane === i; p.hidden = !on; if (on) wake(p); });
	}
	[].forEach.call(links, function (l) {
		l.addEventListener('mouseenter', function () { clearTimeout(timer); timer = setTimeout(function () { show(l.dataset.pgAc); }, 90); });
		l.addEventListener('focus', function () { show(l.dataset.pgAc); });
	});
	var btn = document.querySelector('[data-pg-allcats]');
	if (btn) btn.addEventListener('click', function () { wake(ac.querySelector('.pg-ac__nav')); var on = ac.querySelector('.pg-ac__pane:not([hidden])'); if (on) wake(on); });
})();

/* Search v2: suggestions, recent + popular, keyboard, no-result path */
(function () {
	var RK = 'pgRecentSearches';
	function recent() { try { return JSON.parse(localStorage.getItem(RK) || '[]'); } catch (e) { return []; } }
	function remember(q) { q = (q || '').trim(); if (q.length < 2) return; try { var r = recent().filter(function (x) { return x.toLowerCase() !== q.toLowerCase(); }); r.unshift(q); localStorage.setItem(RK, JSON.stringify(r.slice(0, 6))); } catch (e) {} }
	function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
	function mark(text, q) {
		var out = esc(text), words = q.toLowerCase().split(/\s+/).filter(function (w) { return w.length > 1; });
		words.forEach(function (w) { w = w.replace(/s$/, '').replace(/[.*+?^$()|[\]\\{}]/g, '\\$&'); if (w) out = out.replace(new RegExp('(' + w + ')', 'ig'), '<mark>$1</mark>'); });
		return out;
	}
	function searchUrl(form, q) { return form.action + (form.action.indexOf('?') > -1 ? '&' : '?') + 's=' + encodeURIComponent(q) + '&post_type=product'; }

	[].forEach.call(document.querySelectorAll('[data-pg-search2]'), function (form) {
		var input = form.querySelector('.pg-sb__input'), panel = form.querySelector('.pg-sb__panel'),
			clear = form.querySelector('.pg-sb__clear'), status = form.querySelector('[data-pg-sb-status]'),
			api = form.getAttribute('data-api'), pop = [], cache = {}, timer, ctl, active = -1, uid = input.id;
		try { pop = JSON.parse(form.getAttribute('data-pop') || '[]'); } catch (e) {}

		function opts() { return [].slice.call(panel.querySelectorAll('[role=option]')); }
		function open(html) { panel.innerHTML = html; panel.hidden = false; input.setAttribute('aria-expanded', 'true'); active = -1; input.removeAttribute('aria-activedescendant'); opts().forEach(function (o, i) { o.id = uid + '-o' + i; }); }
		function close() { panel.hidden = true; input.setAttribute('aria-expanded', 'false'); input.removeAttribute('aria-activedescendant'); active = -1; }
		function setActive(i) {
			var o = opts(); if (!o.length) return;
			active = (i + o.length) % o.length;
			o.forEach(function (x, k) { x.classList.toggle('is-active', k === active); x.setAttribute('aria-selected', k === active ? 'true' : 'false'); });
			input.setAttribute('aria-activedescendant', o[active].id);
			o[active].scrollIntoView({ block: 'nearest' });
		}

		function idle() {
			var r = recent(), html = '';
			if (r.length) {
				html += '<div class="pg-sb__sec"><p class="pg-sb__h"><span>Recent searches</span><button type="button" data-pg-sb-forget>Clear</button></p><div class="pg-sb__chips">' +
					r.map(function (q) { return '<a class="pg-sb__chip" role="option" href="' + esc(searchUrl(form, q)) + '" data-q="' + esc(q) + '"><svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 7.5V12l3 2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>' + esc(q) + '</a>'; }).join('') + '</div></div>';
			}
			if (pop.length) {
				html += '<div class="pg-sb__sec"><p class="pg-sb__h"><span>Popular lines</span></p><div class="pg-sb__chips">' +
					pop.map(function (c) { return '<a class="pg-sb__chip" role="option" href="' + esc(c.url) + '">' + esc(c.name) + '</a>'; }).join('') + '</div></div>';
			}
			if (html) open(html); else close();
		}

		function render(q, d) {
			var html = '', n = 0;
			if (d.cats && d.cats.length) {
				html += '<div class="pg-sb__sec"><p class="pg-sb__h"><span>Product lines</span></p>' + d.cats.map(function (c) {
					return '<a class="pg-sb__opt pg-sb__opt--cat" role="option" href="' + esc(c.url) + '">' + (c.img ? '<img src="' + esc(c.img) + '" alt="" width="40" height="40" loading="lazy">' : '<span class="pg-sb__ph"></span>') +
						'<span><span class="pg-sb__t">' + mark(c.name, q) + '</span><span class="pg-sb__m">' + (c.parent ? esc(c.parent) + ' · ' : '') + c.count + ' styles</span></span></a>';
				}).join('') + '</div>';
			}
			if (d.products && d.products.length) {
				html += '<div class="pg-sb__sec"><p class="pg-sb__h"><span>Products</span></p>' + d.products.map(function (p) {
					return '<a class="pg-sb__opt" role="option" href="' + esc(p.url) + '">' + (p.img ? '<img src="' + esc(p.img) + '" alt="" width="44" height="44" loading="lazy">' : '<span class="pg-sb__ph"></span>') +
						'<span><span class="pg-sb__t">' + mark(p.title, q) + '</span>' + (p.cat ? '<span class="pg-sb__m">' + esc(p.cat) + '</span>' : '') + '</span></a>';
				}).join('') + '</div>';
				n = d.total;
				html += '<a class="pg-sb__all" role="option" href="' + esc(searchUrl(form, q)) + '">' + (n > 6 ? 'See all ' + n + ' results for ' : 'See results for ') + '“' + esc(q) + '”</a>';
			}
			if (!html) {
				html = '<div class="pg-sb__note"><p><strong>No styles match “' + esc(q) + '”.</strong> Try a shorter word, or send us a photo or sketch and we will make it to order.</p><button type="button" class="pg-btn pg-btn--primary" data-pg-quote-open>Request this style</button></div>';
			}
			open(html);
			status.textContent = d.products && d.products.length ? (n + ' results. Use up and down arrows to choose.') : 'No results.';
		}

		function run() {
			var q = input.value.trim();
			clear.hidden = !input.value;
			if (q.length < 2) { idle(); return; }
			var key = q.toLowerCase();
			if (cache[key]) { render(q, cache[key]); return; }
			clearTimeout(timer);
			timer = setTimeout(function () {
				if (ctl) ctl.abort();
				ctl = 'AbortController' in window ? new AbortController() : null;
				form.classList.add('is-loading');
				fetch(api + (api.indexOf('?') > -1 ? '&' : '?') + 'q=' + encodeURIComponent(q), ctl ? { signal: ctl.signal } : {})
					.then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
					.then(function (d) { cache[key] = d; if (input.value.trim().toLowerCase() === key) render(q, d); })
					.catch(function (e) { if (e && e.name === 'AbortError') return; open('<div class="pg-sb__note"><p>Suggestions are not available right now. Press Enter to see every result.</p></div>'); })
					.then(function () { form.classList.remove('is-loading'); });
			}, 160);
		}

		input.addEventListener('input', run);
		input.addEventListener('focus', run);
		input.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowDown') { e.preventDefault(); if (panel.hidden) run(); else setActive(active + 1); }
			else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(active - 1); }
			else if (e.key === 'Escape') { if (!panel.hidden) { e.preventDefault(); close(); } else if (input.value) { input.value = ''; clear.hidden = true; } }
			else if (e.key === 'Enter' && active > -1) { var o = opts()[active]; if (o) { e.preventDefault(); remember(o.getAttribute('data-q') || input.value); window.location.href = o.href; } }
		});
		clear.addEventListener('click', function () { input.value = ''; clear.hidden = true; input.focus(); idle(); });
		panel.addEventListener('mousedown', function (e) { if (e.target.closest('a,button')) e.preventDefault(); });
		panel.addEventListener('click', function (e) {
			if (e.target.closest('[data-pg-sb-forget]')) { try { localStorage.removeItem(RK); } catch (x) {} idle(); input.focus(); return; }
			var a = e.target.closest('a'); if (a) remember(a.getAttribute('data-q') || input.value);
			if (e.target.closest('[data-pg-quote-open]')) close();
		});
		form.addEventListener('submit', function (e) { if (!input.value.trim()) { e.preventDefault(); input.focus(); return; } remember(input.value); });
		document.addEventListener('click', function (e) { if (!form.contains(e.target)) close(); });
		form.addEventListener('focusout', function (e) { if (e.relatedTarget && !form.contains(e.relatedTarget)) close(); });
		clear.hidden = !input.value;
	});

	/* Mobile overlay: focus the field when it opens */
	[].forEach.call(document.querySelectorAll('[data-pg-search-toggle]'), function (b) {
		b.addEventListener('click', function () { setTimeout(function () { var i = document.querySelector('#pg-search .pg-sb__input'); if (i && !document.getElementById('pg-search').hidden) i.focus(); }, 60); });
	});
})();

/* Product cards: browse photos with the arrows or a sideways swipe */
(function () {
	var d = document;
	function step(li, dir) {
		var m = li && li.querySelector('.pg-card__media[data-pg-imgs]');
		if (!m) return;
		if (!m._imgs) { try { m._imgs = JSON.parse(m.getAttribute('data-pg-imgs')) || []; } catch (e) { m._imgs = []; } m._i = 0; }
		var n = m._imgs.length;
		if (n < 2) return;
		m._i = (m._i + dir + n) % n;
		var img = m.querySelector('img'), src = m._imgs[m._i];
		img.removeAttribute('srcset'); img.removeAttribute('sizes');
		m.classList.add('is-loading');
		img.onload = img.onerror = function () { m.classList.remove('is-loading'); };
		img.src = src;
		var pos = m.querySelector('.pg-card__pos');
		if (pos) pos.textContent = (m._i + 1) + '/' + n;
		new Image().src = m._imgs[(m._i + dir + n) % n];
	}
	d.addEventListener('click', function (e) {
		var b = e.target.closest && e.target.closest('[data-pg-step]');
		if (!b) return;
		e.preventDefault();
		step(b.closest('li.product'), parseInt(b.getAttribute('data-pg-step'), 10) || 1);
	});
	var x0 = 0, y0 = 0, swiped = null;
	d.addEventListener('touchstart', function (e) {
		var m = e.target.closest && e.target.closest('.pg-card__media[data-pg-imgs]');
		if (!m) return;
		x0 = e.touches[0].clientX; y0 = e.touches[0].clientY; swiped = null;
	}, { passive: true });
	d.addEventListener('touchend', function (e) {
		var m = e.target.closest && e.target.closest('.pg-card__media[data-pg-imgs]');
		if (!m) return;
		var t = e.changedTouches[0], dx = t.clientX - x0, dy = t.clientY - y0;
		if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.5) { swiped = m; step(m.closest('li.product'), dx < 0 ? 1 : -1); }
	}, { passive: true });
	/* A swipe must not open the product. */
	d.addEventListener('click', function (e) {
		if (swiped && e.target.closest && e.target.closest('.pg-card__media') === swiped) { e.preventDefault(); }
		swiped = null;
	}, true);
})();

/* Product cards below the fold rise into view as the visitor scrolls */
(function () {
	var cards = [].slice.call(document.querySelectorAll('ul.products li.product'));
	if (!cards.length || !('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
	var fold = window.innerHeight * 0.92;
	var later = cards.filter(function (li) { return li.getBoundingClientRect().top > fold; });
	var io = new IntersectionObserver(function (entries) {
		entries.filter(function (e) { return e.isIntersecting; }).forEach(function (e, i) {
			var li = e.target, delay = Math.min(i, 5) * 70;
			io.unobserve(li);
			li.style.transitionDelay = delay + 'ms';
			li.classList.add('is-in');
			setTimeout(function () { li.style.transitionDelay = ''; }, delay + 600);
		});
	}, { rootMargin: '0px 0px -6% 0px', threshold: 0.1 });
	later.forEach(function (li) { li.classList.add('pg-rise'); io.observe(li); });
})();
