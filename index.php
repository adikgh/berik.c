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
				<a class="btn btn_lg btn_soft" href="<?=e($wa_link)?>" target="_blank" rel="noopener"><?=icon('wa')?>WhatsApp</a>
			</div>
			<p class="hero_n"><?=wf('%d күн тегін · карта керек емес', $s['trial'])?></p>
		</div>
	</div>
</section>

<? include ROOT.'/block/flow.php' ?>

<!-- Бұрын / кейін -->
<section class="sec" id="why">
	<div class="wrap two">
		<div class="sec_h rv">
			<h2><?=we('Тапсырыс көбейгенде WhatsApp пен дәптер жетпейді')?></h2>
			<p><?=we('Бір күндік жұмыс, BERIK POS-қа дейін және кейін')?></p>
		</div>
		<div class="led rv">
			<div class="led_h"><span><?=we('Бұрын')?></span><span><?=we('BERIK POS-пен')?></span></div>
			<? foreach ([
				[w('Тапсырыс чатта жоғалып кетеді'), w('Әр тапсырыс нөмірімен, уақытымен сақталады')],
				[w('Аспаз қай тапсырыс бірінші екенін білмейді'), w('Кухня экранында кезекпен шығады')],
				[w('Курьер қайда, қашан жетеді, белгісіз'), w('Курьердің тапсырыстары мен күндік есебі көрінеді')],
				[w('Кешке касса санағанда ақша сәйкес келмейді'), w('Ауысым жабылғанда касса өзі есептеледі')],
				[w('Складта не қалғанын ешкім білмейді'), w('Накладной, қалдық және өзіндік құн бір жерде')],
			] as $r): ?>
			<div class="led_r"><span><?=e($r[0])?></span><b><?=icon('check')?><?=e($r[1])?></b></div>
			<? endforeach ?>
		</div>
	</div>
</section>

<!-- Өзіндік құн: бір бургердің ақшасы қайда кетеді -->
<section class="sec sec_soft" id="money">
	<div class="wrap split">
		<div class="split_t rv">
			<h2><?=we('Қай тағам табыс әкелетінін білесіз')?></h2>
			<p><?=we('Тағам құрамын бір рет енгізесіз. Накладной бойынша шикізат бағасы өзгерсе, өзіндік құн да қайта есептеледі.')?></p>
			<ul class="chk"><li><?=icon('check')?><?=we('Накладной фотодан не Excel-ден')?></li><li><?=icon('check')?><?=we('Склад қалдығы нақты уақытта')?></li><li><?=icon('check')?><?=we('Әр тағамның маржасы мен ABC тобы')?></li></ul>
			<a class="lnk" href="/cafe/#cost"><?=we('Өзіндік құн қалай есептеледі')?><?=icon('arrow')?></a>
		</div>
		<div class="cst rv">
			<div class="cst_h"><img src="/assets/img/dish/dabl.webp" alt="" width="320" height="320" loading="lazy"><div><b><?=we('Чизбургер')?></b><small><?=we('Сату бағасы')?></small><strong>1 900 ₸</strong></div></div>
			<div class="cst_b" aria-hidden="true"><i style="flex:420"></i><i style="flex:110"></i><i style="flex:90"></i><i style="flex:75"></i><i style="flex:65"></i><i class="on" style="flex:1140"></i></div>
			<div class="cst_l">
				<p><span><?=we('Сиыр котлеті')?>, 120 <?=we('г')?></span><b>420 ₸</b></p>
				<p><span><?=we('Булочка')?></span><b>110 ₸</b></p>
				<p><span><?=we('Чеддер')?>, 20 <?=we('г')?></span><b>90 ₸</b></p>
				<p><span><?=we('Соус, көкөніс')?></span><b>75 ₸</b></p>
				<p><span><?=we('Қорап, салфетка')?></span><b>65 ₸</b></p>
				<p class="cst_t"><span><?=we('Пайда')?> · 60%</span><b>1 140 ₸</b></p>
			</div>
			<p class="note"><?=we('Мысал. Сандар сіздің бағаларыңызбен есептеледі')?></p>
		</div>
	</div>
</section>

