<TABLE cellSpacing="0" cellPadding="0" align="left" width="100%" border="0" class="" >
	<form  action="<?=$page_item?>" method="post" enctype="multipart/form-data" name="salon" id="salon">
	<tr>
		<td valign="top"  width="100%">
			<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
				<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"></td></tr>
				<tr><td align="left"> <b>Имя инвестора</b> <br><input class="text"  type="text" value="<?=$edit_item['name']?>" name="name"  > </td></tr>
				<tr><td align="left"> <b>Обращение</b> <br><input class="text"  type="text" value="<?=$edit_item['obr']?>" name="obr"  > </td></tr>
				<tr><td align="left"> <b>Логин</b> <br><input class="text"  type="text" value="<?=$edit_item['username']?>" name="username"  > </td></tr>
				<tr><td align="left"> <b>Пароль</b> <br><input class="text"  type="text" value="<?=$edit_item['password']?>" name="password" > </td></tr>
				<tr><td align="left"> <b>Раздел</b> <br><select name="zona" style="width:300"><? foreach($zona_list as $k=>$zona_item){ ?><option value="<?=$k?>" <?=(($k==$edit_item['zona'])?"selected":"")?>><?=$zona_item?></option><? } ?></select> </td></tr>
				<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"><input type="hidden" name="submit_x" /></td></tr>


				<tr><td align="left"><h2>Информация об инвесторе</h2></td></tr>
                <tr><td align="left"> <b>Имя Инветора</b> <br><input class="text"  type="text" value="<?=$edit_item['investor']?>" name="investor"  > </td></tr>
                <tr><td align="left"> <b>Адрес инвестора(возможно несколько адресов)</b> <br><input class="text"  type="text" value="<?=$edit_item['property_owned']?>" name="property_owned"  > </td></tr>
                <tr><td align="left"> <b>Домашний адресс</b> <br><input class="text"  type="text" value="<?=$edit_item['home_address']?>" name="home_address"  > </td></tr>
                <tr><td align="left"> <b>Домашний номер телефона</b> <br><input class="text"  type="text" value="<?=$edit_item['home_phone_number']?>" name="home_phone_number"  > </td></tr>
                <tr><td align="left"> <b>Мобильный телефон</b> <br><input class="text"  type="text" value="<?=$edit_item['mobile_phone_number']?>" name="mobile_phone_number"  > </td></tr>
                <tr><td align="left"> <b>Номер факса</b> <br><input class="text"  type="text" value="<?=$edit_item['fax_number']?>" name="fax_number"  > </td></tr>
                <tr><td align="left"> <b>e-ail адрес</b> <br><input class="text"  type="text" value="<?=$edit_item['email_address']?>" name="email_address"  > </td></tr>
                <tr><td align="left"> <b>номер паспорта</b> <br><input class="text"  type="text" value="<?=$edit_item['nr_of_passport']?>" name="nr_of_passport"  > </td></tr>
                <tr><td align="left"> <b>дата рождения</b> <br><input class="text"  type="text" value="<?=$edit_item['date_of_birth']?>" name="date_of_birth"  > </td></tr>
                <tr><td align="left"> <b>Название банка</b> <br><input class="text"  type="text" value="<?=$edit_item['bank_name']?>" name="bank_name"  > </td></tr>
                <tr><td align="left"> <b>Адрес банка</b> <br><input class="text"  type="text" value="<?=$edit_item['bank_address']?>" name="bank_address"  > </td></tr>
                <tr><td align="left"> <b>номер аккаунта</b> <br><input class="text"  type="text" value="<?=$edit_item['account_number']?>" name="account_number"  > </td></tr>
                <tr><td align="left"> <b>SWIFT код</b> <br><input class="text"  type="text" value="<?=$edit_item['SWIFT']?>" name="SWIFT"  > </td></tr>
                <tr><td align="left"> <b>Имя,номер,адрес,email </b> <br><input class="text"  type="text" value="<?=$edit_item['contact_person']?>" name="contact_person"  > </td></tr>
                <tr><td align="left"> <b>Skipe ID/MSN/Yahoo</b> <br><input class="text"  type="text" value="<?=$edit_item['skipe_id_msn_yahoo']?>" name="skipe_id_msn_yahoo"  > </td></tr>
				
                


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



