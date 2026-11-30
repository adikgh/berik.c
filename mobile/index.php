<?
	include dirname(__DIR__).'/config.php';
	// Телефондағы касса (posm) сатылым беті. Баға: $mplan тарифі (config.php $plans), өзгерту үшін осы кілтті ауыстырыңыз.
	$mplan = 'start';
	$mp = $plans[array_search($mplan, array_column($plans, 'key'))];
	$page = [
		'id'    => 'mobile',
		'title' => w('Телефондағы касса: компьютерсіз сату | BERIK POS'),
		'desc'  => w('BERIK POS телефондағы касса: моноблок пен компьютер керек емес. Тапсырыс, төлем, ауысым, доставка және есептер бір телефонда.'),
	];
	$cta_h = w('Кассаны телефоныңызда бүгін ашыңыз');
	$su = '/signup/?plan='.$mplan.'&from=mobile';
	include ROOT.'/block/head.php';
	include ROOT.'/block/header.php';
?>
<main>
<section class="ph">
	<div class="wrap ph_split ph_mob">
		<div>
			<div class="crumb rv"><a href="/"><?=we('Басты бет')?></a><span>/</span><span><?=we('Телефондағы касса')?></span></div>
			<h1 class="rv"><?=we('Компьютер керек емес. Касса телефоныңызда')?></h1>
			<p class="lead rv"><?=we('Моноблок, компьютер не POS-терминал сатып алмай-ақ сата бастаңыз. Тапсырыс, төлем, ауысым және доставка бір телефонда, есептер админде.')?></p>
			<div class="hero_btn rv">
				<a class="btn btn_lg" href="<?=e($su)?>"><?=we('Тегін бастау')?><?=icon('arrow')?></a>
				<a class="btn btn_lg btn_soft" href="<?=e($wa_link)?>" target="_blank" rel="noopener"><?=icon('wa')?>WhatsApp</a>
			</div>
			<p class="dl_meta rv"><span><b class="g"><?=wf('%s ₸ айына', $mp['price'])?></b> · <?=wf('алғашқы %d күн тегін, карта керек емес', $s['trial'])?></span></p>
		</div>
		<div class="rv"><? include ROOT.'/block/mpos.php' ?></div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec_h rv">
			<h2><?=we('Кімге ыңғайлы')?></h2>
			<p><?=we('Кассаға орын да, ақша да аз болса, бар телефонның өзі жетеді')?></p>
		</div>
		<div class="feat">
			<? foreach ([
				['cup', w('Кофейня мен шағын нүкте'), w('Сауда орталығындағы шағын нүкте, кофе-точка, шай үйі.')],
				['bike', w('Тек доставка'), w('Залы жоқ кухня: тапсырысты телефоннан қабылдап, курьерге бересіз.')],
				['store', w('Жаңа ашылған кафе'), w('Жабдыққа ақша салмай бастап, сатылым өскенде компьютер қосасыз.')],
				['map', w('Фудтрак пен көшпелі сауда'), w('Жәрмеңке, фестиваль, пляж: розетка мен үстел керек емес.')],
			] as $f): ?>
			<div class="ft rv"><span class="ft_i"><?=icon($f[0])?></span><h3><?=e($f[1])?></h3><p><?=e($f[2])?></p></div>
			<? endforeach ?>
		</div>
	</div>
</section>

<section class="sec sec_soft">
	<div class="wrap">
		<div class="split">
			<div class="split_t rv">
				<span class="eyebrow"><?=we('Бастау шығыны')?></span>
				<h2><?=we('Жабдыққа ақша жұмсамайсыз')?></h2>
				<p><?=we('Касса браузерде ашылады, қосымша жүктеу де, орнату да керек емес. Сілтемені ашасыз, PIN жазасыз, сатасыз.')?></p>
			</div>
			<div class="box rv">
				<div class="box_h"><b><?=we('Не керек')?></b></div>
				<ul class="chk chk_t">
					<li><?=icon('check')?><?=we('Android не iPhone телефон')?></li>
					<li><?=icon('check')?><?=we('Мобильді интернет не Wi-Fi')?></li>
					<li><?=icon('check')?><?=we('Мәзіріңіз, енгізуге көмектесеміз')?></li>
					<li class="off"><?=icon('x')?><?=we('Моноблок, компьютер, POS-терминал')?></li>
					<li class="off"><?=icon('x')?><?=we('Программа орнату, техник шақыру')?></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec_h rv">
			<h2><?=we('Үлкен кассадағының бәрі қолыңызда')?></h2>
			<p><?=we('Телефонға ықшамдалған, бірақ мүмкіндігі қысқармаған касса')?></p>
		</div>
		<div class="feat feat3">
			<? foreach ([
				['cash', w('Тапсырыс бірнеше басумен'), w('Санат, тағам, «Сақтау». Каталог екі бағанмен, іздеу саусақтың астында.')],
				['coin', w('Кез келген төлем'), w('Қолма-қол, Kaspi QR, аударым, аралас төлем және предоплата.')],
				['bike', w('Доставка мен өзі алып кету'), w('Мекенжай, аймақ, жеткізу уақыты. Курьер өз қосымшасында көреді.')],
				['user', w('Клиент базасы'), w('Нөмір жазсаңыз, клиенттің мекенжайы мен тапсырыстары шығады.')],
				['lock', w('Кассирге PIN'), w('Әр кассир өз PIN кодымен кіреді, ауысымды ашып-жабады.')],
				['chart', w('Есептер админде'), w('Түсім, чек, көп сатылғандар. Иесі кез келген жерден көреді.')],
			] as $f): ?>
			<div class="ft rv"><span class="ft_i"><?=icon($f[0])?></span><h3><?=e($f[1])?></h3><p><?=e($f[2])?></p></div>
			<? endforeach ?>
		</div>
	</div>
