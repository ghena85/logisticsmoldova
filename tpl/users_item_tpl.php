<TABLE cellSpacing="0" cellPadding="0" align="left" width="100%" border="0" class="" >
	<form name="TableAddSave" action="<?=$page_item?>" method="post" enctype="multipart/form-data" name="salon" id="salon">
	<tr>
		<td valign="top"  width="100%">
			<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
				<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"></td></tr>
				<tr><td align="left"> <b>Fisrt Name</b> <br><input class="text"  type="text" value="<?=$edit_item['firstname']?>" name="firstname"  > </td></tr>
				<tr><td align="left"> <b>Email</b> <br><input class="text"  type="text" value="<?=$edit_item['email']?>" name="email"  > </td></tr>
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



