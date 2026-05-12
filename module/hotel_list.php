<?

$table="hotels";
$page_list="index.php?module=hotel_list";
$page_item="index.php?module=hotel_item";

if (isset($_GET['id']))
{
	if ($_GET['action']=="delete")
	{
		$edit_item = get_item($table,$_GET['id']);
		//echo "<pre>";print_r($edit_item);echo"</pre>";
		for($num=1;$num<=7;$num++)
		{
			@unlink($edit_item['photo'.$num]);
			@unlink($edit_item['photo'.$num.'b']);
		}
		delete_item($table,$_GET['id']);
	}
}

$edit_list = get_list("*",$table,"","id","desc");
?>
