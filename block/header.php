<?
	// Мәзір: [сілтеме, аты, id] не топ: [null, аты, [[сілтеме, аты, қысқаша, id], ...]]
	$nav = [
		['/features/', w('Мүмкіндіктер'), 'features'],
		[null, w('Кімге'), [
			['/cafe/', w('Кафе мен асхана'), w('Зал, кухня және өзіндік құн'), 'cafe'],
			['/courier/', w('Доставка'), w('Курьер мен ақша бақылауда'), 'courier'],
		]],
		[null, w('Касса'), [
			['/app/', w('Windows программасы'), w('Интернетсіз сатады'), 'app'],
			['/mobile/', w('Телефондағы касса'), w('Компьютер керек емес'), 'mobile'],
		]],
		['/price/', w('Тарифтер'), 'price'],
		['/contacts/', w('Байланыс'), 'contacts'],
	];
?>
<header class="hd" id="top">
	<div class="wrap hd_in">
		<a class="brand" href="/" aria-label="BERIK POS">
			<img src="/assets/img/logo/berik-icon.svg" alt="" width="32" height="32">
			<span>BERIK <b>POS</b></span>
		</a>
		<nav class="nav" id="nav">
			<? foreach ($nav as $n): if ($n[0]): ?>
			<a class="nav_a<?=$n[2] == $page['id'] ? ' on' : ''?>" href="<?=$n[0]?>"<?=$n[2] == $page['id'] ? ' aria-current="page"' : ''?>><?=e($n[1])?></a>
			<? else: $on = in_array($page['id'], array_column($n[2], 3), true); ?>
			<div class="nav_g">
				<button type="button" class="nav_a<?=$on ? ' on' : ''?>" aria-expanded="false"><?=e($n[1])?><?=icon('down')?></button>
				<div class="nav_d">
					<? foreach ($n[2] as $d): ?><a href="<?=$d[0]?>"<?=$d[3] == $page['id'] ? ' class="on" aria-current="page"' : ''?>><b><?=e($d[1])?></b><small><?=e($d[2])?></small></a><? endforeach ?>
				</div>
			</div>
			<? endif; endforeach ?>
			<a class="nav_a nav_m" href="<?=e($s['login'])?>"><?=we('Кіру')?></a>
		</nav>
		<div class="hd_act">
			<div class="lng" id="lng">
				<button type="button" class="lng_b" aria-haspopup="true" aria-expanded="false" aria-label="<?=we('Тіл')?>"><?=icon('globe')?><span><?=e($langs[$lang])?></span></button>
				<div class="lng_m">
					<? foreach ($langs as $lk => $ln): ?><a href="<?=e(lang_url($lk))?>"<?=$lk == $lang ? ' class="on"' : ''?>><?=e($ln)?></a><? endforeach ?>
				</div>
			</div>
			<a class="hd_login hide_m" href="<?=e($s['login'])?>"><?=we('Кіру')?></a>
			<a class="btn btn_sm" href="/signup/"><?=we('Тегін бастау')?></a>
			<button class="burger" id="burger" type="button" aria-label="<?=we('Мәзір')?>" aria-expanded="false" aria-controls="nav"><span></span><span></span></button>
		</div>
	</div>
</header>
