<?

$table="leisure";
$page_list="index.php?module=leisure_list";
$page_item="index.php?module=leisure_item";
$picture_path = "../freetime/leisure/";

if (isset($_GET['id']))
{
	if ($_GET['action']=="delete")
	{
		delete_item($table,$_GET['id']);
	}
}

$edit_list = get_list("*",$table,"","type","asc");
?>
