<?
$table=$db_prefix."_investor";

$zona=$_GET['zona'];
if (!in_array($zona,$temp_zona_list))
{
	$zona="logistics";
}

$page_list="index.php?module=investor_list&zona=".$zona;
$page_item="index.php?module=investor_item&zona=".$zona;


if (isset($_GET['move_id']))
{
	$emp_item = get_item($table,$_GET['move_id']);
	if ($_GET['move']=="up")
	{
		$emp_list = get_list("*",$table,"reiting>='".$emp_item['reiting']."'","reiting","ASC","0","2");
		if (count($emp_list)=="2")
		{
			$temp_reiting = $emp_list[0]['reiting'];
			mysql_query("update `".$table."` set `reiting`='".$emp_list[1]['reiting']."' where `id`='".$emp_list[0]['id']."'");
			mysql_query("update `".$table."` set `reiting`='$temp_reiting' where `id`='".$emp_list[1]['id']."'");
		}

	}
	elseif ($_GET['move']=="down")
	{
		$emp_list = get_list("*",$table,"reiting<='".$emp_item['reiting']."'","reiting","DESC","0","2");
		if (count($emp_list)=="2")
		{
			$temp_reiting = $emp_list[0]['reiting'];
			mysql_query("update `".$table."` set `reiting`='".$emp_list[1]['reiting']."' where `id`='".$emp_list[0]['id']."'");
			mysql_query("update `".$table."` set `reiting`='$temp_reiting' where `id`='".$emp_list[1]['id']."'");
		}
	}
}

if (isset($_GET['id']))
{
	if ($_GET['action']=="show")
	{
		mysql_query("update `".$table."` set `publish`='".$_GET['update']."' where `id`='".$_GET['id']."'");
		echo mysql_error();
	}
	elseif ($_GET['action']=="delete")
	{
		delete_item($table,$_GET['id']);
	}
}

$edit_list = get_list("*",$table,"`zona`='$zona'","id","desc");

?>

