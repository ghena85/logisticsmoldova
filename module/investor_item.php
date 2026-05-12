<?
$table=$db_prefix."_investor";

$zona=$_GET['zona'];
if (!in_array($zona,$temp_zona_list))
{
	$zona="logistics";
}

$page_list="index.php?module=investor_list&zona=".$zona;
$page_item="index.php?module=investor_item&zona=".$zona;

if (isset($_POST['submit_x']))
{
	if ($_POST['id']<>"")
	{
		mysql_query("update `$table` set
		`name`='".mysql_secure($_POST['name'])."',
		`obr`='".mysql_secure($_POST['obr'])."',
		`username`='".mysql_secure($_POST['username'])."',
		`password`='".mysql_secure($_POST['password'])."',
		`zona`='".$_POST['zona']."', 
		
		`investor`='".mysql_secure($_POST['investor'])."',
		`property_owned`='".mysql_secure($_POST['property_owned'])."',
		`home_address`='".mysql_secure($_POST['home_address'])."',
		`home_phone_number`='".mysql_secure($_POST['home_phone_number'])."',
		`mobile_phone_number`='".mysql_secure($_POST['mobile_phone_number'])."',
		`fax_number`='".mysql_secure($_POST['fax_number'])."',
		`email_address`='".mysql_secure($_POST['email_address'])."',
		`nr_of_passport`='".mysql_secure($_POST['nr_of_passport'])."',
		`date_of_birth`='".mysql_secure($_POST['date_of_birth'])."',
		`bank_name`='".mysql_secure($_POST['bank_name'])."',
		`bank_address`='".mysql_secure($_POST['bank_address'])."',
		`account_number`='".mysql_secure($_POST['account_number'])."',
		`SWIFT`='".mysql_secure($_POST['SWIFT'])."',
		`contact_person`='".mysql_secure($_POST['contact_person'])."',
		`skipe_id_msn_yahoo`='".mysql_secure($_POST['skipe_id_msn_yahoo'])."'
		where `id`='{$_POST['id']}'");
		//echo mysql_error();
	}
	else
	{	
		//$query="insert into `$table` (name, obr, username, password, zona, publish, mail, mail2, mail3) values('".mysql_seccure($_POST['name'])."','".mysql_secure($_POST['obr'])."','".mysql_secure($_POST['username'])."','".mysql_secure($_POST['password'])."','".$_POST['zona']."',0,'','','')";
		$query="insert into `$table` (name, obr, username, password, zona, publish, mail, mail2, mail3,
		investor,
		property_owned,
		home_address,
		home_phone_number,
		mobile_phone_number,
		fax_number,
		email_address,
		nr_of_passport,
		date_of_birth,
		bank_name,
		bank_address,
		account_number,
		SWIFT,
		contact_person,
		skipe_id_msn_yahoo
		) values('".$_POST['name']."','".$_POST['obr']."','".$_POST['username']."','".$_POST['password']."','".$_POST['zona']."',0,'','',''
		,'".$_POST['investor']."'
		,'".$_POST['property_owned']."'
		,'".$_POST['home_address']."'
		,'".$_POST['home_phone_number']."'
		,'".$_POST['mobile_phone_number']."'
		,'".$_POST['fax_number']."'
		,'".$_POST['email_address']."'
		,'".$_POST['nr_of_passport']."'
		,'".$_POST['date_of_birth']."'
		,'".$_POST['bank_name']."'
		,'".$_POST['bank_address']."'
		,'".$_POST['account_number']."'
		,'".$_POST['SWIFT']."'
		,'".$_POST['contact_person']."'
		,'".$_POST['skipe_id_msn_yahoo']."'
		)";
		echo $query;
		mysql_query($query);
		$id = mysql_insert_id();
		//mysql_query("update `$table` set `reiting`='$id' where `id`='$id'");
		//echo mysql_error();
	}
	header("Location:".$page_list);
	exit();
}

$id = ceil($_GET['id']);
$edit_item = get_item($table,$id);
//echo "<pre>";print_r($edit_item);echo"</pre>";

?>

