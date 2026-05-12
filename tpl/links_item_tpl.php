<script language="javascript" type="text/javascript" src="/include/tinymce/jscripts/tiny_mce/tiny_mce.js"></script>
<script language="javascript" type="text/javascript">
tinyMCE.init({
	mode : "textareas",
	theme : "advanced",
	plugins : "table,save,advhr,advimage,advlink,iespell,insertdatetime,preview,zoom,flash,searchreplace,print,contextmenu,ibrowser",
	theme_advanced_buttons1_add : "fontselect,fontsizeselect",
	theme_advanced_buttons2_add : "separator,preview,zoom,separator,forecolor,backcolor",
	theme_advanced_buttons2_add_before: "cut,copy,paste,separator",
	theme_advanced_toolbar_location : "top",
	theme_advanced_toolbar_align : "left",
	theme_advanced_path_location : "bottom",
	plugin_insertdate_dateFormat : "%Y-%m-%d",
	plugin_insertdate_timeFormat : "%H:%M:%S",
	extended_valid_elements : "a[name|href|target|title|onclick],img[class|src|border=0|alt|title|hspace|vspace|width|height|align|onmouseover|onmouseout|name],hr[class|width|size|noshade],font[face|size|color|style],span[class|align|style]",
	external_link_list_url : "example_data/example_link_list.js",
	external_image_list_url : "example_data/example_image_list.js",
	flash_external_list_url : "example_data/example_flash_list.js"
});
</script>

<TABLE cellSpacing="0" cellPadding="0" align="left" width="100%" border="0" class="" >
	<form name="TableAddSave" action="" method="post" enctype="multipart/form-data" name="salon" id="salon">
	<tr>
		<td valign="top"  width="100%">
			<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
				<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"></td></tr>

<tr>
<td align="left"> <b>Название ресурса (en):</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['link_name_en']?>" name="link_name_en"  > </td>
<td align="left"> <b>Языки ресурса (например: ru en):</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['link_lang']?>" name="link_lang"  > </td>
</tr>
<tr>
<td align="left"> <b>Назание ресурса (ru):</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['link_name_ru']?>" name="link_name_ru"  > </td>
<td align="left"> <b>Адрес ресурса:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=(($edit_item['link_url'])?$edit_item['link_url']:"http://")?>" name="link_url"  > </td>
</tr>

<tr>
<td>
Описание ресурса (en)<br>
<textarea name="link_desc_en" cols="50" rows="15"><?=$edit_item['link_desc_en']?></textarea>
</td>
<td>
Описание ресурса (ru)<br>
<textarea name="link_desc_ru" cols="50" rows="15"><?=$edit_item['link_desc_ru']?></textarea>
</td>
</tr>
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
