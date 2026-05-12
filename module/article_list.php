<?
$table="article";


$config_table = $db_prefix."_config";
$history_table = $db_prefix."_history";
$page_list="index.php?module=article_list";
$page_item="index.php?module=article_item";

$config_item = get_item($config_table,1);

//echo "<pre>";print_r($config_item);echo"</pre>";

$house_on_page = $config_item['num_house'];

if (isset($_GET['id']))
{
	if ($_GET['action']=="show")
	{
		mysql_query("update `".$table."` set `".$_GET['field']."`='".$_GET['update']."' where `id`='".$_GET['id']."'");
		mysql_query("update `".$table_ru."` set `".$_GET['field']."`='".$_GET['update']."' where `photo_id`='".$_GET['id']."'");
		echo mysql_error();
	}
	elseif ($_GET['action']=="delete")
	{
			delete_item($table,$_GET['id']);
			$picture_path = "../services/article/";	
			$id = $_GET['id'];			
			for($i=1;$i<=21;$i++)
			{		
				
				if (file_exists($picture_path.$id."_".$i.".jpg"))
				{
					unlink($picture_path.$id."_".$i.".jpg");
				}		
				if (file_exists($picture_path.$id."_".$i."b.jpg"))
				{
					unlink($picture_path.$id."_".$i."b.jpg");
				}
				// default
				if (file_exists($picture_path.$id."_".$i."big.jpg"))
				{
					unlink($picture_path.$id."_".$i."big.jpg");
				}		
				// littlle
				if (file_exists($picture_path.$id."_".$i."l.jpg"))
				{
					unlink($picture_path.$id."_".$i."l.jpg");
				}
				// list
				if (file_exists($picture_path.$id."_".$i."list.jpg"))
				{
					unlink($picture_path.$id."_".$i."list.jpg");
				}
				// available
				if (file_exists($picture_path.$id."_".$i."a.jpg"))
				{
					unlink($picture_path.$id."_".$i."a.jpg");
				}
			}			
				
	}
	
	if ($_GET['field']=="show")
	{
		mysql_query("update `".$table."` set `".$_GET['field']."`='".$_GET['update']."' where `id`='".$_GET['id']."'");
		mysql_query("update `".$table_ru."` set `".$_GET['field']."`='".$_GET['update']."' where `photo_id`='".$_GET['id']."'");
		mysql_query("update `".$table_it."` set `".$_GET['field']."`='".$_GET['update']."' where `photo_id`='".$_GET['id']."'");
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

