<!-- Тіркелуге шақыру -->
<section class="sec sec_cta" id="start">
	<div class="wrap">
		<div class="cta rv">
			<div class="cta_txt">
				<h2><?=e($cta_h ?? w('Бүгін бастап көріңіз'))?></h2>
				<p><?=wf('Форманы толтырасыз, компанияңыз бірден ашылады: касса, админ, филиал және %d күн тегін сынақ. Карта керек емес.', $s['trial'])?></p>
				<div class="cta_btn">
					<a class="btn btn_lg btn_inv" href="/signup/"><?=we('Тегін тіркелу')?><?=icon('arrow')?></a>
					<a class="btn btn_lg btn_ghost" href="<?=e($wa_link)?>" target="_blank" rel="noopener"><?=icon('wa')?>WhatsApp</a>
				</div>
			</div>
			<div class="cta_art" aria-hidden="true">
				<?=obj3d($cta_o ?? 'boxes', 'cta_o')?>
			</div>
		</div>
	</div>
</section>
