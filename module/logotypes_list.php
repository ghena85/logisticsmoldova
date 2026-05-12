<?

$table="logotypes";
$page_list="index.php?module=logotypes_list";
$page_item="index.php?module=logotypes_item";
$picture_path = "../ourclients/img/";

if (isset($_GET['id']))
{
	if ($_GET['action']=="delete")
	{
		$del_item = get_item($table,$_GET['id']);
		delete_item($table,$_GET['id']);
		if (is_file($picture_path.$del_item['logo_filename']))
		{
			unlink($picture_path.$del_item['logo_filename']);
		}
	}
}

if (isset($_GET['move_id']))
{	$emp_item = get_item($table,$_GET['move_id']);
	if ($_GET['move']=="down")
	{
		$emp_list = get_list("*",$table,"reiting>='".$emp_item['reiting']."'","reiting","ASC","0","2");
		if (count($emp_list)=="2")
		{
			$temp_reiting = $emp_list[0]['reiting'];
			mysql_query("update `".$table."` set `reiting`='".$emp_list[1]['reiting']."' where `id`='".$emp_list[0]['id']."'");
			mysql_query("update `".$table."` set `reiting`='$temp_reiting' where `id`='".$emp_list[1]['id']."'");
		}

	}
	elseif ($_GET['move']=="up")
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


$edit_list = get_list("*",$table,"","reiting","ASC");
?>
