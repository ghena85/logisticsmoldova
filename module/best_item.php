<? 
function get_max_id($table)
{  
  $query="select MAX(id) AS id from `$table`";  
  $res = mysql_fetch_row(mysql_query($query));
  return $res['0'];  
} 
 
function get_rind($row,$id)
{  
  $query="select `$row` from `houses` where `id` = $id ";  
  $res = mysql_fetch_row(mysql_query($query));
  return $res['0'];  
} 


$table="houses_best";
$page_list="index.php?module=best_list";
$page_item="index.php?module=best_item";
$picture_path = "../services/houses_best/";
$tip = '';
$abonati_list = get_list("*",'abonati',"","name","asc");

if (isset($_POST['submit_x']))
{


	if ($_POST['id']<>"")
	{
		$id = ceil($_POST['id']);		
	}
	else
	{		
		mysql_query("INSERT INTO `$table` (`name_ru`) VALUES ('')");
		$id = get_max_id($table,'id');	
	}
	
		$querys="update `$table` set	
	    `name_ru`='".mysql_text_secure($_POST['name_ru'])."',
		`name_en`='".mysql_secure($_POST['name_en'])."',
		`name_it`='".mysql_secure($_POST['name_it'])."',		
		
	    `desc_en`='".mysql_secure($_POST['desc_en'])."',
		`desc_ru`='".mysql_text_secure($_POST['desc_ru'])."',
		`desc_it`='".mysql_secure($_POST['desc_it'])."',		
		
	    `link_en`='".mysql_secure($_POST['link_en'])."',
		`link_ru`='".mysql_text_secure($_POST['link_ru'])."',
		`link_it`='".mysql_secure($_POST['link_it'])."'
		where `id`='".$id."' ";
		$rezult=mysql_query($querys);

		
	// initializam clasa de resize
	$obj  = new ImgUtils();
	$i =1;
		if (is_uploaded_file($_FILES['picture_1_b']['tmp_name']))
		{
		
								move_uploaded_file($_FILES['picture_1_b']['tmp_name'],$picture_path.$id."_".$i."b.jpg");                                
									
								/*
								// 2 img big slider in detail _$ibig								 $obj->Make($picture_path.$id."_".$i.".jpg",$picture_path.$id."_".$i."b.jpg", 0,0,690,380, 1, false);
*/
                            // big
                              //  ImageThumb($picture_path.$id."_".$i.".jpg",$picture_path.$id."_".$i."b.jpg", "jpg",692);	
							  
								mysql_query("update `$table` set `photo".$i."`='".$picture_path.$id."_".$i."b.jpg' where `id`='".$id."'");
               
        }
        

	mysql_query("delete from `".$db_prefix."_credit_method` where `house_id`='".$id."'");
	echo mysql_error();
	$cart_arr = $_POST['cart'];
	if (is_array($cart_arr))
	{
		foreach($cart_arr as $cart_item)
		{
			mysql_query("insert into `".$db_prefix."_credit_method` values('','".$id."','".$cart_item."')");
		}
	}

	echo mysql_error();
    header("Location:".$page_list);
	exit();
}

$id = ceil($_GET['id']);

if ($id>0)
{
	$edit_item = get_item($table,$id);
	if (isset($_GET['del_foto']))
	{
		$num_foto = ceil($_GET['del_foto']);
		mysql_query("update `$table` set `photo".$num_foto."`='' where `id`='".$id."'");
		mysql_query("update `$table` set `photo".$num_foto."b`='' where `id`='".$id."'");
		
		if (file_exists($picture_path.$id."_".$num_foto.".jpg"))
		{
			unlink($picture_path.$id."_".$num_foto.".jpg");
		}		
		if (file_exists($picture_path.$id."_".$num_foto."b.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."b.jpg");
		}
		// default
		if (file_exists($picture_path.$id."_".$num_foto."big.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."big.jpg");
		}		
		// littlle
		if (file_exists($picture_path.$id."_".$num_foto."l.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."l.jpg");
		}
		// list
		if (file_exists($picture_path.$id."_".$num_foto."list.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."list.jpg");
		}
		// available
		if (file_exists($picture_path.$id."_".$num_foto."a.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."a.jpg");
		}		
		
	}
}
else
{
	$edit_item = array();
}
//echo mysql_error();
//echo "<pre>";print_r($edit_item);echo"</pre>";
/*
$type_list = array("rent"=>"Аренда","sell"=>"Продажа");
$comercial_type = array("");


$office_type_list = array("В офисном здании","Отдельностоящий");*/

$small_bize = 80;
$big_bize = 190;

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