<link rel="stylesheet" type="text/css" media="all" href="/include/js/js_calendar/calendar-win2k-cold-1.css" title="win2k-cold-1" />
<script type="text/javascript" src="/include/js/js_calendar/calendar.js"></script>
<script type="text/javascript" src="/include/js/js_calendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="/include/js/js_calendar/calendar-setup.js"></script>

<TABLE cellSpacing="0" cellPadding="0" align="left" width="100%" border="0" class="" >
	<form name="TableAddSave" action="<?=$page_item?>" method="post" enctype="multipart/form-data" name="salon" id="salon">
	<tr>
		<td valign="top"  width="100%">
			<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
				<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"></td></tr>
				<tr><td align="left"> <b>Äàòà ïðèáûòèÿ</b> <br><input class="text"  type="text" value="<?=put_date(((ceil($edit_item['check_in'])==0)?time():$edit_item['check_in']))?>" id="check_in" name="check_in"   >&nbsp;&nbsp;<img src="/include/img/cal.gif" name="in_button" id="in_button" /></td></tr>
				<tr><td align="left"> <b>Äàòà âûáûòèÿ</b>  <br><input class="text"  type="text" value="<?=put_date(((ceil($edit_item['check_out'])==0)?time():$edit_item['check_out']))?>" id="check_out" name="check_out"   >&nbsp;&nbsp;<img src="/include/img/cal.gif" name="out_button" id="out_button" /></td></tr>
				<tr><td align="left"> <b>Tenant</b>  <br><input class="text"  type="text" value="<?=$edit_item['tenant']?>" name="tenant" ></td></tr>
				<tr><td align="left"> <b>Type of rent</b> <br>
					<select name="type_of_rent" style="width:300">
						<? for($i=0;$i<count($types_of_rent);$i++) { ?>
							<option value="<?=$i?>" <?=(($edit_item['type_of_rent']==$i)?"selected":"")?> ><?=$types_of_rent[$i]?></option>
						<? } ?>
					</select>
				</td></tr>
				<tr><td align="left"> <b>Price per unit</b>  <br><input class="text"  type="text" value="<?=$edit_item['price_per_unit']?>" name="price_per_unit" ></td></tr>
				<tr><td align="left"> <b>Total amount</b>  <br><input class="text"  type="text" value="<?=$edit_item['total_amount']?>" name="total_amount" ></td></tr>
				<tr><td align="left"> <b>Agent's commission</b>  <br><input class="text"  type="text" value="<?=$edit_item['agents_commission']?>" name="agents_commission" ></td></tr>
				<tr><td align="left"> <b>Additional Expenses paid by the Agent</b>  <br><input class="text"  type="text" value="<?=$edit_item['add_agent']?>" name="add_agent" ></td></tr>
				<tr><td align="left"> <b>Net profit</b>  <br><input class="text"  type="text" value="<?=$edit_item['net_profit']?>" name="net_profit" ></td></tr>
				<tr><td align="left"> <b>Income tax paid from the owner (%)</b>  <br>
					<select name="taxa_type" style="width:300">
						<? for($i=0;$i<count($types_of_taxa);$i++) { ?>
							<option value="<?=$types_of_taxa[$i]?>" <?=(($edit_item['taxa_type']==$types_of_taxa[$i])?"selected":"")?> ><?=$types_of_taxa[$i]?>%</option>
						<? } ?>
					</select>
				</td></tr>
				<tr><td align="left"> <b>Income tax paid from the owner</b>  <br><input class="text"  type="text" value="<?=$edit_item['taxa_value']?>" name="taxa_value" ></td></tr>
				<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"></td></tr>
			</table>
		</td>
	</tr>
	<tr>
		<td valign="top">
			<input type="image" src="/include/img/d<?=((ceil($_GET['id'])==0)?1:2)?>.gif" border="0" name="submit">
		</td>
	</tr>
	</form>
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
