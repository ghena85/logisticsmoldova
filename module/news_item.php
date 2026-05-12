<?
$lang = ceil($_GET['lang']);
if (($lang>2) or ($lang<0)) $lang = 0;

$table="newsline";
$page_list="index.php?module=news_list&lang=$lang";
$page_item="index.php?module=news_item&lang=$lang";

if (isset($_POST['submit_x']))
{
	if ($_POST['id']<>"")
	{
		$id = ceil($_POST['id']);
	}
	else
	{
		mysql_query("insert into `$table`(`news_lang`) values('$lang')");
		$id = mysql_insert_id();
		mysql_query("update `$table` set `reiting`='$id' where `id`='$id'");
	}

	mysql_query("update `$table` set
	`news_txt`='".mysql_text_secure($_POST['news_txt'])."',
	`news_url`='".mysql_text_secure($_POST['news_url'])."',
	`news_alt`='".mysql_text_secure($_POST['news_alt'])."'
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
$big_size = 500;

?>