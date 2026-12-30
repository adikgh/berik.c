<?
	include __DIR__.'/config.php';
	$page = [
		'id'    => 'home',
		'title' => w('BERIK POS | Кафе мен доставкаға арналған касса жүйесі'),
		'og'    => w('BERIK POS: тапсырыстан курьерге дейін бір жүйеде'),
		'desc'  => wf('Касса, кухня, раздача, курьер және админ бір жүйеде. Склад, өзіндік құн, QR мәзір, есептер. %d күн тегін, өзіңіз тіркелесіз.', $s['trial']),
	];
	include ROOT.'/block/head.php';
	include ROOT.'/block/header.php';
	$news = news_list();
?>
<main>

<!-- Hero: кафе үстеліндегі касса, экраны HTML (block/heroscr.php) -->
<section class="hero" id="hero">
	<div class="hero_pic">
		<picture><source media="(max-width:1100px)" srcset="/assets/img/hero/counter_m.webp" width="936" height="740"><img src="/assets/img/hero/counter.webp" width="1536" height="864" alt="<?=we('Кафе үстеліндегі BERIK POS кассасы')?>" fetchpriority="high"></picture>
		<? include ROOT.'/block/heroscr.php' ?>
	</div>
	<div class="wrap">
		<div class="hero_txt">
			<h1><?=we('Кафе мен доставкаға арналған касса')?></h1>
			<p class="lead"><?=we('Касса, кухня, курьер және есеп бір жүйеде. Тапсырыс жоғалмайды, кешке ақша өзі есептеледі.')?></p>
			<div class="hero_btn">
				<a class="btn btn_lg" href="/signup/"><?=we('Тегін бастау')?><?=icon('arrow')?></a>
				<a class="btn btn_lg btn_inv" href="<?=e($wa_link)?>" target="_blank" rel="noopener"><?=icon('wa')?>WhatsApp</a>
			</div>
			<p class="hero_n"><?=wf('%d күн тегін · карта керек емес', $s['trial'])?></p>
		</div>
	</div>
</section>

<!-- №248 тапсырысының бес экраны -->
<section class="sec sec_way" id="flow">
	<div class="wrap">
		<div class="sh rv">
			<h2><?=we('Бір тапсырыстың жолы')?></h2>
			<p><?=we('Бес экран бір-бірімен байланысқан, бәрі өзі жаңарады')?></p>
		</div>
	</div>
	<!-- .way биіктігін site.js береді: сахна экранда тұрады, скролл бес экранды ауыстырады -->
	<div class="way" id="way"><div class="wrap wrap_w way_in"><? include ROOT.'/block/stage.php' ?></div></div>
</section>

<!-- Бұрын / қазір -->
<section class="sec" id="why">
	<div class="wrap side">
		<div class="sh rv">
			<h2><?=we('Тапсырыс көбейгенде WhatsApp пен дәптер жетпейді')?></h2>
			<p><?=we('Бір күндік жұмыс, BERIK POS-қа дейін және кейін')?></p>
		</div>
		<div class="ba rv">
			<div class="ba_h"><span><?=we('Бұрын')?></span><span><?=we('BERIK POS-пен')?></span></div>
			<? foreach ([
				[w('Тапсырыс чатта жоғалып кетеді'), w('Әр тапсырыс нөмірімен, уақытымен сақталады')],
				[w('Аспаз қай тапсырыс бірінші екенін білмейді'), w('Кухня экранында кезекпен шығады')],
				[w('Курьер қайда, қашан жетеді, белгісіз'), w('Курьердің тапсырыстары мен күндік есебі көрінеді')],
				[w('Кешке касса санағанда ақша сәйкес келмейді'), w('Ауысым жабылғанда касса өзі есептеледі')],
				[w('Складта не қалғанын ешкім білмейді'), w('Накладной, қалдық және өзіндік құн бір жерде')],
			] as $b): ?>
			<div class="ba_r"><span><?=icon('x')?><?=e($b[0])?></span><span><?=icon('check')?><?=e($b[1])?></span></div>
			<? endforeach ?>
		</div>
	</div>
