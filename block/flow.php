<?
	// «Бір тапсырыстың жолы»: №248 тапсырысы бес экраннан өтеді. Қадамды басса, экран ауысады (site.js, #flow).
	$flow = [
		['cash', w('Касса'), w('Кассир не оператор тапсырысты қабылдайды, чек басылады. Жеткізу аймағы таңдалса, ақысы өзі қосылады.'), [w('Тапсырыс, төлем, чек'), w('Бірнеше касса қатары'), w('Ауысым ашу және жабу')], w('Қабылданды')],
		['chef', w('Кухня'), w('Аспаздың экранына кезекпен түседі: қай тапсырыс неше минут күтіп тұрғаны көрінеді.'), [w('Тапсырыстар кезекпен'), w('Дайындалу уақыты'), w('Накладной фотодан')], w('Кухняда')],
		['box', w('Раздача'), w('Дайын тапсырыс жиналып, курьерге тағайындалады не залға беріледі.'), [w('Дайын тапсырыстар'), w('Курьерге тағайындау'), w('Залға беру')], w('Жиналды')],
		['bike', w('Курьер'), w('Курьер телефонынан мекенжайды, төлем түрін көріп, бір батырмамен «Жеткізілді» басады.'), [w('Телефонда тапсырыстар'), w('Мекенжай мен төлем түрі'), w('Күндік есеп')], w('Жолда')],
		['chart', w('Иесі'), w('Клиент тапсырысын алады. Сіз түсімді, өзіндік құнды және курьер есебін көресіз.'), [w('Мәзір, баға, стоп-лист'), w('Статистика, ОПиУ, РНП'), w('Қызметкерлер мен құқықтар')], w('Есепте')],
	];
	$bars = [[w('Дс'), 52], [w('Сс'), 61], [w('Ср'), 48], [w('Бс'), 70], [w('Жм'), 83], [w('Сб'), 89], [w('Жс'), 100]];
	$kt = [
		['№246', 14, w('Зал').' · '.w('4-үстел'), ['2× '.w('Лағман'), '1× '.w('Манты, 5 дана')], 'late'],
		['№247', 6, w('Өзімен алу'), ['1× '.w('Лаваш тауық'), '1× '.w('Фри')], ''],
		['№248', 1, w('Жеткізу'), ['2× '.w('Дабл бургер'), '1× '.w('Фри'), '2× '.w('Кола 0.5')], 'me'],
	];
