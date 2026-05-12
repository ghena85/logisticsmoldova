<?

$table=$db_prefix."_credit_cart";
$page_list="index.php?module=credit_cart_list";
$page_item="index.php?module=credit_cart_item";
$picture_path = "../img/credit_cart/";

if (isset($_GET['id']))
{
	if ($_GET['action']=="delete")
	{
		$del_item = get_item($table,$_GET['id']);
		delete_item($table,$_GET['id']);
		@unlink($picture_path.$del_item['image']);
	}
}

$edit_list = get_list("*",$table,"","id","ASC");
?>