</section>

<!-- Әр қызметкерге өз экраны -->
<section class="sec sec_t0" id="apps">
	<div class="wrap">
		<div class="sh rv">
			<h2><?=we('Әр қызметкерге өз экраны')?></h2>
			<p><?=we('Әркім тек өзіне керегін көреді. Кіру телефон нөмірімен, кассаға PIN кодпен')?></p>
		</div>
		<div class="roles rv">
			<? foreach ([
				['cash', w('Касса'), [w('Тапсырыс, төлем, чек'), w('Бірнеше касса қатары'), w('Ауысым ашу және жабу')]],
				['chef', w('Кухня'), [w('Тапсырыстар кезекпен'), w('Дайындалу уақыты'), w('Накладной фотодан')]],
				['box', w('Раздача'), [w('Дайын тапсырыстар'), w('Курьерге тағайындау'), w('Залға беру')]],
				['bike', w('Курьер'), [w('Телефонда тапсырыстар'), w('Мекенжай мен төлем түрі'), w('Күндік есеп')]],
				['chart', w('Админ'), [w('Мәзір, баға, стоп-лист'), w('Статистика, ОПиУ, РНП'), w('Қызметкерлер мен құқықтар')]],
				['qr', w('Клиент'), [w('QR мәзір'), w('Онлайн тапсырыс'), w('Кэшбэк пен сыйлық')]],
			] as $a): ?>
			<div class="role"><h3><?=icon($a[0])?><?=e($a[1])?></h3><ul><? foreach ($a[2] as $x): ?><li><?=e($x)?></li><? endforeach ?></ul></div>
			<? endforeach ?>
		</div>
	</div>
</section>

<!-- Иесі көретін сандар -->
<section class="sec sec_soft" id="money">
	<div class="wrap">
		<div class="sh rv">
			<h2><?=we('Ай соңында қанша қалғанын болжап отырмайсыз')?></h2>
			<p><?=we('Түсімнен таза пайдаға дейін, әр тағамның маржасымен бірге')?></p>
		</div>
		<div class="money">
			<div class="box rv">
				<div class="box_h"><b><?=we('ОПиУ, бір ай')?></b><small><?=we('Мысал есеп')?></small></div>
				<div class="wf">
					<? foreach ([
						[w('Түсім'), '12 480 000', 0, 100, 'in'],
						[w('Өзіндік құн'), '−4 742 400', 62, 38, ''],
						[w('Жалақы'), '−2 620 800', 41, 21, ''],
						[w('Жалға алу'), '−950 000', 33.4, 7.6, ''],
						[w('Басқа шығын'), '−1 171 200', 24, 9.4, ''],
						[w('Таза пайда'), '2 995 600', 0, 24, 'ok'],
					] as $r): ?>
					<div class="<?=$r[4]?>"><span><?=e($r[0])?></span><i><u style="left:<?=$r[2]?>%;width:<?=$r[3]?>%"></u></i><b><?=$r[1]?> ₸</b></div>
					<? endforeach ?>
				</div>
			</div>
			<div class="box rv">
				<div class="box_h"><b><?=we('Тағам маржасы')?></b><small><?=we('ABC тобы')?></small></div>
				<div class="mrg">
					<? foreach ([[w('Чизбургер'), 60, 'A'], [w('Дабл бургер'), 57, 'A'], [w('Лаваш тауық'), 52, 'B'], [w('Манты, 5 дана'), 44, 'B'], [w('Лағман'), 41, 'C']] as $r): ?>
					<div><span><?=e($r[0])?></span><b><?=$r[1]?>%</b><em class="tk"><?=$r[2]?></em></div>
					<? endforeach ?>
				</div>
				<a class="lnk" href="/cafe/#cost"><?=we('Өзіндік құн қалай есептеледі')?><?=icon('arrow')?></a>
			</div>
		</div>
	</div>
</section>

