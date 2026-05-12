<TABLE cellSpacing="0" cellPadding="5" align="center" width="100%"  border=0  >	
	<TR>
		<td>
			<TABLE cellSpacing="0" cellPadding="0" align="center"  border="0"   width="100%">
				<form name="TableEdit[]" action="<?=$page_list?>" method="post">

				<tr>
					<td valign="top">
						<TABLE class="tableList">
							<tr>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Edit</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Phone</b> </a></td>								
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Name</b> </a></td>								
								
							</TR>
							<?foreach($phone_list as $edit_item) {?>
							<TR style="cursor: default;" onMouseOver="setPointer(this, 1, 'over', '#CCCCCC', '#E3F0F9', '#C2D2E9');" onMouseOut="setPointer(this, 1, 'out', '#CCCCCC', '#E3F0F9', '#C2D2E9');" onMouseDown="setPointer(this, 1, 'click', '#CCCCCC', '#E3F0F9', '#C2D2E9');">
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a title="Редактировать"   href="<?=$page_item?>&id=<?=$edit_item['id']?>" ><img border="0"  width="15" src="/include/img/edit.png" /></a>&nbsp;</TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><?=$edit_item['phone']?>&nbsp;</TD>								
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><?=$edit_item['name']?>&nbsp;</TD>								
								
							</TR>
							<? } ?>
							<tr>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Edit</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Phone</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Name</b> </a></td>
							</TR>
						</table>
					</td>
				</tr>
				</form>
			</table>
		</td>
	</tr>
</table>