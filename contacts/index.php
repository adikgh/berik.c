<?
	include dirname(__DIR__).'/config.php';
	$page = [
		'id'    => 'contacts',
		'title' => w('Байланыс | BERIK POS'),
		'desc'  => w('BERIK POS-пен байланыс: WhatsApp, телефон. Тіркелуге, мәзірді енгізуге және баптауға көмектесеміз.'),
	];
	include ROOT.'/block/head.php';
	include ROOT.'/block/header.php';
?>
<main>
<section class="ph ph_cont">
	<div class="wrap ph_split">
		<div>
			<div class="crumb rv"><a href="/"><?=we('Басты бет')?></a><span>/</span><span><?=we('Байланыс')?></span></div>
			<h1 class="rv"><?=we('Сұрағыңыз болса, жазыңыз')?></h1>
			<p class="lead rv"><?=we('Тіркелуге, мәзірді енгізуге, принтер мен кассаны баптауға көмектесеміз. Әдетте WhatsApp-қа 15 минут ішінде жауап береміз.')?></p>
			<div class="hero_btn rv"><a class="btn btn_lg" href="<?=e($wa_link)?>" target="_blank" rel="noopener"><?=icon('wa')?><?=we('WhatsApp-қа жазу')?></a></div>
			<div class="cont rv">
				<a href="tel:+<?=e($s['wa'])?>"><small><?=we('Телефон')?></small><b><?=e($s['phone'])?></b></a>
				<? if ($s['tg']): ?><a href="https://t.me/<?=e($s['tg'])?>" target="_blank" rel="noopener"><small>Telegram</small><b>@<?=e($s['tg'])?></b></a><? endif ?>
				<? if ($s['email']): ?><a href="mailto:<?=e($s['email'])?>"><small>Email</small><b><?=e($s['email'])?></b></a><? endif ?>
				<a href="/signup/"><small><?=we('Өзіңіз бастаңыз')?></small><b><?=wf('Тіркелу 2 минут, %d күн тегін', $s['trial'])?></b></a>
			</div>
		</div>
		<div class="vis rv"><?=obj3d('boxes')?></div>
	</div>
</section>
</main>
<? include ROOT.'/block/footer.php' ?>
