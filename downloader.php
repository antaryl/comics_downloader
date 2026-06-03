<?php

//******* Config *******\\
$fumetto = "100-fragola"; // Nome del fumetto preso dall'url
$down_folder = "/var/www/html/download/"; // Cartella download
$url_sito = "https://onepiecepower.com/manga8/"; // folder del sito da cui scaricare i files
//**********************\\

$files = scandir($down_folder . $fumetto . "/", SCANDIR_SORT_DESCENDING);
$files2 = scandir($down_folder .  $fumetto . "/".$files[0], SCANDIR_SORT_DESCENDING);


if (!isset($files[0])){
	$files[0] = 0;
}
if (!isset($files2[0])){
	$files2[0] = 0;
}
$volume = str_pad((int)$files[0]+1,2,"0",STR_PAD_LEFT); //prende l'ultimo nome cartella inserito 
if ((int)$files2[0]+1 <= 10){
	$capitolo = str_pad((int)$files2[0]+1,2,"0",STR_PAD_LEFT);
}else{
	$capitolo = (int)$files2[0]+1;
}
$immagine = 1;
$stop_immagine = false;
$giri_capitolo = 15;

$url_capitolo = "capitolo$capitolo";

for ($i = 1; $i <= $giri_capitolo; $i++) {
	$url_volume= "volume$volume";
	$stop_immagine = false;
	for ($immagine = 1; $immagine <= 99; $immagine++) {
		if ($stop_immagine == false){
			$url_immagine = str_pad($immagine,2,"0",STR_PAD_LEFT) . ".jpg";
			$url = "$url_sito$fumetto/$url_volume/$url_capitolo/$url_immagine";
			if (link_online($url)){
				echo $url . " -> " . "$down_folder$fumetto/$volume/$capitolo/$url_immagine" . "<br>";
				if (!file_exists("$down_folder$fumetto/$volume")) {
					mkdir("$down_folder$fumetto/$volume", 0777, true);
				}
				if (!file_exists("$down_folder$fumetto/$volume/$capitolo")) {
					mkdir("$down_folder$fumetto/$volume/$capitolo", 0777, true);
				}
				$content = file_get_contents($url);
				$fp = fopen("$down_folder$fumetto/$volume/$capitolo/$url_immagine", "w");
				fwrite($fp, $content);
				fclose($fp);
			}else{
				$stop_immagine = true;
			}
		}
	}
	$capitolo++;
	if ($capitolo <= 10){
		$capitolo = str_pad($capitolo,2,"0",STR_PAD_LEFT);
	}else{
		$capitolo = $capitolo;
	}
	$url_capitolo = "capitolo$capitolo";
}


function link_online($url){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL,$url);
    curl_setopt($ch, CURLOPT_NOBODY, 1);
    curl_setopt($ch, CURLOPT_FAILONERROR, 1);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $result = curl_exec($ch);
    curl_close($ch);
    if($result !== FALSE){
        return true;
    }
    else{
        return false;
    }
}
?>