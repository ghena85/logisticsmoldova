<TABLE cellSpacing="0" cellPadding="0" align="left" width="100%" border="0" class="" >
	<form name="TableAddSave" action="" method="post" enctype="multipart/form-data" name="salon" id="salon">
	<tr>
		<td valign="top"  width="100%">
			<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
				<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"></td></tr>

<tr>
<td align="left"> <b>Название валюты (en):</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['currency_name_en']?>" name="currency_name_en"  > </td>
<td align="left"> <b>Назание валюты (ru):</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['currency_name_ru']?>" name="currency_name_ru"  > </td>
<td align="left"> <b>Курс:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['currency_rate']?>" name="currency_rate"  > </td>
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
