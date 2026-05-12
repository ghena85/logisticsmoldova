<?
$table="settings";
$page_list="index.php?module=phone_list";
$page_item="index.php?module=phone_item";

if (isset($_GET['id']))
{
	if ($_GET['action']=="delete")
	{
		delete_item($table,$_GET['id']);
	}
}

$phone_list = get_list("*",$table,"","id","desc");
?>
