<?

$table=$db_prefix."_comercial_history";
$page_list="index.php?module=comercial_history_list&comercial_id=".$_GET['comercial_id'];
$page_item="index.php?module=comercial_history_item&comercial_id=".$_GET['comercial_id'];


if (isset($_GET['id']))
{
	if ($_GET['action']=="delete")
	{
		delete_item($table,$_GET['id']);
	}
}

$edit_list = get_list("*",$table,"`comercial_id`='".$_GET['comercial_id']."'","id","desc");

?>
