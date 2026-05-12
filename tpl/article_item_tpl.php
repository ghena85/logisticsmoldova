<?php
function unicode_mk_cyr($str) {
     $encode = "";

     for ($ii=0;$ii<strlen($str);$ii++) {
         $xchr=substr($str,$ii,1);
         //echo "<p>".ord($xchr)."</p>\n";
         if (ord($xchr)>191) {
             $xchr=ord($xchr)+848;
             $xchr="&#" . $xchr . ";";
         }
         if(ord($xchr) == 129) {
               $xchr = "&#1027;";
         }
         if(ord($xchr) == 163) {
               $xchr = "&#1032;";
         }
         if(ord($xchr) == 138) {
               $xchr = "&#1033;";
         }
         if(ord($xchr) == 140) {
               $xchr = "&#1034;";
         }
         if(ord($xchr) == 143) {
               $xchr = "&#1039;";
         }
         if(ord($xchr) == 141) {
               $xchr = "&#1036;";
         }
         if(ord($xchr) == 189) {
               $xchr = "&#1029;";
         }

         if(ord($xchr) == 188) {
               $xchr = "&#1112;";
         }
         if(ord($xchr) == 131) {
               $xchr = "&#1107;";
         }
         if(ord($xchr) == 190) {
               $xchr = "&#1109;";
         }
         if(ord($xchr) == 154) {
               $xchr = "&#1113;";
         }
         if(ord($xchr) == 156) {
               $xchr = "&#1114;";
         }
         if(ord($xchr) == 159) {
               $xchr = "&#1119;";
         }
         if(ord($xchr) == 157) {
               $xchr = "&#1116;";
         }
         $encode=$encode . $xchr;
   }
     return $encode;
}
?>

<TABLE cellSpacing="0" cellPadding="0" align="left" width="100%" border="0" class="" >
	<form name="TableAddSave" action="" method="post" enctype="multipart/form-data" name="salon" id="salon">
	<tr>
		<td valign="top"  width="100%">
			<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
				<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login">
				
				</td></tr>

