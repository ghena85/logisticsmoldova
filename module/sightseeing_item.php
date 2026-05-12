<?

$table="ss";
$page_list="index.php?module=sightseeing_list";
$page_item="index.php?module=sightseeing_item";

$picture_path = "../about/sightseeing/photos/";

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
	`ss_name_en`='".mysql_secure($_POST['ss_name_en'])."',`ss_name_ru`='".mysql_secure($_POST['ss_name_ru'])."',
	`ss_info_en`='".mysql_secure($_POST['ss_info_en'])."',`ss_info_ru`='".mysql_secure($_POST['ss_info_ru'])."'
	where `id`='".$id."'");

	for($i=1;$i<=5;$i++)
	{
		if (is_uploaded_file($_FILES['picture_'.$i.'_s']['tmp_name']))
		{
			if (is_jpeg($_FILES['picture_'.$i.'_s']["name"]))
			{
				move_uploaded_file($_FILES['picture_'.$i.'_s']['tmp_name'],$picture_path.$id."_".$i.".jpg");
				chmod($picture_path.$id."_".$i.".jpg",0644);
			}
		}
		if (is_uploaded_file($_FILES['picture_'.$i.'_b']['tmp_name']))
		{
			if (is_jpeg($_FILES['picture_'.$i.'_b']["name"]))
			{
				move_uploaded_file($_FILES['picture_'.$i.'_b']['tmp_name'],$picture_path.$id."_".$i."b.jpg");
				chmod($picture_path.$id."_".$i."b.jpg",0644);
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
		if (file_exists($picture_path.$id."_".$num_foto.".jpg"))
		{
			unlink($picture_path.$id."_".$num_foto.".jpg");
		}
		if (file_exists($picture_path.$id."_".$num_foto."b.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."b.jpg");
		}
	}
}
else
{
	$edit_item = array();
}

$small_size = 180;
$big_size = 200;

?>