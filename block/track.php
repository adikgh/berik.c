<?
	// Жарнама аналитикасы: Meta Pixel, Яндекс Метрика, GA4. ID-лер config.php-та, тек live-та қосылады.
	// Оқиғалар site.js-тегі track()-тен: Contact (WhatsApp), Lead (тіркелу формасы), CompleteRegistration (компания ашылды).
	if (!$is_live) return;
	$fb = preg_replace('/\D/', '', $s['fb_pixel']);
	$ym = preg_replace('/\D/', '', $s['ym']);
	$ga = preg_replace('/[^A-Z0-9-]/i', '', $s['ga']);
?>
<? if ($fb): ?>
	<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','<?=$fb?>');fbq('track','PageView');<? if ($page['id'] == 'price'): ?>fbq('track','ViewContent',{content_name:'price'});<? endif ?></script>
<? endif ?>
<? if ($ym): ?>
	<script>(function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})(window,document,'script','https://mc.yandex.ru/metrika/tag.js','ym');ym(<?=$ym?>,'init',{clickmap:true,trackLinks:true,accurateTrackBounce:true,webvisor:true});window.YM_ID=<?=$ym?>;</script>
<? endif ?>
<? if ($ga): ?>
	<script async src="https://www.googletagmanager.com/gtag/js?id=<?=$ga?>"></script>
	<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','<?=$ga?>');</script>
<? endif ?>
