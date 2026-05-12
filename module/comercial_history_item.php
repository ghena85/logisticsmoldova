<?

$table=$db_prefix."_comercial_history";
$page_list="index.php?module=comercial_history_list&comercial_id=".$_GET['comercial_id'];
$page_item="index.php?module=comercial_history_item&comercial_id=".$_GET['comercial_id'];

if (isset($_POST['submit_x']))
{
	if ($_POST['id']<>"")
	{
		$id=ceil($_POST['id']);
	}
	else
	{
		mysql_query("insert into `$table`(`publish`,`comercial_id`) values('1','".$_GET['comercial_id']."')");
		$id = mysql_insert_id();
	}
	//echo get_time($_POST['date'])."<br>".get_time($_POST['paid_on']);

	mysql_query("update `$table` set
	`date`='".get_time($_POST['date'])."',
	`tenant`='".mysql_secure($_POST['tenant'])."',
	`monthly_rent`='".mysql_secure($_POST['monthly_rent'])."',
	`paid_on`='".get_time($_POST['paid_on'])."',
	`income_tax`='".mysql_secure($_POST['income_tax'])."',
	`agents_commission`='".mysql_secure($_POST['agents_commission'])."',
	`add_agent`='".$_POST['add_agent']."',
	`income_mdl`='".mysql_secure($_POST['income_mdl'])."',
	`rate`='".mysql_secure($_POST['rate'])."',
	`income_eur`='".mysql_secure($_POST['income_eur'])."',
	`comments`='".mysql_secure($_POST['comments'])."'
	where `id`='$id'");
		//echo mysql_error();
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
//echo "<pre>";print_r($edit_item);echo"</pre>";

?>
