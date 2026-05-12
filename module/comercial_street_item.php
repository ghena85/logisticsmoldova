<?

$table=$db_prefix."_comercial_street";
$page_list="index.php?module=comercial_street_list";
$page_item="index.php?module=comercial_street_item";

if (isset($_POST['submit_x']))
{
	if ($_POST['id']<>"")
	{
		mysql_query("update `$table` set
		`title_ru`='".mysql_secure($_POST['title_ru'])."',
		`title_en`='".mysql_secure($_POST['title_en'])."' where `id`='{$_POST['id']}'");
	}
	else
	{
		mysql_query("insert into `$table` values('',
		'".mysql_secure($_POST['title_ru'])."','".mysql_secure($_POST['title_en'])."');");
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
//echo "<pre>";print_r($edit_item);echo"</pre>";

?>

