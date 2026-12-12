<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers:  Content-Type, X-Auth-Token, Authorization, Origin');
header('Access-Control-Allow-Methods:  POST, PUT, GET');
require 'config.php';

$bc_files = array_diff(scandir(DATA), array('.', '..'));
if (empty($bc_files)) $bc_files = array_merge($bc_files, array_diff(scandir(BADASS), array('.', '..', 'thumbs-down.jpg')));

header('Content-Type: text/xml');
echo '<?xml version="1.0"?>'.PHP_EOL.'<events>'.PHP_EOL;
foreach ($bc_files as $bc_file) {
    list($eventdate, $channelname) = explode('-', basename($bc_file, '.xml'), 2);

    if ($bc_file == 'badass.xml') {
        $content = file(BADASS.$bc_file);
    } else {

        # remove outdated files

        if (time() - intval($eventdate) > EXPIRE) {
            unlink(DATA.$bc_file);
            continue;
        }
        $content = file(DATA.$bc_file);
    }
    for ($i = 1; $i < count($content); $i++) {
        if (strpos($content[$i], '<id>')) continue;
        echo '  '.$content[$i];
    }
}
echo '</events>'.PHP_EOL;