<!------- Description ------ START -->
<tr>
	<td align="left" colspan="10"><div align="center">
	  <p><br />
	    </p>
	  <h3>Featured Article</h3>
	  <p> 
	    </p>
	</div>
	  <table  width="100%" border="0" align="left" cellPadding=2 cellSpacing="1" bgcolor="#FFF2F2" class="table2">
			<tr align="center" valign="middle">
			  <td height="43" colspan="2" ><div align="center" class="style1">&#1056;&#1091;&#1089;&#1089;&#1082;&#1080;&#1081;<br /></div></td>
				<td colspan="2"><div align="center" class="style1">English<br /></div></td>
				<td colspan="2"><div align="center" class="style1">Italiano<br /></div></td>
			  </tr>			
			<tr>
			  <td width="12%" align="right" ><b>Title: </b></td>
			  <td width="22%" align="left" ><input class="text" style="width:<?=$big_size?>" type="text" value="<?=($edit_item['name_ru'])?>" name="name_ru" /></td>
			  <td width="12%" align="left"><div align="right"><b>Title:</b></div></td>
			  <td width="21%" align="left"><div align="left">
			    <input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['name_en']?>" name="name_en" />
			    </div></td>
			  <td width="12%" align="left"><div align="right"><b>Title:</b> </div></td>
			  <td width="21%" align="left"><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['name_it']?>" name="name_it" /></td>
			</tr> 
			
			<tr>
			  <td width="12%" align="right" ><b> Desc Slider: </b></td>
			  <td width="22%" align="left" ><input class="text" style="width:<?=$big_size?>" type="text" value="<?=($edit_item['short_ru'])?>" name="short_ru" /></td>
			  <td width="12%" align="left"><div align="right"><b> Desc Slider:</b></div></td>
			  <td width="21%" align="left"><div align="left">
			    <input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['short_en']?>" name="short_en" />
			    </div></td>
			  <td width="12%" align="left"><div align="right"><b>Desc Slider:</b> </div></td>
			  <td width="21%" align="left"><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['short_it']?>" name="short_it" /></td>
			</tr> 
			
			<tr>
			  <td align="right" ><b>Short desc ru:</b></td>
			  <td align="left" >
				<textarea name="short_desc_en" id="addinf_en"  cols="45" rows="15"><?=($edit_item['short_desc_ru'])?></textarea>			  
			  </td>
			  <td align="left"><div align="right"><b>Short desc en:</b></div></td>
			  <td align="left">
			    <div align="left">					
					<textarea name="short_desc_ru" class="addinf_it"  id="addinf_it" style="width:300px" cols="45" rows="15"><?=($edit_item['short_desc_en'])?></textarea>
			    </div>
			  </td>
			  <td align="left"><div align="right"><b>Short desc it:</b></div></td>
			  <td align="left">
			    <textarea name="short_desc_it" id="addinf_ru" class="addinf_ru" style="width:300px"  rows="15"><?=$edit_item['short_desc_it']?></textarea>
			  </td>
			</tr>
			
			<tr>
			  <td align="right" ><b>Description:</b></td>
			  <td align="left" >
				<textarea name="desc_ru" id="ph8title_ru"  cols="45" rows="15"><?=($edit_item['desc_ru'])?></textarea>			  
			  </td>
			  <td align="left"><div align="right"><b>Description:</b></div></td>
			  <td align="left">
			    <div align="left">					
					<textarea name="desc_en" class="ph8title_en"  id="ph8title_en" style="width:300px" cols="45" rows="15"><?=($edit_item['desc_en'])?></textarea>
			    </div>
			  </td>
			  <td align="left"><div align="right"><b>Description:</b></div></td>
			  <td align="left">
			    <textarea name="desc_it" id="ph8title_it" class="ph8title_it" style="width:300px"  rows="15"><?=$edit_item['desc_it']?></textarea>
			  </td>
			</tr>
			
			<tr>
			  <td width="12%" align="right" ><b>Data: </b></td>
			  <td width="22%" align="left" ><input class="text" style="width:<?=$big_size?>" type="text" value="<?=($edit_item['data'])?>" name="data" /></td>
			  <td width="12%" align="left"><div align="right"><b></b></div></td>
			  <td width="21%" align="left"><div align="left">			    
			    </div></td>
			  <td width="12%" align="left"><div align="right"><b></b> </div></td>
			  <td width="21%" align="left"></td>
			</tr> 
			
			<tr>
			  <td align="right" >&nbsp;</td>
			  <td align="left" >&nbsp;</td>
			  <td align="left">&nbsp;</td>
			  <td align="left">&nbsp;</td>
			  <td align="left">&nbsp;</td>
			  <td align="left">&nbsp;</td>
			  </tr>
		</table>
	</td>
</tr>


<!------- PROMOTIE ------ START -->
<tr>
	<td align="left" colspan="10">
	 
	  <table  width="100%" border="0" align="left" cellPadding=2 cellSpacing="1" bgcolor="#FFF2F2" class="table2">
		  <tr>
			  <td align="left">
				<b style="margin-left:10px;" >Show on the home page:</b> <input type="checkbox" <?php if($edit_item['on_home_glemus']==1) echo "checked=checked";?>" value=1 name="on_home_glemus"  >
			  </td>	  
		 
		  
		</table>
	</td>
</tr>
<!------- PROMOTIE ------ END -->
<!------- Description ------ END -->

<!------- PROMOTIE 
<tr>
	<td align="left" colspan="10">
	 <div align="center">
	  
	  <h3>
	    <strong><em>Show on Site
		</em><strong> </strong></h3>
	  
	</div>
	  <table  width="100%" border="0" align="left" cellPadding=2 cellSpacing="1" bgcolor="#FFF2F2" class="table2">
			<tr>
			  <td align="left" width="120"><div align="right"><b>Show on Site</b></div></td>
              <td align="left" width="10" >
			    <div align="right">
				
                 <input type="checkbox" name="show"  value="0"  <?=(($edit_item['show']!='1')?'checked="checked"' :"")?> />
                </div>
			  </td>		
			  <td></td>
			  <td></td>
			  <td></td>
			  
		  </tr>
			
			</tr>
		</table>
	</td>
