<? 
function get_max_id($table)
{  
  $query="select MAX(id) AS id from `$table`";  
  $res = mysql_fetch_row(mysql_query($query));
  return $res['0'];  
} 
 
function get_rind($row,$id)
{  
  $query="select `$row` from `houses` where `id` = $id ";  
  $res = mysql_fetch_row(mysql_query($query));
  return $res['0'];  
} 


$table="blog_comments";
$page_list="index.php?module=blog_comments_list";
$page_item="index.php?module=blog_comments_item";
$picture_path = "../services/blog_comments/";
$tip = '';

if (isset($_POST['submit_x']))
{


	if ($_POST['id']<>"")
	{
		$id = ceil($_POST['id']);		
	}
	else
	{		
		mysql_query("INSERT INTO `$table` (`name_ru`) VALUES ('')");
		$id = get_max_id($table,'id');	
	}
	
		$querys="update `$table` set	
	    `name_ru`='".mysql_secure($_POST['name_ru'])."',
		`name_en`='".mysql_secure($_POST['name_en'])."',
		`name_it`='".mysql_secure($_POST['name_it'])."',		
		
	    `desc_en`='".mysql_secure($_POST['desc_en'])."',
		`desc_ru`='".mysql_secure($_POST['desc_ru'])."',
		`desc_it`='".mysql_secure($_POST['desc_it'])."',		
		
	    `link_en`='".mysql_secure($_POST['link_en'])."',
		`link_ru`='".mysql_secure($_POST['link_ru'])."',
		`link_it`='".mysql_secure($_POST['link_it'])."'
		where `id`='".$id."' ";
		$rezult=mysql_query($querys);

	
	echo mysql_error();
    header("Location:".$page_list);
	exit();
}



?>