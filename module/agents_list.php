<?

$table="agent";
$page_list="index.php?module=agents_list";
$page_item="index.php?module=agent_item";

if (isset($_GET['id']))
{
	if ($_GET['action']=="delete")
	{
		delete_item($table,$_GET['id']);
	}
}

$bonus_list = get_list("*",$table,"","id","desc");
?>
