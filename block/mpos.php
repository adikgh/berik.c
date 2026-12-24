<?
	// Телефондағы касса (posm) макеті, CSS: каталог 2 баған, санаттар, төменде іздеу мен чек батырмасы. $mp_o = 3D зат көрсету
	$mp_cats = [w('Бургер'), w('Лаваш'), w('Сусын'), w('Десерт')];
	$mp_items = [[w('Дабл бургер'), '2 400', 2, 'dabl'], [w('Пицца пепперони'), '3 200', 0, 'pizza'], [w('Лаваш тауық'), '1 900', 1, 'lavash'], [w('Фри'), '900', 0, 'fri'], [w('Кола 0.5'), '600', 2, 'cola'], [w('Манты, 5 дана'), '1 800', 0, 'manty']];
?>
<div class="mp_w">
	<div class="mp" aria-hidden="true">
		<div class="mp_scr">
			<div class="mp_top"><b><?=we('Касса')?>-1</b><span><span class="dot"></span><?=we('Ауысым ашық')?></span></div>
			<div class="mp_cats"><? foreach ($mp_cats as $i => $c): ?><span<?=$i == 0 ? ' class="on"' : ''?>><?=e($c)?></span><? endforeach ?></div>
			<div class="mp_grid">
				<? foreach ($mp_items as $it): ?><div<?=$it[2] ? ' class="on"' : ''?>><? if ($it[2]): ?><i><?=$it[2]?></i><? endif ?><img src="/assets/img/dish/<?=$it[3]?>.webp" alt="" width="96" height="96" loading="lazy"><b><?=e($it[0])?></b><small><?=$it[1]?> ₸</small></div><? endforeach ?>
			</div>
			<div class="mp_bot">
				<span class="mp_srch"><?=we('Іздеу')?></span>
				<span class="mp_fab"><span class="tk">5</span>7 900 ₸</span>
			</div>
		</div>
	</div>
	<div class="mp_rc" aria-hidden="true">
		<div class="ph_h"><span class="tk">№248</span><em class="st_road"><?=we('Төленді')?></em></div>
		<div class="ph_sum"><b>7 900 ₸</b><span>Kaspi QR</span></div>
	</div>
	<? if (!isset($mp_o) || $mp_o): ?><?=obj3d('bag', 'mp_o')?><? endif ?>
</div>
