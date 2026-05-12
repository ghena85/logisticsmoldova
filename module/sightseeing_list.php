<?

$table="ss";
$page_list="index.php?module=sightseeing_list";
$page_item="index.php?module=sightseeing_item";
$picture_path = "../about/sightseeing/photos/";

if (isset($_GET['id']))
{
	if ($_GET['action']=="delete")
	{
		delete_item($table,$_GET['id']);
		$id = $_GET['id'];

		for($num_foto=1;$num_foto<=5;$num_foto++)
		{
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
}

$edit_list = get_list("*",$table,"","id","desc");
?>
