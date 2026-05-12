<?

$table="guestbk";
$page_list="index.php?module=guestbk_list";
$page_item="index.php?module=guestbk_item";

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
		mysql_query("update `$table` set `reiting`='$id' where `id`='$id'");
	}

	mysql_query("update `$table` set
	`username`='".mysql_secure($_POST['username'])."',`email`='".mysql_secure($_POST['email'])."',
	`location`='".mysql_secure($_POST['location'])."',`date`='".mysql_secure($_POST['date'])."',`comments`='".mysql_secure($_POST['comments'])."'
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
$big_size = 200;

?>