<!-- Windows программасы -->
<section class="sec" id="win">
	<div class="wrap split split_w split_r">
		<div class="split_t rv">
			<h2><?=we('Интернет өшсе де касса сата береді')?></h2>
			<p><?=we('Кассаны компьютерге орнатасыз. Тапсырыс сол жерде сақталады, интернет болса бірден серверге кетеді, болмаса қосылғанда өзі жібереді.')?></p>
			<ul class="chk">
				<li><?=icon('check')?><?=we('Чек диалогсыз, «Сақтау» басылған сәтте')?></li>
				<li><?=icon('check')?><?=we('Кухня чегі аспаздың жеке принтеріне')?></li>
				<li><?=icon('check')?><?=we('Өзі жаңарады, баптау админнен өзі келеді')?></li>
				<li><?=icon('check')?><?=we('Кез келген экранға бейімделеді, Windows 7-де де жұмыс істейді')?></li>
			</ul>
			<div class="hero_btn">
				<a class="btn" href="/app/dl.php" rel="nofollow"><?=icon('dl')?><?=we('Жүктеу')?></a>
				<a class="lnk" href="/app/"><?=we('Программа туралы')?><?=icon('arrow')?></a>
			</div>
		</div>
		<div class="rv"><? $win_o = true; include ROOT.'/block/win.php' ?></div>
	</div>
</section>

<!-- Мекеме түрі -->
<section class="sec sec_t0" id="who">
	<div class="wrap">
		<div class="sec_h rv">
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
				<span class="fmt_a"><?=obj3d($f[0], 'fmt_o')?></span>
				<b><?=e($f[1])?></b>
				<small><?=e($f[2])?></small>
				<ul><? foreach ($f[3] as $x): ?><li><?=e($x)?></li><? endforeach ?></ul>
				<span class="fmt_f"><?=wf('%s тарифі', $f[4])?><?=icon('arrow')?></span>
			</a>
			<? endforeach ?>
		</div>
	</div>
</section>

<!-- Мүмкіндіктер (қысқа) -->
<section class="sec sec_t0" id="features">
	<div class="wrap">
		<div class="sec_h rv">
			<h2><?=we('Күнделікті жұмысқа керектің бәрі')?></h2>
			<p><?=we('Артық күрделілігі жоқ, 5 тілде')?></p>
		</div>
		<div class="feat">
			<? foreach ([
				['map', w('Жеткізу аймақтары'), w('Қала аймақтарға бөлінеді, әрқайсысына өз бағасы. Аймақ таңдалса, ақысы чекке өзі қосылады.')],
				['clock', w('Алдын ала тапсырыс'), w('Ертеңге не белгілі уақытқа қабылдаңыз. Уақыты келгенде кухняға түседі.')],
				['box', w('Склад және накладной'), w('Накладнойды фотодан енгізесіз, сатылғанда шикізат қалдықтан өзі шегеріледі.')],
				['coin', w('Өзіндік құн'), w('Әр тағамның құрамы, өзіндік құны мен пайдасы. Қайсысы табыс әкелетінін білесіз.')],
				['chart', w('ОПиУ, РНП, ABC'), w('Күн, апта, ай, жыл бойынша түсім, шығын, пайда және қай тағам A тобында.')],
				['gift', w('Акция мен кэшбэк'), w('Пайыздық жеңілдік, кэшбэк және әр N-ші тапсырысқа сыйлық.')],
				['wifi', w('Интернетсіз касса'), w('Windows программасы интернет өшсе де сата береді, қосылғанда өзі жібереді.')],
				['spark', w('ЖИ көмекшісі'), w('Мәзірді, сет құрамын және накладнойды фотодан өзі толтырады.')],
				['table', w('Зал мен үстелдер'), w('Кассада үстелдер торы: ашық тапсырысы барлары түспен белгіленеді. Үстел нөмірі чекте, кухняда және QR мәзірде.')],
				['cup', w('Қызмет көрсету пайызы'), w('Залдағы тапсырысқа сервис пайызы өзі қосылады, кассир қажет болса бір басумен алып тастайды.')],
				['store', w('Бірнеше точка'), w('Әр точкаға өз мәзірі, бизнес түрі және тапсырыс түрлері. Заказ нөмірі бөлек не ортақ.')],
				['layers', w('Бизнес түріне сай баптау'), w('Суши, кафе, пиццерия, фудкорт, кондитер және тағы 6 түр. Түрін таңдасаңыз, баптау соған сай келеді.')],
			] as $f): ?>
			<div class="ft rv"><span class="ft_i"><?=icon($f[0])?></span><h3><?=e($f[1])?></h3><p><?=e($f[2])?></p></div>
			<? endforeach ?>
		</div>
		<div class="more rv"><a class="lnk" href="/features/"><?=we('Барлық мүмкіндіктер')?><?=icon('arrow')?></a></div>
	</div>