</tr>
 ------ END -->

<!------- Description ------ START -->
<tr>
	<td align="left" colspan="10"><div align="center">
	 
	  <h3><br />
	    <strong><em>&#1048;&#1079;&#1086;&#1073;&#1088;&#1072;&#1078;&#1077;&#1085;&#1080;&#1103;</em></strong><em><strong></strong></em><strong> </strong></h3>
	 
	</div>
	  <table  width="100%" border="0" align="left" cellPadding=2 cellSpacing="1" bgcolor="#E8FFFF" class="table2">

			<tr align="center" valign="middle">
			  <td colspan="6" align="center" ><hr /></td>
			  </tr>
             
<? for($i=1;$i<=11;$i++) {
   
	$f=$picture_path.$edit_item['id']."_".$i."b.jpg";
	$f_e=file_exists($f);
    
	$half=ceil($i/2)*2;

if ($half<>$i) { echo '<tr align="center" valign="middle">';}
	?>              

			                  <td colspan="6" align="right" >
            
<table border="0" width="100%" class="table2">
	<tr>
	<!--
	  <td rowspan="3" valign="middle"> -->
	<td valign="middle">  
	  <div align="left"><b>
	    <?

     if($i>8) $j = $i -1;else $j = $i ;
	 echo '&#1060;&#1086;&#1090;&#1086; '.$j;?>
	  </b>
	    <? if ($f_e) { ?>
          <br />
          <br />
          <img src="<?=$f?>" width="50" /><br />
          <a href="<?=$page_item."&id=".$id."&del_foto=".$i?>" >Delete</a><br />
          <br />          
          <? } ?>
	  </div></td>
	  <td><div align="right">Photo
			<span style="font-weight:bold;color:red" >width=690px,height=380px</span> 
	  	    </div></td>
	  <td><input type="file" name="picture_<?=$i?>_b" /></td>

  <!--

	  <td align="right">&#1053;&#1072;&#1079;&#1074;&#1072;&#1085;&#1080;&#1077; &#1092;&#1086;&#1090;&#1086;
<?php  if($i>8) $j = $i -1;else $j = $i ;echo $j?> (&#1088;&#1091;&#1089;)</td>
	  <td align="left">        
        <input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['ph'.$i.'title_ru']?>" name="ph<?=$i?>title_ru2" />

      
      </td>
	  </tr>
	
	<tr>
	  <td><div align="right">
     
	    </div>
      </td>
	  <td>
      
     </td>
	  
   
      <td align="right">&#1053;&#1072;&#1079;&#1074;&#1072;&#1085;&#1080;&#1077; &#1092;&#1086;&#1090;&#1086;
<?php  if($i>8) $j = $i -1;else $j = $i ;echo $j?> (en) </td>
	  <td><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['ph'.$i.'title_en']?>" name="ph<?=$i?>title_en2" />
      </td>
    
	  </tr>
	
	<tr>
	  	<td>&nbsp;</td>
	  	<td>&nbsp;</td>
      
	  	<td align="right">&#1053;&#1072;&#1079;&#1074;&#1072;&#1085;&#1080;&#1077; &#1092;&#1086;&#1090;&#1086;
<?php  if($i>8) $j = $i -1;else $j = $i ;echo $j?> (it) </td>
		<td><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['ph'.$i.'title_it']?>" name="ph<?=$i?>title_it2" />
     
        </td>
    </tr>
	-->  
    <tr>
    	<td colspan="7" align="right" ><hr /></td>
    </tr>
</table>
              
              </td>
			</tr>

<?	} ?>
		
			<tr align="center" valign="middle">
			  <td align="right" >&nbsp;</td>
			  <td align="left" >&nbsp;</td>
			  <td align="left">&nbsp;</td>
			  <td align="left">&nbsp;</td>
			  <td align="left">&nbsp;</td>
			  <td align="left">&nbsp;</td>
			  </tr>
      </table>
  </td>
</tr>	<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"></td></tr>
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