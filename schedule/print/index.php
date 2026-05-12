<? 
require ("../../../include/mysql.php");
require ("../../../include/function.php");
db_open();

session_start();
	if (!$_SESSION['ADMIN_loged']){
		header('Location: login.php');
		exit();
	}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1251" />
<title>Printing friendly form</title>
 <link rel="STYLESHEET" type="TEXT/CSS" href="/include/css/admin_style.css">
	<link rel="STYLESHEET" type="TEXT/CSS" href="admin/theme.css">
	<script type="text/javascript" src="includes/js/dtree/dtree.js"></script>
    <script language="Javascript1.2">
<!--
// please keep these lines on when you copy the source
// made by: Nicolas - http://www.javascript-page.com

var message = "Print this Page";

function printpage() {
window.print();  
}
//-->
</script>
	<link rel="StyleSheet" href="admin/dtree.css" type="text/css">
    <style type="text/css">
<!--
body { font-size:14px;
	
}
-->
    </style>
</head>
<? 

function extract_1_n($s){
	$rez="";
	for($l=0;$l<strlen($s);$l++){
		if($s[$l]=='"'){
		}else{
			$rez .=$s[$l];
		}
	}
	return $rez;
}



  
  $month_list = array("January","February","March","April","May","June","July","August","September","October","November","December");
  $year_list = array("2007","2008","2009","2010","2011","2012");
  $location_list = get_list("*","tbl_location","","id","desc");
  $type_list=array("City Spring","Crown Plaza","Comfort Suites"); 
  $type_list_code=array(8,4,7,3,5,6,0); 
  $zona_list=array("city","first","glemus");
  
  
?>

<body style="margin-left:10px; margin-right:10px">

<table width="1000" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td style="padding:10px;"><strong>Reservation schedule</strong></td>
    <td style="padding:10px;" align="right"><strong><? echo date("d-m-Y")?></strong></td>
  </tr>
  <tr>
    <td colspan="2">
    <table width="230" border="1" cellpadding="5" cellspacing="0" bordercolor="#000000">
      <tr>
        <td width="80">Check in</td>
        <td width="70" background="images/gri_deschis.gif" bgcolor="#CCCCCC">&nbsp;</td>
        <!--<td colspan="2" rowspan="2" align="center" valign="middle">
        <form name="exit" action="" method="get" style="padding:0; margin:0; margin-right:15px">
						
                        <input type="submit" value="Print page" name="print_page"  onClick="printpage();" style="height:20px;width:130px; background-color:#FF0000; color:#FFFFFF" />
</form>
        </td>-->
        </tr>
      <tr>
        <td>Check out</td>
        <td background="images/gri_inchis.gif" bgcolor="#666666">&nbsp;</td>
        </tr>
    </table>

      <? 
