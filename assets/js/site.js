(function () {
	var d = document, root = d.documentElement;
	root.classList.add('js');
	var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Жарнама: оқиғаны Meta Pixel, Метрика, GA4-ке жібереді (қосылғандарына ғана)
	function track(ev, p) {
		try {
			if (window.fbq) fbq(ev === 'OpenVideo' ? 'trackCustom' : 'track', ev, p || {});
			if (window.ym && window.YM_ID) ym(window.YM_ID, 'reachGoal', ev);
			if (window.gtag) gtag('event', ev);
		} catch (e) {}
	}
	window.track = track;

	// Келген жері: utm_* не fbclid болса 30 күнге cookie-ге жазамыз, тіркелу заявкасымен Telegram-ға барады
	(function () {
		var q = new URLSearchParams(location.search), v = [];
		['utm_source', 'utm_medium', 'utm_campaign', 'utm_content'].forEach(function (k) { v.push((q.get(k) || '').replace(/[|;]/g, ' ').slice(0, 60)); });
		if (!v.join('') && q.get('fbclid')) v[0] = 'facebook';
		if (!v.join('') && d.referrer && d.referrer.indexOf(location.host) < 0) { var m = d.referrer.match(/^https?:\/\/(?:www\.|l\.|lm\.|m\.)?([^\/]+)/); if (m) v[0] = m[1].slice(0, 60); }
		if (v.join('')) d.cookie = 'src=' + encodeURIComponent(v.join('|')) + ';path=/;max-age=' + 86400 * 30 + ';samesite=lax';
	})();

	// WhatsApp-қа басу = Contact
	d.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('a[href*="wa.me/"]');
		if (a) track('Contact');
	});

	// Шапка көлеңкесі
	var hd = d.querySelector('.hd');
	function onSc() { if (hd) hd.classList.toggle('is_sc', window.scrollY > 8); }
	window.addEventListener('scroll', onSc, { passive: true }); onSc();

	// Мобильді мәзір
	var bg = d.getElementById('burger'), nav = d.getElementById('nav');
	if (bg && nav) {
		var setNav = function (o) { nav.classList.toggle('open', o); bg.setAttribute('aria-expanded', o ? 'true' : 'false'); d.body.style.overflow = o ? 'hidden' : ''; };
		bg.addEventListener('click', function () { setNav(!nav.classList.contains('open')); });
		nav.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', function () { setNav(false); }); });
	}

	// Мәзірдегі топтар (Кімге, Касса): басқанда ашылады, сыртын басса не Esc жабылады
	var grs = d.querySelectorAll('.nav_g');
	function closeG(ex) { grs.forEach(function (g) { if (g !== ex) { g.classList.remove('open'); g.querySelector('button').setAttribute('aria-expanded', 'false'); } }); }
	grs.forEach(function (g) {
		var b = g.querySelector('button');
		b.addEventListener('click', function (e) { e.stopPropagation(); closeG(g); var o = !g.classList.contains('open'); g.classList.toggle('open', o); b.setAttribute('aria-expanded', o ? 'true' : 'false'); });
	});
	if (grs.length) {
		d.addEventListener('click', function () { closeG(); });
		d.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeG(); });
	}

	// Тіл мәзірі
	var lng = d.getElementById('lng');
	if (lng) {
		var lb = lng.querySelector('.lng_b');
		lb.addEventListener('click', function (e) { e.stopPropagation(); var o = !lng.classList.contains('open'); lng.classList.toggle('open', o); lb.setAttribute('aria-expanded', o); });
		d.addEventListener('click', function () { lng.classList.remove('open'); lb.setAttribute('aria-expanded', 'false'); });
		d.addEventListener('keydown', function (e) { if (e.key === 'Escape') lng.classList.remove('open'); });
	}

	// Скроллда көріну: бір топтағы элементтер кезекпен (stagger)
	var rv = d.querySelectorAll('.rv');
	if ('IntersectionObserver' in window && !reduce) {
		var io = new IntersectionObserver(function (es) {
			es.forEach(function (en) {
				if (!en.isIntersecting) return;
				var el = en.target, sib = el.parentNode ? Array.prototype.filter.call(el.parentNode.children, function (x) { return x.classList.contains('rv'); }) : [];
				var i = sib.indexOf(el);
				el.style.setProperty('--d', (Math.max(0, i) % 6) * 0.07 + 's');
				el.classList.add('in');
				io.unobserve(el);
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
		rv.forEach(function (el) { io.observe(el); });
	} else rv.forEach(function (el) { el.classList.add('in'); });

	// Сан өсіп шығады
	function tween(el) {
		var to = +el.getAttribute('data-to'), tx = el.textContent, m = tx.match(/\d[\d\s]*\d|\d/), suf = m ? tx.slice(m.index + m[0].length) : '', t0 = null;
		if (reduce || !to) return;
		function f(t) {
			if (!t0) t0 = t;
			var k = Math.min(1, (t - t0) / 1100), v = Math.round(to * (1 - Math.pow(1 - k, 3)));
			el.textContent = v.toLocaleString('ru-RU').replace(/,/g, ' ') + suf;
			if (k < 1) requestAnimationFrame(f);
		}
		requestAnimationFrame(f);
	}

	// Басты сахна: №248 бес экраннан өтеді. Сахна экранда тұрады, скролл экрандарды кезекпен ауыстырады.
	// Экранға сыймайтын аласа терезеде бекітілмейді: онда көрінгенде бір рет өзі ойнайды, басса ауысады.
	var stg = d.getElementById('stage'), way = d.getElementById('way');
	if (stg && way) {
		var tabs = [].slice.call(stg.querySelectorAll('[role=tab]')), pans = [].slice.call(stg.querySelectorAll('.st_p')), N = tabs.length, cur = 0, timer = null;
		var inn = way.querySelector('.way_in'), pin = null, scrs = [].slice.call(stg.querySelectorAll('.scr'));
		var mr = stg.querySelector('.map_r'), mc = stg.querySelector('.map_c'), mlen = mr && mr.getTotalLength ? mr.getTotalLength() : 0;
		var show = function (i) {
			if (i === cur) return;
			cur = i;
			tabs.forEach(function (t, j) { t.setAttribute('aria-selected', j === i ? 'true' : 'false'); t.tabIndex = j === i ? 0 : -1; t.classList.toggle('past', j < i); });
			pans.forEach(function (p, j) { p.classList.toggle('on', j === i); });
			var bar = tabs[0].parentNode, t = tabs[i];
			if (bar.scrollWidth > bar.clientWidth) bar.scrollTo({ left: t.offsetLeft - (bar.clientWidth - t.offsetWidth) / 2, behavior: reduce ? 'auto' : 'smooth' });
		};
		// Курьер маршрут бойымен: k = 0 кафе, 1 клиент
		var ride = function (k) {
			if (!mlen || !mc) return;
			var pt = mr.getPointAtLength(mlen * k);
			mc.setAttribute('transform', 'translate(' + pt.x.toFixed(1) + ' ' + pt.y.toFixed(1) + ')');
			mr.style.strokeDasharray = '1 1'; mr.style.strokeDashoffset = (1 - k).toFixed(3);
		};
		var smallH = function () {
			var x = d.createElement('div'); x.style.cssText = 'position:absolute;visibility:hidden;height:100vh;height:100svh';
			d.body.appendChild(x); var h = x.offsetHeight; x.remove(); return h || window.innerHeight;
		};
		var step = function () {
			if (!pin) return;
			var y = pin.top - way.getBoundingClientRect().top, on = y > -8 && y < pin.run + 8;
			d.body.classList.toggle('way_on', on);
			if (hd) hd.classList.toggle('up', on && pin.up);
			var k = Math.max(0, Math.min(0.9999, y / pin.run)) * N, i = Math.floor(k);
			show(i);
			tabs.forEach(function (t, j) { t.style.setProperty('--f', j < i ? 1 : j > i ? 0 : (k - i).toFixed(3)); });
			if (i === 3) ride(Math.min(1, (k - i) * 1.25));
		};
		var fit = function () {
			var vh = smallH();
			way.classList.add('pin'); stg.style.setProperty('--z', 1); inn.style.top = '';
			var h = stg.offsetHeight, sc = scrs[0].offsetHeight, up = false, z = 1, free = vh - 88 - 16;
			if (h > free) { up = true; free = vh - 24; }
			if (h > free) { z = Math.floor((free - (h - sc)) / sc * 100) / 100; if (z >= 0.76) { stg.style.setProperty('--z', z); h = stg.offsetHeight; } }
			if (z < 0.76 || h > free + 4) {
				pin = null; way.classList.remove('pin'); way.style.height = ''; stg.style.removeProperty('--z');
				d.body.classList.remove('way_on'); if (hd) hd.classList.remove('up');
				tabs.forEach(function (t) { t.style.removeProperty('--f'); });
				return;
			}
			var top = Math.round(up ? (vh - h) / 2 : 88 + (vh - 88 - h) / 2);
			pin = { top: top, run: Math.round(vh * 0.45) * N, up: up };
			inn.style.top = top + 'px'; way.style.height = h + pin.run + 'px';
			step();
		};
		var stop = function () { clearInterval(timer); timer = null; stg.setAttribute('data-stop', '1'); };
		var go = function (i) {
			if (!pin) { stop(); show(i); return; }
			window.scrollTo({ top: window.scrollY + way.getBoundingClientRect().top - pin.top + (i + 0.15) * pin.run / N, behavior: reduce ? 'auto' : 'smooth' });
		};
		tabs.forEach(function (t, i) {
			t.addEventListener('click', function () { go(i); });
			t.addEventListener('keydown', function (e) {
				var n = e.key === 'ArrowRight' ? i + 1 : e.key === 'ArrowLeft' ? i - 1 : -1;
				if (n < 0 || n >= N) return;
				e.preventDefault(); go(n); tabs[n].focus({ preventScroll: true });
			});
		});
		fit();
		// Телефонда мекенжай жолағы жиналғанда биіктік қана өзгереді, svh өзгермейді: қайта есептеуге әсер етпейді
		var lw = window.innerWidth, lh = smallH();
		window.addEventListener('resize', function () { var h = smallH(); if (window.innerWidth === lw && h === lh) return; lw = window.innerWidth; lh = h; fit(); });
		window.addEventListener('scroll', step, { passive: true });
		window.addEventListener('load', fit);
		if (d.fonts && d.fonts.ready) d.fonts.ready.then(fit);
		// Биіктік қосылғандықтан, #price сияқты сілтемемен келгенде орнын түзейміз
		// (шрифт пен суреттер жүктелгенде де, адам өзі айналдырғанша)
		if (location.hash.length > 1) (function () {
			var t = d.getElementById(location.hash.slice(1)), own = false;
			if (!t) return;
			['wheel', 'touchstart', 'keydown', 'pointerdown'].forEach(function (n) { window.addEventListener(n, function () { own = true; }, { passive: true, once: true }); });
			var fix = function () { if (!own) t.scrollIntoView({ behavior: 'instant' }); };
			window.addEventListener('load', function () { fix(); [150, 500, 1000].forEach(function (m) { setTimeout(fix, m); }); });
		})();
		stg.addEventListener('pointerdown', function () { if (!pin) stop(); });
		if ('IntersectionObserver' in window && !reduce) {
			var sio = new IntersectionObserver(function (es) {
				if (pin || !es[0].isIntersecting || timer || stg.getAttribute('data-stop')) return;
				timer = setInterval(function () { if (pin) return stop(); if (cur < N - 1) show(cur + 1); else { stop(); show(0); } }, 4000);
			}, { threshold: 0.35 });
			sio.observe(stg);
		}
	}

	// Қыс: беттің үстінен баяу жауатын қар. Маусымы config.php-та (snow).
	if (d.body.classList.contains('snow') && !reduce && !d.body.classList.contains('pg_signup')) (function () {
		var c = d.createElement('canvas'), x = c.getContext('2d'), W, H, P = [], last = 0, dpr = Math.min(window.devicePixelRatio || 1, 2);
		if (!x) return;
		c.className = 'snow_c'; c.setAttribute('aria-hidden', 'true'); d.body.appendChild(c);
		// Екі түрлі ұшқын: жұмсақ нүкте және алты қырлы қар
		var star = d.createElement('canvas'), sx = star.getContext('2d'); star.width = star.height = 48;
		sx.translate(24, 24); sx.strokeStyle = '#a9c3d2'; sx.lineWidth = 3; sx.lineCap = 'round'; sx.beginPath();
		for (var a = 0; a < 6; a++) { sx.moveTo(0, 0); sx.lineTo(0, -20); sx.moveTo(-6, -17); sx.lineTo(0, -11); sx.lineTo(6, -17); sx.rotate(Math.PI / 3); }
		sx.stroke();
		var mk = function (top) { var z = Math.random(); return { x: Math.random() * W, y: top ? -12 : Math.random() * H, z: z, r: 1.4 + z * 2.8, v: 18 + z * 34, w: Math.random() * 6.3, s: z > 0.72, t: Math.random() * 6.3 }; };
		var size = function () {
			var w = window.innerWidth, h = window.innerHeight;
			if (w === W && Math.abs(h - H) < 120) return;
			W = w; H = h; c.width = W * dpr; c.height = H * dpr; x.setTransform(dpr, 0, 0, dpr, 0, 0);
			var n = Math.round(Math.min(80, Math.max(26, W * H / 16000)));
			while (P.length < n) P.push(mk(false)); P.length = n;
		};
		size(); window.addEventListener('resize', size);
		var draw = function (t) {
			requestAnimationFrame(draw);
			if (t - last < 24) return;
			var dt = Math.min(0.06, (t - last) / 1000); last = t;
			x.clearRect(0, 0, W, H);
			P.forEach(function (p, i) {
				p.y += p.v * dt; p.w += dt; p.t += dt * 0.6; p.x += Math.sin(p.w) * 12 * dt;
				if (p.y > H + 12) p = P[i] = mk(true);
				x.globalAlpha = 0.45 + p.z * 0.45;
				if (p.s) { var r = p.r * 2; x.save(); x.translate(p.x, p.y); x.rotate(p.t); x.drawImage(star, -r, -r, r * 2, r * 2); x.restore(); }
				else { x.fillStyle = '#bfd3df'; x.beginPath(); x.arc(p.x, p.y, p.r, 0, 6.3); x.fill(); }
			});
		};
		requestAnimationFrame(draw);
	})();

	// Бұрыштағы видео: дыбыссыз айналады, басса рилс форматында дыбысымен ашылады
	var vb = d.getElementById('vb'), vd = d.getElementById('vd');
	if (vb && vd && vd.showModal) (function () {
		var off = false; try { off = sessionStorage.getItem('vb_off'); } catch (e) {}
		var sv = vb.querySelector('video'), v = vd.querySelector('video'), bar = vd.querySelector('.vd_l i'), mb = vd.querySelector('.vd_m');
		var save = navigator.connection && navigator.connection.saveData;
		var play = function (el) { var p = el.play(); if (p && p.catch) p.catch(function () {}); };
		if (off) return;
		var open = function () { setTimeout(function () { vb.hidden = false; d.body.classList.add('has_vb'); if (!save) { sv.src = sv.getAttribute('data-src'); if (!reduce) play(sv); else sv.preload = 'metadata'; } }, 1200); };
		if (d.readyState === 'complete') open(); else window.addEventListener('load', open);
		vb.querySelector('.vb_o').addEventListener('click', function () {
			if (!v.src) v.src = v.getAttribute('data-src');
			sv.pause(); vd.showModal(); d.body.style.overflow = 'hidden'; v.currentTime = 0; v.muted = false; play(v); track('OpenVideo');
		});
		vb.querySelector('.vb_x').addEventListener('click', function () { sv.pause(); vb.hidden = true; d.body.classList.remove('has_vb'); try { sessionStorage.setItem('vb_off', '1'); } catch (e) {} });
		var tog = function () { if (v.paused) play(v); else v.pause(); };
		v.addEventListener('click', tog); vd.querySelector('.vd_p').addEventListener('click', tog);
		['play', 'pause', 'ended'].forEach(function (n) { v.addEventListener(n, function () { vd.classList.toggle('paused', v.paused); }); });
		v.addEventListener('timeupdate', function () { if (v.duration) bar.style.transform = 'scaleX(' + v.currentTime / v.duration + ')'; });
		mb.addEventListener('click', function () { v.muted = !v.muted; });
		v.addEventListener('volumechange', function () { mb.setAttribute('aria-pressed', v.muted ? 'false' : 'true'); });
		vd.querySelector('.vd_x').addEventListener('click', function () { vd.close(); });
		vd.addEventListener('click', function (e) { if (e.target === vd) vd.close(); });
		vd.addEventListener('close', function () { v.pause(); d.body.style.overflow = ''; if (!save && !reduce) play(sv); });
	})();

	// Тарифтер: мерзім таңдалса, сыйлық аймен бірге айына қанша шығатынын есептейді
	var pl = d.getElementById('plans');
	if (pl) {
		var fmt = function (n) { return String(Math.round(n)).replace(/\B(?=(\d{3})+$)/g, ' ') + ' ₸'; };
		var notes = [].map.call(pl.querySelectorAll('.plan_n'), function (x) { return x.textContent; });
		pl.querySelectorAll('.term button').forEach(function (b) {
			b.addEventListener('click', function () {
				var m = +b.getAttribute('data-m'), bn = +b.getAttribute('data-b');
				pl.querySelectorAll('.term button').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
				pl.querySelectorAll('.plan').forEach(function (c, i) {
					var p = +c.querySelector('.plan_p').getAttribute('data-price');
					c.querySelector('.plan_p b').textContent = (bn ? '≈ ' : '') + fmt(p * m / (m + bn));
					c.querySelector('.plan_n').textContent = bn ? fmt(p * m) + ' · ' + b.getAttribute('data-n') : notes[i];
				});
			});
		});
	}

	// Мүмкіндіктер: тарифке кірмейтін модульдер бозарады
	var mods = d.getElementById('mods');
	if (mods) {
		var rank = { start: 1, pro: 2, max: 3 };
		mods.querySelectorAll('.term button').forEach(function (b) {
			b.addEventListener('click', function () {
				mods.querySelectorAll('.term button').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
				mods.querySelectorAll('.mod').forEach(function (m) { m.classList.toggle('off', rank[m.getAttribute('data-from')] > rank[b.getAttribute('data-plan')]); });
			});
		});
		if ('IntersectionObserver' in window) {
			var mio = new IntersectionObserver(function (es) {
				es.forEach(function (en) {
					if (en.isIntersecting) mods.querySelectorAll('.mods_s nav a').forEach(function (a) { a.classList.toggle('on', a.getAttribute('href') === '#' + en.target.id); });
				});
			}, { rootMargin: '-25% 0px -65% 0px' });
			mods.querySelectorAll('.mod_g').forEach(function (g) { mio.observe(g); });
		}
	}

	// Ішкі беттердегі графиктер мен сандар көрінгенде
	if ('IntersectionObserver' in window) {
		var no = new IntersectionObserver(function (es) {
			es.forEach(function (en) { if (en.isIntersecting) { tween(en.target); no.unobserve(en.target); } });
		}, { threshold: 0.4 });
		d.querySelectorAll('.box .num[data-to]').forEach(function (n) { no.observe(n); });
	}

	// Шақыру коды: ?code=nick сілтемесінен келсе 60 күн есте сақталады
	function cleanCode(v) { return String(v || '').toLowerCase().replace(/[^a-z0-9_]/g, '').slice(0, 40); }
	try {
		var q = cleanCode(new URLSearchParams(location.search).get('code'));
		if (q) localStorage.setItem('berik_code', JSON.stringify({ c: q, t: Date.now() }));
	} catch (x) {}
	function savedCode() {
		try { var sv = JSON.parse(localStorage.getItem('berik_code') || 'null'); if (sv && Date.now() - sv.t < 60 * 864e5) return sv.c; } catch (x) {}
		return '';
	}

	// ---------- тіркелу ----------
	var form = d.getElementById('suForm');
	if (!form) return;
	var T = window.SU_T || {};
	var msg = d.getElementById('suMsg'), btn = form.querySelector('button[type=submit]');
	if (form.code && !form.code.value) form.code.value = savedCode();
	// Телефон: +7 700…, 8 700…, 7700…, 700… қалай жазса да (автотолтыру да) 8 (700) 000-00-00 болады
	var ph = form.phone, phOld = '';
	function phDig(v) {
		var x = v.replace(/\D/g, '');
		if (/^\s*\+7/.test(v) || x.charAt(0) === '8') x = x.slice(1);
		if (x.length > 10 && /^[78]/.test(x)) x = x.slice(1);
		return x.slice(0, 10);
	}
	function phFmt() {
		var v = ph.value, end = ph.selectionStart === v.length, x = phDig(v), del = v.length < phOld.length;
		if (v === '+') return;
		var o = x ? '8 (' + x.slice(0, 3) + (x.length > 3 ? ') ' + x.slice(3, 6) : '') + (x.length > 6 ? '-' + x.slice(6, 8) : '') + (x.length > 8 ? '-' + x.slice(8) : '') : (!del && /\d/.test(v) ? '8 (' : '');
		var left = v.slice(0, ph.selectionStart).replace(/\D/g, '').length, i = 0;
		ph.value = phOld = o;
		if (end || d.activeElement !== ph) return;
		while (i < o.length && left > 0) { if (/\d/.test(o.charAt(i))) left--; i++; }
		ph.setSelectionRange(i, i);
	}
	ph.addEventListener('input', phFmt);
	ph.addEventListener('change', phFmt);
	form.querySelectorAll('input, select').forEach(function (i) { i.addEventListener('input', function () { i.classList.remove('err'); msg.textContent = ''; }); });
	var pwb = form.querySelector('.pw button');
	if (pwb) pwb.addEventListener('click', function () { var p = form.password; p.type = p.type === 'password' ? 'text' : 'password'; pwb.textContent = p.type === 'password' ? T.show : T.hide; });

	function step(n) { d.querySelectorAll('.su_step').forEach(function (s) { s.classList.toggle('on', s.getAttribute('data-s') === n); }); window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); }
	function post(url, data, cb) {
		var x = new XMLHttpRequest();
		x.open('POST', url); x.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		x.onload = function () { var r = null; try { r = JSON.parse(x.responseText); } catch (e) {} cb(r || { ok: false, msg: T.err }); };
		x.onerror = function () { cb({ ok: false, msg: T.net }); };
		x.send(data);
	}
	function done(r) {
		track('CompleteRegistration', { content_name: form.plan.value });
		var b = d.getElementById('suDone');
		b.querySelector('[data-f=company]').textContent = r.company;
		b.querySelector('[data-f=phone]').textContent = r.phone;
		b.querySelector('[data-f=pin]').textContent = r.pin;
		b.querySelector('[data-f=until]').textContent = r.until;
		b.querySelector('[data-f=adm]').href = r.adm;
		b.querySelector('[data-f=pos]').href = r.pos;
		b.querySelector('[data-f=posl]').textContent = r.pos;
		try { localStorage.removeItem('berik_code'); } catch (x) {}
		step('3');
	}
	function fail(r) {
		msg.textContent = r.msg || T.err;
		if (r.field && form[r.field]) { form[r.field].classList.add('err'); form[r.field].focus(); }
	}

	form.addEventListener('submit', function (e) {
		e.preventDefault();
		var bad = null;
		['company', 'city', 'name'].forEach(function (k) { if (!bad && !form[k].value.trim()) bad = k; });
		if (!bad && form.phone.value.replace(/\D/g, '').length !== 11) bad = 'phone';
		if (!bad && form.password.value.length < 6) bad = 'password';
		if (bad) { form[bad].classList.add('err'); form[bad].focus(); msg.textContent = T['e_' + bad] || T.fill; return; }
		if (!form.agree.checked) { msg.textContent = T.agree; return; }
		btn.disabled = true; btn.querySelector('span').textContent = T.wait;
		post('/signup/get.php?reg', new URLSearchParams(new FormData(form)).toString(), function (r) {
			btn.disabled = false; btn.querySelector('span').textContent = T.go;
			if (r.ok && r.st === 'code') {
				track('Lead');
				d.getElementById('suPh').textContent = r.phone;
				if (r.test) d.getElementById('suTest').textContent = T.test + ' ' + r.test;
				step('2'); setTimeout(function () { var c = d.querySelector('.code_in input'); if (c) c.focus(); }, 300);
			} else if (r.ok) done(r);
			else fail(r);
		});
	});

	// Растау коды: 4 ұяшық
	var cin = d.querySelectorAll('.code_in input'), cmsg = d.getElementById('suCodeMsg');
	function codeVal() { return Array.prototype.map.call(cin, function (i) { return i.value; }).join(''); }
	function sendCode() {
		var c = codeVal(); if (c.length < 4) return;
		cin.forEach(function (i) { i.disabled = true; });
		post('/signup/get.php?reg_code', 'code=' + encodeURIComponent(c), function (r) {
			cin.forEach(function (i) { i.disabled = false; });
			if (r.ok) done(r);
			else { cmsg.textContent = r.msg || T.err; cin.forEach(function (i) { i.value = ''; }); cin[0].focus(); }
		});
	}
	cin.forEach(function (inp, i) {
		inp.addEventListener('input', function () {
			inp.value = inp.value.replace(/\D/g, '').slice(-1); cmsg.textContent = '';
			if (inp.value && cin[i + 1]) cin[i + 1].focus();
			if (codeVal().length === 4) sendCode();
		});
		inp.addEventListener('keydown', function (e) { if (e.key === 'Backspace' && !inp.value && cin[i - 1]) cin[i - 1].focus(); });
		inp.addEventListener('paste', function (e) {
			var t = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 4);
			if (!t) return; e.preventDefault();
			cin.forEach(function (c, j) { c.value = t[j] || ''; });
			if (t.length === 4) sendCode();
		});
	});
	var rs = d.getElementById('suResend');
	if (rs) rs.addEventListener('click', function () {
		post('/signup/get.php?reg_resend', '', function (r) { cmsg.textContent = r.ok ? T.resent : (r.msg || T.err); if (r.test) d.getElementById('suTest').textContent = T.test + ' ' + r.test; });
	});
	var bk = d.getElementById('suBack');
	if (bk) bk.addEventListener('click', function () { step('1'); });

	// Көшіру
	d.querySelectorAll('.copy').forEach(function (c) {
		c.addEventListener('click', function () {
			var t = d.querySelector('[data-f=' + c.getAttribute('data-c') + ']').textContent;
			if (navigator.clipboard) navigator.clipboard.writeText(t).then(function () { c.textContent = T.copied; setTimeout(function () { c.textContent = T.copy; }, 1500); });
		});
	});
})();
