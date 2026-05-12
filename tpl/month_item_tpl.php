<script language="javascript">
function inv_email(){
var s;
	s=confirm('Send e-mail to the investor?')
	if (s==true){
	document.getElementById("sendmail").value="yes";
	}else{
	document.getElementById("sendmail").value="no";
		alert("Information updated but no confirmation send to investor");
	}
	
return true;
}
</script>
<? 
	db_open();
	$table="statistic_month";
	$l=$_GET['luna'];
	$a=$_GET['an'];
	$hd=$_GET['house_id'];
	$inv=get_item("houses",$hd);
	$id_inv=$inv['investor'];
	$inv=get_item("tbl_investor",$id_inv);
	$investor=$inv['name'];
	$_SESSION['i']=$investor;
	$_SESSION['e']=$inv['mail'];
	$_SESSION['e2']=$inv['mail2'];
	$_SESSION['e3']=$inv['mail3'];
	echo "Investor: ".$inv['name'];
	
	$result1=mysql_query("SELECT * FROM `$table` where (`house_id`='".$hd."')and(`month`='".$l."')and(`year`='".$a."')");
			
	$arg0=0;$arg1=0;$arg2='';$arg3=0;
	$arg3_1=0;$arg3_2=0;$arg3_3=0;$arg3_4=0;$arg3_5=0;$arg3_6=0;$arg3_7=0;$arg3_8=0;$arg3_9=0;
	$arg4=0;$arg5=0;$arg6=0;$arg7="";$arg8=0;$arg9=0;$arg10="";
	

	do{
		if(($r['house_id']==$hd)and($r['month']==$l)and($r['year']==$a)){
			$arg0=$arg0+$r['in_paid_for_owner'];
			$arg1=$arg1+$r['ad_exp_paid_ag'];
			$arg2.=$r['ex_of_ad_ex'];
			$arg3=$arg3+$r['tot_util_bills_month'];
			$arg3_1=$arg3_1+$r['tot_util_bills_month_electric'];
			$arg3_2=$arg3_2+$r['tot_util_bills_month_gas'];
			$arg3_3=$arg3_3+$r['tot_util_bills_month_water'];
			$arg3_4=$arg3_4+$r['tot_util_bills_month_heating'];
			$arg3_5=$arg3_5+$r['tot_util_bills_month_phone'];
			$arg3_6=$arg3_6+$r['tot_util_bills_month_net'];
			$arg3_7=$arg3_7+$r['tot_util_bills_month_cable'];
			$arg3_8=$arg3_8+$r['tot_util_bills_month_building'];
			$arg3_9=$arg3_9+$r['tot_util_bills_month_security'];
			$arg4=$arg4+$r['util_bils_cover'];
			$arg5=$arg5+$r['net_profit'];
			$arg6=$arg6+$r['real_income'];
			$arg7=$arg7.$r['comments'];
			$arg8=$arg8+$r['bank_comision'];
			$arg9=$arg9+$r['agent_comision'];
			$arg10=$arg10+$r['pdf_report'];
			
		}
	}while($r=mysql_fetch_assoc($result1));
	//echo "a0=".$arg0." a1=".$arg1." a2=".$arg2." a3=".$arg3." a4=".$arg4." a5=".$arg5;
?>



<form  action="<?=$page_item?>" method="post" enctype="multipart/form-data" name="salon" id="salon" onsubmit="return inv_email()">
<TABLE cellSpacing="0" cellPadding="0" align="left" width="100%" border="0" class="" >

	
	<tr>
		<td valign="top"  width="100%">
			<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
				<tr><td colspan="3" align="left"><p style="font-weight:bold; font-size:18px">Rent montly reports</p>
				    <p>
				      <input type="hidden" value="<?=$_GET['id']?>" name="id" class="login">
				      <input type="hidden" value="<?=$_GET['an']?>" name="year" class="login">
				      <input type="hidden" value="<?=$_GET['luna']?>" name="month" class="login">
				      <input type="hidden" value="no" name="sendmail" id="sendmail" class="login">
			        </p></td></tr>
				<tr>
				  <td width="40%" align="left" valign="top">Real income per month/EUR<br />
                    <input class="text"  type="text" value="<?=$arg6;?>" name="real_income" /></td>
				  <td colspan="2" align="left" valign="top">&nbsp;</td>
			  </tr>
				<tr>
				  <td align="left" valign="top">&nbsp;</td>
				  <td colspan="2" align="left" valign="top">&nbsp;</td>
			  </tr>
				<tr>
				  <td colspan="3" align="left" valign="top">Comments<br />
                    <label>
                    <textarea name="comments" cols="74" rows="5" wrap="virtual"><?=$arg7;?>
                    </textarea>
                    </label></td>
			  </tr>
				<tr>
				  <td align="left" valign="top">&nbsp;</td>
				  <td colspan="2" align="left" valign="top">&nbsp;</td>
			  </tr>
				<tr>
				  <td align="left" valign="top"><span style="font-weight:bold; font-size:18px">Financial summary</span></td>
				  <td colspan="2" align="left" valign="top">&nbsp;</td>
			  </tr>
				<tr>
				  <td align="left" valign="top">&nbsp;</td>
				  <td colspan="2" align="left" valign="top">&nbsp;</td>
			  </tr>
				<tr>
                  <td align="left" valign="top"><p><b>Agent’s commission</b>:</p>
                  <p>
                    <input class="text"  type="text" value="<?=$arg9;?>" name="agent_comision" />
                  </p></td>
				  <td colspan="2" align="left" valign="top">&nbsp;</td>
			  </tr>
              <tr>
				  <td align="left" valign="top"><b>Total utility bills per month[<? echo $arg3;?>]</b>:</td>
				  <td colspan="2" align="left" valign="top">&nbsp;</td>
			  </tr>
			<tr><td align="left" valign="top"><p>				-Electricity<br/>
				      <input class="text"  type="text" value="<?=$arg3_1;?>" name="tot_util_bills_month_electric">
			        </p>
			    <p>-Gas<br />
                      <input class="text"  type="text" value="<?=$arg3_2;?>" name="tot_util_bills_month_gas">
			      </p>
				    <p>-Water<br />
                      <input class="text"  type="text" value="<?=$arg3_3;?>" name="tot_util_bills_month_water">
			      </p>
				    <p>-Heating<br />
                      <input class="text"  type="text" value="<?=$arg3_4;?>" name="tot_util_bills_month_heating">
			      </p>
				    <p>-Telephone<br />
                      <input class="text"  type="text" value="<?=$arg3_5;?>" name="tot_util_bills_month_phone">
			      </p>
				    <p>&nbsp;</p>
				    </td>
				  <td colspan="2" align="left" valign="top"><p>-Internet<br />
                      <input class="text"  type="text" value="<?=$arg3_6;?>" name="tot_util_bills_month_net" />
