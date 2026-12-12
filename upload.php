<?php
require 'config.php';

if ($_FILES[IMAGE_NAME]['error'] != UPLOAD_ERR_OK) {
    $response = ['result' => 'failure', 'code' => 30102, 'error' => 'could not upload file (' . $_FILES[IMAGE_NAME]['error'] . ')'];
    header('Content-type: application/json');
    echo json_encode($response);
    exit();
}

$imgname = time();
$img = getimagesize($_FILES[IMAGE_NAME]['tmp_name']);

$width = $img[0];
$height = $img[1];
$type = $img[2];

$resize = false;

if ($width > MAX_X or $height > MAX_Y) {
    if ($width / $height >= 1) {
        $x = MAX_X;
        $y = MAX_X * $height / $width;
    } else {
        $x = MAX_Y * $width / $height;
        $y = MAX_Y;
    }
    if ($type == IMAGETYPE_GIF) {
        $ram = imagecreatefromgif($_FILES[IMAGE_NAME]['tmp_name']);
    } elseif ($type == IMAGETYPE_JPEG) {
        $ram = imagecreatefromjpeg($_FILES[IMAGE_NAME]['tmp_name']);
    } elseif ($type == IMAGETYPE_PNG) {
        $ram = imagecreatefrompng($_FILES[IMAGE_NAME]['tmp_name']);
    } else {
        $result = move_uploaded_file($_FILES[IMAGE_NAME]['tmp_name'], CACHE.$imgname);
        $response = ['result' => 'ok', 'code' => 30104, 'items' => CACHE.$imgname];

        header('Content-type: application/json');
        echo json_encode($response);
        exit;
    }
    $img_new = imagecreatetruecolor($x, $y);
    imagecopyresampled($img_new, $ram, 0, 0, 0,0, $x, $y, $width, $height);
    $result = imagejpeg($img_new, CACHE.$imgname);
    imagedestroy($ram);
    imagedestroy($img_new);
    $response = ['result' => 'ok', 'code' => 30100, 'items' => CACHE.$imgname];

} else {

    if ($width < MAX_X / 8 or $height < MAX_Y / 6) {
        $result = false;
        $response = ['result' => 'failure', 'code' => 30103, 'error' => 'Preview image unsuitable'];
    } else {
        $result = move_uploaded_file($_FILES[IMAGE_NAME]['tmp_name'], CACHE.$imgname);
        $response = ['result' => 'ok', 'code' => 30104, 'items' => CACHE.$imgname];
    }
}
header('Content-type: application/json');
echo json_encode($response);
?>