<?php

$table="statistic_month";

include $_SERVER['DOCUMENT_ROOT']."/admin/class_upload.php";

		function explo($v,$e){
			$n=explode(';',$v);
			return $n[$e];
		}


function dot($v){
return str_replace(',','.',$v);
}
function import($file){
		global $upload;

		$d= explode("_",str_replace('.csv','',$file['name']));
		$hose_Id=$d[0];


		$yd=explode(".",$d[1]);
		
		$year=$yd[0];
		$month=$yd[1];
		
		$filenew= $upload->uploadFile($file,array('csv'),array(),$_SERVER['DOCUMENT_ROOT'].'/img/tmp/');
		$file_open=file_get_contents($_SERVER['DOCUMENT_ROOT'].$filenew);
	
		$file_open=str_replace(array(chr(0x0A),'"'),"",$file_open);
		$file_open=explode("\r",$file_open);
		
		unlink($_SERVER['DOCUMENT_ROOT'].$filenew);

		#######################################################################	
	/*	
		$adress = explo($file_open[8],1);
		$premisess_number = explo($file_open[9],1);	
		$paimentPeriud = explo($file_open[10],1);
		$paimentPeriud = explo($file_open[11],1);
		$dateOfReporting = explo($file_open[12],1);
		$dateOfTransfer = explo($file_open[13],1);
		$feportFor = explo($file_open[14],1);
		$ForvardedBy = explo($file_open[15],1);
		$RenderedTo = explo($file_open[16],1);
	*/
	
		#######################################################################	
		$ForecostedTOtalIncomePerMonth = explo($file_open[17],2);
		$RealIncomePerMonth = explo($file_open[18],2);
		$TotalDIfferenceMonth = explo($file_open[19],2);
		$AgentsCommision = explo($file_open[20],2); // 5
		
		//Total utility bills per month
		$Electrosity = explo($file_open[21],2); //7
		$Gas = explo($file_open[22],2);
		$Water = explo($file_open[23],2);
		$Telephone = explo($file_open[24],2);
		$Internet = explo($file_open[25],2);
		$CableTV = explo($file_open[26],2);
		$BuildingManegment = explo($file_open[27],2);
		$SecurityAlarmSistem= explo($file_open[28],2);
		$Heating = explo($file_open[29],2);
		$Summ = explo($file_open[30],2);



		//Total utility bills per month
		$UtilityBilscoveredBytenant = explo($file_open[31],2);
		$BankComission = explo($file_open[32],2);
		$IncomeTaxPaidForTheOwner = explo($file_open[33],2);
		$AdditionalexpencesPaidByTheAgent = explo($file_open[34],2);
		$ExplanationofAdditionalexpenses = explo($file_open[35],2);
		$NetProfitForInvestorsPerMonth = explo($file_open[36],2);
//		$Applied_exchange_rate_MDL_EUR = explo($file_open[37],2);
	
	$sql="DELETE FROM `statistic_month` WHERE 	`house_id` = '".$hose_Id."'  and   `month` = '".$month."'  and `year` = '".$year."' limit 1 ;";
		mysql_query($sql);
		echo mysql_error();
		
//		".dot($AdditionalexpencesPaidByTheAgent)."
	$sql="INSERT INTO `statistic_month` (
		`id` ,
		`in_paid_for_owner` ,
		`ad_exp_paid_ag` ,
		`ex_of_ad_ex` ,
		`agent_comision` ,
		`tot_util_bills_month` ,
		`tot_util_bills_month_electric` , 
		`tot_util_bills_month_gas` ,
		`tot_util_bills_month_water` ,
		`tot_util_bills_month_heating` ,
		`tot_util_bills_month_phone` ,
		`tot_util_bills_month_net` ,
		`tot_util_bills_month_cable` ,
		`tot_util_bills_month_building` ,
		`tot_util_bills_month_security` ,
		`util_bils_cover` ,
		`net_profit` ,
		`bank_comision` ,
		`month` ,
		`year` ,
		`house_id` ,
		`comments` ,
		`real_income`
		)VALUES (
			NULL , 
			'".dot($IncomeTaxPaidForTheOwner)."', 
			'".dot($AdditionalexpencesPaidByTheAgent)."', 
			'".dot($ExplanationofAdditionalexpenses)."', 
			'".dot($AgentsCommision)."', 
			'".dot($Summ)."', 
			'".dot($Electrosity)."', 
			'".dot($Gas)."', 
			'".dot($Water)."', 
			'".dot($Heating)."',
			'".dot($Telephone)."', 
			'".dot($Internet)."', 
			'".dot($CableTV)."', 
			'".dot($BuildingManegment)."', 
			'".dot($SecurityAlarmSistem)."', 
			'".dot($UtilityBilscoveredBytenant)."', 
			'".dot($NetProfitForInvestorsPerMonth)."', 
			'".dot($BankComission)."', 
			'".dot($month)."', 
			'".dot($year)."', 
			'".dot($hose_Id)."', 
			'', 
			'".dot($RealIncomePerMonth)."' )";
		//".dot($ExplanationofAdditionalexpenses)."
		mysql_query($sql);
		echo mysql_error();
		
}		


	if($_FILES['importFile']['name'] && $_FILES['importFile']['error']==0){
		import($_FILES['importFile']);
	}
	
		$edit_list='<table width="500" border="0" cellpadding="0" cellspacing="0" align="center">
			  <tr>
				<td height="67" valign="top"><form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
				 
				  <input type="file" name="importFile" /> &nbsp;&nbsp;&nbsp;<input type="submit" name="submit"  value="Импортировать"/>
				</form></td>
			  </tr>
			  <tr>
				<td height="23">&nbsp;</td>
			  </tr>
			</table>';





?>