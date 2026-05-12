<?

$table="links";
$page_list="index.php?module=links_list";
$page_item="index.php?module=links_item";

if (isset($_POST['submit_x']))
{
	if ($_POST['id']<>"")
	{
		$id = ceil($_POST['id']);
	}
	else
	{
		mysql_query("insert into `$table`(`link_visibility`) values('Both')");
		$id = mysql_insert_id();
	}

	mysql_query("update `$table` set
	`link_lang`='".mysql_secure($_POST['link_lang'])."',`link_url`='".mysql_secure($_POST['link_url'])."',
	`link_name_en`='".mysql_secure($_POST['link_name_en'])."',`link_name_ru`='".mysql_secure($_POST['link_name_ru'])."',
	`link_desc_en`='".mysql_text_secure($_POST['link_desc_en'])."',`link_desc_ru`='".mysql_text_secure($_POST['link_desc_ru'])."'
	where `id`='".$id."'");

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
$big_size = 420;

?>