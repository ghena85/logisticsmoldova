<TABLE cellSpacing="0" cellPadding="0" align="left" width="100%" border="0" class="" >
	<form name="TableAddSave" action="<?=$page_item?>" method="post" enctype="multipart/form-data" name="salon" id="salon">
	<tr>
		<td valign="top"  width="100%">
			<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
				<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"></td></tr>
				<tr><td align="left"> <b>FirstName</b> <br><input class="text"  type="text" value="<?=$edit_item['fname']?>" name="fname"  > </td></tr>
				
				<tr><td align="left"> <b>LastName</b> <br>
				<input class="text"  type="text" value="<?=$edit_item['lname']?>" name="lname"  > </td></tr>
				
				<tr><td align="left"> <b>Function</b> <br>
				<input class="text"  type="text" value="<?=$edit_item['func']?>" name="func"  > </td></tr>
				
				<tr><td align="left"> <b>Phone</b> <br>
				<input class="text"  type="text" value="<?=$edit_item['phone']?>" name="phone"  > </td></tr>
				
				<tr><td align="left"> <b>Skype</b> <br>
				<input class="text"  type="text" value="<?=$edit_item['skype']?>" name="skype"  > </td></tr>
				
				<tr><td align="left"> <b>Email</b> <br><input class="text"  type="text" value="<?=$edit_item['email']?>" name="email"  > </td></tr>
				
				<tr><td align="left"> <b>About</b> <br>
				<textarea class="text" name="about" style="width:300px;height:100px"  ><?=$edit_item['about']?></textarea> </td></tr>
				
				<tr>
				 <td align="left"> <b>Photo</b> <br>
				  <?php $i = 1; ?>
				  <input type="file" name="picture_<?=$i?>_b" />
						<?
							$f=$picture_path.$edit_item['id']."_".$i."b.jpg";
						    $f_e=file_exists($f);		
						    ?>				  
							 <? if ($f_e) { ?>
							  <br />
							  <br />
							  <img src="<?=$f?>" width="50" /><br />
							  <a href="<?=$page_item."&id=".$id."&del_foto=".$i?>" >Delete</a><br />
							  <br />          
							  <? } ?>

		  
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