?>
<section class="flow" id="flow">
	<div class="wrap">
		<div class="sec_h rv">
			<h2><?=we('Бір тапсырыстың жолы')?></h2>
			<p><?=we('Бес экран бір-бірімен байланысқан, бәрі өзі жаңарады')?></p>
		</div>
		<div class="fw rv" data-step="0">
			<div class="fw_l" role="tablist" aria-label="<?=we('Бір тапсырыстың жолы')?>">
				<? foreach ($flow as $i => $f): ?>
				<div class="fw_s<?=$i ? '' : ' on'?>">
					<button type="button" role="tab" id="fwT<?=$i?>" aria-controls="fwP<?=$i?>" aria-selected="<?=$i ? 'false' : 'true'?>"<?=$i ? ' tabindex="-1"' : ''?> data-st="<?=e($f[4])?>"><?=icon($f[0])?><span><?=e($f[1])?></span></button>
					<div class="fw_x"><div>
						<p><?=e($f[2])?></p>
						<ul><? foreach ($f[3] as $x): ?><li><?=e($x)?></li><? endforeach ?></ul>
					</div></div>
				</div>
				<? endforeach ?>
			</div>
			<div class="fw_v">
				<div class="fw_tk"><span class="tk">№248</span><b id="fwSt"><?=e($flow[0][4])?></b></div>

				<div class="fw_p on" role="tabpanel" id="fwP0" aria-labelledby="fwT0">
					<div class="rc">
						<div class="rc_h"><b>№248</b><span>18:02</span></div>
						<p><span>2× <?=we('Дабл бургер')?></span><b>4 800</b></p>
						<p><span>1× <?=we('Фри')?></span><b>900</b></p>
						<p><span>2× <?=we('Кола 0.5')?></span><b>1 200</b></p>
						<p class="rc_z"><span><?=we('Жеткізу')?>, <?=we('2-аймақ')?></span><b>700</b></p>
						<div class="rc_t"><span><?=we('Барлығы')?></span><b>7 600 ₸</b></div>
						<p><span><?=we('Қолма-қол')?></span><b>7 600</b></p>
					</div>
					<div class="zn">
						<small><?=we('Жеткізу аймақтары')?></small>
						<div><span><?=we('1-аймақ, орталық')?></span><b>500 ₸</b></div>
						<div class="on"><span><?=we('2-аймақ')?></span><b>700 ₸</b></div>
						<div><span><?=we('3-аймақ, шеткі')?></span><b>1 000 ₸</b></div>
					</div>
				</div>

				<div class="fw_p" role="tabpanel" id="fwP1" aria-labelledby="fwT1">
					<div class="kd">
						<? foreach ($kt as $k): ?>
						<div class="kd_c <?=$k[4]?>">
							<div class="kd_h"><b><?=$k[0]?></b><em><?=$k[1]?> <?=we('мин')?></em></div>
							<small><?=e($k[2])?></small>
							<ul><? foreach ($k[3] as $x): ?><li><?=e($x)?></li><? endforeach ?></ul>
							<div class="kd_b"><?=we('Дайын')?></div>
						</div>
						<? endforeach ?>
					</div>
				</div>

				<div class="fw_p" role="tabpanel" id="fwP2" aria-labelledby="fwT2">
					<div class="ds">
						<div class="ds_h"><b><?=we('Дайын тапсырыстар')?></b><span>3</span></div>
						<div class="ds_r"><span class="tk">№246</span><span><?=we('Зал')?> · <?=we('4-үстел')?></span><em><?=we('Залға беру')?></em></div>
						<div class="ds_r"><span class="tk">№247</span><span><?=we('Өзімен алу')?></span><em><?=we('Клиентті шақыру')?></em></div>
						<div class="ds_r on"><span class="tk">№248</span><span><?=we('Жеткізу')?> · <?=we('2-аймақ')?></span><em>Ержан</em></div>
						<div class="ds_k"><small><?=we('Курьерге тағайындау')?></small><span class="on">Ержан · 1</span><span>Нұрлан · 3</span><span>Дамир · 2</span></div>
					</div>
				</div>

				<div class="fw_p" role="tabpanel" id="fwP3" aria-labelledby="fwT3"><? include __DIR__.'/cphone.php' ?></div>

				<div class="fw_p" role="tabpanel" id="fwP4" aria-labelledby="fwT4">
					<div class="ow">
						<div class="ow_s">
							<div><small><?=we('Түсім')?></small><b>466 180 ₸</b><em class="up">+12% <?=we('кешемен')?></em></div>
							<div><small><?=we('Чек')?></small><b>143</b><em class="up">+9 <?=we('кешемен')?></em></div>
							<div><small><?=we('Орташа чек')?></small><b>3 260 ₸</b><em>−40 ₸</em></div>
						</div>
						<div class="ow_c">
							<small><?=we('Апта бойынша түсім')?></small>
							<div class="bars"><? foreach ($bars as $i => $b): ?><span<?=$i == 6 ? ' class="on"' : ''?> style="--h:<?=$b[1]?>"><i></i><em><?=e($b[0])?></em></span><? endforeach ?></div>
						</div>
						<div class="ow_t">
							<small><?=we('Көп сатылған')?></small>
							<p><span><?=we('Чизбургер')?></span><b>64</b></p><p><span><?=we('Лаваш тауық')?></span><b>51</b></p><p><span><?=we('Фри')?></span><b>47</b></p><p><span><?=we('Пицца пепперони')?></span><b>23</b></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
