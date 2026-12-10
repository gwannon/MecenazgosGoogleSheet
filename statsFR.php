<?php
date_default_timezone_set("Europe/Madrid");
header("Content-Type: text/plain");

$json = json_decode(file_get_contents("https://gwannon.com/mecenazgos/log.php"));

$log = [];

foreach ($json->descargas as $descarga) {
	//echo $item[4]."\n";
	if ($descarga[4] == 'AutorasFR') {
		$log[] = $descarga;
	}
}

echo "ACCESOS: ".count($log)."\n-----------------------------------------------------------------------\n";

foreach ($log as $descarga) {
		unset($descarga[4]);
		foreach ($descarga as $item) {
		  if ($item != '') echo $item."\n";
		}
		echo "------------------------\n";
}