</section>

<!-- Тарифтер -->
<section class="sec sec_soft" id="price">
	<div class="wrap">
		<div class="sec_h rv">
			<h2><?=we('Тарифтер')?></h2>
			<p><?=we('Ұзақ мерзімге төлесеңіз, қосымша тегін ай аласыз')?></p>
		</div>
		<? include ROOT.'/block/plans.php' ?>
		<div class="more rv"><a class="lnk" href="/price/"><?=we('Тарифтерді салыстыру')?><?=icon('arrow')?></a></div>
	</div>
</section>

<!-- Қалай бастаймыз -->
<section class="sec" id="steps">
	<div class="wrap">
		<div class="sec_h rv">
			<h2><?=we('Қалай бастайсыз')?></h2>
			<p><?=we('Тіркелу 2 минут, мәзірді енгізу бір кеш')?></p>
		</div>
		<ol class="steps">
			<li class="rv"><span class="tk">1</span><b><?=we('Тіркелесіз')?></b><small><?=we('Компания атауы, қала, телефон және пароль')?></small></li>
			<li class="rv"><span class="tk">2</span><b><?=we('Мәзірді енгізесіз')?></b><small><?=we('Қолмен не фотодан ЖИ арқылы')?></small></li>
			<li class="rv"><span class="tk">3</span><b><?=we('Қызметкер қосасыз')?></b><small><?=we('Кассир, аспаз, курьерге кіру береді')?></small></li>
			<li class="rv"><span class="tk">4</span><b><?=we('Сата бастайсыз')?></b><small><?=we('Бірінші тапсырыс кассадан')?></small></li>
		</ol>
		<div class="help rv">
			<div class="help_h">
				<h3><?=we('Іске қосуға көмектесеміз')?></h3>
				<p><?=we('Бірінші аптада жалғыз қалмайсыз. Сұрағыңызды WhatsApp-қа жазасыз')?></p>
				<a class="btn btn_soft" href="<?=e($wa_link)?>" target="_blank" rel="noopener"><?=icon('wa')?>WhatsApp</a>
			</div>
			<ul class="help_l">
				<li><b><?=we('Мәзірді енгізіп береміз')?></b><small><?=we('Фото, PDF не Instagram-нан')?></small></li>
				<li><b><?=we('Принтерді баптаймыз')?></b><small><?=we('Чек пен кухня принтері, қашықтан')?></small></li>
				<li><b><?=we('Қызметкерді үйретеміз')?></b><small><?=we('Кассир, аспаз, курьер')?></small></li>
				<li><b><?=we('Админде «Жұмысты бастау» тізімі')?></b><small><?=we('Не істеу керегін қадаммен көрсетеді')?></small></li>
			</ul>
		</div>
	</div>
</section>

<!-- FAQ -->
<section class="sec sec_soft" id="faq">
	<div class="wrap two">
		<div class="sec_h rv"><h2><?=we('Жиі қойылатын сұрақтар')?></h2><p><a class="lnk" href="<?=e($wa_link)?>" target="_blank" rel="noopener"><?=icon('wa')?><?=we('Басқа сұрақ болса, жазыңыз')?></a></p></div>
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

<!-- Не жаңа: соңғы 4-і ашық, қалғаны жабық тізімде -->
<section class="sec" id="news">
	<div class="wrap two">
		<div class="sec_h rv">
			<h2><?=we('Не жаңа')?></h2>
			<p><?=we('Жүйе әр апта жаңарады, жаңасы сізге өзі келеді')?></p>
		</div>
		<? $nw = news_list(); $nw_li = function ($n) { ?>
			<li><time><?=$n[0]?></time><div><b><?=e($n[1])?></b><small><?=e($n[2])?></small></div><? if ($n[3]): ?><a href="<?=$n[3]?>" aria-label="<?=e($n[1])?>"><?=icon('arrow')?></a><? endif ?></li>
		<? } ?>
		<div class="rv">
			<ol class="news"><? foreach (array_slice($nw, 0, 4) as $n) $nw_li($n) ?></ol>
			<? if (count($nw) > 4): ?><details class="news_d"><summary><?=we('Бұрынғы жаңартулар')?><?=icon('down')?></summary><ol class="news"><? foreach (array_slice($nw, 4) as $n) $nw_li($n) ?></ol></details><? endif ?>
		</div>
	</div>
</section>

<? include ROOT.'/block/cta.php' ?>
</main>
<? include ROOT.'/block/footer.php' ?>
