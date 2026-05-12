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
				<tr><td align="left"> <b>Date</b> <br><input class="text"  type="text" value="<?=put_date(((ceil($edit_item['date'])==0)?time():$edit_item['date']))?>" id="date" name="date"   >&nbsp;&nbsp;<img src="/include/img/cal.gif" name="in_button" id="in_button" /></td></tr>
				<tr><td align="left"> <b>Paid on</b>  <br><input class="text"  type="text" value="<?=put_date(((ceil($edit_item['paid_on'])==0)?time():$edit_item['paid_on']))?>" id="paid_on" name="paid_on"   >&nbsp;&nbsp;<img src="/include/img/cal.gif" name="out_button" id="out_button" /></td></tr>
				<tr><td align="left"> <b>Tenant</b>  <br><input class="text"  type="text" value="<?=$edit_item['tenant']?>" name="tenant" ></td></tr>
				<tr><td align="left"> <b>Monthly rent</b>  <br><input class="text"  type="text" value="<?=$edit_item['monthly_rent']?>" name="monthly_rent" ></td></tr>
				<tr><td align="left"> <b>Income tax paid by Agent</b>  <br><input class="text"  type="text" value="<?=$edit_item['income_tax']?>" name="income_tax" ></td></tr>
				<tr><td align="left"> <b>Additional Expenses paid by the Agent</b>  <br><input class="text"  type="text" value="<?=$edit_item['add_agent']?>" name="add_agent" ></td></tr>
				<tr><td align="left"> <b>Agent's commission</b>  <br><input class="text"  type="text" value="<?=$edit_item['agents_commission']?>" name="agents_commission" ></td></tr>
				<tr><td align="left"> <b>Income transferred to the Landlord/MDL</b>  <br><input class="text"  type="text" value="<?=$edit_item['income_mdl']?>" name="income_mdl" ></td></tr>
				<tr><td align="left"> <b>Exchange rate</b>  <br><input class="text"  type="text" value="<?=$edit_item['rate']?>" name="rate" ></td></tr>
				<tr><td align="left"> <b>Income transferred to the Landlord/EUR</b>  <br><input class="text"  type="text" value="<?=$edit_item['income_eur']?>" name="income_eur" ></td></tr>
				<tr><td align="left"> <b>Comments</b>  <br><input class="text"  type="text" value="<?=$edit_item['comments']?>" name="comments" ></td></tr>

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
       inputField     :    "date",      // id of the input field
       ifFormat       :    "%d %b %Y",       // format of the input field
       button		   :    "in_button",
       showsTime      :    false,            // will display a time selector
       singleClick    :    true,           // double-click mode
       step           :    1                // show all years in drop-down boxes (instead of every other year as default)
   });

Calendar.setup({
       inputField     :    "paid_on",      // id of the input field
       ifFormat       :    "%d %b %Y",       // format of the input field
       button		   :    "out_button",
       showsTime      :    false,            // will display a time selector
       singleClick    :    true,           // double-click mode
       step           :    1                // show all years in drop-down boxes (instead of every other year as default)
   });
</script>
