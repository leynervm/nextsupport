<?php

$folderPath = dirname($_SERVER["SCRIPT_NAME"]);
$urlPath = $_SERVER["REQUEST_URI"];
$url = substr($urlPath, strlen($folderPath));

// echo $folderPath;
// echo $urlPath;
// echo $url;

define('URL', $url);
