<?
$table="settings";
$page_list="index.php?module=phone_list";
$page_item="index.php?module=phone_item";

if (isset($_POST['submit_x']))
{
	if ($_POST['id']<>"")
	{
		mysql_query("update `$table` set
		`phone`='".mysql_secure($_POST['phone'])."',
		`name`='".mysql_secure($_POST['name'])."'
		 where `id`='{$_POST['id']}'");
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

