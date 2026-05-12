<?

$table="guestbk";
$page_list="index.php?module=guestbk_list";
$page_item="index.php?module=guestbk_item";

if (isset($_GET['id']))
{
	if ($_GET['action']=="delete")
	{
		delete_item($table,$_GET['id']);
	}
}

$edit_list = get_list("*",$table,"","id","desc");
?>
