<?

$table="bonus_info";
$page_item="index.php?module=bonus_info&id_tpl_history=".$_POST['id_tbl_history'];
$page_item="index.php?module=bonus_info&id_tpl_history=".$_POST['id_tbl_history'];

if (isset($_POST['submit_x']))
{
	if ($_POST['id_tbl_history']<>"")
	{
		mysql_query("update `$table` set
		`email`='".mysql_secure($_POST['email'])."',
		`firstname`='".mysql_secure($_POST['firstname'])."' where `id`='{$_POST['id']}'");
	}
	else
	{
	   
		 mysql_query("INSERT INTO `bonus_info` (`id_tbl_history` ,
`text` ,`bonus`)
VALUES ('".mysql_secure($_POST['id_tbl_history'])."','".mysql_secure($_POST['text'])."','".mysql_secure($_POST['bonus'])."');");
		
	}
	echo mysql_error();
	header("Location:".$page_list);
	exit();
}

$id = ceil($_GET['id_tbl_history']);
if ($id>0)
{
	$edit_list = get_list("*",'bonus_info',"`id_tbl_history`='".$_GET['id_tbl_history']."'","id","desc");
}
else
{
	$edit_list = array();
}
//echo "<pre>";print_r($edit_item);echo"</pre>";

?>

