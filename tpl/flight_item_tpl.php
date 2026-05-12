<TABLE cellSpacing="0" cellPadding="0" align="left" width="100%" border="0" class="" >
	<form name="TableAddSave" action="" method="post" enctype="multipart/form-data" name="salon" id="salon">
	<tr>
		<td valign="top"  width="100%">
			<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
				<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"></td></tr>

<tr>
<td align="left"> <b>Направление (на английском):</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['destination']?>" name="destination"  > </td>
<td align="left"> <b>Дни вылетов:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['oper_days']?>" name="oper_days"  > </td>
<td align="left"> <b>Модель самолёта:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['aircraft_model']?>" name="aircraft_model"  > </td>
</tr>

<tr>
<td align="left"> <b>Номер рейса:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['from_flight_no']?>" name="from_flight_no"  > </td>
<td align="left"> <b>Вылет из Кишинева:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['departure_from_chisinau']?>" name="departure_from_chisinau"  > </td>
<td align="left"> <b>Прибытие в место назначения:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['arrival_to_destination']?>" name="arrival_to_destination"  > </td>
</tr>

<tr>
<td align="left"> <b>Номер рейса:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['to_flight_no']?>" name="to_flight_no"  > </td>
<td align="left"> <b>Вылет из места назначения:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['departure_from_destination']?>" name="departure_from_destination"  > </td>
<td align="left"> <b>Прибытие в Кишинёв:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['arrival_to_chisinau']?>" name="arrival_to_chisinau"  > </td>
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
