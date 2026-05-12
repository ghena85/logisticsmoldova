<?

$table="flight";
$page_list="index.php?module=flight_list";
$page_item="index.php?module=flight_item";

if (isset($_GET['id']))
{
	if ($_GET['action']=="delete")
	{
		delete_item($table,$_GET['id']);
	}
}

$edit_list = get_list("*",$table,"","id","desc");
?>
