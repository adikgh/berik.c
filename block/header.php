<?
	// Шапка. «Шешімдер» компьютерде ашылмалы тізім, телефонда жалпы мәзірге жайылып шығады.
	$nav_sol = [
		['/cafe/', w('Кафеге'), w('Зал, кухня және өзіндік құн'), 'cafe', 'store'],
		['/courier/', w('Доставкаға'), w('Курьер мен ақша бақылауда'), 'courier', 'bike'],
		['/mobile/', w('Телефондағы касса'), w('Компьютерсіз сатасыз'), 'mobile', 'phone'],
		['/app/', w('Windows программасы'), w('Интернетсіз сатады'), 'app', 'win'],
	];
	$nav_a = function ($u, $t, $id) use ($page) { return '<a href="'.$u.'"'.($id == $page['id'] ? ' class="on" aria-current="page"' : '').'>'.e($t).'</a>'; };
	$sol_on = in_array($page['id'], array_column($nav_sol, 3), true);
?>
<header class="hd" id="top">
	<div class="wrap hd_in">
		<a class="brand" href="/" aria-label="BERIK POS">
			<img src="/assets/img/logo/berik-icon.svg" alt="" width="32" height="32">
			<span>BERIK <b>POS</b></span>
		</a>
		<nav class="nav" id="nav">
			<?=$nav_a('/features/', w('Мүмкіндіктер'), 'features')?>
			<div class="nav_g" id="navSol">
				<button type="button" class="nav_b<?=$sol_on ? ' on' : ''?>" aria-haspopup="true" aria-expanded="false"><?=we('Шешімдер')?><?=icon('down')?></button>
				<div class="nav_d">
					<? foreach ($nav_sol as $n): ?>
					<a href="<?=$n[0]?>"<?=$n[3] == $page['id'] ? ' class="on" aria-current="page"' : ''?>><?=icon($n[4])?><span><b><?=e($n[1])?></b><small><?=e($n[2])?></small></span></a>
					<? endforeach ?>
				</div>
			</div>
			<?=$nav_a('/price/', w('Тарифтер'), 'price')?>
			<?=$nav_a('/contacts/', w('Байланыс'), 'contacts')?>
			<a class="nav_m" href="<?=e($s['login'])?>"><?=we('Кіру')?></a>
		</nav>
		<div class="hd_act">
			<div class="lng" id="lng">
				<button type="button" class="lng_b" aria-label="<?=e($langs[$lang])?>" aria-haspopup="true" aria-expanded="false"><?=icon('globe')?><span><?=$lang == 'kz' ? 'ҚАЗ' : strtoupper($lang)?></span></button>
				<div class="lng_m" role="menu">
					<? foreach ($langs as $lk => $ln): ?><a role="menuitem" href="<?=e(lang_url($lk))?>"<?=$lk == $lang ? ' class="on"' : ''?>><?=e($ln)?></a><? endforeach ?>
				</div>
			</div>
			<a class="hd_login hide_m" href="<?=e($s['login'])?>"><?=we('Кіру')?></a>
			<a class="btn btn_sm" href="/signup/"><?=we('Тегін бастау')?></a>
			<button class="burger" id="burger" type="button" aria-label="<?=we('Мәзір')?>" aria-expanded="false" aria-controls="nav"><span></span><span></span></button>
		</div>
	</div>
</header>