<!-- Windows программасы -->
<section class="sec sec_deep" id="win">
	<div class="wrap split split_win">
		<div class="split_t rv">
			<h2><?=we('Интернет өшсе де касса сата береді')?></h2>
			<p><?=we('Кассаны компьютерге орнатасыз. Тапсырыс сол жерде сақталады, интернет болса бірден серверге кетеді, болмаса қосылғанда өзі жібереді.')?></p>
			<ul class="chk">
				<li><?=icon('check')?><?=we('Чек диалогсыз, «Сақтау» басылған сәтте')?></li>
				<li><?=icon('check')?><?=we('Кухня чегі аспаздың жеке принтеріне')?></li>
				<li><?=icon('check')?><?=we('Кез келген экранға бейімделеді, Windows 7-де де жұмыс істейді')?></li>
			</ul>
			<div class="hero_btn">
				<a class="btn btn_lg btn_inv" href="/app/dl.php" rel="nofollow"><?=icon('dl')?><?=we('Жүктеу')?></a>
				<a class="btn btn_lg btn_ghost" href="/app/"><?=we('Программа туралы')?></a>
			</div>
		</div>
		<div class="rv"><? include ROOT.'/block/win.php' ?></div>
	</div>
</section>

<!-- Мүмкіндіктер (қысқа) -->
<section class="sec" id="features">
	<div class="wrap">
		<div class="sh sh_l rv">
			<div><h2><?=we('Күнделікті жұмысқа керектің бәрі')?></h2></div>
			<a class="lnk" href="/features/"><?=we('Барлық мүмкіндіктер')?><?=icon('arrow')?></a>
		</div>
		<div class="fl">
			<? foreach ([
				['table', w('Зал мен үстелдер'), w('Кассада үстелдер торы: ашық тапсырысы барлары түспен белгіленеді. Үстел нөмірі чекте, кухняда және QR мәзірде.')],
				['map', w('Жеткізу аймақтары'), w('Қала аймақтарға бөлінеді, әрқайсысына өз бағасы. Аймақ таңдалса, ақысы чекке өзі қосылады.')],
				['box', w('Склад және накладной'), w('Накладнойды фотодан енгізесіз, сатылғанда шикізат қалдықтан өзі шегеріледі.')],
				['clock', w('Алдын ала тапсырыс'), w('Ертеңге не белгілі уақытқа қабылдаңыз. Уақыты келгенде кухняға түседі.')],
				['percent', w('Қызмет көрсету пайызы'), w('Залдағы тапсырысқа сервис пайызы өзі қосылады, кассир қажет болса бір басумен алып тастайды.')],
				['gift', w('Акция мен кэшбэк'), w('Пайыздық жеңілдік, кэшбэк және әр N-ші тапсырысқа сыйлық.')],
				['store', w('Бірнеше точка'), w('Әр точкаға өз мәзірі, бизнес түрі және тапсырыс түрлері. Заказ нөмірі бөлек не ортақ.')],
				['layers', w('Бизнес түріне сай баптау'), w('Суши, кафе, пиццерия, фудкорт, кондитер және тағы 6 түр. Түрін таңдасаңыз, баптау соған сай келеді.')],
				['spark', w('ЖИ көмекшісі'), w('Мәзірді, сет құрамын және накладнойды фотодан өзі толтырады.')],
			] as $f): ?>
			<div class="fi rv"><h3><?=icon($f[0])?><?=e($f[1])?></h3><p><?=e($f[2])?></p></div>
			<? endforeach ?>
		</div>
	</div>
</section>

