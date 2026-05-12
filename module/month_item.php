<?
$table="statistic_month";
$page_list="index.php?module=history_list&house_id=".$_GET['house_id'];
$page_item="index.php?module=month_item&house_id=".$_GET['house_id'];
//echo $_GET['luna']; 
$corect=false;

if (isset($_POST['submit_x']))
{

	if((isset($_POST['sendmail']))and($_POST['sendmail']=='yes')){
		$strFrom="support@logisticsmoldova.com";
		//$strFrom="chilatsergiu@gmail.com";
		$strTo1="support@glemus.com";
		$strTo2="support@glemus.com";
		$strTo3="support@glemus.com";
		/*	
		$strTo1=$_SESSION['e']; 
		$strTo2=$_SESSION['e2']; 
		$strTo3=$_SESSION['e3']; 
		*/	
		$strSub="Payment Confirmation"; 
		$investor=$_SESSION['i'];
		$em1=true;
		$em2=true;
		$em3=true;		
		if($strTo1!=""){	$em1=true;}else{ $em1=false;}
		if($strTo2!=""){	$em2=true;}else{ $em2=false;}
		if($strTo3!=""){	$em3=true;}else{ $sem3=false;}
		/*
		echo "Email 1".$strTo1;
		echo "Email 2".$strTo2;
		echo "Email 3".$strTo3;
		*/
		$message="Dear $investor, this is an automatically created message confirming that the money were sent to your account today. For more details, please, check your Investor’s zone. If you should have any questions, please, contact our <a href='mailto:$strFrom'>Customer Support Center</a>.<br/>";
		$message.="Kære $investor! Dette er en automatisk besked, som bekræfter at pengene er sendt til din konto i dag! For flere detaljer , vær venlig at klik ind på Investors Zone! Hvis du skulle have yderligere spørgsmål så, kontakt venligst <a href='mailto:$strFrom'>Customer Support Center</a>.";
		$headers = "MIME-Version: 1.0" . "\r\n"; 
		$headers .= "Content-type:text/html;charset=utf-8" . "\r\n"; 
		
		// More headers 
		$headers .= "From: $strFrom" . "\r\n";

		if($em1){ $m1=@mail($strTo1,$strSub,$message,$headers);}
		if($em2){ $m2=@mail($strTo2,$strSub,$message,$headers);}
		if($em3){ $m3=@mail($strTo3,$strSub,$message,$headers);}
		
		$mo=@mail("support@glemus.com","For glemus-".$strSub,"For glemus",$headers);
		if(($em1)or($em2)or($em3)){
			if(($m1)or($m2)or($m3)){
				$message_after=1;
			}else{
				$message_after=2;
			}
		}else{

			$message_after=3;
		}
	}//to send mail
//echo "transmis";
	//echo $_GET['house_id'];
	$idn=6;
	//echo $_POST['in_paid_for_owner'];
	if((isset($_POST['in_paid_for_owner']))and(isset($_POST['in_paid_for_owner'])!=null)and(isset($_POST['in_paid_for_owner'])!="")){
		$in_paid_for_owner=$_POST['in_paid_for_owner'];
		//echo "da";
	}else
	{
		//echo "NU";
		$in_paid_for_owner=0;
	}
	//---------------------------
	if((isset($_POST['ad_exp_paid_ag']))and(isset($_POST['ad_exp_paid_ag'])!=null)and(isset($_POST['ad_exp_paid_ag'])!="")){
		$ad_exp_paid_ag=$_POST['ad_exp_paid_ag'];
	}else
	{
		$ad_exp_paid_ag=0;
	}
	//------------------------------
	if((isset($_POST['tot_util_bills_month_electric']))and($_POST['tot_util_bills_month_electric']!=null)and($_POST['tot_util_bills_month_electric']!="")){
		$tot_util_bills_month_electric=$_POST['tot_util_bills_month_electric'];
	}else
	{
		$tot_util_bills_month_electric=0;
	}

	if((isset($_POST['tot_util_bills_month_gas']))and($_POST['tot_util_bills_month_gas']!=null)and($_POST['tot_util_bills_month_gas']!="")){
		$tot_util_bills_month_gas=$_POST['tot_util_bills_month_gas'];
	}else
	{
		$tot_util_bills_month_gas=0;
	}
	if((isset($_POST['tot_util_bills_month_water']))and($_POST['tot_util_bills_month_water']!=null)and($_POST['tot_util_bills_month_water']!="")){
		$tot_util_bills_month_water=$_POST['tot_util_bills_month_water'];
	}else
	{
		$tot_util_bills_month_water=0;
	}
	
	if((isset($_POST['tot_util_bills_month_heating']))and($_POST['tot_util_bills_month_heating']!=null)and($_POST['tot_util_bills_month_heating']!="")){
		$tot_util_bills_month_heating=$_POST['tot_util_bills_month_heating'];
	}else
	{
		$tot_util_bills_month_heating	=0;
	}

	if((isset($_POST['tot_util_bills_month_phone']))and($_POST['tot_util_bills_month_phone']!=null)and($_POST['tot_util_bills_month_phone']!="")){
		$tot_util_bills_month_phone=$_POST['tot_util_bills_month_phone'];
	}else
	{
		$tot_util_bills_month_phone=0;
	}
	
	if((isset($_POST['tot_util_bills_month_net']))and($_POST['tot_util_bills_month_net']!=null)and($_POST['tot_util_bills_month_net']!="")){
		$tot_util_bills_month_net=$_POST['tot_util_bills_month_net'];
	}else
	{
		$tot_util_bills_month_net=0;
	}

	if((isset($_POST['tot_util_bills_month_cable']))and($_POST['tot_util_bills_month_cable']!=null)and($_POST['tot_util_bills_month_cable']!="")){
		$tot_util_bills_month_cable=$_POST['tot_util_bills_month_cable'];
	}else
	{
		$tot_util_bills_month_cable=0;
	}
	if((isset($_POST['tot_util_bills_month_building']))and($_POST['tot_util_bills_month_building']!=null)and($_POST['tot_util_bills_month_building']!="")){
		$tot_util_bills_month_building=$_POST['tot_util_bills_month_building'];
	}else
	{
		$tot_util_bills_month_building=0;
	}
if((isset($_POST['tot_util_bills_month_security']))and($_POST['tot_util_bills_month_security']!=null)and($_POST['tot_util_bills_month_building']!="")){
		$tot_util_bills_month_security=$_POST['tot_util_bills_month_security'];
	}else
	{
		$tot_util_bills_month_security=0;
	}

	//--------------------------
	if((isset($_POST['util_bils_cover']))and(isset($_POST['util_bils_cover'])!=null)and(isset($_POST['util_bils_cover'])!="")){
		$util_bils_cover=$_POST['util_bils_cover'];
	}else
	{
		$util_bils_cover=0;
	}
	//------------------------
	if((isset($_POST['net_profit']))and(isset($_POST['net_profit'])!=null)and(isset($_POST['net_profit'])!="")){
		$net_profit=$_POST['net_profit'];
	}else
	{
		$net_profit=0;
	}
	if((isset($_POST['bank_comision']))and(isset($_POST['bank_comision'])!=null)and(isset($_POST['bank_comision'])!="")){
		$bank_comision=$_POST['bank_comision'];
	}else
	{
		$bank_comision=0;
	}
	if((isset($_POST['agent_comision']))and(isset($_POST['agent_comision'])!=null)and(isset($_POST['agent_comision'])!="")){
		$agent_comision=$_POST['agent_comision'];
	}else
	{
		$agent_comision=0;
	}
	if((isset($_POST['real_income']))and(isset($_POST['real_income'])!=null)and(isset($_POST['real_income'])!="")){
		$real_income=$_POST['real_income'];
	}else
	{
		$real_income=0;
	}
	
	if((isset($_POST['comments']))and(isset($_POST['comments'])!=null)and(isset($_POST['comments'])!="")){
		$comments=$_POST['comments'];
	}else
	{
		$comments="-";
	}
	if((isset($_POST['ex_of_ad_ex']))and(isset($_POST['ex_of_ad_ex'])!=null)and(isset($_POST['ex_of_ad_ex'])!="")){
		$ex_of_ad_ex=$_POST['ex_of_ad_ex'];
	}else
	{
		$ex_of_ad_ex="-";
	}
	if (($_POST['month']<>"")and($_POST['year']<>"")and($_GET['house_id']<>""))
	
	{
		   $tot_util_bills_month=$tot_util_bills_month_electric+$tot_util_bills_month_gas+$tot_util_bills_month_water+$tot_util_bills_month_heating+$tot_util_bills_month_phone+$tot_util_bills_month_net+$tot_util_bills_month_cable+$tot_util_bills_month_building+$tot_util_bills_month_security;
			//echo "este";
			$corect=true;
			$l=ceil($_POST['month']);
			$a=ceil($_POST['year']);
			$hd=ceil($_GET['house_id']);
			$eluna=mysql_query("SELECT * FROM `$table` where (`house_id`='".$hd."')and(`month`='".$l."')and(`year`='".$a."')");
			//echo $_POST['in_paid_for_owner'];
			/*$ean=mysql_query("SELECT * FROM `$table` WHERE `year`=".$a);
			$eid=mysql_query("SELECT * FROM `$table` WHERE `house_id`=".$hd);
			$result=mysql_query("SELECT * FROM `$table`     where (`house_id`='".$hd."')and(`month`='".$l."')and(`year`='".$a."')");
			/*do{
				//echo "id=".$r['id']." an=".$r['year']." luna=". $r['month'];
			}while($r=mysql_fetch_assoc($result1));*/
			//echo "Luna=".$l." an=".$a." id=".$hd;
			//echo "Luni=".mysql_num_rows($eluna);
			if (mysql_num_rows($eluna)){
					//echo $_POST['ex_of_ad_ex'];
				mysql_query("update `$table` set
				`real_income`='".$real_income."',
				`comments`='".$comments."',
				`in_paid_for_owner`='".$in_paid_for_owner."',
				`ad_exp_paid_ag`='".$ad_exp_paid_ag."',
				`ex_of_ad_ex`='".$ex_of_ad_ex."',
				`tot_util_bills_month`='".$tot_util_bills_month."',
				`tot_util_bills_month_electric`='".$tot_util_bills_month_electric."',
				`tot_util_bills_month_gas`='".$tot_util_bills_month_gas."',
				`tot_util_bills_month_water`='".$tot_util_bills_month_water."',
				`tot_util_bills_month_heating`='".$tot_util_bills_month_heating."',
				`tot_util_bills_month_phone`='".$tot_util_bills_month_phone."',
				`tot_util_bills_month_net`='".$tot_util_bills_month_net."',
				`tot_util_bills_month_cable`='".$tot_util_bills_month_cable."',
				`tot_util_bills_month_building`='".$tot_util_bills_month_building."',
				`tot_util_bills_month_security`='".$tot_util_bills_month_security."',
				`bank_comision`='".$bank_comision."',
				`agent_comision`='".$agent_comision."',
				`util_bils_cover`='".$util_bils_cover."',
				`net_profit`='".$net_profit."',
				`month`='".$l."',
				`year`='".$a."',
				`house_id`='".$hd."'  where (`house_id`='".$hd."')and(`month`='".$l."')and(`year`='".$a."')");
			}else{
				mysql_query("insert into `$table`(`month`,`year`,`house_id`) values('".$l."',".$a.",".$hd.")");	
				$id = mysql_insert_id();
			}
		
			//$id = ceil($_POST['id']);
			//$id=111;
	}
	else
	{
		$l=1;
		mysql_query("insert into `$table`(`month`) values('".$l."')");
		$id = mysql_insert_id();
	}
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	//echo $_GET['luna'];
	//echo $l;
	//echo $_POST['ex_of_ad_ex'];
	mysql_query("update `$table` set
				`real_income`='".$real_income."',
				`comments`='".$comments."',
				`in_paid_for_owner`='".$in_paid_for_owner."',
				`ad_exp_paid_ag`='".$ad_exp_paid_ag."',
				`ex_of_ad_ex`='".$ex_of_ad_ex."',
				`tot_util_bills_month`='".$tot_util_bills_month."',
				`tot_util_bills_month_electric`='".$tot_util_bills_month_electric."',
				`tot_util_bills_month_gas`='".$tot_util_bills_month_gas."',
				`tot_util_bills_month_water`='".$tot_util_bills_month_water."',
				`tot_util_bills_month_heating`='".$tot_util_bills_month_heating."',
				`tot_util_bills_month_phone`='".$tot_util_bills_month_phone."',
				`tot_util_bills_month_net`='".$tot_util_bills_month_net."',
				`tot_util_bills_month_cable`='".$tot_util_bills_month_cable."',
				`tot_util_bills_month_building`='".$tot_util_bills_month_building."',
				`tot_util_bills_month_security`='".$tot_util_bills_month_security."',
				`util_bils_cover`='".$util_bils_cover."',
				`net_profit`='".$net_profit."',
				`bank_comision`='".$bank_comision."',
				`agent_comision`='".$agent_comision."',
				`month`='".$l."',
				`year`='".$a."',
				`house_id`='".$hd."'  where (`house_id`='".$hd."')and(`month`='".$l."')and(`year`='".$a."')");
		//echo mysql_error();
	header("Location:".$page_list."&ma=$message_after");
	exit();
}
//echo 'Send mail to investor is set to'.$_POST['email_inv'];
$id = ceil($_GET['id']);
if ($id>0)
{
	$edit_item = get_item($table,$id);
}
else
{
	$edit_item = array();
}
/*if ($corect){
	echo "transmis";
}else{
	echo "not transmis";
}*/

//echo "<pre>";print_r($edit_item);echo"</pre>";

?>
