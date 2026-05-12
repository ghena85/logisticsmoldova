<?

$table=$db_prefix."_credit_cart";
$page_list="index.php?module=credit_cart_list";
$page_item="index.php?module=credit_cart_item";
$picture_path = "../img/credit_cart/";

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
	`title`='".mysql_secure($_POST['title'])."'
	where `id`='".$id."'");

	$logo_image_file="";
	if (is_uploaded_file($_FILES['logo_image']['tmp_name']))
	{
		$path_parts = pathinfo($_FILES["logo_image"]["name"]);
		$extension = strtolower($path_parts['extension']);
		$logo_image_file=time().".".$extension;
		@move_uploaded_file($_FILES["logo_image"]['tmp_name'],$picture_path.$logo_image_file);
		@chmod($picture_path.$logo_image_file,0644);

		$edit_item = get_item($table,$id);
		if ($edit_item['image'])
		{
			@unlink($picture_path.$edit_item['image']);
		}

		mysql_query("update `$table` set `image`='".$logo_image_file."' where `id`='$id'");
	}

	echo mysql_error();
	header("Location:".$page_list);
	exit();
}

$id = ceil($_GET['id']);

if ($id>0)
{
	$edit_item = get_item($table,$id);
}
else
{
	$edit_item = array();
}

$small_size = 180;
$big_size = 300;

?>