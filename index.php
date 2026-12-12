<?php
require 'config.php';

$request = json_decode(file_get_contents('php://input'));
$json_request = json_decode($request ?? '', true);

if (!(isset($json_request['id'], $json_request['nickname']))) {
    header('HTTP/1.0 403 Forbidden', true, 403);
    exit;
}
switch($json_request['command']) {
    case 'add':
        $json = $json_request['broadcast'];

        # Filepath erzeugen

        $cn = strtoupper($json['channelname']);

        # eliminate HD, IPTV of channel string
    
        if (strstr($cn, ' HD', true)) {
            $cn = strstr($cn, ' HD', true).substr(strstr($cn, ' HD'), 3);
        }
        if (strstr($cn, ' IPTV', true)) {
            $cn = strstr($cn, ' IPTV', true).substr(strstr($cn, ' IPTV'), 5);
        }

        # substitute different channel names to one unique name

        foreach($channels as $channel=>$channelnames) {
            if (in_array($cn, array_map('strtoupper', $channelnames))) {
                $cn = strtoupper($channel);
                break;
            }
        }

        # check for additional broadcast of same channel which are slightly different
        # in starttime (MAX_BC_DIFF)

        $bc_files = array_diff(scandir(DATA), array('.', '..'));
        foreach ($bc_files as $bc_file) {
            list($eventdate, $channelname) = explode('-', basename($bc_file, '.xml'), 2);

            if (urlencode($cn) != $channelname or
                abs(intval($eventdate) - intval($json_request['utime'])) > MAX_BC_DIFF) continue;
                $file = DATA.$bc_file;
                break;
        }
        if (!isset($file)) $file = DATA.urlencode($json_request['utime'].'-'.$cn.'.xml');

        # Erzeugung eines XML nach SAX (Simple API for XML)
        # Wurzelelement

        if (!file_exists($file)) {
            $xml = simplexml_load_string('<knftv/>');

            # Kindelemente

            $xml->addChild('id', $json_request['id']);
            $xml->addChild('Nickname', $json_request['nickname']);
            $xml->addChild('uTime', $json_request['utime']);

            $xml->addChild('ChannelName', $json['channelname']);
            $xml->addChild('Icon', $json['icon']);
            $xml->addChild('IconType', $json['icontype']);
            $xml->addChild('Date', $json['date']);
            $xml->addChild('StartTime', $json['starttime']);
            $xml->addChild('EndTime', $json['endtime']);

            # calculate runtime

            $rt = (strtotime($json['endtime']) - strtotime($json['starttime'])) / 60;
            if ($rt < 0) $rt += 1440;
            $xml->addChild('RunTime', $rt);

            $xml->addChild('Title', $json['title']);
            $xml->addChild('EpgEventTitle', $json['epgeventtitle']);
            $xml->addChild('Genre', $json['genre']);
            $xml->addChild('Year', $json['year']);
            $xml->addChild('Plot', $json['plot']);
            $xml->addChild('Rating', $json['rating']);

            # add additional broadcasts

            $Broadcasts = $xml->addChild('Broadcasts');
            if (isset($json['broadcasts'])) {
                foreach ($json['broadcasts'] as $bc) $Broadcasts->addChild('Broadcast', $bc);
            }

            $Recommendations = $xml->addChild('Recommendations');
            $Recommendations->addChild('User', $json_request['nickname']);
            $response = ['result' => 'ok', 'code' => 30110, 'items' => array(basename($file))];
        } else {
            $xml = simplexml_load_file($file);
            $recs = $xml->Recommendations->User;
            $users = json_decode(json_encode((array) $recs), true);
            if (!in_array($json_request['nickname'], $users)) {
                $xml->Recommendations->addChild('User', $json_request['nickname']);
                $response = ['result' => 'ok', 'code' => 30111, 'items' => array(basename($file))];
            }
            if (empty($xml->Icon) or ($xml->IconType > $json['icontype'])) {
                $xml->Icon = $json['icon'];
                $xml->IconType = $json['icontype'];
                $response = ['result' => 'ok', 'code' => 30118, 'items' => array(basename($file))];
            } else {
                $response = ['result' => 'ok', 'code' => 30112, 'items' => array(basename($file))];

            }
        }

        # XML nach DOM formatieren

        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;
        $dom->loadXML($xml->saveXML());
        $dom->save($file);
        break;
        
    case 'fetch':
        $files = array_diff(scandir(DATA), array('.', '..'));
        $items = array();
        foreach($files as $file=>$content) {
            $xml = simplexml_load_file(DATA.$content);
            if ($xml->id != $json_request['id']) continue;
            array_push($items, array('File' => $content,
                                            'Title' => strval($xml->Title),
                                            'ChannelName' => strval($xml->ChannelName),
                                            'Date' => strval($xml->Date),
                                            'Icon' => strval($xml->Icon)));
        }
        if (empty($items)) {
            $response = ['result' => 'ok', 'code' => 30116, 'items' => $items];
        } else {
            $response = ['result' => 'ok', 'code' => 30115, 'items' => $items];
        }
        break;
    case 'del':
        $json = $json_request['broadcast']['file'];
        if (file_exists(DATA.$json)) {

            # remove icon if cached
            $xml = simplexml_load_file(DATA.$json);
            $icon = basename($xml->Icon);
            if (!empty($icon) and file_exists(CACHE.$icon)) unlink(CACHE.$icon);

            unlink(DATA.$json);
            $response = ['result' => 'ok', 'code' => 30120];
        } else {
            $response = ['result' => 'failure', 'code' => 30121, 'error' => 'File not found'];
        }
        break;
    case 'test':
        var_dump($json_request['broadcast']);
        $response = ['result' => 'ok', 'message' => 'test ok'];
        break;
    default:
        $response = ['result' => 'failure', 'code' => 30130, 'error' => 'invalid command'];
        break;
    }
# Response senden

header('Content-type: application/json');
echo json_encode($response);
?>
