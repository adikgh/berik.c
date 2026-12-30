<?php
// Иконкалар жиынын жасайды (CLI):  php _tools/icons.php <light папкасы> [шығыс файл]
// Phosphor Light (MIT): npm pack @phosphor-icons/core → package/assets/light. Керек иконка қосылса, осы тізімге жазып, қайта іске қосыңыз.
$map = ['check' => 'check', 'x' => 'x', 'cash' => 'cash-register', 'chef' => 'chef-hat', 'box' => 'package', 'bike' => 'moped', 'user' => 'user', 'chart' => 'chart-line-up', 'map' => 'map-trifold', 'clock' => 'clock', 'coin' => 'coins', 'lock' => 'lock-simple', 'qr' => 'qr-code', 'store' => 'storefront', 'phone' => 'device-mobile', 'wifi' => 'wifi-slash', 'gift' => 'gift', 'spark' => 'sparkle', 'receipt' => 'receipt', 'globe' => 'globe', 'arrow' => 'arrow-right', 'down' => 'caret-down', 'wa' => 'whatsapp-logo', 'mail' => 'envelope-simple', 'tg' => 'telegram-logo', 'dl' => 'download-simple', 'print' => 'printer', 'sync' => 'arrows-clockwise', 'win' => 'desktop', 'bell' => 'bell', 'help' => 'question', 'shield' => 'shield-check', 'table' => 'fork-knife', 'layers' => 'stack', 'cup' => 'coffee', 'percent' => 'percent',
	// тұтас (Fill) белгілер: қалқыма WhatsApp батырмасы мен видео
	'wa_f' => 'whatsapp-logo/fill', 'play_f' => 'play/fill', 'snd' => 'speaker-high/fill', 'mute' => 'speaker-slash/fill'];
$dir = rtrim($argv[1], '/'); $out = $argv[2] ?? dirname(__DIR__).'/config/icons.php';
$s = "<?php\n// Иконкалар: Phosphor Light, MIT лицензиясы, https://phosphoricons.com. Жасайтын: _tools/icons.php\n// аты => [viewBox, path]\nreturn [\n";
foreach ($map as $k => $f) {
	list($n, $st) = explode('/', $f.'/light');
	$x = file_get_contents(($st == 'light' ? $dir : dirname($dir).'/'.$st).'/'.$n.'-'.$st.'.svg');
	preg_match('/viewBox="([^"]+)"/', $x, $v); preg_match_all('/ d="([^"]+)"/', $x, $d);
	$s .= "\t'$k' => ['$v[1]', '".implode('', $d[1])."'],\n";
}
file_put_contents($out, $s."];\n");