<!-- Мекеме түрі -->
<section class="sec sec_soft" id="who">
	<div class="wrap">
		<div class="sh rv">
			<h2><?=we('Сіздің мекемеңізге қалай келеді')?></h2>
			<p><?=we('Бір жүйе, бірақ әр форматта басқа модульдер алдыңғы орында')?></p>
		</div>
		<div class="fmt">
			<? foreach ([
				['bag', w('Доставка'), w('Курьер мен ақша бақылауда'), [w('Жеткізу аймақтары'), w('Курьер қосымшасы, 2GIS маршрут'), w('Курьердің күндік есебі')], 'Start', '/courier/'],
				['lagman', w('Кафе мен асхана'), w('Зал, кухня және өзіндік құн'), [w('Зал мен үстелдер'), w('Склад, накладной, себес'), w('Ауысым есебі')], 'Pro', '/cafe/'],
				['burger', w('Фастфуд'), w('Кезек жылдам жүруі керек'), [w('Бірнеше касса қатары'), w('Кухня экраны мен принтері'), w('Стоп-лист')], 'Pro', '/signup/?plan=pro'],
				['coffee', w('Кофейня'), w('Клиент қайта келсін'), [w('Жылдам касса'), w('QR мәзір'), w('Кэшбэк, әр N-ші тапсырысқа сыйлық')], 'Pro', '/signup/?plan=pro'],
			] as $f): ?>
			<a class="fmt_c rv" href="<?=$f[5]?>">
				<div>
					<h3><?=e($f[1])?></h3>
					<small><?=e($f[2])?></small>
					<ul><? foreach ($f[3] as $x): ?><li><?=icon('check')?><?=e($x)?></li><? endforeach ?></ul>
					<span class="lnk"><?=$f[4]?><?=icon('arrow')?></span>
				</div>
				<?=obj3d($f[0], 'fmt_o')?>
			</a>
			<? endforeach ?>
		</div>
	</div>
</section>

<!-- Тарифтер -->
<section class="sec" id="price">
	<div class="wrap">
		<div class="sh sh_l rv">
			<div><h2><?=we('Тарифтер')?></h2><p><?=wf('Алғашқы %d күн бәрі тегін. Сосын мерзімі ұзақ болса, сыйлық айы көп', $s['trial'])?></p></div>
			<a class="lnk" href="/price/"><?=we('Тарифтерді салыстыру')?><?=icon('arrow')?></a>
		</div>
		<? include ROOT.'/block/plans.php' ?>
	</div>
</section>

<!-- Қалай бастаймыз -->
<section class="sec sec_soft" id="steps">
	<div class="wrap">
		<div class="sh rv">
			<h2><?=we('Қалай бастайсыз')?></h2>
			<p><?=we('Тіркелу 2 минут, мәзірді енгізу бір кеш')?></p>
		</div>
		<div class="begin">
			<ol class="steps rv">
				<li><b><?=we('Тіркелесіз')?></b><small><?=we('Компания атауы, қала, телефон және пароль')?></small></li>
				<li><b><?=we('Мәзірді енгізесіз')?></b><small><?=we('Қолмен не фотодан ЖИ арқылы')?></small></li>
				<li><b><?=we('Қызметкер қосасыз')?></b><small><?=we('Кассир, аспаз, курьерге кіру береді')?></small></li>
				<li><b><?=we('Сата бастайсыз')?></b><small><?=we('Бірінші тапсырыс кассадан')?></small></li>
			</ol>
			<div class="help rv">
				<h3><?=we('Іске қосуға көмектесеміз')?></h3>
				<p><?=we('Бірінші аптада жалғыз қалмайсыз. Сұрағыңызды WhatsApp-қа жазасыз')?></p>
				<ul>
					<li><b><?=we('Мәзірді енгізіп береміз')?></b><small><?=we('Фото, PDF не Instagram-нан')?></small></li>
					<li><b><?=we('Принтерді баптаймыз')?></b><small><?=we('Чек пен кухня принтері, қашықтан')?></small></li>
					<li><b><?=we('Қызметкерді үйретеміз')?></b><small><?=we('Кассир, аспаз, курьер')?></small></li>
				</ul>
				<a class="btn btn_line" href="<?=e($wa_link)?>" target="_blank" rel="noopener"><?=icon('wa')?>WhatsApp</a>
			</div>
		</div>
	</div>
</section>

