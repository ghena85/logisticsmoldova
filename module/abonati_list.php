<?

$table="abonati";
$page_list="index.php?module=abonati_list";
$page_item="index.php?module=abonati_item";

if (isset($_GET['id']))
{
	if ($_GET['action']=="delete")
	{
		delete_item($table,$_GET['id']);
	}
}

$abonati_list = get_list("*",$table,"","name","asc");
?>
