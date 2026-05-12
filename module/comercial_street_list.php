<?

$table=$db_prefix."_comercial_street";
$page_list="index.php?module=comercial_street_list";
$page_item="index.php?module=comercial_street_item";

if (isset($_GET['id']))
{
	if ($_GET['action']=="delete")
	{
		delete_item($table,$_GET['id']);
	}
}

$edit_list = get_list("*",$table,"","id","desc");
?>
