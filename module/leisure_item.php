<?

$table="leisure";
$page_list="index.php?module=leisure_list";
$page_item="index.php?module=leisure_item";

$picture_path = "../freetime/leisure/";

if (isset($_POST['submit_x']))
{
	if ($_POST['id']<>"")
	{
		$id = ceil($_POST['id']);
	}
	else
	{
		mysql_query("insert into `$table`(`id`) values('')");
		$id = mysql_insert_id();
	}

	mysql_query("update `$table` set
	`address_en`='".mysql_text_secure($_POST['address_en'])."',
	`address_ru`='".mysql_text_secure($_POST['address_ru'])."',
	`address_it`='".mysql_text_secure($_POST['address_it'])."',
	`name_en`='".mysql_text_secure($_POST['name_en'])."',
	`name_ru`='".mysql_text_secure($_POST['name_ru'])."',
	`name_it`='".mysql_text_secure($_POST['name_it'])."',	
	`more_en`='".mysql_text_secure($_POST['more_en'])."',
	`more_ru`='".mysql_text_secure($_POST['more_ru'])."',
	`more_it`='".mysql_text_secure($_POST['more_it'])."',	
	`district`='".ceil($_POST['district'])."',
	`type`='".ceil($_POST['type'])."',
	`phone1`='".mysql_text_secure($_POST['phone1'])."',
	`phone2`='".mysql_text_secure($_POST['phone2'])."',
	`phone3`='".mysql_text_secure($_POST['phone3'])."',
	`photo1ph_en`='".mysql_text_secure($_POST['photo1ph_en'])."',
	`photo1ph_ru`='".mysql_text_secure($_POST['photo1ph_ru'])."',
	`photo1ph_it`='".mysql_text_secure($_POST['photo1ph_it'])."',	
	`photo2ph_en`='".mysql_text_secure($_POST['photo2ph_en'])."',
	`photo2ph_ru`='".mysql_text_secure($_POST['photo2ph_ru'])."',
	`photo2ph_it`='".mysql_text_secure($_POST['photo2ph_it'])."',	
	`photo3ph_en`='".mysql_text_secure($_POST['photo3ph_en'])."',
	`photo3ph_ru`='".mysql_text_secure($_POST['photo3ph_ru'])."',
	`photo3ph_it`='".mysql_text_secure($_POST['photo3ph_it'])."',
	`photo4ph_en`='".mysql_text_secure($_POST['photo4ph_en'])."',
	`photo4ph_ru`='".mysql_text_secure($_POST['photo4ph_ru'])."',
	`photo4ph_it`='".mysql_text_secure($_POST['photo4ph_it'])."',
	`photo5ph_en`='".mysql_text_secure($_POST['photo5ph_en'])."',
	`photo5ph_ru`='".mysql_text_secure($_POST['photo5ph_ru'])."',
	`photo5ph_it`='".mysql_text_secure($_POST['photo5ph_it'])."',
	`photo6ph_en`='".mysql_text_secure($_POST['photo6ph_en'])."',
	`photo6ph_ru`='".mysql_text_secure($_POST['photo6ph_ru'])."',
	`photo6ph_it`='".mysql_text_secure($_POST['photo6ph_it'])."',
	`photo7ph_en`='".mysql_text_secure($_POST['photo7ph_en'])."',
	`photo7ph_ru`='".mysql_text_secure($_POST['photo7ph_ru'])."',
	`photo7ph_it`='".mysql_text_secure($_POST['photo7ph_it'])."'
	 where `id`='".$id."'");

	for($i=1;$i<=7;$i++)
	{
		if (is_uploaded_file($_FILES['picture_'.$i.'_s']['tmp_name']))
		{
			if (is_jpeg($_FILES['picture_'.$i.'_s']["name"]))
			{
				move_uploaded_file($_FILES['picture_'.$i.'_s']['tmp_name'],$picture_path.$id."_".$i."s.jpg");
				chmod($picture_path.$id."_".$i."s.jpg",0644);
				mysql_query("update `$table` set `photo".$i."s`='".$picture_path.$id."_".$i."s.jpg' where `id`='".$id."'");
			}
		}
		if (is_uploaded_file($_FILES['picture_'.$i.'_b']['tmp_name']))
		{
			if (is_jpeg($_FILES['picture_'.$i.'_b']["name"]))
			{
				move_uploaded_file($_FILES['picture_'.$i.'_b']['tmp_name'],$picture_path.$id."_".$i."b.jpg");
				chmod($picture_path.$id."_".$i."b.jpg",0644);
				mysql_query("update `$table` set `photo".$i."b`='".$picture_path.$id."_".$i."b.jpg' where `id`='".$id."'");
			}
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
		mysql_query("update `$table` set `photo".$num_foto."s`=''");
		mysql_query("update `$table` set `photo".$num_foto."b`=''");
		@unlink($edit_item["photo".$num_foto."s"]);
		@unlink($edit_item["photo".$num_foto."b"]);
	}
}
else
{
	$edit_item = array();
}

$small_size = 80;
$big_size = 190;

?>