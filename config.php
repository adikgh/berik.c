<?
	// BERIK POS сатылым сайты: ортақ баптаулар. Байланыс пен бағаларды осы жерден өзгертесіз.
	// Тіл: ?lang=kz|ru|en|uz|ky → cookie. Мәтін кодта қазақша жазылады: w('Қазақша'), аудармасы config/words.php-та.
	define('ROOT', __DIR__);
	date_default_timezone_set('Asia/Aqtau');

	$s = [
		'name'     => 'BERIK POS',
		'phone'    => '+7 777 432 11 99',   // көрінетін нөмір
		'wa'       => '77774321199',        // WhatsApp нөмірі, тек сандар
		'tg'       => '',                   // Telegram логин, бос болса көрінбейді
		'ig'       => '',                   // Instagram логин
		'email'    => '',
		'trial'    => 14,                   // тегін күндер саны
		// Жарнама аналитикасы. ID бос болса, код шықпайды (тек live-та қосылады).
		'fb_pixel' => '',                   // Meta Pixel ID (Events Manager → Data sources), мысалы 1234567890123456
		'ym'       => '',                   // Яндекс Метрика счетчик нөмірі
		'ga'       => '',                   // Google Analytics 4, мысалы G-XXXXXXXXXX
		'snow'     => 'auto',               // қар: auto = 1 желтоқсаннан ақпан соңына дейін, on = әрқашан, off = жоқ
	];

	// Live (*.gprog.kz) пен локалдың сілтемелері
	$is_live = (bool)preg_match('~gprog\.kz$~i', (string)@$_SERVER['HTTP_HOST']);
	$s['adm'] = $is_live ? 'https://admb.gprog.kz' : 'http://adm.berik.c';
	$s['pos'] = $is_live ? 'https://posb.gprog.kz' : 'http://pos.berik.c';
	$s['dlv'] = $is_live ? 'https://dlvb.gprog.kz' : 'http://dlv.berik.c';
	$s['login'] = $s['adm'];
	$s['url'] = ($is_live ? 'https://' : 'http://').preg_replace('/[^a-z0-9.:-]/i', '', (string)@$_SERVER['HTTP_HOST']);

	// ---------- тіл ----------
	$langs = ['kz' => 'Қазақша', 'ru' => 'Русский', 'en' => 'English', 'uz' => 'Oʻzbekcha', 'ky' => 'Кыргызча'];
	$lang = 'kz';
	if (isset($_GET['lang']) && isset($langs[$_GET['lang']])) {
		$lang = $_GET['lang'];
		setcookie('lang', $lang, ['expires' => time() + 3600 * 24 * 365, 'path' => '/', 'samesite' => 'Lax']);
	} elseif (isset($_COOKIE['lang']) && isset($langs[$_COOKIE['lang']])) $lang = $_COOKIE['lang'];
	$html_lang = ['kz' => 'kk', 'ru' => 'ru', 'en' => 'en', 'uz' => 'uz', 'ky' => 'ky'][$lang];

	$WORDS = null;
	// Мәтін: қазақша жол кілт болады. Аудармасы жоқ болса қазақшасы шығады.
	function w($kz) {
		global $lang, $WORDS;
		if ($lang === 'kz') return $kz;
		if ($WORDS === null) $WORDS = include ROOT.'/config/words.php';
		$i = ['ru' => 0, 'en' => 1, 'uz' => 2, 'ky' => 3][$lang];
		return isset($WORDS[$kz][$i]) && $WORDS[$kz][$i] !== '' ? $WORDS[$kz][$i] : $kz;
	}
	// %s, %d бар мәтін
	function wf($kz, ...$a) { return vsprintf(w($kz), $a); }
	function e($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }
	function we($kz) { return e(w($kz)); }
	// Сілтеме: тіл cookie-де сақталады, сондықтан ?lang= қоспаймыз
	function lang_url($l) {
		$u = strtok((string)@$_SERVER['REQUEST_URI'], '?');
		$q = $_GET; $q['lang'] = $l;
		return $u.'?'.http_build_query($q);
	}

	// ---------- тарифтер ----------
	// Бағалар мен тарифтер config/tariffs.json-да: тариф өзгерсе, тек сол файлды түзетесіз.
	// Тариф аты базадағы company_tariff.name-мен бірдей (Start / Pro / Max): тіркелгенде сынақ осы тарифпен ашылады.
	// Мәтіндер JSON-да қазақша, мұнда w() арқылы аударылады.
	function json_conf($f) {
		$d = json_decode((string)@file_get_contents(ROOT.'/config/'.$f), true);
		return is_array($d) ? $d : [];
	}
	function money($n) { return number_format((float)$n, 0, '', ' '); }

	$T = json_conf('tariffs.json');
	$plans = [];
	foreach ((array)@$T['plans'] as $p) {
		$plans[] = [
			'key'   => $p['key'],
			'name'  => $p['name'],
			'price' => money($p['price']),
			'usd'   => (string)(int)$p['usd'],
			'per'   => $p['per'] === 'trial' ? wf('%d күн', $s['trial']) : w('айына'),
			'top'   => !empty($p['top']),
			'for'   => w($p['for']),
			'items' => array_map('w', (array)$p['items']),
		];
	}
	// Тарифтер бетіндегі салыстыру: модуль → қай тарифтен бастап
	$mods = [];
	foreach ((array)@$T['modules'] as $m) $mods[] = [$m['code'], w($m['name']), $m['from']];

	// «Не жаңа»: config/news.json, жаңасы басында
	function news_list($n = 10) {
		$r = [];
		foreach (array_slice((array)@json_conf('news.json')['items'], 0, $n) as $i)
			$r[] = [date('d.m', strtotime($i['date'])), w($i['title']), w($i['text']), (string)@$i['link']];
		return $r;
	}

	$wa_link = 'https://wa.me/'.$s['wa'].'?text='.rawurlencode(w('Сәлеметсіз бе! BERIK POS туралы білгім келеді.'));
	$v = @filemtime(__DIR__.'/assets/css/site.css').'-'.@filemtime(__DIR__.'/assets/js/site.js');

	// 3D сурет: файлы бар болса ғана шығады
	function obj3d($n, $cls = '', $alt = '') {
		$f = '/assets/img/3d/'.$n.'.webp';
		if (!is_file(ROOT.$f)) $f = '/assets/img/3d/'.$n.'.png';
		if (!is_file(ROOT.$f)) return '';
		return '<img class="o3d '.$cls.'" src="'.$f.'?v='.@filemtime(ROOT.$f).'" alt="'.e($alt).'" loading="lazy" decoding="async">';
	}

	// Қыс маусымы ма (block/head.php body-ге snow класын қояды, қарды site.js жаудырады)
	$snow = $s['snow'] === 'on' || ($s['snow'] === 'auto' && in_array((int)date('n'), [12, 1, 2], true));

	// Бұрыштағы видео: assets/video/intro_kz.mp4 (тілге сай) не ортақ intro.mp4. Файл жоқ болса, терезе шықпайды.
	// Қосымша: intro.jpg = мұқаба, intro_prev.mp4 = бұрышта айналатын қысқа дыбыссыз нұсқа.
	function intro_file($name, $ext) {
		global $lang;
		foreach ([$name.'_'.$lang, $name] as $n) {
			$f = '/assets/video/'.$n.'.'.$ext;
			if (is_file(ROOT.$f)) return $f.'?v='.filemtime(ROOT.$f);
		}
		return '';
	}

	// Иконкалар (inline SVG, жіңішке Light стилі): config/icons.php, [viewBox, path].
	// config/icons_fa.php болса (Font Awesome Pro Light, лицензиялы, git-ке салынбайды), сондағысы басым.
	function icon($n) {
		static $i = null;
		if ($i === null) {
			$i = include ROOT.'/config/icons.php';
			if (is_file(ROOT.'/config/icons_fa.php')) $i = array_merge($i, (array)include ROOT.'/config/icons_fa.php');
		}
		if (!isset($i[$n])) return '';
		return '<svg class="ic" viewBox="'.$i[$n][0].'" fill="currentColor" aria-hidden="true"><path d="'.$i[$n][1].'"/></svg>';
	}