</p>				    
				    <p>-Cable TV<br />
                        <input class="text"  type="text" value="<?=$arg3_7;?>" name="tot_util_bills_month_cable" />
                    </p>
				    <p>-Building management<br />
                        <input class="text"  type="text" value="<?=$arg3_8;?>" name="tot_util_bills_month_building" />
                    </p>
				    <p>-Security alarm system<br />
                        <input class="text"  type="text" value="<?=$arg3_9;?>" name="tot_util_bills_month_security" />
                    </p></td>
				</tr>
				<tr height="2">
				  <td  bgcolor="#CCCCCC" align="left" valign="top"></td>
				  <td width="29%" align="left" valign="top"  bgcolor="#CCCCCC"></td>
			      <td align="left" valign="top"></td>
			  </tr>
				<tr>
				  <td align="left" valign="top">Utility bills covered by  tenant<br />
                    <input class="text"  type="text" value="<?=$arg4;?>" name="util_bils_cover" /></td>
				  <td colspan="2" align="left" valign="top">Bank comission<br />
                    <input class="text"  type="text" value="<?=$arg8;?>" name="bank_comision" /></td>
			  </tr>
				<tr>
				  <td align="left" valign="top">&nbsp;</td>
				  <td colspan="2" align="left" valign="top">&nbsp;</td>
			  </tr>
				<tr>
				  <td align="left" valign="top">Additional expenses paid by  the agent<br />
                    <input class="text" size="20"  type="text" value="<?=$arg1;?>" name="ad_exp_paid_ag" /></td>
				  <td colspan="2" align="left" valign="top">Income tax paid for the owner<br />
                    <input class="text" size="20"  type="text" value="<?=$arg0;?>" name="in_paid_for_owner" /></td>
			  </tr>
				<tr>
                <td colspan="2" align="left" valign="top">&nbsp;</td>
<td width="31%" align="left" valign="top">&nbsp;</td>
				</tr>
				<tr>
				  <td colspan="3" align="left">Explanation of additional  expenses <br>
				  <label>
				  <textarea name="ex_of_ad_ex" cols="74" rows="5" wrap="virtual"><?=$arg2;?>
</textarea>
				  </label></td>
				</tr>
				<tr><td colspan="3" align="left">&nbsp;</td></tr>
				<tr>
				  <td align="left" valign="middle"><p>Net profit for investor per  month<br />
                      <input class="text"  type="text" value="<?=$arg5;?>" name="net_profit" />
				  </p>				   </td>
			      <td colspan="2" align="left" valign="middle"><label>
			        <input type="file" name="pdf_report" id="pdf_report" /><?=$arg10;?>
			      </label></td>
		      </tr>
				
				<tr>
				  <td align="left" valign="top">&nbsp;</td>
				  <td colspan="2" align="left" valign="top">&nbsp;</td>
			  </tr>
				<tr><td colspan="3" align="left"></td></tr>
				<tr><td colspan="3" align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"><input type="hidden" value="0" name="email_inv"></td></tr>
			</table>
	  </td>
	</tr>
	<tr>
		<td valign="top">
			<input type="image" src="/include/img/d<?=((ceil($_GET['id'])==0)?1:2)?>.gif" border="0" id="submit" name="submit">
		</td>
	</tr>

</table>
</form>
