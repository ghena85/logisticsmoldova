<?

$table="currency";
$page_list="index.php?module=currency_list";
$page_item="index.php?module=currency_item";

if (isset($_GET['id']))
{
	if ($_GET['action']=="delete")
	{
		delete_item($table,$_GET['id']);
	}
}

$edit_list = get_list("*",$table,"","id","desc");
?>
