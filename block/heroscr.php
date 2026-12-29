<?
	// Hero: фотодағы кассаның экраны (HTML). Өлшемі контейнерге қарай (cqw) өзгереді, сондықтан фотомен бірге үлкейеді.
	$dish = function ($n) { return '/assets/img/dish/'.$n.'.webp'; };
	$hs = [['dabl', w('Дабл бургер'), '2 400', 2], ['lavash', w('Лаваш тауық'), '1 900', 0], ['pizza', w('Пицца пепперони'), '3 200', 0], ['fri', w('Фри'), '900', 1], ['lagman', w('Лағман'), '2 200', 0], ['cola', w('Кола 0.5'), '600', 2]];
?>
<div class="hs" aria-hidden="true"><div class="hs_in">
	<div class="hs_m">
		<div class="hs_top"><b><img src="/assets/img/logo/berik-icon.svg" alt=""><?=we('Касса')?>-1</b><span><span class="dot"></span><?=we('Ауысым ашық')?></span></div>
		<div class="hs_cats"><span class="on"><?=we('Бәрі')?></span><span><?=we('Бургер')?></span><span><?=we('Лаваш')?></span><span><?=we('Ыстық тағам')?></span><span><?=we('Сусын')?></span></div>
		<div class="hs_grid">
			<? foreach ($hs as $i): ?><div<?=$i[3] ? ' class="on"' : ''?>><img src="<?=$dish($i[0])?>" alt="" width="160" height="160"><? if ($i[3]): ?><i><?=$i[3]?></i><? endif ?><b><?=e($i[1])?></b><small><?=$i[2]?> ₸</small></div><? endforeach ?>
		</div>
	</div>
	<div class="hs_c">
		<div class="hs_ch"><span class="tk">№248</span><small><?=we('Жеткізу')?></small></div>
		<p><span>2× <?=we('Дабл бургер')?></span><b>4 800</b></p>
		<p><span>1× <?=we('Фри')?></span><b>900</b></p>
		<p><span>2× <?=we('Кола 0.5')?></span><b>1 200</b></p>
		<p class="hs_z"><span><?=we('Жеткізу')?>, <?=we('2-аймақ')?></span><b>700</b></p>
		<div class="hs_sum"><span><?=we('Барлығы')?></span><b>7 600 ₸</b></div>
		<div class="hs_btn"><?=we('Сақтау')?><div class="hs_ok"><?=icon('check')?><?=we('Кухняға жіберілді')?></div></div>
	</div>
</div></div>
