<?

$table="flight";
$page_list="index.php?module=flight_list";
$page_item="index.php?module=flight_item";

if (isset($_POST['submit_x']))
{
	if ($_POST['id']<>"")
	{
		$id = ceil($_POST['id']);
	}
	else
	{
		mysql_query("insert into `$table`(`id`) values('')");
		$id = mysql_insert_id();
	}

	mysql_query("update `$table` set
	`destination`='".mysql_secure($_POST['destination'])."',`oper_days`='".mysql_secure($_POST['oper_days'])."',`aircraft_model`='".mysql_secure($_POST['aircraft_model'])."',
	`from_flight_no`='".mysql_secure($_POST['from_flight_no'])."',`departure_from_chisinau`='".mysql_secure($_POST['departure_from_chisinau'])."',`arrival_to_destination`='".mysql_secure($_POST['arrival_to_destination'])."',
	`to_flight_no`='".mysql_secure($_POST['to_flight_no'])."',`departure_from_destination`='".mysql_secure($_POST['departure_from_destination'])."',`arrival_to_chisinau`='".mysql_secure($_POST['arrival_to_chisinau'])."'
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
$big_size = 300;

?>