<?
require ("../../include/mysql.php");
require ("../../include/function.php");
db_open();

session_start();
	if (!$_SESSION['ADMIN_loged']){
		header('Location: login.php');
		exit();
	}
   // mod1 = modificat 07.03.2013 
        
  // mod1         
   $curent_month =  date('m')-1;
   if(isset($_GET['month']) and $curent_month != $_GET['month'])  $curent_day = 1;
   else  $curent_day =round(date('d'));
   
   if(isset($_GET['month']))  $curent_day = 1;
   // end mod1

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1251" />
<title>Reservation Schedule</title>
 <link rel="STYLESHEET" type="TEXT/CSS" href="/include/css/admin_style.css">
	<link rel="STYLESHEET" type="TEXT/CSS" href="admin/theme.css">
	<script type="text/javascript" src="includes/js/dtree/dtree.js"></script>
	<link rel="StyleSheet" href="admin/dtree.css" type="text/css">
    <style type="text/css">
<!--
.style1 {
	color: #FFFFFF;
	font-weight: bold;
}
body {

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
  $curent_y = date('Y');
  $year_list = array();
  $month_list = array("January","February","March","April","May","June","July","August","September","October","November","December");
  for($i=2007;$i<$curent_y+2;$i++)
  {
      $year_list[]=$i;
  }
  $location_list = get_list("*","tbl_location","","id","desc");
  $type_list=array("City Spring","Crown Plaza","Comfort Suites");
  $type_list_code=array(8,4,7,3,5,6,0);
  $zona_list=array("city","first","glemus");


?>

<body style="margin-left:10px; margin-right:10px">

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

?>
<div align="right" style="margin-left:-10px; margin-right:-10px" >
<h1 align="center" class="tableTop">Reservation Schedule for  <? echo $month_list[$lc]." ".$anc; ?></h1>
<table>
<tr><td>
<form name="exit" action="print/index.php" method="get" style="padding:0; margin:0; margin-right:15px" target="_blank">

                        <input type="submit" value="Printing friendly form" name="print_form"  style="height:20px;width:130px; background-color:#FF0000; color:#FFFFFF" />
</form>
<!--<a href="print/index.php" target="_blank"><div style="height:20px;width:130px; background-color:#FF0000; color:#FFFFFF">Printing friendly form</div></a>-->
</td>
<td>
<form name="exit" action="login.php" method="get" style="padding:0; margin:0; margin-right:15px">
						<input type="hidden" value="exit" name="exit">
	<input type="submit" value="Log out" name="exit_value" class="" style="height:20px;width:60px; background-color:#FF0000; color:#FFFFFF">
</form>
</td></tr></table>

</div>


<div align="right" style="margin-right:15px" ><?=date('d.m.Y')?></div>

<?
foreach($year_list as $year_item)
{
	if ($anc==$year_item)
	{
		?>
		<font color="red" style="font-size:12px"><?=$year_item?></font>&nbsp;&nbsp;&nbsp;&nbsp;
	<? } else { ?>
		<a style="font-size:12px" href="index.php?id=<?=$_GET['id']?>&year=<?=$year_item?>&month=<?=$lc;?>"><?=$year_item?></a>&nbsp;&nbsp;&nbsp;&nbsp;
	<? } ?>
<? } ?>
<br/>
&nbsp;&nbsp;&nbsp;&nbsp;
<? foreach($month_list as $k=>$month_item)
{
	if ($lc==$k)
	{
		?>
		<font style="font-size:12px" color="red"><?=$month_item?></font>&nbsp;&nbsp;&nbsp;&nbsp;
	<? } else { ?>
		<a style="font-size:12px" href="index.php?id=<?=$_GET['id']?>&year=<?=$anc;?>&month=<?=$k?>"><?=$month_item?></a>&nbsp;&nbsp;&nbsp;&nbsp;
	<? } ?>
<? }
/* end navigarea in timp*/

	$time_in = mktime(0,0,0,($lc+1),1,$anc);
	//$time_out = mktime(23,59,59,($month+2),0,$year);
	$time_out = mktime(0,0,0,($lc+2),0,$anc);
//echo '<br/>RG=' . $time_in . '<br/>';
//echo '<br/>RG=' . $time_out . '<br/>';
?>

<br/>
<?php
    // mod1
?>
<table  width="100%" cellpadding="0" cellspacing="0" >
<tr> 
  <td>  
<?php
    // end mod1
?>
<?
$ll=$lc+1;
$tot=($ll!=2?(($ll%2)^($ll>7))+30:(!($anc%400)||!($anc%4)&&($anc%25)?29:28));

//echo "Luna are :". $tot." zile";
for($t=0;$t<3;$t++){/* afisarea zonelor*/
if($t==0){
	echo "<a href='http://www.aparthotel-moldova.com' target='blank'><h3>".$type_list[$t]." Apartments</h3></a>";
	$apartment_site='http://www.aparthotel-moldova.com/';
}elseif($t==1){
	echo "<a href='http://www.apartments-rent-moldova.com' target='blank'><h3>First Choice Apartments <span style='font-size:9px'>(located in Crown Plaza complex)</span></h3></a>";
	$apartment_site=' http://apartments-rent-moldova.com/en/houses/';
}else{
	echo "<h3>".$type_list[$t]."</h3>";
	$apartment_site='http://www.logisticsmoldova.com/';
}
	/*if($t<2){
		$houses_list = get_list("*","houses","`location`=".$type_list_code[$t]."","id","desc");
	}else{

		$houses_list = get_list("*","houses","`zona`='glemus'","id","desc");

	}*/
	$houses_list = get_list("*","houses"," `id` != '506'  and  `zona`='".$zona_list[$t]."'  and `show`='1' ","order_schedule_number_work","asc");

?>


<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#666666" class="table" >
	<tr height="15"  class="tableListTdHed">
     <td style="color: rgb(255, 255, 255); font-weight:bold 12px;"><b>N#</b></td>
	 <td style="color: rgb(255, 255, 255); font-weight:bold 12px;">Apartment's Name</td>
    <td style="color: rgb(255, 255, 255); font-weight:bold 12px;">ID</td>    
	<? 
        // mod1 
       
        // end mod1
        for($i=$curent_day;$i<$tot+1;$i++){?>

      <td  width="20" style="color: rgb(255, 255, 255); font-weight:bold 12px;"><? echo $i;?></td>
     <?
	 }        
         ?>
 	</tr>
    <?
    foreach($houses_list as $houses_item){/* afisarea apartamentelor*/
	$bronat=array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
	for($k=0;$k<count($bronat);$k++){
		$bronat[$k]=0;
	}
		if(($houses_item['title_en']!="")or(1==1)){
		/* determinarea bronarilor pentru un apartament*/
		
		
		
         $where = "(`house_id` = ".$houses_item['id'].") and ((`check_in`>=".$time_in." and `check_in`<=".$time_out.")or(`check_out`>=".$time_in." and `check_out`	<=".$time_out.")) ";
		 

		 //		$where="`house_id` = ".$houses_item['id'];
	$start_day=32;
	$order_list = get_list("t1.*,t2.`firstname` ","tbl_history  as t1 left join users as t2 on t1.id_users=t2.id",$where,"check_in","desc");
	$hints= array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
    $hints2=array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
	$bronat=array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
    $id_reg=array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
	$id_reg2=array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
	$confirmed=array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
	//echo "Bronari:<br/>";
foreach($order_list as $order_item) {
    if($order_item['tenant']) $order_item['firstname'] = $order_item['tenant'];
	
	// echo date("d",$order_item['check_in'])."---".$order_item['id']."<br/>";
	// echo $order_item['check_in']."---".$order_item['check_out']."<br/>";







	$order_time_in = max($time_in,$order_item['check_in']);
	$start_day=date("d",$order_time_in);

	$order_time_in = $order_item['check_in'];
	$order_time_out = min($time_out,$order_item['check_out']);
	$order_time_out = $order_item['check_out'];

	$count_days = ceil(($order_time_out-$order_time_in)/(24*3600));
	
	//daca este numai o zi
	if($order_item['check_in']==$order_item['check_out']) $total_days = ceil(($order_item['check_out']-$order_item['check_in'])/(3600*24))+1;
	
	
	else  $total_days = ceil(($order_item['check_out']-$order_item['check_in'])/(3600*24));
	if($total_days!=0){
		$koef = $count_days/$total_days;
	}
	
		$check_in_y = date("Y", $order_item['check_in']);
		$check_in_m = date("m", $order_item['check_in']);
		$check_in_d = date("d", $order_item['check_in']);

		$rt_=1;
		$rt=true;
		while($rt==true && $rt_<100 ){
				if(date('Ymd',$order_item['check_out'])==date('Ymd',mktime(0,0,0,$check_in_m,$check_in_d+$rt_,$check_in_y))){
				$count_days =$total_days=$rt_+1; $rt=false;
				}
			$rt_++;
		}
	$total_income+=$order_item['total_amount']*$koef;
	$total_agent+=$order_item['agents_commission']*$koef;
	$total_profit+=$order_item['net_profit']*$koef;

	if($order_item['type_of_rent']==1){// daca bronare lunara
		for($b=$start_day+1;$b<=$start_day+$total_days;$b++){

		if($order_item['status']=="Confirmed"){
			$confirmed=true;
			$status=$order_item['status'];
		}else{
			$confirmed=false;
			$status="Not confirmed";
		}
		$statut_continuare=$order_item['continue'];

		if($b==$start_day+1){// prima zi a bronarii lunara

			switch($bronat[$b]){
				case 7:
					$bronat[$b]=10;
					$id_reg2[$b]=$order_item['id'];
					$hints2[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 3:
					$bronat[$b]=8;
					$id_reg2[$b]=$order_item['id'];
					$hints2[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 13:
					$bronat[$b]=18;
					$id_reg2[$b]=$order_item['id'];
					$hints2[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 17:
					$bronat[$b]=18;
					$id_reg2[$b]=$order_item['id'];
					$hints2[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				default:
					if($confirmed){$bronat[$b]=16;}else{$bronat[$b]=6;}
					$id_reg[$b]=$order_item['id'];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
			}

				if($statut_continuare==2){
					if($confirmed){$bronat[$b]=32;}else{$bronat[$b]=36;}
					$id_reg2[$b]=$order_item['id'];
				}
		}else
		if($b==$start_day+$total_days){// ultima zi a bronarii lunara

			switch($bronat[$b]){
				case 1:
					if($confirmed){$bronat[$b]=25;}else{$bronat[$b]=9;}
					$id_reg2[$b]=$id_reg[$b];
					$id_reg[$b]=$order_item['id'];
					$hints2[$b]=$hints[$b];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 7:
					$bronat[$b]=10;
				break;
				case 6:
					if($confirmed){$bronat[$b]=26;}else{$bronat[$b]=10;}
					$id_reg2[$b]=$id_reg[$b];
					$id_reg[$b]=$order_item['id'];
					$hints2[$b]=$hints[$b];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 11:
					if($confirmed){$bronat[$b]=19;}else{$bronat[$b]=27;}
					$id_reg2[$b]=$id_reg[$b];
					$id_reg[$b]=$order_item['id'];
					$hints2[$b]=$hints[$b];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 16:
					if($confirmed){$bronat[$b]=20;}else{$bronat[$b]=28;}
					$id_reg2[$b]=$id_reg[$b];
					$id_reg[$b]=$order_item['id'];
					$hints2[$b]=$hints[$b];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				default:
					if($confirmed){$bronat[$b]=17;}else{$bronat[$b]=7;}
					$id_reg[$b]=$order_item['id'];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
			}
			if($statut_continuare==1){
				if($confirmed){$bronat[$b]=30;}else{$bronat[$b]=34;}
				$id_reg2[$b]=$order_item['id'];
			}
		}else{
			$id_reg[$b]=$order_item['id'];
			if($confirmed){$bronat[$b]=15;}else{$bronat[$b]=5;}
			$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;

		}


		}//bronare lunara
	}else{
	/*
	***   necomfirmat   ***
	0 - nebronat
	1 - doar incepur bronare
	2 - zilnic
	3 - doar sfirsit bronare
	4 - sfirsit si inceput bronare
	5 - lunar
	6 - inceput lunar
	7 - sirsit lunar
	8 - sfirsit zi si inceput luna
	9 - sfirsit luna si inceput zi
	10- sfirsit lunar si inceput lunar

	***   confirmat   ***
	11- doar incepur bronare
	12- zilnic
	13- doar sfirsit bronare
	14- sfirsit si inceput bronare
	15- lunar
	16- inceput lunar
	17- sirsit lunar
	18- sfirsit zi si inceput luna
	19- sfirsit luna si inceput zi
	20- sfirsit lunar si inceput lunar

	***   combinat   ***
	21- sfirsit bronare zilnic confirmat   - inceput bronare zilnic neconfirmat  	end_d_c_begin_d_n
	22- sfirsit bronare zilnic confirmat   - inceput bronare lunar neconfirmat		end_d_c_begin_m_n
	23- sfirsit bronare zilnic neconfirmat - inceput bronare zilnic confirmat		end_d_n_begin_d_c
	24- sfirsit bronare zilnic neconfirmat - inceput bronare lunar confirmat		end_d_n_begin_m_c
	25- sfirsit bronare lunar confirmat    - inceput bronare zilnic neconfirmat		end_m_c_begin_d_n
	26- sfirsit bronare lunar confirmat    - inceput bronare lunar neconfirmat		end_m_c_begin_m_n
	27- sfirsit bronare lunar neconfirmat  - inceput bronare zilnic confirmat		end_m_n_begin_d_c
	28- sfirsit bronare lunar neconfirmat  - inceput bronare lunar confirmat		end_m_n_begin_m_c
	**      continuare pe luna viitoare**
	29- sfirsit zi confirmat    - continuare								  d_c_continue
	30- sfirsit luna confirmat  - continuare								  m_c_continue
	31- continuare              - inceput zi confirmat                        continue_d_c
	32- continuare              - inceput luna confirmat					  continue_m_c
	33- sfirsit zi neconfirmat  - continuare								  d_n_continue
	34- sfirsit luna neconfirmat- continuare								  m_n_continue
	35- continuare              - inceput zi neconfirmat                      continue_d_n
	36- continuare              - inceput luna neconfirmat				      continue_m_c

	*/
	for($b=$start_day+1;$b<=$start_day+$total_days;$b++){
		if($order_item['status']=="Confirmed"){
			$confirmed=true;
			$status=$order_item['status'];
		}else{
			$confirmed=false;
			$status="Not confirmed";
		}


		$statut_continuare=$order_item['continue'];
		//echo "sc:".$statut_continuare;

		if($b==$start_day+1){// bronare zilnica -prima zi

			switch($bronat[$b]){
				case 3:
					$bronat[$b]=4;
					$id_reg2[$b]=$order_item['id'];
					$hints2[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 7:
					$bronat[$b]=9;
					$id_reg2[$b]=$order_item['id'];
					$hints2[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;

				default:
					if($confirmed){$bronat[$b]=11;}else{$bronat[$b]=1;}

					$id_reg[$b]=$order_item['id'];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
			}
			if($statut_continuare==2){
				if($confirmed){$bronat[$b]=31;}else{$bronat[$b]=35;}
				$id_reg2[$b]=$order_item['id'];
			}
		}else
		if($b==$start_day+$total_days){// bronare zilnica -ultima zi

			switch($bronat[$b]){
				case 1:
					if($confirmed){$bronat[$b]=21;}else{$bronat[$b]=4;}
					$id_reg2[$b]=$id_reg[$b];
					$id_reg[$b]=$order_item['id'];
					$hints2[$b]=$hints[$b];
					$hints[$b]="Name: ".$order_item['firstname']." \n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 6:
					if($confirmed){$bronat[$b]=22;}else{$bronat[$b]=8;}
					$id_reg2[$b]=$id_reg[$b];
					$id_reg[$b]=$order_item['id'];
					$hints2[$b]=$hints[$b];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 11:
					if($confirmed){$bronat[$b]=14;}else{$bronat[$b]=23;}
					$id_reg2[$b]=$id_reg[$b];
					$id_reg[$b]=$order_item['id'];
					$hints2[$b]=$hints[$b];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;

				break;
				case 16:
					if($confirmed){$bronat[$b]=18;}else{$bronat[$b]=24;}
					$id_reg2[$b]=$order_item['id'];
					$hints2[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				default:
					if($confirmed){$bronat[$b]=13;}else{$bronat[$b]=3;}
					$id_reg[$b]=$order_item['id'];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
			}
			if($statut_continuare==1){
				if($confirmed){$bronat[$b]=29;}else{$bronat[$b]=33;}
				$id_reg2[$b]=$order_item['id'];
			}
		}else{
			if($confirmed){$bronat[$b]=12;}else{$bronat[$b]=2;}

			$id_reg[$b]=$order_item['id'];
			$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;}
		}
}
}// bronare zilnica
///***********************teste***********************
/* end determinarea bronarilor pentru un apartament*/
        ?>

			<tr height="20">
            	<td align="center" style="color: rgb(0, 0, 0); font-weight:bold 12px;"><b><? echo $houses_item['schedule_number_work'];?></b></td>
				<?php switch ($houses_item['id']) {
				  case '520': case '515': case '514':case '525':case '559':case '385':case '428':case '486':case '516':case '497':case '532':case '656':case '694':case '559':
					$link_new = "http://glemus.com/en/houses/$houses_item[url]";
					break;
				  
				  default:
					if($apartment_site == 'http://www.logisticsmoldova.com/') {
						$link_new = "http://glemus.com/en/houses/$houses_item[url]";
					} else {
						$link_new = "$apartment_site$houses_item[url].html";
					}					
					break;
				} ?>	
   	    	  <td style="color: rgb(0, 0, 0); font-weight:bold 12px;"><a style="color: rgb(0, 0, 0); font-size:14px" target="_blank" href="<?=$link_new?>"><? echo extract_1_n($houses_item['title_en']);?></a></td>
				<td style="color: rgb(0, 0, 0); font-size:14px"><? echo $houses_item['id'];?></td>
                               
				<?
                                // mod 1 
			 	for($i=$curent_day;$i<$tot+1;$i++){
                               // end mod 1     
                                    ?>
                 <?php
				 	$ll=$lc+1;
					$d=$i;
					$date = "".$ll."/".$d."/".$anc;
                                        $ts = strtotime($date);
					//echo "data:".date("d.m.y",$ts);
					$dateparts = getdate($ts);
					$weekday = $dateparts['weekday'];
					//print($weekday);
					 $hi=$i+1;



?>
				<td width="20" height="20" align="center" valign="middle" <? if(($weekday=="Saturday")or($weekday=="Sunday")or($i==32)){?> bgcolor="#CCCCCC"<? }else {?>bgcolor="#FFFFFF"  <? } ?>><? ?>
                <?
				if(1==1)
				{?>

                <?
                	switch($bronat[$i+1]){
					    case 0: //liber ?><a target="_blank" href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&d=<? echo $i;?>&m=<? echo $lc+1;?>&y=<? echo $anc;?>&a=1" title="Click to add a new reservation"><img border="0" src="images/clear.gif" width="20" height="20"/></a><? break;
						case 1: //inceput bronare zilnica ?>
                        <table width="20" background="images/begin.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                            	<td  align="left" valign="top"width="10"><img border="0" src="images/clear.gif" width="10" height="10"/></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                            	<td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a target="_blank" href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  ><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                       	  </tr>
                        </table>

				  <? break;
						case 2: //bronare zilnica ?>
                  <a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/daily.gif" width="20" height="20"/></a>

		    <? break;
						case 3:// sfirsit bronare zilnica?>
						<table width="20" background="images/end.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a target="_blank" href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&d=<? echo $i;?>&m=<? echo $lc+1;?>&y=<? echo $anc;?>&a=1" title="Click to add a new reservation"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>

						<? break;
						case 4:// sfirsit si inceput bronare zilnica?>
						<table width="20" background="images/begin_end.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                            	<td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                            	<td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                        </table>

						<? break;
						case 5: //bronare lunara ?>
                  <a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/monthly.gif" width="20" height="20"/></a>

				  <? break;
						case 6: //inceput bronare lunara ?>
                  <table width="20" background="images/begin_monthly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                            	<td  align="left" valign="top"width="10"><img border="0" src="images/clear.gif" width="10" height="10"/></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                            	<td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                       	  </tr>
                        </table>

				  <? break;
						case 7: //sfirsit lunar?>
                        <table width="20" background="images/end_monthly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a target="_blank" href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&d=<? echo $i;?>&m=<? echo $lc+1;?>&y=<? echo $anc;?>&a=1" title="Click to add a new reservation"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                        </table>
				  <? break;
						case 8: //sfirsit zi si inceput luna?>
                  <table width="20" background="images/end_daily_begin_montly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 9:?>
                        <table width="20" background="images/end_montly_begin_daily.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                        </table>

				  <? break;

						case 10:?>
                  <table width="20" background="images/end_montly_begin_montly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>

				    	<? break;
						case 11: //inceput bronare zilnica confirmata?>

                        <table width="20" background="images/confirmed/begin.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                            	<td  align="left" valign="top"width="10"><img border="0" src="images/clear.gif" width="10" height="10"/></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                            	<td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a target="_blank" href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  ><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                       	  </tr>
                        </table>

				  <? break;

						case 12: //bronare lunara confirmata?>
                  <a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/confirmed/daily.gif" width="20" height="20"/></a>
                  <? break;
				  case 13:// sfirsit bronare zilnica confirmata?>
						<table width="20" background="images/confirmed/end.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a target="_blank" href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&d=<? echo $i;?>&m=<? echo $lc+1;?>&y=<? echo $anc;?>&a=1" title="Click to add a new reservation"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>

						<? break;
						case 14:// sfirsit si inceput bronare zilnica confirmat?>
						<table width="20" background="images/confirmed/begin_end.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                            	<td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                            	<td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                        </table>

						<? break;
                        case 15: //bronare lunara ?>
                  <a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/confirmed/monthly.gif" width="20" height="20"/></a>
                  <? break;
				  case 16: //inceput bronare lunara confirmat?>
                  <table width="20" background="images/confirmed/begin_monthly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                            	<td  align="left" valign="top"width="10"><img border="0" src="images/clear.gif" width="10" height="10"/></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                            	<td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                       	  </tr>
                        </table>

				  <? break;
				  case 17: //sfirsit lunat confirmat?>
                        <table width="20" background="images/confirmed/end_monthly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a target="_blank" href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&d=<? echo $i;?>&m=<? echo $lc+1;?>&y=<? echo $anc;?>&a=1" title="Click to add a new reservation"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                        </table>
				  <? break;
				  	case 18: //sfirsit zi si inceput luna confirmat?>
                  <table width="20" background="images/confirmed/end_daily_begin_montly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;

						case 19: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/confirmed/end_montly_begin_daily.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 20: //sfirsit luna si inceput luna confirmat?>
                  <table width="20" background="images/confirmed/end_montly_begin_montly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 21: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/combined/end_d_c_begin_d_n.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 22: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/combined/end_d_c_begin_m_n.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 23: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/combined/end_d_n_begin_d_c.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;

						case 24: //sfirsit zi si inceput luna confirmat?>
                  <table width="20" background="images/combined/end_d_n_begin_m_c.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 25: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/combined/end_m_c_begin_d_n.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 26: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/combined/end_m_c_begin_m_n.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 27: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/combined/end_m_n_begin_d_c.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 28: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/combined/end_m_n_begin_m_c.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 29: //sfirsit zi confirmat    - continuare	?>
                  <table width="20" background="images/continued/d_c_continue.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 30: //sfirsit luna confirmat  - continuare?>
                  <table width="20" background="images/continued/m_c_continue.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 31: //continuare              - inceput zi confirmat?>
                  <table width="20" background="images/continued/continue_d_c.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 32: //continuare              - inceput luna confirmat?>
                  <table width="20" background="images/continued/continue_m_c.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><!--<a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a>--></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 33: //sfirsit zi neconfirmat  - continuare?>
                  <table width="20" background="images/continued/d_n_continue.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 34: //sfirsit luna neconfirmat- continuare?>
                  <table width="20" background="images/continued/m_n_continue.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 35: //continuare              - inceput zi neconfirmat?>
                  <table width="20" background="images/continued/continue_d_n.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 36: //continuare              - inceput luna neconfirmat?>
                  <table width="20" background="images/continued/continue_m_n.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><!--<a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a>--></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;

					}//case
					?>

                  <? }//$bronat[$i+1]!=0?>
                <? }
                    //fo
                  
                ?>  
		</tr>
      <? ///***********************teste***********************

		 }?>
       <? }?>
       <tr height="20"  class="tableListTdHed">
     <td style="color: rgb(255, 255, 255); font-weight:bold 12px;"><b>N#</b></td>
	 <td style="color: rgb(255, 255, 255);">Apartment's Name</td>
    <td style="color: rgb(255, 255, 255);">ID</td>
        <?php ?>
	<? 
        // mod 1 
       
        for($i=$curent_day;$i<$tot+1;$i++){
        // end mod1    
            ?>

      <td  width="20" style="color: rgb(255, 255, 255);"><? echo $i;?></td>
     <?

	 }
       
         ?>
 	</tr>
	</table>

<p>&nbsp;</p>

<? }?>

</td>
<?php
    // mod1

if($curent_day>1)
{    
?>                                
<td width="<?=($curent_day-1)*20?>">    
<?
  

if(isset($_GET['month'])){
	$lc=ceil($_GET['month'])+1;
}else{
	$lc=date("m");
}
if((isset($_GET['year']))and($_GET['year']!=null)){
	$anc=ceil($_GET['year']);
}else{
	$anc=date("y")+2000;
}


	$time_in = mktime(0,0,0,($lc+1),1,$anc);
	$time_out = mktime(0,0,0,($lc+2),0,$anc);
        
$ll=$lc+1;
$tot=($ll!=2?(($ll%2)^($ll>7))+30:(!($anc%400)||!($anc%4)&&($anc%25)?29:28));

//echo "Luna are :". $tot." zile";
for($t=0;$t<3;$t++){/* afisarea zonelor*/
    
if($t==0){
	echo "<div style='height:40px'></div>";
}elseif($t==1){
	echo "<div style='height:30px'></div>";
}else{
	echo "<div style='height:27px'></div>";
}
	/*if($t<2){
		$houses_list = get_list("*","houses","`location`=".$type_list_code[$t]."","id","desc");
	}else{

		$houses_list = get_list("*","houses","`zona`='glemus'","id","desc");

	}*/
	$houses_list = get_list("*","houses"," `id` != '506'  and  `zona`='".$zona_list[$t]."'  and `show`='1' ","order_schedule_number_work","asc");

?>
<!--  style="width:px"-->
<table border="1"  width="100%" cellpadding="0" cellspacing="0" bordercolor="#666666" class="table3" >
	<tr height="15"  class="tableListTdHed">  
	<? 
        for($i=1;$i<$curent_day;$i++){?>

      <td  width="20" style="color: rgb(255, 255, 255); font-weight:bold 12px;"><? echo $i;?></td>
     <?
	 }        
         ?>
 	</tr>
    <?
    foreach($houses_list as $houses_item){/* afisarea apartamentelor*/
	$bronat=array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
	for($k=0;$k<count($bronat);$k++){
		$bronat[$k]=0;
	}
		if(($houses_item['title_en']!="")or(1==1)){
		/* determinarea bronarilor pentru un apartament*/
		
		
		
         $where = "(`house_id` = ".$houses_item['id'].") and ((`check_in`>=".$time_in." and `check_in`<=".$time_out.")or(`check_out`>=".$time_in." and `check_out`	<=".$time_out.")) ";
		 

		 //		$where="`house_id` = ".$houses_item['id'];
	$start_day=32;
	$order_list = get_list("t1.*,t2.`firstname` ","tbl_history  as t1 left join users as t2 on t1.id_users=t2.id",$where,"check_in","desc");
	$hints= array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
    $hints2=array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
	$bronat=array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
    $id_reg=array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
	$id_reg2=array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
	$confirmed=array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
	//echo "Bronari:<br/>";
foreach($order_list as $order_item) {
    if($order_item['tenant']) $order_item['firstname'] = $order_item['tenant'];
	
	// echo date("d",$order_item['check_in'])."---".$order_item['id']."<br/>";
	// echo $order_item['check_in']."---".$order_item['check_out']."<br/>";







	$order_time_in = max($time_in,$order_item['check_in']);
	$start_day=date("d",$order_time_in);

	$order_time_in = $order_item['check_in'];
	$order_time_out = min($time_out,$order_item['check_out']);
	$order_time_out = $order_item['check_out'];

	$count_days = ceil(($order_time_out-$order_time_in)/(24*3600));
	
	//daca este numai o zi
	if($order_item['check_in']==$order_item['check_out']) $total_days = ceil(($order_item['check_out']-$order_item['check_in'])/(3600*24))+1;
	
	
	else  $total_days = ceil(($order_item['check_out']-$order_item['check_in'])/(3600*24));
	if($total_days!=0){
		$koef = $count_days/$total_days;
	}
	
		$check_in_y = date("Y", $order_item['check_in']);
		$check_in_m = date("m", $order_item['check_in']);
		$check_in_d = date("d", $order_item['check_in']);

		$rt_=1;
		$rt=true;
		while($rt==true && $rt_<100 ){
				if(date('Ymd',$order_item['check_out'])==date('Ymd',mktime(0,0,0,$check_in_m,$check_in_d+$rt_,$check_in_y))){
				$count_days =$total_days=$rt_+1; $rt=false;
				}
			$rt_++;
		}
	$total_income+=$order_item['total_amount']*$koef;
	$total_agent+=$order_item['agents_commission']*$koef;
	$total_profit+=$order_item['net_profit']*$koef;

	if($order_item['type_of_rent']==1){// daca bronare lunara
		for($b=$start_day+1;$b<=$start_day+$total_days;$b++){

		if($order_item['status']=="Confirmed"){
			$confirmed=true;
			$status=$order_item['status'];
		}else{
			$confirmed=false;
			$status="Not confirmed";
		}
		$statut_continuare=$order_item['continue'];

		if($b==$start_day+1){// prima zi a bronarii lunara

			switch($bronat[$b]){
				case 7:
					$bronat[$b]=10;
					$id_reg2[$b]=$order_item['id'];
					$hints2[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 3:
					$bronat[$b]=8;
					$id_reg2[$b]=$order_item['id'];
					$hints2[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 13:
					$bronat[$b]=18;
					$id_reg2[$b]=$order_item['id'];
					$hints2[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 17:
					$bronat[$b]=18;
					$id_reg2[$b]=$order_item['id'];
					$hints2[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				default:
					if($confirmed){$bronat[$b]=16;}else{$bronat[$b]=6;}
					$id_reg[$b]=$order_item['id'];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
			}

				if($statut_continuare==2){
					if($confirmed){$bronat[$b]=32;}else{$bronat[$b]=36;}
					$id_reg2[$b]=$order_item['id'];
				}
		}else
		if($b==$start_day+$total_days){// ultima zi a bronarii lunara

			switch($bronat[$b]){
				case 1:
					if($confirmed){$bronat[$b]=25;}else{$bronat[$b]=9;}
					$id_reg2[$b]=$id_reg[$b];
					$id_reg[$b]=$order_item['id'];
					$hints2[$b]=$hints[$b];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 7:
					$bronat[$b]=10;
				break;
				case 6:
					if($confirmed){$bronat[$b]=26;}else{$bronat[$b]=10;}
					$id_reg2[$b]=$id_reg[$b];
					$id_reg[$b]=$order_item['id'];
					$hints2[$b]=$hints[$b];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 11:
					if($confirmed){$bronat[$b]=19;}else{$bronat[$b]=27;}
					$id_reg2[$b]=$id_reg[$b];
					$id_reg[$b]=$order_item['id'];
					$hints2[$b]=$hints[$b];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 16:
					if($confirmed){$bronat[$b]=20;}else{$bronat[$b]=28;}
					$id_reg2[$b]=$id_reg[$b];
					$id_reg[$b]=$order_item['id'];
					$hints2[$b]=$hints[$b];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				default:
					if($confirmed){$bronat[$b]=17;}else{$bronat[$b]=7;}
					$id_reg[$b]=$order_item['id'];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
			}
			if($statut_continuare==1){
				if($confirmed){$bronat[$b]=30;}else{$bronat[$b]=34;}
				$id_reg2[$b]=$order_item['id'];
			}
		}else{
			$id_reg[$b]=$order_item['id'];
			if($confirmed){$bronat[$b]=15;}else{$bronat[$b]=5;}
			$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;

		}


		}//bronare lunara
	}else{
	for($b=$start_day+1;$b<=$start_day+$total_days;$b++){
		if($order_item['status']=="Confirmed"){
			$confirmed=true;
			$status=$order_item['status'];
		}else{
			$confirmed=false;
			$status="Not confirmed";
		}


		$statut_continuare=$order_item['continue'];
		//echo "sc:".$statut_continuare;

		if($b==$start_day+1){// bronare zilnica -prima zi

			switch($bronat[$b]){
				case 3:
					$bronat[$b]=4;
					$id_reg2[$b]=$order_item['id'];
					$hints2[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 7:
					$bronat[$b]=9;
					$id_reg2[$b]=$order_item['id'];
					$hints2[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;

				default:
					if($confirmed){$bronat[$b]=11;}else{$bronat[$b]=1;}

					$id_reg[$b]=$order_item['id'];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
			}
			if($statut_continuare==2){
				if($confirmed){$bronat[$b]=31;}else{$bronat[$b]=35;}
				$id_reg2[$b]=$order_item['id'];
			}
		}else
		if($b==$start_day+$total_days){// bronare zilnica -ultima zi

			switch($bronat[$b]){
				case 1:
					if($confirmed){$bronat[$b]=21;}else{$bronat[$b]=4;}
					$id_reg2[$b]=$id_reg[$b];
					$id_reg[$b]=$order_item['id'];
					$hints2[$b]=$hints[$b];
					$hints[$b]="Name: ".$order_item['firstname']." \n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 6:
					if($confirmed){$bronat[$b]=22;}else{$bronat[$b]=8;}
					$id_reg2[$b]=$id_reg[$b];
					$id_reg[$b]=$order_item['id'];
					$hints2[$b]=$hints[$b];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				case 11:
					if($confirmed){$bronat[$b]=14;}else{$bronat[$b]=23;}
					$id_reg2[$b]=$id_reg[$b];
					$id_reg[$b]=$order_item['id'];
					$hints2[$b]=$hints[$b];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;

				break;
				case 16:
					if($confirmed){$bronat[$b]=18;}else{$bronat[$b]=24;}
					$id_reg2[$b]=$order_item['id'];
					$hints2[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
				default:
					if($confirmed){$bronat[$b]=13;}else{$bronat[$b]=3;}
					$id_reg[$b]=$order_item['id'];
					$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;
				break;
			}
			if($statut_continuare==1){
				if($confirmed){$bronat[$b]=29;}else{$bronat[$b]=33;}
				$id_reg2[$b]=$order_item['id'];
			}
		}else{
			if($confirmed){$bronat[$b]=12;}else{$bronat[$b]=2;}

			$id_reg[$b]=$order_item['id'];
			$hints[$b]="Name: ".$order_item['firstname']."\n Check in time:".$order_item['check_in_time']."\nCheck out time:".$order_item['check_out_time']."\nStatus: ".$status;}
		}
}
}// bronare zilnica
///***********************teste***********************
/* end determinarea bronarilor pentru un apartament*/
        ?>

			<tr height="20">
				<?                            
			 	for($i=1;$i<$curent_day;$i++){
                                    ?>
                 <?php
				 	$ll=$lc+1;
					$d=$i;
					$date = "".$ll."/".$d."/".$anc;
                                        $ts = strtotime($date);
					//echo "data:".date("d.m.y",$ts);
					$dateparts = getdate($ts);
					$weekday = $dateparts['weekday'];
					//print($weekday);
					 $hi=$i+1;



?>
				<td width="20" height="20" align="center" valign="middle" <? if(($weekday=="Saturday")or($weekday=="Sunday")or($i==32)){?> bgcolor="#CCCCCC"<? }else {?>bgcolor="#FFFFFF"  <? } ?>><? ?>
                <?
				if(1==1)
				{?>

                <?
                	switch($bronat[$i+1]){
					    case 0: //liber ?><a target="_blank" href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&d=<? echo $i;?>&m=<? echo $lc+1;?>&y=<? echo $anc;?>&a=1" title="Click to add a new reservation"><img border="0" src="images/clear.gif" width="20" height="20"/></a><? break;
						case 1: //inceput bronare zilnica ?>
                        <table width="20" background="images/begin.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                            	<td  align="left" valign="top"width="10"><img border="0" src="images/clear.gif" width="10" height="10"/></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                            	<td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a target="_blank" href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  ><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                       	  </tr>
                        </table>

				  <? break;
						case 2: //bronare zilnica ?>
                  <a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/daily.gif" width="20" height="20"/></a>

		    <? break;
						case 3:// sfirsit bronare zilnica?>
						<table width="20" background="images/end.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a target="_blank" href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&d=<? echo $i;?>&m=<? echo $lc+1;?>&y=<? echo $anc;?>&a=1" title="Click to add a new reservation"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>

						<? break;
						case 4:// sfirsit si inceput bronare zilnica?>
						<table width="20" background="images/begin_end.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                            	<td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                            	<td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                        </table>

						<? break;
						case 5: //bronare lunara ?>
                  <a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/monthly.gif" width="20" height="20"/></a>

				  <? break;
						case 6: //inceput bronare lunara ?>
                  <table width="20" background="images/begin_monthly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                            	<td  align="left" valign="top"width="10"><img border="0" src="images/clear.gif" width="10" height="10"/></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                            	<td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                       	  </tr>
                        </table>

				  <? break;
						case 7: //sfirsit lunar?>
                        <table width="20" background="images/end_monthly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a target="_blank" href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&d=<? echo $i;?>&m=<? echo $lc+1;?>&y=<? echo $anc;?>&a=1" title="Click to add a new reservation"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                        </table>
				  <? break;
						case 8: //sfirsit zi si inceput luna?>
                  <table width="20" background="images/end_daily_begin_montly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 9:?>
                        <table width="20" background="images/end_montly_begin_daily.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                        </table>

				  <? break;

						case 10:?>
                  <table width="20" background="images/end_montly_begin_montly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>

				    	<? break;
						case 11: //inceput bronare zilnica confirmata?>

                        <table width="20" background="images/confirmed/begin.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                            	<td  align="left" valign="top"width="10"><img border="0" src="images/clear.gif" width="10" height="10"/></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                            	<td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a target="_blank" href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  ><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                       	  </tr>
                        </table>

				  <? break;

						case 12: //bronare lunara confirmata?>
                  <a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/confirmed/daily.gif" width="20" height="20"/></a>
                  <? break;
				  case 13:// sfirsit bronare zilnica confirmata?>
						<table width="20" background="images/confirmed/end.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a target="_blank" href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&d=<? echo $i;?>&m=<? echo $lc+1;?>&y=<? echo $anc;?>&a=1" title="Click to add a new reservation"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>

						<? break;
						case 14:// sfirsit si inceput bronare zilnica confirmat?>
						<table width="20" background="images/confirmed/begin_end.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                            	<td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                            	<td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                        </table>

						<? break;
                        case 15: //bronare lunara ?>
                  <a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/confirmed/monthly.gif" width="20" height="20"/></a>
                  <? break;
				  case 16: //inceput bronare lunara confirmat?>
                  <table width="20" background="images/confirmed/begin_monthly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                            	<td  align="left" valign="top"width="10"><img border="0" src="images/clear.gif" width="10" height="10"/></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                            	<td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                       	  </tr>
                        </table>

				  <? break;
				  case 17: //sfirsit lunat confirmat?>
                        <table width="20" background="images/confirmed/end_monthly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a target="_blank" href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&d=<? echo $i;?>&m=<? echo $lc+1;?>&y=<? echo $anc;?>&a=1" title="Click to add a new reservation"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                        </table>
				  <? break;
				  	case 18: //sfirsit zi si inceput luna confirmat?>
                  <table width="20" background="images/confirmed/end_daily_begin_montly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;

						case 19: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/confirmed/end_montly_begin_daily.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 20: //sfirsit luna si inceput luna confirmat?>
                  <table width="20" background="images/confirmed/end_montly_begin_montly.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 21: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/combined/end_d_c_begin_d_n.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 22: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/combined/end_d_c_begin_m_n.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 23: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/combined/end_d_n_begin_d_c.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;

						case 24: //sfirsit zi si inceput luna confirmat?>
                  <table width="20" background="images/combined/end_d_n_begin_m_c.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 25: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/combined/end_m_c_begin_d_n.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 26: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/combined/end_m_c_begin_m_n.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 27: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/combined/end_m_n_begin_d_c.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 28: //sfirsit luna si inceput zi confirmat?>
                  <table width="20" background="images/combined/end_m_n_begin_m_c.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 29: //sfirsit zi confirmat    - continuare	?>
                  <table width="20" background="images/continued/d_c_continue.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 30: //sfirsit luna confirmat  - continuare?>
                  <table width="20" background="images/continued/m_c_continue.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 31: //continuare              - inceput zi confirmat?>
                  <table width="20" background="images/continued/continue_d_c.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 32: //continuare              - inceput luna confirmat?>
                  <table width="20" background="images/continued/continue_m_c.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><!--<a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a>--></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 33: //sfirsit zi neconfirmat  - continuare?>
                  <table width="20" background="images/continued/d_n_continue.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 34: //sfirsit luna neconfirmat- continuare?>
                  <table width="20" background="images/continued/m_n_continue.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 35: //continuare              - inceput zi neconfirmat?>
                  <table width="20" background="images/continued/continue_d_n.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;
						case 36: //continuare              - inceput luna neconfirmat?>
                  <table width="20" background="images/continued/continue_m_n.gif" cellpadding="0" cellspacing="0">
                        	<tr height="10">
                           	  <td  align="left" valign="top"width="10"><!--<a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg[$hi];?>" title="<? echo $hints[$i+1];?>"  target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a>--></td>
                                <td width="10"></td></tr>
                        	<tr height="10">
                           	  <td width="10"></td>
                                <td width="10" align="right" valign="bottom"><a href="http://logisticsmoldova.com/admin/index.php?module=history_item&house_id=<? echo $houses_item['id'];?>&id=<? echo $id_reg2[$hi];?>" title="<? echo $hints2[$i+1];?>" target="_blank"><img border="0" src="images/clear.gif" width="10" height="10"/></a></td></tr>
                  </table>
						<? break;

					}//case
					?>

                  <? }//$bronat[$i+1]!=0?>
                <? }
                    //fo
                  
                ?>  
		</tr>
      <? ///***********************teste***********************

		 }?>
       <? }?>
       <tr height="20"  class="tableListTdHed">     
        <?php ?>
	<?        
        for($i=1;$i<$curent_day;$i++){  
            ?>

      <td  width="20" style="color: rgb(255, 255, 255);"><? echo $i;?></td>
     <?

	 }
       
         ?>
 	</tr>
	</table>

<p>&nbsp;</p>
<?php
    }
?>

</td>
 <?php
    }
?>                           
</tr>   
</table>  
<?php // end mod1 ?>

</body>
</html>
<? db_close(); ?>