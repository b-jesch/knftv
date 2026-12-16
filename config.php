<?php

const ROOT = 'https://knftv.kodinerds.net/';
const WEB = 'web.php';
const BBC = 'nerds.php';
const DATA = 'data/';
const BADASS = 'badass/';

const TITLE = 'Kodinerds freeTV Announcement Service';
const EXPIRE = 28800;                # 8 Hours (in seconds)
const MAX_BC_DIFF = 600;             # max Time diff between announcements of same channel in seconds
                                     # to handle this as same broadcast
const CACHE = 'cache/';              # Image cache
const IMAGE_NAME = 'icon';           # Image name
const MAX_X = 1280;                  # Image width
const MAX_Y = 720;                   # Image height

$day = array('So.', 'Mo.', 'Di.', 'Mi.', 'Do.', 'Fr.', 'Sa.');

const DTF = 'd.m.Y H:i';             # German Datetime format


$channels['RTL2'] = array('RTL2', 'RTL 2', 'RTLII', 'RTL II', 'RTLzwei', 'RTL zwei');
$channels['ZDF_neo'] = array('ZDFneo', 'ZDF neo');
$channels['Tele 5'] = array('TELE5', 'TELE 5');
$channels['Nitro'] = array('RTL Nitro', 'NITRO', 'RTLnitro');
$channels['ProSieben'] = array('PRO7', 'PRO Sieben');
$channels['SAT.1'] = array('Sat 1', 'Sat1');
$channels['ARD'] = array('Das Erste');
$channels['ZDF.kultur'] = array('ZDF Kultur', 'ZDFkultur');
$channels['Servus TV'] = array('Servus TV Deutschland', 'ServusTV Deutschland');

# Dritte Programme

$channels['BR'] = array('Bayern', 'BR Fernsehen Süd', 'BR Fernsehen Nord', 'Bayerisches Fernsehen');
$channels['mdr'] = array('mdr Sachsen', 'mdr Sachsen-Anhalt', 'mdr S-Anhalt', 'mdr Thüringen');
$channels['NDR'] = array('NDR FS NDS', 'NDR FS MV', 'NDR FS HH', 'NDR FS SH');
$channels['rbb'] = array('rbb Berlin', 'rbb Brandenburg');
$channels['WDR'] = array('WDR Aachen', 'WDR Duisburg', 'WDR Wuppertal', 'WDR Dortmund', 'WDR Bielefeld',
    'WDR Siegen', 'WDR Düsseldorf', 'WDR Essen', 'WDR Köln', 'WDR Bonn', 'WDR Münster');
$channels['SWR'] = array('SWR Baden Württemberg', 'SWR BW', 'SWR Rheinland Pfalz', 'SWR RP');

function ger_tf($datetime, $f_out, $f_in='Y-m-d H:i') {
    if (empty($datetime)) return '';
    $dt = DateTime::createFromFormat($f_in, $datetime)->format($f_out);
    if ($dt) return $dt;
    return $datetime;
}
