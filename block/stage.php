<?
	// Басты беттің сахнасы: №248 тапсырысы бес экраннан өтеді (касса → кухня → раздача → курьер → есеп).
	// Касса экраны hero фотосында көрініп тұр, сондықтан сахна кухнядан басталады.
	// Қадам аты, уақыты және түсіндірмесі $flow-да, экрандары төменде. Ауысуы site.js-те.
	$flow = [
		['19:02', w('Касса'), w('Кассир не оператор тапсырысты қабылдайды, чек басылады. Жеткізу аймағы таңдалса, ақысы өзі қосылады.')],
		['19:03', w('Кухня'), w('Аспаздың экранына кезекпен түседі: қай тапсырыс неше минут күтіп тұрғаны көрінеді.')],
		['19:16', w('Раздача'), w('Дайын тапсырыс жиналып, курьерге тағайындалады не залға беріледі.')],
		['19:21', w('Курьер'), w('Курьер телефонынан мекенжайды, төлем түрін көріп, бір батырмамен «Жеткізілді» басады.')],
		['19:43', w('Есеп'), w('Клиент тапсырысын алды. Сіз түсімді, өзіндік құнды және курьер есебін көресіз.')],
	];
	$st_items = [[w('Дабл бургер'), '2 400', 2, 'dabl'], [w('Лаваш тауық'), '1 900', 0, 'lavash'], [w('Капучино'), '900', 0, 'coffee'], [w('Пицца пепперони'), '3 200', 0, 'pizza'], [w('Фри'), '900', 1, 'fri'], [w('Кола 0.5'), '600', 2, 'cola'], [w('Лағман'), '2 200', 0, 'lagman'], [w('Манты, 5 дана'), '1 800', 0, 'manty']];
	$bars = [[w('Дс'), 52, '242'], [w('Сс'), 61, '284'], [w('Ср'), 48, '224'], [w('Бс'), 89, '416'], [w('Жм'), 100, '466'], [w('Сб'), 0, ''], [w('Жс'), 0, '']];
