<?

$table="currency";
$page_list="index.php?module=currency_list";
$page_item="index.php?module=currency_item";

if (isset($_POST['submit_x']))
{
	if ($_POST['id']<>"")
	{
		$id = ceil($_POST['id']);
	}
	else
	{
		mysql_query("insert into `$table`(`id`) values('')");
		$id = mysql_insert_id();
	}

	mysql_query("update `$table` set
	`currency_name_en`='".mysql_text_secure($_POST['currency_name_en'])."',`currency_name_ru`='".mysql_text_secure($_POST['currency_name_ru'])."',
	`currency_rate`='".mysql_secure($_POST['currency_rate'])."'
	where `id`='".$id."'");

	echo mysql_error();
	header("Location:".$page_list);
	exit();
}

$id = ceil($_GET['id']);

if ($id>0)
{
	$edit_item = get_item($table,$id);
}
else
{
	$edit_item = array();
}

$small_size = 180;
$big_size = 300;

?>