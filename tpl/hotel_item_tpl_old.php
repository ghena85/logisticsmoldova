<TABLE cellSpacing="0" cellPadding="0" align="left" width="100%" border="0" class="" >
	<form name="TableAddSave" action="" method="post" enctype="multipart/form-data" name="salon" id="salon">
	<tr>
		<td valign="top"  width="100%">
			<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="1" class="table2">
				<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"></td></tr>

<tr>
<td align="left"  colspan="2"> <b>Инвестор</b> <br>
<select name="investor" style="width:<?=$big_size?>">
<option value="0">Без инвестора</option>
<? foreach($investor_list as $investor_item) { ?>
<option value="<?=$investor_item['id']?>" <?=(($investor_item['id']==$edit_item['investor'])?"selected":"")?>><?=$investor_item['name']?></option>
<? } ?>
</select>
</td>

<td align="left" colspan="2"> <b>Тип объекта</b> <br>
<select name="type" style="width:<?=$big_size?>">
<? foreach($houses_type_list as $k=>$houses_type_item) { ?>
<option value="<?=$k?>" <?=(($k==$edit_item['type'])?"selected":"")?>><?=$houses_type_item?></option>
<? } ?>
</select>
</td>

<td align="left" colspan="2"> <b>Район</b> <br>
<select name="district" style="width:<?=$big_size?>">
<? foreach($disctict_list as $k=>$disctict_item) { ?>
<option value="<?=$k?>" <?=(($k==$edit_item['district'])?"selected":"")?>><?=$disctict_item['title_ru']?></option>
<? } ?>
</select>
</td>

<td align="left" colspan="2"> <b>Location</b> <br>
<select name="location" style="width:<?=$big_size?>">
<? foreach($location_list as $location_item) { ?>
<option value="<?=$location_item['id']?>" <?=(($location_item['id']==$edit_item['location'])?"selected":"")?>><?=$location_item['title']?></option>
<? } ?>
</select>
</td>

<td align="left" colspan="2"> <b>Состояние мебели</b> <br>
<select name="qfurniture" style="width:<?=$big_size?>">
<? foreach($mebeli_type_list as $k=>$mebeli_type_item) { ?>
<option value="<?=$k?>" <?=(($k==$edit_item['qfurniture'])?"selected":"")?>><?=$mebeli_type_item?></option>
<? } ?>
</select>
</td>
</tr>

<tr>
<td align="left" colspan="2"> <b>Название_ru</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['title_ru']?>" name="title_ru"  >
</td>

<td align="left" colspan="2"> <b>Адрес_ru</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['address_ru']?>" name="address_ru"  >
</td>

<td align="left" colspan="2"> <b>Title_ru</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['page_title_ru']?>" name="page_title_ru"  >
</td>

<td align="left" colspan="2"> <b>Keywords_ru</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['meta_keywords_ru']?>" name="meta_keywords_ru"  >
</td>

<td align="left" colspan="2"> <b>Description_ru</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['meta_description_ru']?>" name="meta_description_ru"  >
</td>
</tr>

<tr>
<td align="left" colspan="2"> <b>Название_en</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['title_en']?>" name="title_en"  >
</td>

<td align="left" colspan="2"> <b>Адрес_en</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['address_en']?>" name="address_en"  >
</td>

<td align="left" colspan="2"> <b>Title_en</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['page_title_en']?>" name="page_title_en"  >
</td>

<td align="left" colspan="2"> <b>Keywords_en</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['meta_keywords_en']?>" name="meta_keywords_en"  >
</td>

<td align="left" colspan="2"> <b>Description_en</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['meta_description_en']?>" name="meta_description_en"  >
</td>
</tr>



<tr>
<td align="left" colspan="2"> <b>Название_it</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['title_it']?>" name="title_it"  >
</td>

<td align="left" colspan="2"> <b>Адрес_it</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['address_it']?>" name="address_it"  >
</td>

<td align="left" colspan="2"> <b>Title_it</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['page_title_it']?>" name="page_title_it"  >
</td>

<td align="left" colspan="2"> <b>Keywords_it</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['meta_keywords_it']?>" name="meta_keywords_it"  >
</td>

<td align="left" colspan="2"> <b>Description_it</b> <br>
<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['meta_description_it']?>" name="meta_description_it"  >
</td>
</tr>


<tr>
<td colspan="5">
Развлечения в округе Рус.<br>
<textarea name="nearattr_ru" cols="60" rows="15"><?=$edit_item['nearattr_ru']?></textarea>
</td>
<td colspan="5">
Развлечения в округе Eng.<br>
<textarea name="nearattr_en" cols="60" rows="15"><?=$edit_item['nearattr_en']?></textarea>
</td>
</tr>


<? for($i=1;$i<=7;$i++) {
	$f=$picture_path.$edit_item['id']."_".$i.".jpg";
	$f_e=file_exists($f);

	$half=ceil($i/2)*2;

if ($half<>$i) { echo "<tr>";}
	?>

<td colspan="5">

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
<td>Название фото <?=$i?> ru </td><td><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['ph'.$i.'title_ru']?>" name="ph<?=$i?>title_ru"  ></td>
</tr>
<tr>
<td>Название фото <?=$i?> en </td><td><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['ph'.$i.'title_en']?>" name="ph<?=$i?>title_en"  ></td>
</tr>
<tr>
<td>Название фото <?=$i?> it </td><td><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['ph'.$i.'title_it']?>" name="ph<?=$i?>title_it"  ></td>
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
