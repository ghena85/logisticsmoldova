<?
$table="blog_comments";


$config_table = $db_prefix."_config";
$history_table = $db_prefix."_history";
$page_list="index.php?module=blog_comments_list";
$page_item="index.php?module=blog_comments_item";

$config_item = get_item($config_table,1);

//echo "<pre>";print_r($config_item);echo"</pre>";

$house_on_page = $config_item['num_house'];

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
			$picture_path = "../services/blog_comments/";	
			$id = $_GET['id'];
	}
	
	if ($_GET['field']=="show")
	{
		mysql_query("update `".$table."` set `".$_GET['field']."`='".$_GET['update']."' where `id`='".$_GET['id']."'");
		echo mysql_error();
	}
}

if (isset($_GET['page']))
{
	$page=ceil($_GET['page']);
}
else
{
	$page=0;
}

$start_id = $page*$house_on_page+1;
$end_id = ($page+1)*$house_on_page;

$all_list = get_list("*",$table);
$num_list = count($all_list);
$max_id = $all_list[$num_list-1]['id'];
$num_page = ceil($max_id/$house_on_page);


?>

