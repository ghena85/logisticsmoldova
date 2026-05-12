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
								<td rowspan="2" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>ID</b> </a></td>
								<td rowspan="2" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Edit</b> </a></td>
								<td colspan="5" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Show on</b> </a></td>
								<td rowspan="2" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Type</b> </a></td>								
								<td rowspan="2" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Address</b> </a></td>
								<td rowspan="2" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Rooms</b> </a></td>								
								<td rowspan="2" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Title</b> </a></td>
								<td rowspan="2" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Delete</b> </a></td>
							</tr>
							<tr>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width="">Log</td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width="">Glem</td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width="">APP</td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" >APH</td>
                                <td class="tableListTdHed" align="left" nowrap="nowrap" width="100px">Schedule</td>
							</tr>
							<?foreach($edit_list as $edit_item) {?>
							<TR style="cursor: default;" onMouseOver="setPointer(this, 1, 'over', '#CCCCCC', '#E3F0F9', '#C2D2E9');" onMouseOut="setPointer(this, 1, 'out', '#CCCCCC', '#E3F0F9', '#C2D2E9');" onMouseDown="setPointer(this, 1, 'click', '#CCCCCC', '#E3F0F9', '#C2D2E9');">
							<td class="tdTop" style="padding: 5px; text-decoration: none;" align="center" bgcolor="#cccccc"><?=$edit_item['id']?></td>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a title="Редактировать"   href="<?=$page_item?>&id=<?=$edit_item['id']?>" ><img border="0"  width="15" src="/include/img/edit.png" /></a>&nbsp;</TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;"  title="Публиковать" href="<?=$page_list?>&id=<?=$edit_item['id']?>&field=is_visible&action=show&update=<?=(($edit_item['is_visible']=="1")?"0":"1")?>" ><img border="0" src="/include/img/img/lnk_<?=$edit_item['is_visible']?>.gif"></TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;"  title="Публиковать" href="<?=$page_list?>&id=<?=$edit_item['id']?>&field=show_at_glemus&action=show&update=<?=(($edit_item['show_at_glemus']=="1")?"0":"1")?>" ><img border="0" src="/include/img/img/lnk_<?=$edit_item['show_at_glemus']?>.gif"></TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;"  title="Публиковать" href="<?=$page_list?>&id=<?=$edit_item['id']?>&field=show_apartments&action=show&update=<?=(($edit_item['show_apartments']=="1")?"0":"1")?>" ><img border="0" src="/include/img/img/lnk_<?=$edit_item['show_apartments']?>.gif"></TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;"  title="Публиковать" href="<?=$page_list?>&id=<?=$edit_item['id']?>&field=show_aparthotels&action=show&update=<?=(($edit_item['show_aparthotels']=="1")?"0":"1")?>" ><img border="0" src="/include/img/img/lnk_<?=$edit_item['show_aparthotels']?>.gif"></TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;"  title="Публиковать" href="<?=$page_list?>&id=<?=$edit_item['id']?>&field=show&update=<?=(($edit_item['show']=="1")?"0":"1")?>" ><img border="0" src="/include/img/img/lnk_<?=$edit_item['show']?>.gif"></TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;">
									<?php
									if($edit_item['type']==0) {
										echo "House";
									} elseif($edit_item['type']==1) {
										echo "Apartment";
									} else {
										echo "Townhouses";
									}
									?>
								</TD>								
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;">
									<?=$edit_item['address_en']?>
								</TD>	
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;">
									<?=$edit_item['qrooms']?>
								</TD>									
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a href="index.php?module=history_list&house_id=<?=$edit_item['id']?>"><?=$edit_item['address']." (".$edit_item['history_num']." orders)"?>&nbsp;</a></TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;" title="Удалить" href="#" onClick="javascript:if(confirm('Вы хотите удалить?')){location.href='<?=$page_list?>&id=<?=$edit_item['id']?>&action=delete'} "><img  border="0" width="15" src="/include/img/trash.png" /></a>&nbsp;</TD>
							</TR>
							<? } ?>
							<tr>
								<td rowspan="2" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>ID</b> </a></td>
								<td rowspan="2" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Edit</b> </a></td>
								<td colspan="5" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Show on</b> </a></td>
								<td rowspan="2" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Type</b> </a></td>								
								<td rowspan="2" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Address</b> </a></td>
								<td rowspan="2" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Rooms</b> </a></td>								
								<td rowspan="2" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Title</b> </a></td>
								<td rowspan="2" class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Delete</b> </a></td>
							</tr>
							<tr>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width="">Log</td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width="">Glem</td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width="">APP</td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" >APH</td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width="100px">Schedule</td>
							</tr>
						</table>
					</td>
				</tr>
				</form>
			</table>
		</td>
	</tr>
</table>