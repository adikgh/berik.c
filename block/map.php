<?
	// Жеткізу картасы (SVG): аймақтар, көшелер, курьер маршруты. $map_z = аймақ бағалары көрінсін бе
	$map_z = $map_z ?? true;
?>
<svg class="map" viewBox="0 0 640 440" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
	<rect width="640" height="440" fill="#e9ece6"/>
	<path d="M0 372c90-26 150 18 236 8s150-54 236-40 120 40 168 30v70H0z" fill="#cfe0e6"/>
	<path d="M470 44l96 18-14 84-90-14z" fill="#d3e6d6"/><path d="M52 236l84-12 10 66-88 14z" fill="#d3e6d6"/>
	<g fill="none" stroke="#fff" stroke-linecap="round">
		<g stroke-width="12"><path d="M-10 130 650 214M-10 300 650 336"/><path d="M196-10 164 450M408-10 372 450"/></g>
		<g stroke-width="6"><path d="M-10 58 650 118M-10 214 650 276"/><path d="M92-10 60 450M300-10 268 450M512-10 480 450M600-10 574 450"/></g>
	</g>
	<g fill="#0c8f59">
		<path d="M26 40 330 8 616 66 606 330 330 368 40 336z" fill-opacity=".07" stroke="#0c8f59" stroke-opacity=".45" stroke-width="1.5" stroke-dasharray="5 5"/>
		<path d="M112 96 330 68 520 124 500 288 318 316 124 286z" fill-opacity=".09" stroke="#0c8f59" stroke-opacity=".6" stroke-width="1.5" stroke-dasharray="5 5"/>
		<path d="M204 140 330 128 414 164 398 246 306 262 208 236z" fill-opacity=".14" stroke="#0c8f59" stroke-width="1.5"/>
	</g>
	<path d="M281 196 390 209 384 300 418 303" fill="none" stroke="#0a7a4c" stroke-opacity=".28" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
	<path class="map_r" pathLength="1" d="M281 196 390 209 384 300 418 303" fill="none" stroke="#0a7a4c" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
	<g><circle cx="281" cy="196" r="13" fill="#fff"/><circle cx="281" cy="196" r="8" fill="#1c1f1d"/></g>
	<g><path d="M418 304c-12-15-18-23-18-32a18 18 0 0 1 36 0c0 9-6 17-18 32z" fill="#1c1f1d"/><circle cx="418" cy="272" r="6" fill="#fff"/></g>
	<!-- курьер: басты бетте скроллмен маршрут бойымен жүреді (site.js) -->
	<g class="map_c" transform="translate(387 256)"><circle r="17" fill="#0c8f59" stroke="#fff" stroke-width="4"/><path d="m-6 0 4 4 8-8" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></g>
	<? if ($map_z): ?>
	<g class="map_t"><g transform="translate(264 150)"><rect width="62" height="24" rx="7"/><text x="31" y="16.500">500 ₸</text></g><g transform="translate(140 252)"><rect width="62" height="24" rx="7"/><text x="31" y="16.500">700 ₸</text></g><g transform="translate(44 306)"><rect width="70" height="24" rx="7"/><text x="35" y="16.500">1 000 ₸</text></g></g>
	<? endif ?>
</svg>
