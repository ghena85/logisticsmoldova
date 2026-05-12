<link rel="stylesheet" type="text/css" media="all" href="/include/js/js_calendar/calendar-win2k-cold-1.css" title="win2k-cold-1" />
<script type="text/javascript" src="/include/js/js_calendar/calendar.js"></script>
<script type="text/javascript" src="/include/js/js_calendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="/include/js/js_calendar/calendar-setup.js"></script>
<script type="text/javascript" src="/include/js/jquery.js"></script>
<script language="javascript">
function check(){
	if((document.getElementById('angajat').value=="Please select")||(document.getElementById('angajat').value=="")||(		document.getElementById('type_of_rent').value=="")||(document.getElementById('price_per_unit').value=="")||(document.getElementById('price_per_unit').value==0)||(document.getElementById('total_amount').value=="")||(document.getElementById('total_amount').value==0)){
		alert("Plese fill al fields marked by *");
		return false;
	}else{ 
		return true;
	}
}

$(document).ready(function()
{
    $('#add_users').click(function() {	       
          var name = $('#firstname').val();
		  var email = $('#email').val();
                    $.post("/admin/ajax.php" , {"email" : email,'firstname':name}, function(data)
                    { $('#users_list').html(data).show();$('#firstname').val('');$('#email').val(''); });          
    });					

});

</script>
<? 
if(isset($_GET['a'])){
if(isset($_GET['m'])){
	$lc=$_GET['m'];
}else{
	$lc=date("m");
}
if(isset($_GET['y'])){
	$yearc=$_GET['y'];
}else{
	$yearc=date("y");
}
if(isset($_GET['d'])){
	$dayc=$_GET['d'];
}else{
	$dayc=date("d");
}

$in=mktime (22, 11, 33, $lc, $dayc, $yearc); 
$add=true;


 //echo "data in".date('d.m.Y',1321653600);
 //echo "<br />data out".date('d.m.Y',1321999199);
 //$zile = floor((1321999199-1321653600)/86400);
 //echo "  zile : ==".$zile;
/*echo "DS:".$in;
echo " Data: ".put_date($in);*/
}
?><form action="<?=$page_item;?>" method="post" enctype="multipart/form-data" name="salon" id="salon" onsubmit="return check()">
<TABLE cellSpacing="0" cellPadding="0" align="left" width="100%" border="0">
<tr><td>Reservation form for ID <?=$edit_item['house_id'];?></td></tr>	
<tr><td>Address <?=$house['address_en'];?></td></tr>	
	<tr>
		<td valign="top"  width="100%">
			<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
				<tr><td colspan="2" align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"></td></tr>
				<tr><td colspan="2" align="left"> <b>Дата прибытия</b> <br>
				  <input class="text"  type="text" value="<? if($add){echo put_date($in);}else{echo put_date(((ceil($edit_item['check_in'])==0)?time():$edit_item['check_in']));}?>" id="check_in" name="check_in" />				  &nbsp;&nbsp;<img src="/include/img/cal.gif" name="in_button" id="in_button" /></td>
				</tr>
                <tr><td colspan="2" align="left"> <b>Check in time</b> <br><input class="text"  type="text" value="<?=$edit_item['check_in_time'];?>" id="check_in_time" name="check_in_time"   >&nbsp;&nbsp;</td>
                </tr>
				<tr><td colspan="2" align="left"> <b>Дата выбытия</b>  <br><input class="text"  type="text" value="<? if($add){echo put_date($in);}else{echo put_date(((ceil($edit_item['check_out'])==0)?time():$edit_item['check_out']));}?>" id="check_out" name="check_out"   >&nbsp;&nbsp;<img src="/include/img/cal.gif" name="out_button" id="out_button" /></td></tr>
                <tr><td colspan="2" align="left"> <b>Check out time</b> <br><input class="text"  type="text" value="<?=$edit_item['check_out_time'];?>" id="check_out_time" name="check_out_time"   >&nbsp;&nbsp;</td>
                </tr>
				
				  <td colspan="2" align="left"> <b>Type of rent</b> *<br>
					<select name="type_of_rent" style="width:300">
						<? for($i=0;$i<count($types_of_rent);$i++) { ?>
							<option value="<?=$i?>" <?=(($edit_item['type_of_rent']==$i)?"selected":"")?> ><?=$types_of_rent[$i]?></option>
						<? } ?>
				</select>				</td></tr>
				<tr>
				  <td colspan="2" align="left"> <b>Price per unit</b>  *<br><input class="text"  type="text" value="<?=$edit_item['price_per_unit']?>" name="price_per_unit" ></td></tr>
				<tr>
				  <td colspan="2" align="left"> <b>Total amount</b>  *<br><input class="text"  type="text" value="<?=$edit_item['total_amount']?>" name="total_amount" ></td></tr>
				<!--<tr><td colspan="2" align="left"> <b>Agent's commission</b>  <br><input class="text"  type="text" value="<?//=$edit_item['agents_commission']?>" name="agents_commission" ></td></tr>-->
                <input type="hidden" name="agents_commission" value="0"/>
				<!--<tr><td colspan="2" align="left"> <b>Additional Expenses paid by the Agent</b>  <br><input class="text"  type="text" value="<?//=$edit_item['add_agent']?>" name="add_agent" ></td></tr>
                
				<!--<tr><td colspan="2" align="left"> <b>Net profit</b>  <br><input class="text"  type="text" value="<?//=$edit_item['net_profit']?>" name="net_profit" ></td></tr>-->
                <input type="hidden" name="net)profit" value="0" />
				<!--<tr><td colspan="2" align="left"> <b>Income tax paid from the owner (%)</b>  <br>
					<select name="taxa_type" style="width:300">
						<? for($i=0;$i<count($types_of_taxa);$i++) { ?>
							<option value="<?=$types_of_taxa[$i]?>" <?=(($edit_item['taxa_type']==$types_of_taxa[$i])?"selected":"")?> ><?=$types_of_taxa[$i]?>%</option>
						<? } ?>
					</select>
				</td></tr>
                -->
