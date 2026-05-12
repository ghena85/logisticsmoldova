<TABLE cellSpacing="0" cellPadding="5" align="center" width="100%"  border=0  >
	<tr><td><a href="<?=$page_item?>"><img src="/include/img/d1.gif" border="0"></a></td></tr>
	<TR>
		<td>
			<TABLE cellSpacing="0" cellPadding="0" align="center"  border="0"   width="100%">
				<form name="TableEdit[]" action="<?=$page_list?>" method="post">

				<tr>
					<td valign="top">
						<TABLE class="tableList">
							<tr>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Edit</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Visible (en)</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Visible (ru)</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Название (en)</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Адрес</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Языки</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Delete</b> </a></td>
							</TR>
							<?foreach($edit_list as $edit_item) {?>
							<TR style="cursor: default;" onMouseOver="setPointer(this, 1, 'over', '#CCCCCC', '#E3F0F9', '#C2D2E9');" onMouseOut="setPointer(this, 1, 'out', '#CCCCCC', '#E3F0F9', '#C2D2E9');" onMouseDown="setPointer(this, 1, 'click', '#CCCCCC', '#E3F0F9', '#C2D2E9');">
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a title="Редактировать"   href="<?=$page_item?>&id=<?=$edit_item['id']?>" ><img border="0"  width="15" src="/include/img/edit.png" /></a>&nbsp;</TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;"  title="Публиковать" href="<?=$page_list?>&id=<?=$edit_item['id']?>&action=show&update=<?=((($edit_item['link_visibility']=="English")or($edit_item['link_visibility']=="Both"))?"Russian":"Both")?>" ><img border="0" src="/include/img/img/lnk_<?=((($edit_item['link_visibility']=="English")or($edit_item['link_visibility']=="Both"))?"1":"0")?>.gif"></TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;"  title="Публиковать" href="<?=$page_list?>&id=<?=$edit_item['id']?>&action=show&update=<?=((($edit_item['link_visibility']=="Russian")or($edit_item['link_visibility']=="Both"))?"English":"Both")?>" ><img border="0" src="/include/img/img/lnk_<?=((($edit_item['link_visibility']=="Russian")or($edit_item['link_visibility']=="Both"))?"1":"0")?>.gif"></TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><?=$edit_item['link_name_en']?>&nbsp;</TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><?=$edit_item['link_url']?>&nbsp;</TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><?=$edit_item['link_lang']?>&nbsp;</TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;" title="Удалить" href="#" onClick="javascript:if(confirm('Вы хотите удалить?')){location.href='<?=$page_list?>&id=<?=$edit_item['id']?>&action=delete'} "><img  border="0" width="15" src="/include/img/trash.png" /></a>&nbsp;</TD>
							</TR>
							<? } ?>
							<tr>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Edit</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Visible (en)</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Visible (ru)</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Название (en)</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Адрес</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Языки</b> </a></td>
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