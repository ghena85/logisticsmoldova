<?

$address_id = ceil($_GET['address_id']);
$agent_list = get_rows("agent");
if (isset($_GET['page']))
{
	$page=ceil($_GET['page']);
}
else
{
	$page=0;
}
$table=$db_prefix."_comercial";
$page_list="index.php?module=comercial_list";
$page_item="index.php?module=comercial_item";

$picture_path = "../picture_library/comercial/";

if (isset($_POST['submit_x'])) {
	error_log("=== COMERCIAL ITEM SAVE DEBUG ===");
	error_log("POST data: " . print_r($_POST, true));
	error_log("price_on_glemus_ru value: " . (isset($_POST["price_on_glemus_ru"]) ? $_POST["price_on_glemus_ru"] : "NOT SET"));

	if ($_POST['id']<>"")
	{
		$id = ceil($_POST['id']);
	}
	else
	{
		mysql_query("insert into `$table`(`address_id`) values('$address_id')");
		$id = mysql_insert_id();
	}

   
   // echo "Coord :".$_POST['coord'];
	$coord=$_POST['coord'];
	$coord=str_replace("(","",$coord);
	$coord=str_replace(")","",$coord);
	$coord=str_replace(" ","",$coord);
	$arr=explode(",",$coord);
	
    if($_POST['coord']) {
     $q1="update `$table` set `map_x`='$arr[0]' , `map_y`='$arr[1]' where `id`='".$id."' ";   
	 $res=mysql_query($q1); 	

	 }
   
	
     mysql_query("update `$table` set
	`address_id` = '".$address_id."',`disponibil_en` = '".mysql_text_secure($_POST['disponibil_en'])."',`disponibil_ru` = '".mysql_text_secure($_POST['disponibil_ru'])."',`investor_id`='".mysql_text_secure($_POST['investor_id'])."',`comercial_nr`='".mysql_text_secure($_POST['comercial_nr'])."',
	`type1`='".mysql_text_secure($_POST['type1'])."',`type2`='".mysql_text_secure($_POST['type2'])."',`type3`='".mysql_text_secure($_POST['type3'])."',`page_title_ru`='".mysql_text_secure($_POST['page_title_ru'])."',`page_title_en`='".mysql_text_secure($_POST['page_title_en'])."',
	`meta_description_ru`='".mysql_text_secure($_POST['meta_description_ru'])."',`meta_keywords_en`='".mysql_text_secure($_POST['meta_keywords_en'])."',`meta_keywords_ru`='".mysql_text_secure($_POST['meta_keywords_ru'])."',
	`addinf_en`='".mysql_text_secure($_POST['addinf_en'])."',`addinf_ru`='".mysql_text_secure($_POST['addinf_ru'])."',`meta_description_en`='".mysql_text_secure($_POST['meta_description_en'])."',
	`area`='".mysql_text_secure($_POST['area'])."',`office_type`='".mysql_text_secure($_POST['office_type'])."',`district`='".mysql_text_secure($_POST['district'])."',
	`has_elevator`='".mysql_text_secure($_POST['has_elevator'])."',`has_security`='".mysql_text_secure($_POST['has_security'])."',`room_number`='".mysql_text_secure($_POST['room_number'])."',
	`floor`='".mysql_text_secure($_POST['floor'])."',`conditioning`='".mysql_text_secure($_POST['conditioning'])."',`has_parking`='".mysql_text_secure($_POST['has_parking'])."',
	`garage`='".mysql_text_secure($_POST['garage'])."',`floornum`='".mysql_text_secure($_POST['floornum'])."',`price`='".mysql_text_secure($_POST['price'])."',
	`heatsys`='".mysql_text_secure($_POST['heatsys'])."',`furniture`='".mysql_text_secure($_POST['furniture'])."',`phone`='".mysql_text_secure($_POST['phone'])."',
	`livspace`='".mysql_text_secure($_POST['livspace'])."',`ground_area`='".mysql_text_secure($_POST['ground_area'])."',`price_1m`='".mysql_text_secure($_POST['price_1m'])."'
	,`from`='".mysql_text_secure($_POST['from'])."',`from_to`='".mysql_text_secure($_POST['from_to'])."',`to`='".mysql_text_secure($_POST['to'])."',`name_en`='".mysql_text_secure($_POST['name_en'])."',`name_ru`='".mysql_text_secure($_POST['name_ru'])."'
	,`loc_ru`='".mysql_text_secure($_POST['loc_ru'])."',`loc_en`='".mysql_text_secure($_POST['loc_en'])."'	
	,`util_ru`='".mysql_text_secure($_POST['util_ru'])."',`util_en`='".mysql_text_secure($_POST['util_en'])."'
	,`fee_ru`='".mysql_text_secure($_POST['fee_ru'])."',`fee_en`='".mysql_text_secure($_POST['fee_en'])."',`s1`='".mysql_text_secure($_POST['s1'])."',`s2`='".mysql_text_secure($_POST['s2'])."',`s3`='".mysql_text_secure($_POST['s3'])."',`s4`='".mysql_text_secure($_POST['s4'])."',`s5`='".mysql_text_secure($_POST['s5'])."',
	
	    `az_ru`='".mysql_text_secure($_POST['az_ru'])."',
		`az_en`='".mysql_text_secure($_POST['az_en'])."',	
	    `name2_en`='".mysql_text_secure($_POST['name2_en'])."',
		`name2_ru`='".mysql_text_secure($_POST['name2_ru'])."',
		`name2_it`='".mysql_text_secure($_POST['name2_it'])."',
		`on_home_glemus`='".mysql_text_secure($_POST['on_home_glemus'])."',
		
		`new_on_glemus`='".mysql_text_secure($_POST['new_on_glemus'])."',
		`hot_on_glemus`='".mysql_text_secure($_POST['hot_on_glemus'])."',
		`rented_on_glemus`='".mysql_text_secure($_POST['rented_on_glemus'])."',
		
		`price_on_glemus_ru`='".mysql_text_secure($_POST['price_on_glemus_ru'])."',
		`price_on_glemus_en`='".mysql_text_secure($_POST['price_on_glemus_en'])."',
		
	    `agent_note_en`='".mysql_text_secure($_POST['agent_note_en'])."',
		`agent_note_ru`='".mysql_text_secure($_POST['agent_note_ru'])."',
		`agent_note_it`='".mysql_text_secure($_POST['agent_note_it'])."',
		`agent_id`='".mysql_text_secure($_POST['agent_id'])."',
		
		`address_glemus_en`='".mysql_text_secure($_POST['address_glemus_en'])."',
		`address_glemus_ru`='".mysql_text_secure($_POST['address_glemus_ru'])."',
		`address_glemus_it`='".mysql_text_secure($_POST['address_glemus_it'])."',		
		
	    `comments_en`='".mysql_text_secure($_POST['comments_en'])."',
		`comments_ru`='".mysql_text_secure($_POST['comments_ru'])."',
		`comments_it`='".mysql_text_secure($_POST['comments_it'])."',

		`totalPhotos`='".mysql_text_secure($_POST['totalPhotos'])."',
			
		`management`='".($_POST['management'])."',
		
	`url`='".str_replace('/','_',str_replace('.','_',str_replace(',','_',str_replace(' ','_',$_POST['url']))))."'
	where `id`='".$id."'");
	error_log("Query executed");
	error_log("MySQL Error: " . mysql_error());


		// incarcam foto pt glemus
		if (is_uploaded_file($_FILES['picture_g']['tmp_name']))
		{
			move_uploaded_file($_FILES['picture_g']['tmp_name'],$picture_path.$id."_g.jpg"); 	
		}
		
		
	$obj  = new ImgUtils();
	
	for($i=1;$i<=21;$i++)
	{	
		if (is_uploaded_file($_FILES['picture_'.$i.'_b']['tmp_name']))
		{
		 
			if (is_jpeg($_FILES['picture_'.$i.'_b']["name"]))
			{
				move_uploaded_file($_FILES['picture_'.$i.'_b']['tmp_name'],$picture_path.$id."_".$i.".jpg");				
				//big
				ImageThumb($picture_path.$id."_".$i.".jpg",$picture_path.$id."_".$i."b.jpg", "jpg",1024);			
				chmod($picture_path.$id."_".$i."b.jpg",0777);				
				// little
				ImageThumb($picture_path.$id."_".$i.".jpg",$picture_path.$id."_".$i.".jpg", "jpg",180);				
				chmod($picture_path.$id."_".$i.".jpg",0777);
				
					        if($i==1)
							{
								
								//5 - foto pentru lista prima pagina glemus 220px pe 170px
								$obj->Make($picture_path.$id."_".$i.".jpg",$picture_path.$id."_".$i."g.jpg", 0,0,220,170, 1, false);
							
								$file_b = $picture_path.$id."_".$i."b.jpg";	
								$file_new = $picture_path.$id."_".$i;								
								//6 - foto pentru lista prima pagina glemus 480px pe 257px
								$obj->Make($file_b,$file_new.'h.jpg', 0,0,480,257, 0, false);
								
								
							}				
				
/*
							
							//punem water_mark
							$file_b = $picture_path.$id."_".$i."b.jpg";	
							$path = $file_b;								
							$image = imagecreatefromstring(file_get_contents($path));
							$w = imagesx($image);
							$h = imagesy($image);
							$watermark = imagecreatefrompng($_SERVER['DOCUMENT_ROOT'].'/img/watermark.png');
							$ww = imagesx($watermark);
							$wh = imagesy($watermark);
							imagecopy($image, $watermark, (($w/2)-($ww/2)), $h/2-$wh/2, 0, 0, $ww, $wh);
							imagejpeg($image,$path);
							// end watermark	
*/							
				
			}
		}		
	}
	
	// foto street
	for($i=23;$i<=27;$i++)
	{	
		if (is_uploaded_file($_FILES['picture_'.$i.'_b']['tmp_name']))
		{
		 
			if (is_jpeg($_FILES['picture_'.$i.'_b']["name"]))
			{
				move_uploaded_file($_FILES['picture_'.$i.'_b']['tmp_name'],$picture_path.$id."_".$i.".jpg");				
				//big
				ImageThumb($picture_path.$id."_".$i.".jpg",$picture_path.$id."_".$i."b.jpg", "jpg",1024);			
				chmod($picture_path.$id."_".$i."b.jpg",0777);				
				// little
				ImageThumb($picture_path.$id."_".$i.".jpg",$picture_path.$id."_".$i.".jpg", "jpg",180);				
				chmod($picture_path.$id."_".$i.".jpg",0777);
				
							//punem water_mark
							/*
							$file_b = $picture_path.$id."_".$i."b.jpg";	
							$path = $file_b;								
							$image = imagecreatefromstring(file_get_contents($path));
							$w = imagesx($image);
							$h = imagesy($image);
							$watermark = imagecreatefrompng($_SERVER['DOCUMENT_ROOT'].'/img/watermark.png');
							$ww = imagesx($watermark);
							$wh = imagesy($watermark);
							imagecopy($image, $watermark, (($w/2)-($ww/2)), $h/2-$wh/2, 0, 0, $ww, $wh);
							imagejpeg($image,$path);
							*/
							// end watermark					
				
			}
		}		
	}	

}
	error_log("Query executed");
	error_log("MySQL Error: " . mysql_error());

	echo mysql_error();
	header("Location:".$page_list);
	exit();
}

