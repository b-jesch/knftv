<?php
require 'config.php';
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title><?php echo TITLE; ?></title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans+Condensed:wght@300&display=swap" rel="stylesheet">
</head>
<body>
<h3><?php echo TITLE; ?> - Empfehlungen von Usern für User</h3>
<hr>
<div class="wrapper">
<?php

$bc_files = array_diff(scandir(DATA), array('.', '..'));
if (empty($bc_files)) $bc_files = array_merge($bc_files, array_diff(scandir(BADASS), array('.', '..', 'thumbs-down.jpg')));

$all_users = array();
$used_images = array();
foreach ($bc_files as $file) {
    if ($file == 'badass.xml') {
        $xml = simplexml_load_file(BADASS.$file);
    } else {
        $xml = simplexml_load_file(DATA.$file);
    }

    if (!empty($xml->Icon)) array_push($used_images, basename($xml->Icon));
    if (intval($xml->uTime) < intval(time())) continue;

    $dow = intval(date('w', intval($xml->uTime)));
    echo '<div class="item"><div class="pic">';
    echo '<img src="' .$xml->Icon.'" class="bc_image" alt="Movie Screenshot" title="'.$xml->Title.'"></div>'.PHP_EOL;
    echo '<div class="text"><h4>'.$day[$dow].', '.ger_tf($xml->Date,DTF).' auf '.$xml->ChannelName.': '.$xml->Title;
    echo (isset($xml->RunTime)) ? ' ('.$xml->RunTime.' min)</h4>'.PHP_EOL : '</h4>'.PHP_EOL;
    $broadcast = $xml->Broadcasts->Broadcast;
    $broadcasts = json_decode(json_encode((array) $broadcast), true);
    if (!empty($broadcasts)) {
        $gb = array();
        foreach ($broadcasts as $item) $gb[] = ger_tf($item, DTF);
        echo '<h5>weitere Sendetermine: '.implode(', ', $gb).'</h5>'.PHP_EOL;
    }
    echo '<p>'.nl2br($xml->Plot).'</p>'.PHP_EOL.PHP_EOL;
    echo empty($xml->Rating) ? '' : '<p>IMDb: '.sprintf('%1.1f', $xml->Rating);
    echo '<br>Genre: ';
    echo empty($xml->Genre) ? 'unbekannt' : $xml->Genre;
    echo '<br>';

    $recs = $xml->Recommendations->User;
    $users = json_decode(json_encode((array) $recs), true);
    echo 'Empfohlen von: '.implode(', ', $users).'</p></div></div>'.PHP_EOL;
    $all_users = array_merge($all_users, $users);
}

$creation_date = date('d.m.Y H:i');
echo "</div><hr><p class='final'>Kodinerds Empfehlungen, ausgelesen am $creation_date.<br>".PHP_EOL;
echo 'Die aufgeführten Sendungen wurden empfohlen von ' .implode(', ', array_unique($all_users)).'</p>';
?>

<h5>Updated Content available at <a href="<?php echo ROOT.WEB; ?>"><?php echo TITLE; ?></a>. You all are invited to create content using the
<a href="https://www.kodinerds.net/index.php/Thread/68521-RELEASE-KNFTV-Announcer-TV-Tipps-aus-dem-freeTV-von-der-Kodinerds-Community-f%C3%BCr/">Kodinerds freeTV Announcer</a>
Addon on your Kodi. Be part of the Community!
</h5>
</body>
</html>

<?php

# Maintenance, delete all orphaned files in cache

$cache_files = array_diff(scandir(CACHE), array('.', '..'));
foreach ($cache_files as $cache_file) {
    if (!in_array($cache_file, $used_images)) unlink(CACHE.$cache_file);
}
?>