<!--				<tr><td colspan="2" align="left"> <b>Income tax paid from the owner</b>  <br><input class="text"  type="text" value="<?=$edit_item['taxa_value']?>" name="taxa_value" ></td></tr>-->
                
				<tr>
				 <td colspan="2" align="left"> <b>Tenant</b> * <br />
				   <div id=users_list>					
                	<select name="id_users" style='float:left' >                    
                    <? 
					foreach($users as $item)
					{
						echo "<option value='$item[id]' ";
						if($item['id']==$edit_item['id_users']) {$email_select = $item[email]; echo " selected=selected ";}
                        echo ">$item[firstname] - $item[email]</option>"; 
					}
					?>
                     </select>
					 <input type='hidden' name='email_select' value='<?=$email_select?>' />                     
				   </div>	
				 </td>
				</tr>
 
				<tr><td colspan="2" align="left"> <b>Comments</b>  <br><textarea name="comments" rows="5" cols="35"><?=$edit_item['comments'];?></textarea></td></tr>
                <tr>
                  <td colspan="2" align="left"> <b>Booked by</b>* 
                <? if($edit_item['angajat']!=""){ $a=$edit_item['angajat'];}else{$a="Please select";}?>
                	<select name="angajat">
                    <option selected><? echo $a;?></option>
                    <? 
					$angajati=array("Liviu Ostaci","Genadii Eremei","Raisa Pavlov","Natalia Dodon");
					for($i=0;$i<count($angajati);$i++){
						echo "<option value='$angajati[$i]'>$angajati[$i]</option>"; 
					}
					?>
                    </select></td>
                </tr>
                <tr>
                  <td width="28%" align="left"> <b>Status</b>* 
                <? if($edit_item['status']!=""){ $a=$edit_item['status'];}else{$a="Not confirmed";}?>
                	<select name="status">
                    <option selected><? echo $a;?></option>
                    <option value='Confirmed'>Confirmed</option>
                    <option value='Not confirmed'>Not confirmed</option>  
					</select>                </td>
                  <td width="72%" align="left"><strong>Transfer</strong>
                    <? 
						if($edit_item['continue']==1){
							$transfer="To next month";
						}else if($edit_item['continue']==2){
							$transfer="From previous month";
						}else{
							$transfer="No transfer";}?>
                    <select name="transfer">
                      <option selected value="<?=$edit_item['continue'];?>"><? echo $transfer;?></option>
                      <option value='0'>No transfer</option>
                      <option value='1'>To next month</option>
                      <option value='2'>From previous month</option>
                    </select></td>
                </tr>
	
			    <?php
				if($_GET['id'])
				{
                ?>	
				 <tr><td colspan="2" align="left"><b>Send email with login and password</b><input type='checkbox' name='send_login' /><br />  </td></tr>
				 <tr><td colspan="2" align="left"><b>Send bonus info</b><input type='checkbox' name='send_bonus' /><br /></td></tr>
			   <?php
                }
               ?>				
				
				<tr><td colspan="2" align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"></td></tr>
			</table>
	  </td>
	</tr>
	<tr>
		<td valign="top">
			<input type="image" src="/include/img/d<?=((ceil($_GET['id'])==0)?1:2)?>.gif" border="0" name="submit">
		</td>
	</tr>
	</form>	
	<tr>
		<td valign="top" >			
			
				<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" style='padding-top:10px;padding-top:10px;' border="0" class="table2">
                 <tr >
			   	  <td colspan="2" align="left" >
				   <h2 style='margin:0;padding:0' >Add new Tenant</h2>
				  </td>
				 </td> 
				 </tr>	
                 <tr>
				  <td colspan='2' >
				    <table cellSpacing="1" align="left" cellPadding=2  border="0" class="table2" >
                     <tr>
				        <td align="left">First Name  *<br><input type="text" name="firstname" id=firstname value="" class="text"></td>
						<td align="left">Email *<br><input type="text" name="email" id=email value="" class="text"></td>
						<td align="left" valign=top >Options<br>
						  <a href='#' id=add_users ><img src="/include/img/d1.gif" border="0" /></a>
						  		  
						</td>
					 </tr>
			       </table>	
				  </td> 
				 </tr> 
			    </table>		 
			 	
			    <?php
				if($_GET['id'])
				{
				 $bunus_cheltuit = 0;
				 foreach($bonus_use as $list)
					 {
					   $bunus_cheltuit = $bunus_cheltuit + $list['bonus'];
					 }
				$suma_total_bonus = 0;
   			    foreach($total_bonus as $list)
					 {
					   $suma_total_bonus = $suma_total_bonus + $list['bonus'];
					 }
                ?>	
	 		 
				
			<form action="" method="post" enctype="multipart/form-data" >	
				<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" style='padding-top:10px;padding-bottom:45px;' border="0" class="table2">
                 <tr >
			   	  <td colspan="2" align="left" >
				   <h2>Point History</h2>
				  </td>
				 </td> 
                 <tr >
			   	  <td colspan="2" align="left" >
				   <b>Bonus accumulated :</b> <?=$suma_total_bonus;?><br />
				   <b>Bonus remaining :</b> <?=$suma_total_bonus-$bunus_cheltuit;?><br />				 
				   </td>
				 </tr>	
                 <tr>
				  <td colspan='2' >
				    <table cellSpacing="1" align="left" cellPadding=2  border="0" class="table2" >
                     <tr>
				        <td align="left">Bounus  *<br><input type="text" name="bonus" value="" class="text"></td>
						<td align="left">Comment *<br><input type="text" name="text" value="" class="text"></td>
						<td align="left" valign=top >Options<br>
						  <input type="image" src="/include/img/d1.gif" border="0" name="submit">
						  <input type='hidden' name='add_bonus' value=1 />
						  <input type='hidden' name='id_users' value='<?=$edit_item['id_users']?>' />
						</td>
					 </tr>
			   </form> 				 		 
                    <?php
					 foreach($bonus_list as $list)
					 {
                    ?>					
                     <tr>
				        <td align="left"><input type="text" value="<?=$list['bonus']?>" class="text"></td>
						<td align="left"><input type="text" value="<?=$list['text']?>" class="text"></td>
						<td align="left" valign=top >
						 <a onclick="javascript:if(confirm('Вы хотите удалить?')){location.href='index.php?module=history_item&house_id=<?=$_GET['house_id']?>&id=<?=$_GET['id']?>&amp;action=delete&bid=<?=$list['id']?>'} " href="#" title="Удалить" style="text-decoration:none;"><img width="15" border="0" src="/include/img/trash.png"></a>
						</td>
					 </tr>	
                     <?php
					  }
                     ?>					 
					</table>
				  </td>
                 </tr>		
             
			   <?php
                }
               ?>				
	  </td>
	</tr>	
</table>


<script type="text/javascript">
Calendar.setup({
       inputField     :    "check_in",      // id of the input field
       ifFormat       :    "%d %b %Y",       // format of the input field
       button		   :    "in_button",
       showsTime      :    false,            // will display a time selector
       singleClick    :    true,           // double-click mode
       step           :    1                // show all years in drop-down boxes (instead of every other year as default)
   });

Calendar.setup({
       inputField     :    "check_out",      // id of the input field
       ifFormat       :    "%d %b %Y",       // format of the input field
       button		   :    "out_button",
       showsTime      :    false,            // will display a time selector
       singleClick    :    true,           // double-click mode
       step           :    1                // show all years in drop-down boxes (instead of every other year as default)
   });
</script>
