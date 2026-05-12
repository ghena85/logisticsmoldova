<?

$table="users";
$page_list="index.php?module=users_list";
$page_item="index.php?module=users_list";

$id = ceil($_GET['id']);
if ($id>0)
{
    $user = get_item("users",$id);
    $history_list = get_list("t1.check_in,t1.check_out,t1.id,t1.bonus,t2.title_en"," houses as t2  left  join tbl_history as t1 on t2.id=t1.house_id"," t1.id_users ='".$id."' and t1.bonus >0 ");
    $edit_item = get_item($table,$id);
	$folosire =  get_list("*","bonus_info"," id_users ='".$id."' and bonus >0 ");
}
else
{
	$edit_item = array();
}
//echo "<pre>";print_r($edit_item);echo"</pre>";

?>