</section>

<section class="sec sec_soft" id="setup">
	<div class="wrap">
		<div class="sec_h rv">
			<h2><?=we('Бүгін сата бастайсыз')?></h2>
			<p><?=we('Тіркелуден бірінші чекке дейін шамамен 15 минут')?></p>
		</div>
		<ol class="steps">
			<li class="rv"><span class="tk">01</span><b><?=we('Тіркелесіз')?></b><small><?=we('Компания мен касса 2 минутта ашылады')?></small></li>
			<li class="rv"><span class="tk">02</span><b><?=we('Мәзір енгізесіз')?></b><small><?=we('Тағам мен баға, қаласаңыз өзіміз енгіземіз')?></small></li>
			<li class="rv"><span class="tk">03</span><b><?=we('Телефоннан ашасыз')?></b><small><?=we('Кассаның сілтемесін береміз, басты экранға қоясыз')?></small></li>
			<li class="rv"><span class="tk">04</span><b><?=we('Сатасыз')?></b><small><?=we('PIN-мен кіріп, ауысым ашасыз')?></small></li>
		</ol>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="split">
			<div class="split_t rv">
				<span class="eyebrow"><?=we('Баға')?></span>
				<h2><?=wf('%s ₸ айына', $mp['price'])?></h2>
				<p><?=wf('Алғашқы %d күн тегін, карта керек емес. Сынақ біткен соң төлесеңіз, барлық мәзір, тапсырыс пен клиент сақталады.', $s['trial'])?></p>
				<div class="hero_btn"><a class="btn btn_lg" href="<?=e($su)?>"><?=we('Тегін бастау')?><?=icon('arrow')?></a></div>
			</div>
			<div class="box rv">
				<div class="box_h"><b><?=we('Бағаға кіреді')?></b></div>
				<ul class="chk chk_t">
					<li><?=icon('check')?><?=we('Телефондағы касса')?></li>
					<li><?=icon('check')?><?=we('Админ, мәзір, есептер')?></li>
					<li><?=icon('check')?><?=we('Раздача және курьер')?></li>
					<li><?=icon('check')?><?=we('QR мәзір, онлайн тапсырыс')?></li>
					<li><?=icon('check')?><?=we('Мәзірді енгізуге көмектесеміз')?></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="sec sec_soft">
	<div class="wrap wrap_n">
		<div class="sec_h rv"><h2><?=we('Сұрақтар')?></h2></div>
		<div class="faq rv">
			<details><summary><?=we('Қандай телефон керек?')?><?=icon('down')?></summary><p><?=we('Соңғы 4–5 жылда шыққан кез келген Android не iPhone. Касса Chrome не Safari браузерінде ашылады, қосымша жүктеу керек емес.')?></p></details>
			<details><summary><?=we('Интернет керек пе?')?><?=icon('down')?></summary><p><?=we('Иә, телефондағы касса интернетпен жұмыс істейді. Мобильді интернет жетеді.')?></p></details>
			<details><summary><?=we('Чек басуға бола ма?')?><?=icon('down')?></summary><p><?=we('Телефондағы касса чек баспайды, тапсырыс пен төлем жүйеде сақталады. Чек принтері керек болса, компьютерге не Windows программасына ауысасыз, деректер сол күйі қалады.')?></p></details>
			<details><summary><?=we('Бірнеше телефоннан сатуға бола ма?')?><?=icon('down')?></summary><p><?=we('Иә. Әр кассир өз телефонынан өз PIN кодымен кіреді, барлық тапсырыс бір жерге жиналады.')?></p></details>
			<details><summary><?=we('Кейін компьютерге ауысуға бола ма?')?><?=icon('down')?></summary><p><?=we('Иә. Мәзір, клиенттер мен есептер сол аккаунтта қалады, тек кассаны компьютерден ашасыз.')?></p></details>
		</div>
	</div>
</section>

<? include ROOT.'/block/cta.php' ?>
</main>
<? include ROOT.'/block/footer.php' ?>
