<?

if (isset($_POST['submit']))
{
if ($_POST['pass']==$_POST['pass_conf'])
{
	mysql_query("update `".$db_prefix."_config` set `admin_password`='{$_POST['pass']}' where `id`='1'");
	echo mysql_error();
	$msg = "The password is changed";
}
else
{
	$msg = "The confirmation of password is worng";
}
}

?>