<!-- Не жаңа -->
<section class="sec" id="news">
	<div class="wrap side">
		<div class="sh rv">
			<h2><?=we('Не жаңа')?></h2>
			<p><?=we('Жүйе әр апта жаңарады, жаңасы сізге өзі келеді')?></p>
		</div>
		<div class="rv">
			<? foreach (array_filter([array_slice($news, 0, 4), array_slice($news, 4)]) as $k => $part): ?>
			<? if ($k): ?><details class="news_m"><summary><?=we('Бұрынғы жаңартулар')?><?=icon('down')?></summary><? endif ?>
			<ol class="news">
				<? foreach ($part as $n): ?>
				<li><time><?=$n[0]?></time><div><b><? if ($n[3]): ?><a href="<?=e($n[3])?>"><?=e($n[1])?></a><? else: ?><?=e($n[1])?><? endif ?></b><small><?=e($n[2])?></small></div></li>
				<? endforeach ?>
			</ol>
			<? if ($k): ?></details><? endif ?>
			<? endforeach ?>
		</div>
	</div>
</section>

<!-- FAQ -->
<section class="sec sec_t0" id="faq">
	<div class="wrap side">
		<div class="sh rv"><h2><?=we('Жиі қойылатын сұрақтар')?></h2><p><a class="lnk" href="<?=e($wa_link)?>" target="_blank" rel="noopener"><?=we('Басқа сұрақ болса, WhatsApp-қа жазыңыз')?></a></p></div>
		<div class="faq rv">
			<details><summary><?=we('Қандай құрылғы керек?')?><?=icon('down')?></summary><p><?=we('Интернеті бар кез келген компьютер, планшет не моноблок. Курьер өз телефонынан жұмыс істейді. Касса браузерде ашылады, ал интернетсіз жұмыс керек болса Windows программасын орнатасыз.')?></p></details>
			<details><summary><?=we('Іске қосу қанша уақыт алады?')?><?=icon('down')?></summary><p><?=we('Тіркелу 2 минут. Мәзірді қолмен енгізу бір кеш алады, фото не PDF-тен ЖИ бірнеше минутта толтырады. Қаласаңыз, өзіміз енгізіп береміз.')?></p></details>
			<details><summary><?=we('Интернет өшіп қалса не болады?')?><?=icon('down')?></summary><p><?=we('Деректер серверде сақталады, ештеңе жоғалмайды. Pro тарифінде Windows-қа арналған офлайн касса бар: интернетсіз сата береді, байланыс қалпына келгенде тапсырыстарды өзі жібереді.')?> <a class="lnk" href="/app/"><?=we('Программа туралы')?></a></p></details>
			<details><summary><?=we('Чек принтері қосыла ма?')?><?=icon('down')?></summary><p><?=we('Чек пен кухня тапсырысы кәдімгі чек принтерінен басылады. Чектің түрін админде өзіңіз баптайсыз.')?></p></details>
			<details><summary><?=we('Бірнеше филиалды бір жерден басқаруға бола ма?')?><?=icon('down')?></summary><p><?=we('Иә, Max тарифінде. Әр точканың өз кассасы, мәзірі, бизнес түрі мен есебі болады, заказ нөмірі бөлек не ортақ. Сіз бәрін бір жерден көресіз.')?></p></details>
			<details><summary><?=we('Тегін кезеңнен кейін не болады?')?><?=icon('down')?></summary><p><?=wf('%d күннен кейін ыңғайлы тарифті таңдап, Kaspi арқылы төлейсіз. Төлемесеңіз, деректеріңіз сақталады, бірақ жүйе ескерту көрсетеді.', $s['trial'])?></p></details>
			<details><summary><?=we('Жүйеден кетсем, деректерім не болады?')?><?=icon('down')?></summary><p><?=we('Деректер сіздікі. Жазылымды тоқтатсаңыз да мәзір, тапсырыстар мен есептер өшірілмейді, қайта төлесеңіз сол күйінде ашылады.')?></p></details>
			<details><summary><?=we('Шақыру коды деген не?')?><?=icon('down')?></summary><p><?=we('Сізді біреу шақырса, сілтемедегі код тіркелу формасына өзі жазылады. Шақырған адам сіз төлеген айлардан бонус алады.')?></p></details>
		</div>
	</div>
</section>

<? include ROOT.'/block/cta.php' ?>
</main>
<? include ROOT.'/block/footer.php' ?>