$id = ceil($_GET['id']);

if ($id>0)
{
	$edit_item = get_item($table,$id);
	
	if(isset($_GET['del_fotog']))
	{
	  // glemus
	  if (file_exists($picture_path.$id."_g.jpg"))
	  {
		 unlink($picture_path.$id."_g.jpg");
	  }	
	}
	
	if (isset($_GET['del_foto']))
	{
		$num_foto = ceil($_GET['del_foto']);
		if (file_exists($picture_path.$id."_".$num_foto.".jpg"))
		{
			unlink($picture_path.$id."_".$num_foto.".jpg");
		}
		if (file_exists($picture_path.$id."_".$num_foto."b.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."b.jpg");
		}
		if (file_exists($picture_path.$id."_".$num_foto."h.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."h.jpg");
		}		
	}
}
else
{
	$edit_item = array();
}
//echo mysql_error();
//echo "<pre>";print_r($edit_item);echo"</pre>";

$type_list = array("retail "=>"Retail ","office"=>"Офис в офисном здании","build"=>"Офис в отдельном здании");
$investor_list = get_list("*",$db_prefix."_investor","","name","asc");
//echo "<pre>";print_r($investor_list);echo"</pre>";
$streets_list = get_list("*",$db_prefix."_comercial_street","","title_ru","asc");
$comercial_type = array("");
$office_type_list = array("В офисном здании","Отдельностоящий");

$yes_no_list = array("Да","Нет");

//echo "<pre>";print_r($disctict_list);echo"</pre>";

$small_size = 180;
$big_size = 200;


class ImgUtils
{  
   static function Make($imgPath,$imgThumbPath, $top = 0, $left = 0, $t_wd = 0, $t_ht = 0, $type = 0, $copyright=false)
    // type = 0 foratat la inaltimea sau latima specificata 
    // type = 1 scaleaza dupa inaltime sau latima
    // type = 2 copie o bucata din imagine   
    {      	  	
     $image_info = self::GetImgSize($imgPath); // see EXIF for faster way
   
     switch ($image_info['mime']) {
        case 'image/gif':
            if (imagetypes() & IMG_GIF)  { // not the same as IMAGETYPE
                $im = imageCreateFromGIF($imgPath) ;                 
            } else {
                $ermsg = 'GIF images are not supported<br />';
            }
            break;
        case 'image/jpeg':
            if (imagetypes() & IMG_JPG)  {
                $im = imageCreateFromJPEG($imgPath) ;
            } else {
                $ermsg = 'JPEG images are not supported<br />';
            }
            break;
        case 'image/png':
            if (imagetypes() & IMG_PNG)  {
                $im = imageCreateFromPNG($imgPath) ;
            } else {
                $ermsg = 'PNG images are not supported<br />';
            }
            break;
        case 'image/wbmp':
            if (imagetypes() & IMG_WBMP)  {
                $im = imageCreateFromWBMP($imgPath) ;
            } else {
                $ermsg = 'WBMP images are not supported<br />';
            }
            break;        
        default:
            $ermsg = $image_info['mime'].' images are not supported<br />';
            break;
    }
    
    if (!isset($ermsg)) 
    {    	 
    	if     ( $type == 1 )  $finim = self::rezWidthOrHeght($im,$t_wd, $t_ht);  
    	elseif ( $type == 2 )  $finim = self::rezCopy($im, $top, $left, $t_wd, $t_ht);   	        
        else 			       $finim = self::rezWidthAndHeght($im,$t_wd, $t_ht);

        if ($copyright) $finim = self::GetCopyright($finim, $copyright);
        
        //self::CreateRecursiveDirectory($imgThumbPath);
          
        switch ($image_info['mime'])
		{
	     case 'image/gif' : if (imagetypes() & IMG_GIF) imagegif ($finim, $imgThumbPath, 80); break;
		 case 'image/jpeg':	if (imagetypes() & IMG_JPG) imagejpeg($finim, $imgThumbPath, 80); break;
		 case 'image/png' :	if (imagetypes() & IMG_PNG) imagepng ($finim, $imgThumbPath, 8, NULL); break;
		 case 'image/wbmp':	if (imagetypes() & IMG_WBMP) imagewbmp($finim, $imgThumbPath, ImageColorClosest(255,255,255)); break;
		 case 'image/bmp' :	if (imagetypes() & IMG_WBMP) imagejpeg($finim, $imgThumbPath, 80); break;
		 default: imagejpeg($finim, $imgThumbPath, 80); break;
		}
		imageDestroy($im);
		imageDestroy($finim);
    }
    
    return isset($ermsg)?$ermsg:NULL;    
  }
  
  static function GetImgSize($imgPath) 
  {
  	return getImageSize($imgPath) ; // see EXIF for faster way
  }
  
  static function rezWidthOrHeght($im,$t_wd, $t_ht)
  {
    	$o_wd = imagesx($im);  $o_ht = imagesy($im);
        
          if ($o_wd < $t_wd) $t_wd = $o_wd;
          if ($o_ht < $t_ht) $t_ht = $o_ht;
        
          if ($o_ht > $o_wd)
          {        
            if ($t_ht < $o_ht) $t_wd = round( $o_wd * $t_ht / $o_ht);          
            if ($t_wd < $o_wd) $t_ht = round( $o_ht * $t_wd / $o_wd);
          }
          else
          {
            if ($t_wd < $o_wd) $t_ht = round( $o_ht * $t_wd / $o_wd);          
            if ($t_ht < $o_ht) $t_wd = round( $o_wd * $t_ht / $o_ht);          
          }
          $finim = imageCreateTrueColor($t_wd,$t_ht);  
          self::setTransparency($finim, $im);
               
          imageCopyResampled($finim, $im, 0, 0, 0, 0, $t_wd, $t_ht, $o_wd, $o_ht);
   	return $finim;
  }
  
  static function rezWidthAndHeght($im,$t_wd, $t_ht)
  {
    	$w0 = imagesx($im);  $h0 = imagesy($im); 
    	if ($w0/$h0 < $t_wd/$t_ht) 
    	  { $rap = $t_wd/$w0; $dstW = $t_wd;         $dstH = $h0*$t_wd/$w0; }
		else 					   
		  { $rap = $t_ht/$h0; $dstW = $w0*$t_ht/$h0; $dstH = $t_ht; }
		
		if ($w0/$h0 < $t_wd/$t_ht)	
		  { $rap = $t_wd/$w0; $dstW = $t_wd;         $dstH = $h0*$t_wd/$w0; }
		else 						
		  { $rap = $t_ht/$h0; $dstW = $w0*$t_ht/$h0; $dstH = $t_ht; }

		$finim = imagecreatetruecolor($t_wd,$t_ht);
		self::setTransparency($finim, $im);
		
		imagecopyresampled($finim, $im, 0, 0,($dstW/2-$t_wd/2)/$rap, ($dstH/2 - $t_ht/2)/$rap, $t_wd, $t_ht, $t_wd/$rap, $t_ht/$rap);
	 return $finim;
  }
  
  static function rezCopy($im, $top, $left, $t_wd, $t_ht)
  {
  	$finim = imagecreatetruecolor($t_wd,$t_ht);
  	self::setTransparency($finim, $im);
	imagecopyresampled($finim, $im, 0, 0, $left, $top, $t_wd, $t_ht, $t_wd, $t_ht );
	  
	return $finim;
  } 
  
  static function GetCopyright($im, $src)
  {	
    	$copyright = imagecreatefrompng($src);
    	$wc = imagesx($copyright);  $hc = imagesy($copyright);
    	$w0 = imagesx($im);  $h0 = imagesy($im);    	    	
    	imagecopy($im, $copyright, $w0-$wc, $h0-$hc, 0, 0, $wc, $hc);    	    	    	
    	return $im;
  }
  
  static function setTransparency($new_image,$image_source)
  {
    imagecolortransparent($new_image, imagecolorallocatealpha($new_image, 0, 0, 0, 127));
    imagealphablending($new_image, false);
    imagesavealpha($new_image, true);
  }
  
}


function ImageThumb($sourceImage, $destImage, $type = "png",$w) {

$type = strtolower($type);
$imageSize = getimagesize($sourceImage);
$wi=$imageSize[0];$hi=$imageSize[1];

$newWidth=$w; $newHeight=$w;
if ($wi>$newWidth || $hi>$newHeight) 
  {
  if($wi<$hi)			$newWidth=($newHeight/$hi)*$wi;
  elseif ($wi>$hi)	$newHeight=($newWidth/$wi)*$hi;
  } 
else { $newWidth=$wi; $newHeight=$hi;}

switch(image_type_to_mime_type($imageSize[2])) {
case "image/jpeg":
$image = imagecreatefromjpeg($sourceImage);
break;
case "image/gif":
$image = imagecreatefromgif($sourceImage);
break;
case "image/png":
$image = imagecreatefrompng($sourceImage);
break;
default:
$t = image_type_to_mime_type($imageSize[2]);
echo "The file type {$t} is not supported, please use either jpeg, gif, or png";
break;}
$thumb = imagecreatetruecolor($newWidth, $newHeight);
imagecopyresampled($thumb, $image, 0, 0, 0, 0, $newWidth, $newHeight, $imageSize[0], $imageSize[1]);
switch($type) {
case "jpg":
case "jpeg":
imagejpeg($thumb, $destImage);
break;
case "gif":
imagegif($thumb, $destImage);
break;
case "png":
imagepng($thumb, $destImage);
break;
default:
"The image type {$type} is not supported, please choose another.";
break;}
imagedestroy($image);
imagedestroy($thumb);
}

?>