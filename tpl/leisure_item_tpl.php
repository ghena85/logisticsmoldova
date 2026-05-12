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
<td align="left"> <b>Название_ru</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['name_ru']?>" name="name_ru"  >
</td>

<td align="left"> <b>Название_en</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['name_en']?>" name="name_en"  >
</td>

<td align="left"> <b>Название_it</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['name_it']?>" name="name_it"  >
</td>


<td align="left"> <b>Район</b> <br>
<select name="district" style="width:<?=$big_size?>">
<? foreach($disctict_list as $k=>$disctict_item) { ?>
<option value="<?=$k?>" <?=(($k==$edit_item['district'])?"selected":"")?>><?=$disctict_item['title_ru']?></option>
<? } ?>
</select>
</td>
</tr>

<tr>
<td align="left"> <b>Адрес_ru</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['address_ru']?>" name="address_ru"  >
</td>

<td align="left"> <b>Адрес_en</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['address_en']?>" name="address_en"  >
</td>
<td align="left"> <b>Адрес_it</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['address_it']?>" name="address_it"  >
</td>

<td align="left"> <b>Тип развлечения</b> <br>
<select name="type" style="width:<?=$big_size?>">
<? foreach($LEISURE as $k=>$item) { ?>
<option value="<?=$k?>" <?=(($k==$edit_item['type'])?"selected":"")?>><?=$item?></option>
<? } ?>
</select>
</td>
</tr>

<tr>
<td align="left"> <b>Телефон 1</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['phone1']?>" name="phone1"  >
</td>

<td align="left"> <b>Телефон 2</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['phone2']?>" name="phone2"  >
</td>

<td align="left"> <b>Телефон 3</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['phone3']?>" name="phone3"  >
</td>
</tr>

<tr>
<td colspan="2">
Доп. информация Рус.<br>
<textarea name="more_ru" cols="60" rows="15"><?=$edit_item['more_ru']?></textarea>
</td>
<td colspan="2">
Доп. информация Eng.<br>
<textarea name="more_en" cols="60" rows="15"><?=$edit_item['more_en']?></textarea>
</td>


</tr>
<tr>
<td colspan="4">
Доп. информация Ит.<br>
<textarea name="more_it" cols="60" rows="15"><?=$edit_item['more_it']?></textarea>
</td>
</tr>

<? for($i=1;$i<=7;$i++) {
	$f=$edit_item['photo'.$i.'s'];
	$f_e=file_exists($f);

	$half=ceil($i/2)*2;

if ($half<>$i) { echo "<tr>";}
	?>

<td colspan="2">

<table border="1" width="100%" class="table2">
<tr><td>
<table border="0" width="100%" class="table2">
<tr>
<td width="40%"><br>
<b>Фото <?=$i?></b>
<? if ($f_e) { ?>
<br>
<a href="<?=$page_item."&id=".$id."&del_foto=".$i?>" >Delete</a><br>
<img src="<?=$f?>" ><br><br>
<? } ?>
</td>
<td>
Маленькое<br>
<input type="file" name="picture_<?=$i?>_s"><br>
Большое<br>
<input type="file" name="picture_<?=$i?>_b"><br>
</td>
</tr>
<tr>
<td>Название фото <?=$i?> ru </td><td><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['photo'.$i.'ph_ru']?>" name="photo<?=$i?>ph_ru"  ></td>
</tr>
<tr>
<td>Название фото <?=$i?> en </td><td><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['photo'.$i.'ph_en']?>" name="photo<?=$i?>ph_en"  ></td>
</tr>
<tr>
<td>Название фото <?=$i?> it </td><td><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['photo'.$i.'ph_it']?>" name="photo<?=$i?>ph_it"  ></td>
</tr>

</table>
</td></tr>
</table>

</td>
<?
if ($half==$i) { echo "<tr>";}
} ?>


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
