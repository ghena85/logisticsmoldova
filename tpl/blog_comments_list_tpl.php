<TABLE cellSpacing="0" cellPadding="5" align="center" width="100%"  border=0  >	

<tr><td><b>Blog Comments List</b></td></tr>
	
	<TR>
		<td>
			<TABLE cellSpacing="0" cellPadding="0" align="center"  border="0"   width="100%">
				<form name="TableEdit[]" action="<?=$page_list?>" method="post">

				<tr>
					<td valign="top">
						<TABLE class="tableList">
							<tr>
							<!--
								<td class="tableListTdHed" style="width:50px;" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Edit</b> </a></td>
								-->
								<td class="tableListTdHed" style="width:50px;" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Show </b> </a></td>															
								<td class="tableListTdHed" style="width:150px;" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Name</b> </a></td>
								
								<td class="tableListTdHed" style="width:180px;" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Email</b> </a></td>
								
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Comment</b> </a></td>								
								<td class="tableListTdHed" style="width:50px;"  align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Delete</b> </a></td>							
								
							</TR>
							<?foreach($all_list as $edit_item) {?>
							
							<TR style="cursor: default;" onMouseOver="setPointer(this, 1, 'over', '#CCCCCC', '#E3F0F9', '#C2D2E9');" onMouseOut="setPointer(this, 1, 'out', '#CCCCCC', '#E3F0F9', '#C2D2E9');" onMouseDown="setPointer(this, 1, 'click', '#CCCCCC', '#E3F0F9', '#C2D2E9');"> 							
								<!--
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a title="–едактировать"   href="<?=$page_item?>&id=<?=$edit_item['id']?>" ><img border="0"  width="15" src="/include/img/edit.png" /></a>&nbsp;</TD>								
-->
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="width:50px;padding:5px;text-decoration:none;"><a style="text-decoration:none;"  title="Публиковать" href="<?=$page_list?>&id=<?=$edit_item['id']?>&field=show&action=show&update=<?=(($edit_item['show']=="1")?"0":"1")?>" ><img border="0" src="/include/img/img/lnk_<?=$edit_item['show']?>.gif"></TD>
							
															
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><?=$edit_item['name']?>&nbsp;</TD>
							
															
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><?=$edit_item['email']?>&nbsp;</TD>
							
															
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><?=$edit_item['comment']?>&nbsp;</TD>
								
								
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;" title="Удалить" href="#" onClick="javascript:if(confirm('Вы хотите удалить?')){location.href='<?=$page_list?>&id=<?=$edit_item['id']?>&action=delete'} "><img  border="0" width="15" src="/include/img/trash.png" /></a>&nbsp;</TD>								
								
							</TR>
							<? } ?>
							<tr>
							<!--
								<td class="tableListTdHed" align="left" nowrap="nowrap" width="100"><a href="#" style="color: rgb(255, 255, 255);"><b>Edit</b> </a></td>
								-->
								<td class="tableListTdHed" style="width:50px;" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Show </b> </a></td>															
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Name</b> </a></td>
								
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Email</b> </a></td>
								
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Comment</b> </a></td>								
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Delete</b> </a></td>							
								
							</TR>
						</table>
					</td>
				</tr>
				</form>
			</table>
		</td>
	</tr>
</table>