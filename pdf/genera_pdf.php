<?php
$file = base64_decode($_REQUEST["dir"]);
if(!file_exists(substr($file,0,strlen($file)-3).'pdf')){
	$pdf = pdf_new();
	pdf_open_file($pdf,substr($file,0,strlen($file)-3).'pdf');
	pdf_set_parameter($pdf, "imagewarning", "false");
	for($i=1; ; $i++){
	   $image=@pdf_open_image_file($pdf, "tiff", $file, "page", $i);
	   if($image != 0)
	   {
		   $w = pdf_get_value($pdf, "imagewidth", $image);
		   $h = pdf_get_value($pdf, "imageheight", $image);
	
		   pdf_begin_page($pdf, $w/2, $h/2);
		   pdf_place_image($pdf, $image, 0, 0, 0.5);
		   pdf_close_image($pdf, $image);
		   pdf_end_page($pdf);
	   }
	   else
		   break;
	}
	pdf_close($pdf);
}
$fp = file_get_contents(substr($file,0,strlen($file)-3).'pdf');
header("Content-type: application/pdf");
echo $fp;
?>