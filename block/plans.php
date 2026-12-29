<?
	// Тарифтер: Free жеке жолақ, ақылы үшеуі қатар. Мерзім ауыстырғышы (site.js) сыйлық айларды есептеп көрсетеді.
	$terms = [[1, 0, ''], [6, 1, w('6 айға төлесеңіз, 7 ай қолданасыз')], [12, 2, w('12 айға төлесеңіз, 14 ай қолданасыз')], [24, 6, w('24 айға төлесеңіз, 30 ай қолданасыз')]];
	$num = function ($p) { return (int)str_replace(' ', '', $p['price']); };
?>
<div class="pl" id="plans">
	<div class="term rv" role="group" aria-label="<?=we('Төлем мерзімі')?>">
		<? foreach ($terms as $i => $t): ?><button type="button" data-m="<?=$t[0]?>" data-b="<?=$t[1]?>" data-n="<?=e($t[2])?>" aria-pressed="<?=$i ? 'false' : 'true'?>"><?=$t[0]?> <?=we('ай')?><? if ($t[1]): ?><em>+<?=$t[1]?></em><? endif ?></button><? endforeach ?>
	</div>
	<div class="plans">
		<? foreach ($plans as $p): if ($p['key'] == 'free') continue; ?>
		<div class="plan rv<?=!empty($p['top']) ? ' plan_top' : ''?>">
			<div class="plan_h">
				<h3><?=e($p['name'])?></h3>
				<? if (!empty($p['top'])): ?><span class="plan_b"><?=we('Ұсынамыз')?></span><? endif ?>
			</div>
			<p class="plan_for"><?=e($p['for'])?></p>
			<div class="plan_p" data-price="<?=$num($p)?>"><b><?=e($p['price'])?> ₸</b><small><?=e($p['per'])?></small></div>
			<p class="plan_n">≈ $<?=e($p['usd'])?></p>
			<a class="btn btn_full <?=!empty($p['top']) ? '' : 'btn_line'?>" href="/signup/?plan=<?=e($p['key'])?>"><?=wf('%s-пен бастау', $p['name'])?></a>
			<ul><? foreach ($p['items'] as $i): ?><li><?=icon('check')?><?=e($i)?></li><? endforeach ?></ul>
		</div>
		<? endforeach ?>
	</div>
	<? foreach ($plans as $p): if ($p['key'] != 'free') continue; ?>
	<div class="plan_f rv">
		<div><b><?=e($p['name'])?> · <?=e($p['per'])?></b><small><?=e($p['for'])?></small></div>
		<ul><? foreach ($p['items'] as $i): ?><li><?=icon('check')?><?=e($i)?></li><? endforeach ?></ul>
		<a class="btn btn_line" href="/signup/?plan=free"><?=we('Тегін бастау')?></a>
	</div>
	<? endforeach ?>
</div>
