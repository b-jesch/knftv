<?php
require 'config.php';
echo '<pre>';
$creation_date = date('d.m.Y H:i');
echo '[size=14]'.TITLE.', Empfehlungen von Usern für User - Snapshot vom '.$creation_date.'[/size]'.PHP_EOL;
echo '[b]Eine aktuelle Übersicht gibt es auf dem [url=\''.ROOT.WEB.'\']Kodinerds freeTV Announcement Server[/url][/b]'.PHP_EOL;
echo 'Einige der empfohlenen Sendungen können sich zum Zeitpunkt der Ausstrahlung in den jeweiligen Mediatheken befinden. Nachschauen lohnt sich!'.PHP_EOL;
$bc_files = array_diff(scandir(DATA), array('.', '..'));

if (empty($bc_files)) $bc_files = array_merge($bc_files, array_diff(scandir(BADASS), array('.', '..', 'thumbs-down.jpg')));

$all_users = array();
$used_images = array();
echo '[list]';
foreach ($bc_files as $file) {
    if ($file == 'badass.xml') {
        $xml = simplexml_load_file(BADASS.$file);
    } else {
        $xml = simplexml_load_file(DATA.$file);
    }

    if (!empty($xml->Icon)) array_push($used_images, basename($xml->Icon));
    if (intval($xml->uTime) < intval(time())) continue;

    $dow = intval(date('w', intval($xml->uTime)));
    echo '[*][size=14]'.$day[$dow].', '.ger_tf($xml->Date,DTF).' auf '.$xml->ChannelName.': '.$xml->Title.'[/size]'.PHP_EOL;
    $broadcast = $xml->Broadcasts->Broadcast;
    $broadcasts = json_decode(json_encode((array) $broadcast), true);
    if (!empty($broadcasts)) {
        $gb = array();
        foreach ($broadcasts as $item) $gb[] = ger_tf($item, DTF);
        echo '[b]weitere Sendetermine: '.implode(', ', $gb).'[/b]'.PHP_EOL;
    }
    echo PHP_EOL.substr($xml->Plot, 0, strrpos(substr($xml->Plot, 0,255), ' ')).'...'.PHP_EOL.PHP_EOL;
    # echo 'IMDb: ';
    # echo empty($xml->Rating) ? 'k.A.'.PHP_EOL : sprintf('%1.1f', $xml->Rating).PHP_EOL;
    echo 'Genre: ';
    echo empty($xml->Genre) ? 'unbekannt'.PHP_EOL : $xml->Genre.PHP_EOL;

    $recs = $xml->Recommendations->User;
    $users = json_decode(json_encode((array) $recs), true);
    echo 'Empfohlen von: '.implode(', ', $users).PHP_EOL.PHP_EOL;
    $all_users = array_merge($all_users, $users);
}
echo '[/list]'.PHP_EOL;

echo '[b]Die aufgeführten Sendungen wurden empfohlen von: @' .implode(', @', array_unique($all_users)). ' [/b]' .PHP_EOL.PHP_EOL;
echo "Updated content available at [url='".ROOT.WEB."']<?php echo TITLE; ?>[/url]. ";
echo "Content ready for providing into forums (BBCode) you'll find at [url='".ROOT.BBC."']<?php echo ROOT.BBC; ?>[/url]. ";
echo 'You all are invited to create content using the ';
echo "[url='https://www.kodinerds.net/index.php/Thread/68521-RELEASE-KNFTV-Announcer-TV-Tipps-aus-dem-freeTV-von-der-Kodinerds-Community-f%C3%BCr/']\"Kodinerds freeTV Announcer\"[/url] Addon on your Kodi. [b]Be an active part of the Community![/b]";
echo '</pre>' .PHP_EOL;

# Maintenance, delete all orphaned files in cache

$cache_files = array_diff(scandir(CACHE), array('.', '..'));
foreach ($cache_files as $cache_file) {
    if (!in_array($cache_file, $used_images)) unlink(CACHE.$cache_file);
}