for($t=0;$t<3;$t++){/* afisarea zonelor*/
if($t==0){
	echo "<a href='http://www.aparthotel-moldova.com' target='blank'><h3>".$type_list[$t]." Apartments -Iorga 3 </h3></a>";

}elseif($t==1){
	echo "<a href='http://www.apartments-rent-moldova.com' target='blank'><h3>First Choice Apartments-Bucuresti 96</h3></a>";
	
}else{
	echo "<h3>".$type_list[$t]."</h3>";
	
}
	
	$houses_list = get_list("*","houses"," `id` != '506'  and  `zona`='".$zona_list[$t]."'  and `show`='1' ","order_schedule_number_work","asc");

?>
<table width="100%" border="1" cellpadding="3" cellspacing="0" bordercolor="#333333">
      <tr>
        <td width="80" align="center">Check in</td>
        <td width="80" align="center">Check out</td>
        <td width="270" align="center">Name</td>
        <td width="45" align="center">Apt. #</td>
        <td width="50" align="center">Price</td>
        <td align="center">Comments</td>
      </tr>
      <? 
     /* navigarea in timp*/
if(isset($_GET['month'])){
	$lc=ceil($_GET['month']);
}else{
	$lc=date("m")-1;
}
if((isset($_GET['year']))and($_GET['year']!=null)){
	$anc=ceil($_GET['year']);
}else{
	$anc=date("y")+2000;
}
if((isset($_GET['day']))and($_GET['day']!=null)){
	$dc=ceil($_GET['d']);
}else{
	$dc=date("d");
}

	  $time_in = mktime(0,0,0,($lc+1),1,$anc);
	//$time_out = mktime(23,59,59,($month+2),0,$year);
	 $time_out = mktime(0,0,0,($lc+2),0,$anc);
$where = "((`check_in`>=".$time_in." and `check_in`<=".$time_out.")or(`check_out`>=".$time_in." and `check_out`	<=".$time_out.")) ";

	$azi  = mktime(0, 0, 0, date("m")  , date("d"), date("Y"));  

	
	 $time_in = mktime(0,0,0,($lc+1),$dc,$anc);
	 $time_out = mktime(23,59,59,($lc+1),$dc,$anc);
	 $where = "((`check_in`<=".$time_in." and `check_out`>=".$time_out.")or(`check_out`<=".$time_in." and `check_in`>=".$time_out.")or (`check_out`=".$azi.")) ";
	  //$order_list = get_list("*","tbl_history",$where,"check_in","asc");
	  $order_list = get_list("t1.*,t2.`firstname` ","tbl_history  as t1 left join users as t2 on t1.id_users=t2.id",$where,"check_in","desc");
	  
	  
foreach($order_list as $order_item) {
	  $order_time_in = max($time_in,$order_item['check_in']);
	  $start_day=date("Y-m-d",$order_time_in);
	
	$order_time_in = $order_item['check_in'];
	$order_time_out = min($time_out,$order_item['check_out']);
	$order_time_out = $order_item['check_out'];

	$count_days = ceil(($order_time_out-$order_time_in)/(24*3600));
	$total_days = ceil(($order_item['check_out']-$order_item['check_in'])/(3600*24));
	if($total_days!=0){
		$koef = $count_days/$total_days;
	}

	$total_income+=$order_item['total_amount']*$koef;
	$total_agent+=$order_item['agents_commission']*$koef;
	$total_profit+=$order_item['net_profit']*$koef;
	
	$houses_list = get_list("*","houses","(`id`='".$order_item['house_id']."')and(`zona`='".$zona_list[$t]."')","order_schedule_number_work","asc");
	
	//$houses_list = get_list("t1.*,t2.`firstname` ","houses as t1 left join users as t2 on t1.id_users=t2.id",$where,"check_in","desc");
	
	 foreach($houses_list as $houses_item){/* afisarea apartamentelor*/
	 //$dc=5;
	 $time_in = mktime(0,0,0,($lc+1),$dc,$anc);
	 $time_out = mktime(23,59,59,($lc+1),$dc,$anc);
	 if($order_item['check_in']==$time_in){ $bgcolor="#CCCCCC"; $in=true;}else{$bgcolor="#ffffff"; $in=false;} 
	 if($order_item['check_out']==$time_out){ $bgcolor="#666666";}elseif($order_item['check_out']==$azi){$bgcolor="#666666";} elseif(!$in){$bgcolor="#ffffff";} 
	  ?>
      
      <tr bgcolor="<? echo $bgcolor;?>">
        <td align="center"><? echo  date("d-m-Y",$order_item['check_in']);?></td>
        <td align="center"><? echo  date("d-m-Y",$order_item['check_out']);?></td>
        <td><? if($order_item['tenant']) echo $order_item['tenant']; else echo $order_item['firstname'];?></td>
        <td width="35" align="center"><? echo $houses_item['schedule_number_work'];?></td>
        <td width="50" align="right"><? echo $order_item['price_per_unit'];?></td>
        <td><? echo $order_item['comments'];?></td>
      </tr>
      <? }}?>
    </table>
<?
}
?>
</td>
  </tr>
</table>
</body>
</html>
<? db_close(); ?>