<?

$table="bonus_group";
$page_list="index.php?module=bonus_list";
$page_item="index.php?module=bonus_item";

if (isset($_POST['submit_x']))
{
	if ($_POST['id']<>"")
	{
		mysql_query("update `$table` set
		`name`='".mysql_secure($_POST['name'])."',
		`bonus`='".mysql_secure($_POST['bonus'])."' where `id`='{$_POST['id']}'");
	}
	else
	{
		mysql_query("insert into `$table` values('',
		'".mysql_secure($_POST['name'])."','".mysql_secure($_POST['bonus'])."');");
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

