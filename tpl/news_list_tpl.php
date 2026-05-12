<TABLE cellSpacing="0" cellPadding="5" align="center" width="100%"  border=0  >
	<tr><td><a href="<?=$page_item?>"><img src="/include/img/d1.gif" border="0"></a></td></tr>
	<TR>
		<td>
			<TABLE cellSpacing="0" cellPadding="0" align="center"  border="0"   width="100%">
				<form name="TableEdit[]" action="<?=$page_list?>" method="post">
				<br>
				<?=((!$lang || $lang==0)?"<a href='$page_list&lang=1'><b>Новости на русском</b></a>":"<a href='#'>Новости на русском</a>")?> |
				<?=(($lang  || $lang==0)?"<a href='$page_list&lang=0'><b>Новости на английском</b></a>":"<a href='#'>Новости на английском</a>")?> |
                <?=(($lang  || $lang==0)?"<a href='$page_list&lang=2'><b>Новости на итальяском</b></a>":"<a href='#'>Новости на итальяском</a>")?>
				<br><br>

				<tr>
					<td valign="top">
						<TABLE class="tableList">
							<tr>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>ID</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Edit</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Показывать на сайте</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Title</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Вверх/Вниз</b></a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Delete</b> </a></td>
							</TR>
							<?foreach($edit_list as $edit_item) {?>
							<TR style="cursor: default;" onMouseOver="setPointer(this, 1, 'over', '#CCCCCC', '#E3F0F9', '#C2D2E9');" onMouseOut="setPointer(this, 1, 'out', '#CCCCCC', '#E3F0F9', '#C2D2E9');" onMouseDown="setPointer(this, 1, 'click', '#CCCCCC', '#E3F0F9', '#C2D2E9');">
								<td class="tdTop" style="padding: 5px; text-decoration: none;" align="center" bgcolor="#cccccc"><?=$edit_item['id']?></td>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a title="Редактировать"   href="<?=$page_item?>&id=<?=$edit_item['id']?>" ><img border="0"  width="15" src="/include/img/edit.png" /></a>&nbsp;</TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;"  title="Публиковать" href="<?=$page_list?>&id=<?=$edit_item['id']?>&field=news_vis&action=show&update=<?=(($edit_item['news_vis']=="1")?"0":"1")?>" ><img border="0" src="/include/img/img/lnk_<?=$edit_item['news_vis']?>.gif"></TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><?=$edit_item['news_alt']?>&nbsp;</TD>
								<td class="tdTop" style="padding: 5px; text-decoration: none;" align="center" bgcolor="#cccccc">
									<A title="Вверх Переместить" href="<?=$page_list?>&move_id=<?=$edit_item['id']?>&move=up" alt="Вверх Переместить"><IMG src="/include/img/menu_up.gif" border=0></A>&nbsp;
									<A title="Вниз Переместить" href="<?=$page_list?>&move_id=<?=$edit_item['id']?>&move=down" alt="Вниз Переместить"><IMG src="/include/img/menu_down.gif" border=0></A>
								</td>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;" title="Удалить" href="#" onClick="javascript:if(confirm('Вы хотите удалить?')){location.href='<?=$page_list?>&id=<?=$edit_item['id']?>&action=delete'} "><img  border="0" width="15" src="/include/img/trash.png" /></a>&nbsp;</TD>
							</TR>
							<? } ?>
							<tr>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>ID</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Edit</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Показывать на сайте</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Title</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Вверх/Вниз</b></a></td>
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