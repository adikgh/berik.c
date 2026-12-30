<?
	// Бұрыштағы видео: дыбыссыз айналып тұрады, басса рилс форматында (9:16) дыбысымен ашылады. Файлдары: config.php → intro_file()
	$vd = intro_file('intro', 'mp4');
	if ($vd === '' || $page['id'] === 'signup') return;
	$vd_p = intro_file('intro', 'jpg');
	$vd_s = intro_file('intro_prev', 'mp4');
?>
<div class="vb" id="vb" hidden>
	<button type="button" class="vb_o" aria-label="<?=we('Видеоны көру')?>"><video muted loop playsinline preload="none" tabindex="-1"<?=$vd_p ? ' poster="'.e($vd_p).'"' : ''?> data-src="<?=e($vd_s ?: $vd)?>"></video><i><?=icon('play_f')?></i></button>
	<button type="button" class="vb_x" aria-label="<?=we('Жабу')?>"><?=icon('x')?></button>
</div>
<dialog class="vd" id="vd" aria-label="<?=we('BERIK POS туралы видео')?>">
	<div class="vd_in">
		<video playsinline preload="none"<?=$vd_p ? ' poster="'.e($vd_p).'"' : ''?> data-src="<?=e($vd)?>"></video>
		<div class="vd_l"><i></i></div>
		<button type="button" class="vd_p" aria-label="<?=we('Ойнату не тоқтату')?>"><?=icon('play_f')?></button>
		<button type="button" class="vd_m" aria-label="<?=we('Дыбыс')?>" aria-pressed="true"><?=icon('snd')?><?=icon('mute')?></button>
		<button type="button" class="vd_x" aria-label="<?=we('Жабу')?>"><?=icon('x')?></button>
		<a class="btn btn_lg vd_b" href="/signup/"><?=we('Тегін бастау')?><?=icon('arrow')?></a>
	</div>
</dialog>
