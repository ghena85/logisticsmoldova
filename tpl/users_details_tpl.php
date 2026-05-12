<TABLE cellSpacing="0" cellPadding="5" align="center" width="100%"  border=0  >	
	<TR>
		<td>
			<TABLE cellSpacing="0" cellPadding="0" align="center"  border="0"   width="100%">
				<form name="TableEdit[]" action="<?=$page_list?>" method="post">

				<tr>
					<td valign="top">
						<TABLE class="tableList">
						
				
<tr>
 <td  class="tableListTdHed" align="left" nowrap="nowrap" width=""><b>Period </b></td>
 <td class="tableListTdHed" align="left" nowrap="nowrap" width=""><b>Apartments </b></td>	
 <td class="tableListTdHed" align="left" nowrap="nowrap" width=""><b> Bonus </b></td>
</tr>
<?php
$suma_acumulate =0;
 foreach($history_list as $item)
 {
?>
<tr>
 <td class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><?=date('d.m.Y',$item['check_in'])?> - <?=date('d.m.Y',$item['check_out'])?>	 </td>
 <td class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><?=$item['title_en']?> </td>	
 <td class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"> <?=$item['bonus']?>  </td>
</tr>
<?php
}
?>
<tr>
 <td class="tableListTdHed" align="left" nowrap="nowrap" ><b>Date use</b></td>
 <td class="tableListTdHed" align="left" nowrap="nowrap" ><b>Source </b></td>	
 <td class="tableListTdHed" align="left" nowrap="nowrap" ><b> Suma </b></td>
</tr>
<?php
 
 foreach($folosire as $item)
 { 
 
?>
<tr>
 <td class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><?=date('d.m.Y',strtotime($item['data']))?></td>
 <td class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><?=$item['text']?></td>	
 <td class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><?=$item['bonus']?></td>
</tr class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;">
<?php
 }
?>
<tr>
 <td colspan=3  class="tableListTdHed" align="left" nowrap="nowrap" ></td>
</tr>
						</table>
					</td>
				</tr>
				</form>
			</table>
		</td>
	</tr>
<tr><td><a href="<?=$page_item?>" style='color:red' >Back to User list</a></td></tr>	
</table>








