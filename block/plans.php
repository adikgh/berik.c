<?
	// Тарифтер. Мерзім ауыстырғышы (site.js, #per): N айға төлесе, сыйлық айлармен бірге айына қанша түсетінін көрсетеді.
	$per = [[1, 0], [6, 1], [12, 2], [24, 6]];
	$pf = null; $pp = [];
	foreach ($plans as $p) { if ($p['key'] == 'free') $pf = $p; else $pp[] = $p; }
?>
<div class="per rv" id="per" role="group" aria-label="<?=we('Төлем мерзімі')?>">
	<? foreach ($per as $i => $m): ?><button type="button" data-m="<?=$m[0]?>" data-b="<?=$m[1]?>" aria-pressed="<?=$i ? 'false' : 'true'?>"><?=$m[0]?> <?=we('ай')?><? if ($m[1]): ?> <em>+<?=$m[1]?></em><? endif ?></button><? endforeach ?>
</div>
<div class="plans">
	<? foreach ($pp as $p): $n = (int)preg_replace('/\D/', '', $p['price']); ?>
	<div class="plan rv<?=!empty($p['top']) ? ' plan_top' : ''?>" data-p="<?=$n?>">
		<div class="plan_h">
			<h3><?=e($p['name'])?></h3>
			<? if (!empty($p['top'])): ?><span class="plan_b"><?=we('Танымал')?></span><? endif ?>
		</div>
		<p class="plan_for"><?=e($p['for'])?></p>
		<div class="plan_p"><b><span class="plan_n"><?=e($p['price'])?></span> ₸</b><small>/ <?=e($p['per'])?></small></div>
		<p class="plan_s" data-d="<?=e(wf('күніне шамамен %s ₸', money(round($n / 30))))?>" data-t="<?=we('{a} ай төлейсіз, {b} ай қолданасыз. Барлығы {s} ₸')?>"><?=e(wf('күніне шамамен %s ₸', money(round($n / 30))))?></p>
		<a class="btn btn_full <?=!empty($p['top']) ? '' : 'btn_line'?>" href="/signup/?plan=<?=e($p['key'])?>"><?=wf('%s-пен бастау', $p['name'])?></a>
		<ul><? foreach ($p['items'] as $i): ?><li><?=icon('check')?><?=e($i)?></li><? endforeach ?></ul>
	</div>
	<? endforeach ?>
</div>
<? if ($pf): ?>
<div class="pfree rv">
	<div><b><?=wf('Алдымен %d күн тегін', $s['trial'])?></b><span><?=e(implode(' · ', $pf['items']))?></span></div>
	<a class="btn" href="/signup/?plan=free"><?=we('Тегін бастау')?><?=icon('arrow')?></a>
</div>
<? endif ?>
