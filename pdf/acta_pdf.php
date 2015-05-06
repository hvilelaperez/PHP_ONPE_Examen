<?php

$file = base64_decode($_REQUEST["dir"]);
if(!file_exists($file))
exit;
$fp = file_get_contents($file);
header("Content-type: application/pdf");
echo $fp;

?>