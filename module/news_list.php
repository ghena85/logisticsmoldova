<?

$lang = ceil($_GET['lang']);
if (($lang>2) or ($lang<0)) $lang = 0;

$table="newsline";
$page_list="index.php?module=news_list&lang=$lang";
$page_item="index.php?module=news_item&lang=$lang";

if (isset($_GET['id']))
{
	if ($_GET['action']=="show")
	{
		mysql_query("update `".$table."` set `".$_GET['field']."`='".$_GET['update']."' where `id`='".$_GET['id']."'");
		echo mysql_error();
	}
	elseif ($_GET['action']=="delete")
	{
		delete_item($table,$_GET['id']);
	}
}

if (isset($_GET['move_id']))
{	$emp_item = get_item($table,$_GET['move_id']);
	if ($_GET['move']=="down")
	{
		$emp_list = get_list("*",$table,"reiting>='".$emp_item['reiting']."' and `news_lang`='$lang'","reiting","ASC","0","2");
		if (count($emp_list)=="2")
		{
			$temp_reiting = $emp_list[0]['reiting'];
			mysql_query("update `".$table."` set `reiting`='".$emp_list[1]['reiting']."' where `id`='".$emp_list[0]['id']."'");
			mysql_query("update `".$table."` set `reiting`='$temp_reiting' where `id`='".$emp_list[1]['id']."'");
		}

	}
	elseif ($_GET['move']=="up")
	{
		$emp_list = get_list("*",$table,"reiting<='".$emp_item['reiting']."' and `news_lang`='$lang'","reiting","DESC","0","2");
		if (count($emp_list)=="2")
		{
			$temp_reiting = $emp_list[0]['reiting'];
			mysql_query("update `".$table."` set `reiting`='".$emp_list[1]['reiting']."' where `id`='".$emp_list[0]['id']."'");
			mysql_query("update `".$table."` set `reiting`='$temp_reiting' where `id`='".$emp_list[1]['id']."'");
		}
	}
}

$edit_list = get_list("*",$table,"`news_lang`='$lang'","reiting","asc");

?>

