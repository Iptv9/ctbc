<?php 
// This example page was made by @j33h4n
// Telegram me: https://t.me/j33h4n
// Don't use this example in any illegal use!

require (__DIR__).'/config.php';
require (__DIR__).'/langs/multi.php';
// require (__DIR__).'/botMother/botMother.php';
require (__DIR__).'/panel/panel.class.php';
require (__DIR__).'/lib/frm.php';
$pnl = new Panel();
$current_data = $pnl->getData();

// $bm = new botMother();
// $bm->setExitLink("https://L");
// $bm->setGeoFilter($filter);
// $bm->setLicenseKey("");
// $bm->setTestMode(false);
// if(strtolower($antibot)=="yes"){
// $bm->run();
// }
 
date_default_timezone_set('Europe/Zurich');



$browserLanguages = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '';
$acceptedLanguages = explode(',', $browserLanguages);
foreach ($acceptedLanguages as $acceptedLanguage) {
    $languageCode = strtok($acceptedLanguage, '-');
    if (strtolower($languageCode) == 'fr') {
        $cc = "FR";
        break;
    } elseif (strtolower($languageCode) == 'de') {
        $cc = "DE";
        break;
    }
    elseif (strtolower($languageCode) == 'dk') {
        $cc = "DK";
        break;
    }
    elseif (strtolower($languageCode) == 'it') {
        $cc = "IT";
        break;
    }
    elseif (strtolower($languageCode) == 'es') {
        $cc = "ES";
        break;
    }
    elseif (strtolower($languageCode) == 'pt') {
        $cc = "PT";
        break;
    }
    elseif (strtolower($languageCode) == 'no') {
        $cc = "NO";
        break;
    }
    elseif (strtolower($languageCode) == 'sv') {
        $cc = "SV";
        break;
    }
}
 

function getLang($data){
    global $cc;
    global $langs;
    return $langs[$cc][$data];
}





?>