<?

$table="links";
$page_list="index.php?module=links_list";
$page_item="index.php?module=links_item";

	if (isset($_GET['id']))
	{
		if ($_GET['action']=="show")
		{
			mysql_query("update `".$table."` set `link_visibility`='".$_GET['update']."' where `id`='".$_GET['id']."'");
			echo mysql_error();
		}
		elseif ($_GET['action']=="delete")
		{
			delete_item($table,$_GET['id']);
		}
	}

	$edit_list = get_list("*",$table,"","id","desc");

?>
