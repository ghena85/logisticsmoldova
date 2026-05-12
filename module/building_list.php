<?

//$office_on_page = $config_item['num_comert'];
$office_on_page=20;

$address_id = ceil($_GET['address_id']);

if (isset($_GET['page']))
{
	$page=ceil($_GET['page']);
}
else
{
	$page=0;
}

$table=$db_prefix."_building";
$page_list="index.php?module=building_list";
$page_item="index.php?module=building_item";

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

// $edit_list = get_list("t1.*,sum(t2.publish) as order_num",$table." as t1 left join ".$db_prefix."_building_history as t2 on t1.id=t2.building_id","t1.address_id='$address_id' group by t1.id","t1.id","asc");
$edit_list =get_list("*","tbl_building","","id","desc");
order_num

?>