?>
<div class="stage" id="stage">
	<div class="st_tabs" role="tablist" aria-label="<?=we('Бір тапсырыстың жолы')?>">
		<? foreach ($flow as $i => $f): ?><button type="button" role="tab" id="stT<?=$i?>" aria-controls="stP<?=$i?>" aria-selected="<?=$i == 1 ? 'true' : 'false'?>"<?=$i == 1 ? '' : ' tabindex="-1"'?><?=$i ? '' : ' class="past"'?>><em><?=$f[0]?></em><i></i><b><?=e($f[1])?></b></button><? endforeach ?>
	</div>
	<div class="st_panes">
		<!-- Касса -->
		<div class="st_p" role="tabpanel" id="stP0" aria-labelledby="stT0">
			<p class="st_cap"><?=e($flow[0][2])?></p>
			<div class="scr" aria-hidden="true">
				<div class="scr_b"><span><img src="/assets/img/logo/berik-icon.svg" alt="" width="18" height="18"><?=we('Касса')?>-1</span><span><i class="dot"></i><?=we('Ауысым ашық')?></span></div>
				<div class="k">
					<div class="k_m">
						<div class="k_c"><span class="on"><?=we('Бәрі')?></span><span><?=we('Бургер')?></span><span><?=we('Лаваш')?></span><span><?=we('Ыстық тағам')?></span><span><?=we('Сусын')?></span><span><?=we('Десерт')?></span></div>
						<div class="k_g"><? foreach ($st_items as $it): ?><div<?=$it[2] ? ' class="on"' : ''?>><img src="/assets/img/dish/<?=$it[3]?>.webp" alt="" width="96" height="96" loading="lazy"><b><?=e($it[0])?></b><small><?=$it[1]?> ₸</small><? if ($it[2]): ?><i><?=$it[2]?></i><? endif ?></div><? endforeach ?></div>
					</div>
					<div class="k_t">
						<div class="k_h"><span class="tk">№248</span><small><?=we('Жеткізу')?></small></div>
						<div class="k_l"><span>2× <?=we('Дабл бургер')?></span><b>4 800</b></div>
						<div class="k_l"><span>1× <?=we('Фри')?></span><b>900</b></div>
						<div class="k_l"><span>2× <?=we('Кола 0.5')?></span><b>1 200</b></div>
						<div class="k_l k_z"><span><?=we('2-аймақ')?></span><b>700</b></div>
						<div class="k_s"><span><?=we('Барлығы')?></span><b>7 600 ₸</b></div>
						<div class="ph_btn"><?=we('Сақтау')?></div>
					</div>
				</div>
			</div>
		</div>
		<!-- Кухня -->
		<div class="st_p on" role="tabpanel" id="stP1" aria-labelledby="stT1">
			<p class="st_cap"><?=e($flow[1][2])?></p>
			<div class="scr" aria-hidden="true">
				<div class="scr_b"><span><img src="/assets/img/logo/berik-icon.svg" alt="" width="18" height="18"><?=we('Кухня')?></span><span>19:03</span></div>
				<div class="q">
					<div class="q_c late"><div class="q_h"><b>№245</b><em>14 <?=we('мин')?></em></div><small><?=we('Зал · 4-үстел')?></small><p>2× <?=we('Лағман')?></p><p>1× <?=we('Манты, 5 дана')?></p><div class="ph_btn"><?=we('Дайын')?></div></div>
					<div class="q_c"><div class="q_h"><b>№246</b><em>8 <?=we('мин')?></em></div><small><?=we('Өзімен алу')?></small><p>1× <?=we('Чизбургер')?></p><small class="q_n"><?=we('Пиязсыз')?></small><div class="ph_btn"><?=we('Дайын')?></div></div>
					<div class="q_c"><div class="q_h"><b>№247</b><em>3 <?=we('мин')?></em></div><small><?=we('Жеткізу')?></small><p>2× <?=we('Лаваш тауық')?></p><p>1× <?=we('Фри')?></p><div class="ph_btn"><?=we('Дайын')?></div></div>
					<div class="q_c me"><div class="q_h"><b>№248</b><em><?=we('Жаңа')?></em></div><small><?=we('Жеткізу')?></small><p>2× <?=we('Дабл бургер')?></p><p>1× <?=we('Фри')?></p><p>2× <?=we('Кола 0.5')?></p><div class="ph_btn"><?=we('Дайын')?></div></div>
				</div>
			</div>
		</div>
		<!-- Раздача -->
		<div class="st_p" role="tabpanel" id="stP2" aria-labelledby="stT2">
			<p class="st_cap"><?=e($flow[2][2])?></p>
			<div class="scr" aria-hidden="true">
				<div class="scr_b"><span><img src="/assets/img/logo/berik-icon.svg" alt="" width="18" height="18"><?=we('Раздача')?></span><span>19:16</span></div>
				<div class="r">
					<div class="r_l">
						<div class="me"><b>№248</b><span><?=we('Абай даңғылы 52, 14-пәтер')?></span><small><?=we('2-аймақ')?></small><em>7 600 ₸</em></div>
						<div><b>№247</b><span><?=we('Төле би көшесі 118')?></span><small><?=we('1-аймақ, орталық')?></small><em>5 200 ₸</em></div>
						<div><b>№246</b><span><?=we('Өзімен алу')?></span><small><?=we('Дайын')?></small><em>1 900 ₸</em></div>
						<div><b>№245</b><span><?=we('Зал · 4-үстел')?></span><small><?=we('Дайын')?></small><em>6 200 ₸</em></div>
					</div>
					<div class="r_c">
						<small><?=we('Курьерді таңдаңыз')?></small>
						<div class="on"><b>Ержан</b><span><?=we('Бос')?></span></div>
						<div><b>Данияр</b><span><?=we('Жолда')?> · 2</span></div>
						<div><b>Нұрлан</b><span><?=we('Жолда')?> · 1</span></div>
						<div class="ph_btn"><?=we('Курьерге беру')?></div>
					</div>
				</div>
			</div>
		</div>
		<!-- Курьер -->
		<div class="st_p" role="tabpanel" id="stP3" aria-labelledby="stT3">
			<p class="st_cap"><?=e($flow[3][2])?></p>
			<div class="scr scr_map" aria-hidden="true">
				<? include ROOT.'/block/map.php' ?>
				<? include ROOT.'/block/courier_phone.php' ?>
			</div>
		</div>
		<!-- Есеп -->
		<div class="st_p" role="tabpanel" id="stP4" aria-labelledby="stT4">
			<p class="st_cap"><?=e($flow[4][2])?></p>
			<div class="scr" aria-hidden="true">
				<div class="scr_b"><span><img src="/assets/img/logo/berik-icon.svg" alt="" width="18" height="18"><?=we('Статистика')?></span><span class="seg"><i class="on"><?=we('Күн')?></i><i><?=we('Апта')?></i><i><?=we('Ай')?></i><i><?=we('Жыл')?></i></span></div>
				<div class="a">
					<div class="a_s">
						<div><small><?=we('Түсім')?></small><b>466 180 ₸</b><em class="up">+12% <?=we('кешемен')?></em></div>
						<div><small><?=we('Чек')?></small><b>143</b><em>+9 <?=we('кешемен')?></em></div>
						<div><small><?=we('Орташа чек')?></small><b>3 260 ₸</b><em>−40 ₸</em></div>
					</div>
					<div class="a_c">
						<small><?=we('Апта бойынша түсім')?>, <?=we('мың ₸')?></small>
						<div class="bars"><? foreach ($bars as $b): ?><span<?=$b[1] == 100 ? ' class="on"' : ''?>><b><?=$b[2]?></b><i style="height:<?=$b[1] * 1.3?>px"></i><em><?=e($b[0])?></em></span><? endforeach ?></div>
					</div>
					<div class="a_t">
						<small><?=we('Көп сатылған')?></small>
						<p><span><?=we('Чизбургер')?></span><b>64</b></p><p><span><?=we('Лаваш тауық')?></span><b>51</b></p><p><span><?=we('Фри')?></span><b>47</b></p><p><span><?=we('Дабл бургер')?></span><b>38</b></p><p><span><?=we('Пицца пепперони')?></span><b>23</b></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
