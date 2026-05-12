<?

$table=$db_prefix."_history";
$page_list="index.php?module=history_list&house_id=".$_GET['house_id'];
$page_item="index.php?module=history_item&house_id=".$_GET['house_id'];


if (isset($_GET['id']))
{
	if ($_GET['action']=="show")
	{
		mysql_query("update `".$table."` set `publish`='".$_GET['update']."' where `id`='".$_GET['id']."'");
		echo mysql_error();
	}
	elseif ($_GET['action']=="delete")
	{
		delete_item($table,$_GET['id']);
	}
}

$edit_list = get_list("*",$table,"`house_id`='".$_GET['house_id']."'","id","desc");

?>
