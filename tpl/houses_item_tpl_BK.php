<link rel="stylesheet" type="text/css" media="all" href="/include/js/datepicker/jquery-ui.css" />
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
	<form name="TableAddSave" action="" method="post" enctype="multipart/form-data" name="salon" id="salon">
<TABLE cellSpacing="0" cellPadding="0" align="left" width="100%" border="0" class="" >

	<tr>
		<td valign="top"  width="100%">
			<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
				<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login">
				
				</td></tr>

<!------- Investor ------ start -->

<tr bgcolor="#E8FFFF">
	<td align="left" colspan="5"> 
		<b>Раздел</b> 
		<select name="zona" style="width:300"><? foreach($zona_list as $k=>$zona_item){ ?>
		<option value="<?=$k?>" <?php
			  if($_GET['id'])
			  {
				if($k==$edit_item['zona']) echo "selected";
			  }
			  else
			  {
				if($k==$_GET['zona']) echo "selected";
			  }
			?>
		><?=$zona_item?></option><? } ?>
		</select> <br><br>
	</td>
	<td align="left" colspan="5"> 
	<?php
	if($_GET['zona']=='glemus')
	{

	?>

		<b>New maket</b> 	
		<input type='checkbox' name=maket <?php if($edit_item['maket']==1) echo "checked=yes"; ?>  />
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	<?php
	}
	?>
	   <div style='float:left' >
		<b>Bonus Group</b> 	
		<select name="bonus" style="width:240"><option value="0">----</option><? foreach($bonus_group as $bonus_item){ ?><option value="<?=$bonus_item['bonus']?>" <?=(($bonus_item['bonus']==$edit_item['bonus'])?"selected":"")?>><?=$bonus_item['name']?></option><? } ?></select> <br><br>
       </div> 
	   <div style='float:left;margin-left:20px;' >			
		<b>Buildings List</b> 	
		<select name="id_building" style="width:240"><option value="0">----</option><? foreach($buildings as $val){ ?><option value="<?=$val['id']?>" <?=(($val['id']==$edit_item['id_building'])?"selected":"")?>><?=$val['name_en']?></option><? } ?></select> <br><br>
       </div>
	   
	</td>	
	
</tr>
<tr bgcolor="#E8FFFF">
	<td align="left" colspan="10">
		<table cellSpacing="1" align="left"  cellPadding=2  width="100%" border="0" class="table2">
		 
			<tr>
				<td width="15%" align="right" valign="middle">
					<b>&#1048;&#1085;&#1074;&#1077;&#1089;&#1090;&#1086;&#1088;</b>				</td>
				<td width="24%" align="left">
					<select name="investor" style="width:<?=$big_size?>">
                      <option value="0">&Aacute;&aring;&ccedil; &egrave;&iacute;&acirc;&aring;&ntilde;&ograve;&icirc;&eth;&agrave;</option>
                      <? foreach($investor_list as $investor_item) { ?>
                      <option value="<?=$investor_item['id']?>" <?=(($investor_item['id']==$edit_item['investor'])?"selected":"")?>>
                        <?=$investor_item['name']?>
                      </option>
                      <? } ?>
                    </select>				</td>
				<td width="18%" align="right" valign="middle"><b>&#1058;&#1080;&#1087; &#1054;&#1073;&#1100;&#1077;&#1082;&#1090;&#1072;</b></td>
				<td width="10%" align="left" valign="bottom"><select name="type" style="width:<?=$small_size?>">
                  <? foreach($houses_type_list as $k=>$houses_type_item) { ?>
                  <option value="<?=$k?>" <?=(($k==$edit_item['type'])?"selected":"")?>>
                  <?=$houses_type_item?>
                  </option>
                  <? } ?>
                </select></td>
				<td width="11%" align="right" valign="middle"><strong>&#1053;&#1086;&#1084;&#1077;&#1088; &#1082;&#1074;&#1072;&#1088;&#1090;&#1080;&#1088;&#1099; </strong></td>
				<td width="10%" align="left" valign="bottom"><input class="text" style="width:<?=$small_size?>" type="text" value="<?=$edit_item['appartment']?>" name="appartment" /></td>
				<td width="6%" align="right" valign="middle">&nbsp;</td>
				<td width="6%" align="left" valign="bottom">&nbsp;</td>
			</tr>
	
			<tr>
				<td align="right" valign="middle">
					<b>&#1053;&#1072;&#1079;&#1074;&#1072;&#1085;&#1080;&#1077; &#1086;&#1073;&#1100;&#1077;&#1082;&#1090;&#1072; &#1074; &#1080;&#1085;&#1074;&#1077;&#1089;&#1090;&#1086;&#1088;&#1089;&#1082;&#1086;&#1081; &#1079;&#1086;&#1085;&#1077; </b></td>
				<td align="left">
					<select name="location" style="width:<?=$big_size?>">
                      <? foreach($location_list as $location_item) { ?>
                      <option value="<?=$location_item['id']?>" <?=(($location_item['id']==$edit_item['location'])?"selected":"")?>>
                        <?=$location_item['title']?>
                      </option>
                      <? } ?>
                    </select>				</td>
				<td align="right" valign="middle"><b>Studio</b></td>
				<td align="left" valign="bottom"><select name="studio" style="width:<?=$small_size?>">
                  <? foreach($reverce_yes_no_list as $k=>$reverce_yes_no_item) { ?>
                  <option value="<?=$k?>" <?=(($k==$edit_item['studio'])?"selected":"")?>>
                  <?=$reverce_yes_no_item?>
                  </option>
                  <? } ?>
                </select></td>
				<td align="right" valign="middle"><b>&#1050;&#1086;&#1083;-&#1074;&#1086; &#1101;&#1090;&#1072;&#1078;&#1077;&#1081; &#1074; &#1076;&#1086;&#1084;&#1077; </b></td>
				<td align="left" valign="bottom"><input class="text" style="width:<?=$small_size?>" type="text" value="<?=$edit_item['qstores']?>" name="qstores" /></td>
				<td align="right" valign="middle">&nbsp;</td>
				<td align="left" valign="bottom">&nbsp;</td>
			</tr>
			
			<tr>
			  <td align="right" valign="middle"><b>Район</b></td>
			  <td align="left"><select name="district" style="width:<?=$small_size?>">
                <? foreach($disctict_list as $k=>$disctict_item) { ?>
                <option value="<?=$k?>" <?=(($k==$edit_item['district'])?"selected":"")?>>
                <?=($disctict_item['title_ru'])?>
                </option>
                <? } ?>
              </select></td>
			  <td align="right" valign="middle"><b>&#1042;&#1099;&#1073;&#1086;&#1088; Glemus</b></td>
			  <td align="left" valign="bottom"><select name="glemus_choice" style="width:<?=$small_size?>">
                <? foreach($glemus_chois_list as $k=>$glemus_chois_item) { ?>
                <option value="<?=$k?>" <?=(($k==$edit_item['glemus_choice'])?"selected":"")?>>
                <?=$glemus_chois_item?>
                </option>
                <? } ?>
              </select></td>
			  <td align="right" valign="middle"><b>&#1069;&#1090;&#1072;&#1078; &#1082;&#1074;&#1072;&#1088;&#1090;&#1080;&#1088;&#1099; </b> <br /></td>
			  <td align="left" valign="bottom"><input class="text" style="width:<?=$small_size?>" type="text" value="<?=$edit_item['floornum']?>" name="floornum" /></td>
			  <td align="right" valign="bottom">&nbsp;</td>
			  <td align="left" valign="bottom">&nbsp;</td>
			  </tr>
		</table>
	</td>
</tr>
<!------- Investor ------ END -->
			<tr bgcolor="#E8FFFF">
			   <td align="left"  colspan="6" ><b>Url(without space):</b> 
			    &nbsp;<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['url']?>" name="url"  >
				<br />
			   </td>  
			   <td align="left"  colspan="3" >

				 
			   </td> 
			   <td align="left" colspan="1"   >
				<div style="width:305px;float:left;margin-left:5px" >
					<b>Price ru (glemus):</b> 
					&nbsp;<input class="text" style="width:200px;margin-right:98px" type="text" value="<?=$edit_item['price_on_glemus_ru']?>" name="price_on_glemus_ru"  >
				</div>	
				<div style="width:200px;float:left" >
					<b>Price en (glemus):</b> 
					&nbsp;<input class="text" style="width:200px;margin-right:98px" type="text" value="<?=$edit_item['price_on_glemus_en']?>" name="price_on_glemus_en"  >
				</div>				
			   </td> 
			      
</tr>

<tr bgcolor="#E8FFFF">
	<td align="left"  colspan="5" > 
		<b>Type Term:</b>
		<select name="type_term" style="width:240">
			<option value="1" <?php if($edit_item['type_term']==1) echo "selected=selected";?> >Short Term</option>
			<option value="2" <?php if($edit_item['type_term']==2) echo "selected=selected";?> >Long Term</option>
			<option value="3" <?php if($edit_item['type_term']==3) echo "selected=selected";?> >Both Term</option>
		</select>  
		<br><br>
	</td>	
	<td align="left"  colspan="4" > 
		<b>Agent:</b>
		<select name="agent_id" style="width:240">
			<option value="0" >Select Agent</option>
           <?php if ($agent_list): ?>
             <?php foreach ($agent_list as $key => $value): ?>
               <option value="<?=$value['id']?>" <?php if($edit_item['agent_id']==$value['id']) echo "selected=selected";?> ><?=$value['fname']?> <?=$value['lname']?></option>
             <?php endforeach ?>
           <?php endif ?>
	
		</select>  
		<br><br>
	</td>	
	<td align="left"  colspan="3" > 
		<b>Management:</b> 
		<select name="management" style="width:240">
           <?php 
		    $management = array('1'=>'owner','2'=>'glemus');
				if ($management): ?>
             <?php foreach ($management as $key => $value): ?>
               <option value="<?=$key?>" <?php if($edit_item['management']==$key) echo "selected=selected";?> ><?=$value?></option>
             <?php endforeach ?>
           <?php endif ?>
	
		</select>  
		<br><br>
	</td>		
</tr>

<!------- Description ------ START -->
<tr>
	<td align="left" colspan="10"><div align="center">
	  <p><br />
	    </p>
	  <h3><br />
	    <strong><em>&#1054;&#1055;&#1048;&#1057;&#1040;&#1053;&#1048;&#1045; </em></strong> <em><strong>&#1085;&#1072; &#1088;&#1072;&#1079;&#1085;&#1099;&#1093; &#1103;&#1079;&#1099;&#1082;&#1072;&#1093;</strong></em><strong> </strong></h3>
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
			  <td width="12%" align="right" ><b>&#1053;&#1072;&#1079;&#1074;&#1072;&#1085;&#1080;&#1077;: </b></td>
			  <td width="22%" align="left" ><input class="text" style="width:<?=$big_size?>" type="text" value="<?=($edit_item['title_ru'])?>" name="title_ru" /></td>
			  <td width="12%" align="left"><div align="right"><b>Title:</b></div></td>
			  <td width="21%" align="left"><div align="left">
			    <input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['title_en']?>" name="title_en" />
			    </div></td>
			  <td width="12%" align="left"><div align="right"><b>Название_it:</b> </div></td>
			  <td width="21%" align="left"><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['title_it']?>" name="title_it" /></td>
			  </tr>
			<tr>
			  <td align="right" ><b>&#1040;&#1076;&#1088;&#1077;&#1089;&#1089;:</b></td>
			  <td align="left" ><input class="text" style="width:<?=$big_size?>" type="text" value="<?=($edit_item['address_ru'])?>" name="address_ru" /></td>
			  <td align="left"><div align="right"><b>Address:</b></div></td>
			  <td align="left"><div align="left">
			    <input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['address_en']?>" name="address_en" />
			    </div></td>
			  <td align="left"><div align="right"><b>Адрес_it:</b> </div></td>
			  <td align="left"><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['address_it']?>" name="address_it" /></td>
			</tr>
			<tr>
			  <td align="right" ><b>A-Z ru:</b></td> 
			  <td align="left" ><input class="text" style="width:<?=$big_size?>" type="text" value="<?=($edit_item['az_ru'])?>" name="az_ru" /></td>
			  <td align="left"><div align="right"><b>A-Z en:</b></div></td>
			  <td align="left"><div align="left">
			    <input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['az_en']?>" name="az_en" />
			    </div>
			  </td>
			</tr>			
			<tr>
			  <td align="right" ><b>&#1053;&#1072;&#1079;&#1074;&#1072;&#1085;&#1080;&#1077; &#1089;&#1090;&#1088;&#1072;&#1085;&#1080;&#1094;&#1099;: </b></td>
			  <td align="left" ><input class="text" style="width:<?=$big_size?>" type="text" value='<?=($edit_item['page_title_ru'])?>' name="page_title_ru" /></td>
			  <td align="left"><div align="right"><b>Page Title: </b></div></td>
			  <td align="left"><div align="left">
			    <input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['page_title_en']?>' name="page_title_en" />
			    </div></td>
			  <td align="left"><div align="right"><b>Title_it:</b> </div></td>
			  <td align="left"><input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['page_title_it']?>' name="page_title_it" /></td>
			  </tr>
			<tr>
			  <td align="right" ><b>&#1050;&#1083;&#1102;&#1095;&#1077;&#1074;&#1099;&#1077; &#1089;&#1083;&#1086;&#1074;&#1072;: </b></td>
				<td align="left" >
					<input class="text meta_keywords_ru" style="width:<?=$big_size?>" type="text" value='<?=($edit_item['meta_keywords_ru'])?>' name="meta_keywords_ru" />
					Characters :<span class="meta_keywords_ru_count"><?=strlen($edit_item['meta_keywords_ru'])?></span>
				</td>				
				<td align="left"><div align="right"><b>Keywords:</b></div></td>
				<td align="left"><div align="left">
				  <input class="text meta_keywords_en" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['meta_keywords_en']?>' name="meta_keywords_en" />
				  Characters :<span class="meta_keywords_en_count"><?=strlen($edit_item['meta_keywords_en'])?></span>
			    </div></td>				
				<td align="left"><div align="right"><b>Keywords_it:</b> </div></td>
				<td align="left"><input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['meta_keywords_it']?>' name="meta_keywords_it" /></td>
			</tr>
			
			<tr>
			  <td align="right" ><b>&#1054;&#1087;&#1080;&#1089;&#1072;&#1085;&#1080;&#1077;:</b></td>
			  <td align="left" >
				<input class="text meta_description_ru" style="width:<?=$big_size?>"  type="text" value='<?=($edit_item['meta_description_ru'])?>' name="meta_description_ru" />
				Characters :<span class="meta_description_ru_count"><?=strlen($edit_item['meta_description_ru'])?></span>
			  </td>
			  <td align="left"><div align="right"><b>Description:</b></div></td>
			  <td align="left"><div align="left">
			    <input class="text meta_description_en" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['meta_description_en']?>' name="meta_description_en" />
				Characters :<span class="meta_description_en_count"><?=strlen($edit_item['meta_description_en'])?></span>
			    </div></td>
			  <td align="left"><div align="right"><b>Description_it:</b></div></td>
			  <td align="left"><input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['meta_description_it']?>' name="meta_description_it" /></td>
			</tr>
			<tr>
			  <td align="right" ><b>Property name ru:</b></td>
			  <td align="left" ><input class="text" style="width:<?=$big_size?>" type="text" value="<?=stripslashes($edit_item['name2_ru'])?>" name="name2_ru" /></td>
			  <td align="left"><div align="right"><b>Property name en:</b></div></td>
			  <td align="left"><div align="left">
			    <input class="text" style="width:<?=$big_size?>" type="text" value="<?=stripslashes($edit_item['name2_en'])?>" name="name2_en" />
			    </div></td>
			  <td align="left"><div align="right"><b>Property name it:</b></div></td>
			  <td align="left"><input class="text" style="width:<?=$big_size?>" type="text" value="<?=stripslashes($edit_item['name2_it'])?>" name="name2_it" /></td>
			</tr>
	
			<tr>
			  <td align="right" ><b>Address glemus ru:</b></td>
			  <td align="left" ><input class="text" style="width:<?=$big_size?>" type="text" value='<?=($edit_item['address_glemus_ru'])?>' name="address_glemus_ru" /></td>
			  <td align="left"><div align="right"><b>Address glemus en:</b></div></td>
			  <td align="left"><div align="left">
			    <input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['address_glemus_en']?>' name="address_glemus_en" />
			    </div></td>
			  <td align="left"><div align="right"><b>Address glemus it:</b></div></td>
			  <td align="left"><input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['address_glemus_it']?>' name="address_glemus_it" /></td>
			</tr>
			<tr>
			  <td align="right" ><b>Comments ru on Glemus:</b></td>
			  <td align="left" >
				<textarea name="comments_ru" style="width:300px" rows="4"><?=($edit_item['comments_ru'])?></textarea>
			  </td>
			  <td align="left"><div align="right"><b>Comments on Glemus:</b></div></td>
			  <td align="left"><div align="left">
				<textarea name="comments_en" style="width:300px" rows="4"><?=($edit_item['comments_en'])?></textarea>
			    </div>
				</td>
			  <td align="left"><div align="right"><b>Comments it on Glemus:</b></div></td>
			  <td align="left"><textarea name="comments_it" style="width:300px" rows="4"><?=($edit_item['comments_it'])?></textarea>
			  </td>
			</tr>	
			<tr>
			  <td align="right" ><b>Agent Notes ru on Glemus:</b></td>
			  <td align="left" >
				<textarea name="agent_note_ru" style="width:300px" rows="4"><?=($edit_item['agent_note_ru'])?></textarea>
			  </td>
			  <td align="left"><div align="right"><b>Agent Notes on Glemus:</b></div></td>
			  <td align="left"><div align="left">
				<textarea name="agent_note_en" style="width:300px" rows="4"><?=($edit_item['agent_note_en'])?></textarea>
			    </div>
				</td>
			  <td align="left"><div align="right"><b>Agent Notes it on Glemus:</b></div></td>
			  <td align="left"><textarea name="agent_note_it" style="width:300px" rows="4"><?=($edit_item['agent_note_it'])?></textarea>
			  </td>
			</tr>
			<tr>
			  <td align="right" ><b>Sharing title glemus ru:</b></td>
			  <td align="left" ><input class="text" style="width:<?=$big_size?>" type="text" value='<?=($edit_item['sharing_title_ru'])?>' name="sharing_title_ru" /></td>
			  <td align="left"><div align="right"><b>Sharing title glemus en:</b></div></td>
			  <td align="left"><div align="left">
			    <input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['sharing_title_en']?>' name="sharing_title_en" />
			    </div></td>
			  <td align="left"><div align="right"><b>Sharing title glemus it:</b></div></td>
			  <td align="left"><input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['sharing_title_it']?>' name="sharing_title_it" /></td>
			</tr>			
			<tr>
			  <td align="right" ><b>Sharing Description ru on Glemus:</b></td>
			  <td align="left" >
				<textarea name="sharing_text_ru" style="width:300px" rows="4"><?=($edit_item['sharing_text_ru'])?></textarea>
			  </td>
			  <td align="left"><div align="right"><b>Sharing Description on Glemus:</b></div></td>
			  <td align="left"><div align="left">
				<textarea name="sharing_text_en" style="width:300px" rows="4"><?=($edit_item['sharing_text_en'])?></textarea>
			    </div>
				</td>
			  <td align="left"><div align="right"><b>Sharing Description it on Glemus:</b></div></td>
			  <td align="left"><textarea name="sharing_text_it" style="width:300px" rows="4"><?=($edit_item['sharing_text_it'])?></textarea>
			  </td>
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
<!------- Description ------ END -->

<!------- PROMOTIE ------ START -->
<tr>
	<td align="left" colspan="10">
	 <div align="center">
	  
	  <h3>
	    <strong><em>ЛЕТНИЙ ТАРИФ
		</em><strong> </strong></h3>
	  
	</div>
	  <table  width="100%" border="0" align="left" cellPadding=2 cellSpacing="1" bgcolor="#FFF2F2" class="table2">
			<tr>
			  <td align="right" width="10%"><div align="right"><b>Enable Season Price</b></div></td>
              <td align="left" width="2%" >
			    <div align="right">
				
                 <input type="checkbox" name="summer_price"  value="0"  <?=(($edit_item['summer_price']!='1')?'checked="checked"' :"")?> />
                </div>
			  </td>			
			  <td width="12%" align="right" ><b>Цена за месяц</b></td>
			  <td width="22%" align="left" ><input class="text" style="width:<?=$big_size?>" type="text" value="<?=($edit_item['mprice_new'])?>" 
			  name="mprice_new" /></td>
			 
			  <td align="right" ><b>Цена за сутки:</b></td>
			  <td align="left" >
			  <input class="text" style="width:<?=$big_size?>" type="text" value="<?=($edit_item['h24price_new'])?>" name="h24price_new" /></td>
			
			  <td align="right" ><b>Цена за неделю: </b></td>
			  <td align="left" ><input class="text" style="width:<?=$big_size?>" type="text" value='<?=($edit_item['wprice_new'])?>' name="wprice_new" /></td>
		  </tr>
			
			</tr>
		</table>
	</td>
</tr>
<tr>
	<td align="left" colspan="10">
	
	  <table  width="100%" border="0" align="left" cellPadding=2 cellSpacing="1" bgcolor="#FFF2F2" class="table2">
			<tr>
			  <td align="right" width="10%"><div align="right"></div></td>
              <td align="left" width="2%" >
			    <div align="right">
				
              
                </div>
			  </td>			
			  <td width="12%" align="right" ><b> Русский Text:</b></td>
			  <td width="22%" align="left" >
<textarea name="season_text_ru"style="width:300px" rows="4"><?=($edit_item['season_text_ru'])?></textarea>
</td>
			 
			  <td align="right" ><b> English Text:</b></td>
			  <td align="left" >
<textarea name="season_text_en"style="width:300px" rows="4"><?=($edit_item['season_text_en'])?></textarea>
			   </td>
			
			  <td align="right" ><b> Italiano Text: </b></td>
 <td align="left" ><textarea name="season_text_it"style="width:300px" rows="4"><?=($edit_item['season_text_it'])?></textarea>			  <td align="left" >
</td>
		  </tr>
			
			</tr>
		</table>
	</td>
</tr>
<!------- PROMOTIE ------ END -->
<!------- Facilities ------ START -->
<tr>
	<td align="left" colspan="10"><div align="center">
<style type="text/css">
  .dopInfo b{ font-size:10px;}
  </style>
      
	 
	  <h3><br>
	    <strong><em>&#1054;&#1073;&#1086;&#1088;&#1091;&#1076;&#1086;&#1074;&#1072;&#1085;&#1080;&#1077; &#1080; &#1059;&#1076;&#1086;&#1073;&#1089;&#1090;&#1074;&#1072;</em></strong><strong> </strong></h3>
	  <p> 
	    </p>
	</div>
	  <table  width="100%" border="0" align="left" cellPadding=2 cellSpacing="1" bgcolor="#E8FFFF" class="table2">
			<tr align="center" valign="middle">
              <td align="right" > <div align="right"><b>Микров. печь</b></div></td>
			  <td align="left" ><div align="left">
			    <select name="microwave" style="width:<?=$small_size?>">
			      <? foreach($yes_no_list as $k=>$yes_no_item) { ?>
			      <option value="<?=$k?>" <?=(($k==$edit_item['microwave'])?"selected":"")?>>
			        <?=$yes_no_item?>
			        </option>
			      <? } ?>
			      </select>
			  </div></td>
			  <td align="left"><div align="right"><b>Отоп. система</b></div></td>
			  <td align="left"><div align="left"><b>
			    <select name="heatsys" style="width:<?=$small_size?>">
			      <? foreach($heatsys_list as $k=>$heatsys_item) { ?>
			      <option value="<?=$k?>" <?=(($k==$edit_item['heatsys'])?"selected":"")?>>
			        <?=($heatsys_item['title_ru'])?>
			        </option>
			      <? } ?>
			      </select>
			  </b></div></td>

            </tr>
            <tr align="center" valign="middle">
              <td align="right" > <div align="right"><b>DVD проигрыватель</b></div></td>
			  <td align="left" ><div align="left">
			    <select name="cd" style="width:<?=$small_size?>">
			      <? foreach($yes_no_list as $k=>$yes_no_item) { ?>
			      <option value="<?=$k?>" <?=(($k==$edit_item['cd'])?"selected":"")?>>
			        <?=$yes_no_item?>
			        </option>
			      <? } ?>
			      </select>
			  </div></td>
			  <td align="left"><div align="right"><b>Кондиционер</b></div></td>
			  <td align="left"><div align="left">
			    <select name="aircond" style="width:<?=$small_size?>">
			      <? foreach($yes_no_list as $k=>$yes_no_item) { ?>
			      <option value="<?=$k?>" <?=(($k==$edit_item['aircond'])?"selected":"")?>>
			        <?=$yes_no_item?>
			        </option>
			      <? } ?>
			      </select>
			  </div></td>
			  <td align="left"><div align="right"><b>Кух принад.</b></div></td>
			  <td align="left"><div align="left">
			    <select name="cookbatt" style="width:<?=$small_size?>">
			      <? foreach($yes_no_list as $k=>$yes_no_item) { ?>
			      <option value="<?=$k?>" <?=(($k==$edit_item['cookbatt'])?"selected":"")?>>
			        <?=$yes_no_item?>
			        </option>
			      <? } ?>
			      </select>
			  </div></td>
            </tr>
            <tr align="center" valign="middle">
              <td align="right" > <div align="right"><b>Наличие мебели</b></div></td>
			  <td align="left" ><div align="left">
			    <select name="furniture" style="width:<?=$small_size?>">
			      <? foreach($yes_no_list_funiture as $k=>$yes_no_item) { ?>
			      <option value="<?=$k?>" <?=(($k==$edit_item['furniture'])?"selected":"")?>>
			        <?=$yes_no_item?>
			        </option>
			      <? } ?>
			      </select>
			  </div></td>
			  <td align="left"><div align="right"><b>Телевидение</b></div></td>
			  <td align="left"><div align="left">
			    <select name="tv" style="width:<?=$small_size?>">
			      <? foreach($tv_list as $k=>$tv_item) { ?>
			      <option value="<?=$k?>" <?=(($k==$edit_item['tv'])?"selected":"")?>>
			        <?=($tv_item['title_ru'])?>
			        </option>
			      <? } ?>
			      </select>
			  </div></td>
			  <td align="left"><div align="right"><b>Холодильник</b></div></td>
			  <td align="left"><div align="left">
			    <select name="refrigerator" style="width:<?=$small_size?>">
			      <? foreach($yes_no_list as $k=>$yes_no_item) { ?>
			      <option value="<?=$k?>" <?=(($k==$edit_item['refrigerator'])?"selected":"")?>>
			        <?=$yes_no_item?>
			        </option>
			      <? } ?>
			      </select>
			  </div></td>			  
            </tr>
            <tr align="center" valign="middle">
              <td align="right" > <div align="right"><b>Интернет</b></div></td>
			  <td align="left" ><div align="left">
			    <select name="internet" style="width:<?=$small_size?>">
			      <? foreach($internet_list as $k=>$internet_item) { ?>
			      <option value="<?=$k?>" <?=(($k==$edit_item['internet'])?"selected":"")?>>
			        <?=($internet_item['title_ru'])?>
			        </option>
			      <? } ?>
			      </select>
			  </div></td>
			  <td align="left"><div align="right"><b>Посудомоечная машина</b></div></td>
			  <td align="left"><div align="left">
			    <select name="whashmash" style="width:<?=$small_size?>">
			      <? foreach($yes_no_list as $k=>$yes_no_item) { ?>
			      <option value="<?=$k?>" <?=(($k==$edit_item['whashmash'])?"selected":"")?>>
			        <?=$yes_no_item?>
			        </option>
			      <? } ?>
			      </select>
			  </div>
			  </td>
			  <!--
			  <td align="left"><div align="right"><b>Furnishing </b></div></td>
			  <td align="left"><div align="left">
			    <select name="furnishing" style="width:<?=$small_size?>">
			      <? foreach($yes_no_list_furnishing as $k=>$yes_no_item) { ?>
			      <option value="<?=$k?>" <?=(($k==$edit_item['furnishing'])?"selected":"")?>>
			        <?=$yes_no_item?>
			        </option>
			      <? } ?>
			      </select>
			  </div>
			  </td>
			  -->
            </tr>
            <tr align="center" valign="middle">
              <td colspan="6" align="right" ><div align="center">
                <hr />
              </div></td>
              </tr>
			  
            <tr align="center" valign="middle">			
              <td align="left"><div align="right"><b>&#1046;&#1080;&#1083;&#1072;&#1103; &#1087;&#1083;&#1086;&#1097;&#1072;&#1076;&#1100;</b> <br />
              </div>
			  </td>
              <td align="left"><div align="left">
                <input class="text" style="width:<?=$small_size?>" type="text" value="<?=$edit_item['livspace']?>" name="livspace" />
              </div>
			  </td>  
              <td align="right" ><div align="right"><b>Кол-во комнат</b></div></td>
              <td align="left" ><div align="left">
                <input class="text" style="width:<?=$small_size?>" type="text" value="<?=$edit_item['qrooms']?>" name="qrooms" />
               </div>
			  </td> 
              <td align="right" ><div align="right"><b>Кол-во спален</b></div></td>
              <td align="left" ><div align="left">
                <input class="text" style="width:<?=$small_size?>" type="text" value="<?=$edit_item['num_dorm']?>" name="num_dorm" />
               </div>
			  </td>  
            </tr>
			
			<tr align="center" valign="middle">
			  <td align="right" ><div align="right"><b>Кол-во ванн</b></div></td>
              <td align="left" ><div align="left">
                <input class="text" style="width:<?=$small_size?>" type="text" value="<?=$edit_item['qbathrooms']?>" name="qbathrooms" />
              </div></td>				
			
              <td align="right" ><b>Кол-во туалетов</b></td>
              <td align="left" ><input class="text" style="width:<?=$small_size?>" type="text" value="<?=$edit_item['qtoilets']?>" name="qtoilets" /></td>
              <td align="right" ><div align="right"><b>Раскладных диванов</b></div></td>
              <td align="left" ><div align="left">
                <input type="text" class="text" style=" width:150px;" name="double_sofa_bed" value="<?=$edit_item['double_sofa_bed']?> "  />
              </div></td>
			</tr>  
			  
            <tr align="center" valign="middle">
              <td align="left"><div align="right"><b>Цена за месяц</b></div></td>
              <td align="left"><div align="left">
                <input class="text" style="width:<?=$small_size?>" type="text" value="<?=$edit_item['mprice']?>" name="mprice" />
              </div></td>
			  
              <td align="right" ><b>&#1050;&#1086;&#1083;-&#1074;&#1086; &#1073;&#1072;&#1083;&#1082;&#1086;&#1085;&#1086;&#1074;</b></td>
              <td align="left" ><input class="text" style="width:<?=$small_size?>" type="text" value="<?=$edit_item['qbalconies']?>" name="qbalconies" /></td>
			  
              <td align="left"><div align="right"><b>Цена за сутки</b><br />
              </div></td>
              <td align="left"><div align="left">
                <input class="text" style="width:<?=$small_size?>" type="text" value="<?=$edit_item['h24price']?>" name="h24price" />
              </div></td>
			  
            </tr>
            <tr align="center" valign="middle">			  
              <td align="left"><div align="right"><b>Макс. вместимость</b></div></td>
              <td align="left"><div align="left">
                <input type="text" class="text"  name="max_capacity" style=" width:150px;" value="<?=$edit_item['max_capacity']?>" />
              </div></td>
			  
              <td align="left"><div align="right"><b>Цена за неделю</b></div></td>
              <td align="left"><div align="left">
                <input class="text" style="width:<?=$small_size?>" type="text" value="<?=$edit_item['wprice']?>" name="wprice" />
              </div></td>
			  
              <td align="right" ><div align="right"><b>Двух-спальных кроватей</b></div></td>
              <td align="left" ><div align="left">
                <input type="text" name="double_beds"  class="text"  style=" width:150px;" value="<?=$edit_item['double_beds']?>" />
              </div></td>
            </tr>
            <tr align="center" valign="middle">			  
              <td align="left"><div align="right"><b>Total uloaded photos</b></div></td>
              <td align="left"><div align="left">
                <input type="text" class="text"  name="totalPhotos" style=" width:150px;" value="<?=$edit_item['totalPhotos']?>" />
              </div>
              </td>
            </tr>
            <tr align="center" valign="middle">
              <td align="right" >&nbsp;</td>
              <td align="left" >&nbsp;</td>
              <td align="left"><div align="right"></div></td>
              <td align="left"><div align="left"></div></td>
              <td align="left"><div align="right"></div></td>
              <td align="left"><div align="left"></div></td>
            </tr>
            <tr align="center" valign="middle">
              <td align="right" >&nbsp;</td>
              <td align="left" >&nbsp;</td>
              <td align="left"><div align="right"></div></td>
              <td colspan="3" align="left"><div align="right">
              <input type="checkbox" name="noindex" value="0"  <?=(($edit_item['noindex']!='1')?'checked="checked"' :"")?> />
              	
              	 No Index Seo
              	<? foreach($credit_cart_list as $credit_cart_item) { ?><input name="cart[<?=$credit_cart_item['id']?>]" type="checkbox" value="<?=$credit_cart_item['id']?>" <?=((in_array($credit_cart_item['id'],$credit_method_arr))?"checked":"")?>>
  <?=$credit_cart_item['title']?>  &nbsp;&nbsp;&nbsp;<? } ?>
              </div></td>
              </tr>
            <!-- end -->
            <tr align="center" valign="middle">
              <td colspan="6" align="right" ><div align="center">
                <div align="center">
                  <hr />
                </div>
              </div></td>
              </tr>
            <tr align="center" valign="middle">
              <td align="right" >&nbsp;</td>
              <td align="left" >&nbsp;</td>
              <td align="left">&nbsp;</td>
              <td align="left">&nbsp;</td>
              <td align="left">&nbsp;</td>
              <td align="left">&nbsp;</td>
            </tr>
            <tr align="center" valign="middle">
              <td align="right" ><div align="right">
                <input type="checkbox" name="qphone" value="0"  <?=(($edit_item['qphone']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left" ><div align="left"><b>Телефон</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qironboards" value="0"  <?=(($edit_item['qironboards']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Гладильная доска</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qKitchenutensils" value="0"  <?=(($edit_item['qKitchenutensils']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Кухонная посуда</b></div></td>
            </tr>
            <tr align="center" valign="middle">
              <td align="left"><div align="right">
                <input type="checkbox" name="qCoffee_maker" value="0"  <?=(($edit_item['qCoffee_maker']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Кофеварка</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qsafe" value="0"  <?=(($edit_item['qsafe']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Сейф</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qbedlinen" value="0"  <?=(($edit_item['qbedlinen']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Постельное белье</b></div></td>
            </tr>
            <tr align="center" valign="middle">
              <td align="right" ><div align="right">
                <input type="checkbox" name="qlift" value="0"  <?=(($edit_item['qlift']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left" ><div align="left"><b>Лифт</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qshowercabine" value="0"  <?=(($edit_item['qshowercabine']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left">
			  <div align="left"><b>Душевая кабина</b></div></td>
              <td align="left">
			  <div align="right">
                <input type="checkbox" name="qRadio" value="0"  <?=(($edit_item['qRadio']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Радио</b></div></td>
            </tr>
            <tr align="center" valign="middle">
              <td align="right" ><div align="right">
                <input type="checkbox" name="qpilisos" value="0"  <?=(($edit_item['qpilisos']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left" ><div align="left"><b>&#1055;&#1099;&#1083;&#1077;&#1089;&#1086;&#1089;</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qshowercabinehido" value="0"  <?=(($edit_item['qshowercabinehido']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><strong>&#1044;&#1091;&#1096;&#1077;&#1074;&#1072;&#1103; &#1082;&#1072;&#1073;&#1080;&#1085;&#1072; &#1089; &#1075;&#1080;&#1076;&#1088;&#1086;&#1084;&#1072;&#1089;&#1089;&#1072;&#1078;&#1077;&#1084;</strong></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qPlasma_TV" value="0"  <?=(($edit_item['qPlasma_TV']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Плазменный телевизор</b></div></td>
            </tr>
            <tr align="center" valign="middle">
              <td align="right" ><div align="right">
                <input type="checkbox" name="qiron" value="0"  <?=(($edit_item['qiron']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left" ><div align="left"><b>Утюг</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qRefrigerator" value="0"  <?=(($edit_item['qRefrigerator']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Холодильник</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qSimple_TV" value="0"  <?=(($edit_item['qSimple_TV']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><strong>&#1058;&#1077;&#1083;&#1077;&#1074;&#1080;&#1079;&#1086;&#1088;</strong></div></td>
            </tr>
            <tr align="center" valign="middle">
              <td align="right" ><div align="right">
                <input type="checkbox" name="qbathtub" value="0"  <?=(($edit_item['qbathtub']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left" ><div align="left"><b>Ванна</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qbathtubhidro" value="0"  <?=(($edit_item['qbathtubhidro']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Ванна с гидромассажем</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qwashingmashine" value="0"  <?=(($edit_item['qwashingmashine']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Стиральная машина</b></div></td>
            </tr>
            <tr align="center" valign="middle">
              <td align="right" ><div align="right">
                <input type="checkbox" name="qOven" value="0"  <?=(($edit_item['qOven']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left" ><div align="left"><b>Духовка</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qToaster" value="0"  <?=(($edit_item['qToaster']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Тостер</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qwashingmashinedrier" value="0"  <?=(($edit_item['qwashingmashinedrier']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>с сушкой</b></div></td>
            </tr>
            <tr align="center" valign="middle">
              <td align="right" ><div align="right">
                <input type="checkbox" name="qTerrace" value="0"  <?=(($edit_item['qTerrace']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left" ><div align="left"><b>Терасса</b></div></td>
              <td align="right" ><div align="right">
                <input type="checkbox" name="qSwimming_pool" value="0"  <?=(($edit_item['qSwimming_pool']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left" ><div align="left"><b>Бассейн</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qCard" value="0"  <?=(($edit_item['qCard']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Оплата картами</b></div></td>
            </tr>
            <tr align="center" valign="middle">
              <td align="right" ><div align="right">
                <input type="checkbox" name="qSecurity" value="0"  <?=(($edit_item['qSecurity']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left" ><div align="left"><b>Система безопасности</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qtowels" value="0"  <?=(($edit_item['qtowels']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>полотенца</b></div></td>
              <td align="left"><div align="right">
                <input type="checkbox" name="qhairdryer" value="0"  <?=(($edit_item['qhairdryer']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Фен</b></div></td>
            </tr>
            <tr align="center" valign="middle">			
              <td align="left"><div align="right">
                <input type="checkbox" name="qCoffee_press" value="0"  <?=(($edit_item['qCoffee_press']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Кофемолка</b></div></td>	
              <td align="left"><div align="right">
                <input type="checkbox" name="qElectric_kettle" value="0"  <?=(($edit_item['qElectric_kettle']!='1')?'checked="checked"' :"")?> />
              </div></td>
              <td align="left"><div align="left"><b>Электрический чайник</b></div></td>			  
			</tr>	
			<!-- new commodos -->
            <tr align="center" valign="middle">
              <td colspan="6" align="right" ><div align="center">
                <div align="center">
                  <hr />
                </div>
              </div></td>
             </tr>           
            <tr align="center" valign="middle">
              <td align="right" >
			  <div align="right">
                <input type="checkbox" name="q_wheelchair" value="0"  <?=(($edit_item['q_wheelchair']!='1')?'checked="checked"' :"")?> />
                </div>
			  </td>
              <td align="left" ><div align="left"><b>Wheelchair accessible</b></div></td>              
              <td align="left">
				  <div align="right">
					<input type="checkbox" name="qfire_place" value="0"  <?=(($edit_item['qfire_place']!='1')?'checked="checked"' :"")?> />
				  </div>
			  </td>
              <td align="left"><div align="left"><b>Fire place</b></div></td>
			  
              <td align="left">
				  <div align="right">
					<input type="checkbox" name="gym" value="0"  <?=(($edit_item['gym']!='1')?'checked="checked"' :"")?> />
				  </div>
			  </td>
              <td align="left"><div align="left"><b>Gym (within 1km)</b></div></td>			  
            </tr>
            <tr align="center" valign="middle">
              <td align="right" >
			  <div align="right">
                <input type="checkbox" name="open_balcony" value="0"  <?=(($edit_item['open_balcony']!='1')?'checked="checked"' :"")?> />
                </div>
			  </td>
              <td align="left" ><div align="left"><b>Open Balcony</b></div></td>                              
            </tr>			
			<!-- end new commodos -->		
			<!-- new, hot-->
            <tr align="center" valign="middle">
              <td colspan="6" align="right" ><div align="center">
                <div align="center">
                  <hr />
                </div>
              </div></td>
             </tr>			
            <tr align="center" valign="middle">
              <td align="right" >
			  <div align="right">
                <input type="checkbox" name="rented_on_glemus"  <?php if($edit_item['rented_on_glemus']==1) echo "checked=checked";?> value=1 />
                </div>
			  </td>
              <td align="left" ><div align="left"><b>Rented on Glemus</b></div></td>
              <td align="left">
				  <div align="right">
					<input type="checkbox" <?php if($edit_item['new_on_glemus']==1) echo "checked=checked";?> value=1 name="new_on_glemus"  >					
				  </div>
			  </td>
              <td align="left"><div align="left"><b>New on Glemus </b></div></td>
              <td align="left">
				  <div align="right">
					<input type="checkbox" <?php if($edit_item['hot_on_glemus']==1) echo "checked=checked";?> value=1 name="hot_on_glemus"  >
				  </div>
			  </td>
              <td align="left"><div align="left"><b>Hot offer</b></div></td>		  
            </tr>
            <tr align="center" valign="middle">
              <td align="right" >
			  <div align="right">
                <input type="checkbox" <?php if($edit_item['on_home_glemus']==1) echo "checked=checked";?> value=1 name="on_home_glemus"  >
                </div>
			  </td>
              <td align="left" ><div align="left"><b>Show on the home page</b></div></td>
			  
              <td align="left">
				  <div align="right">
					<input type="checkbox" <?php if($edit_item['popular_on_glemus']==1) echo "checked=checked";?> value=1 name="popular_on_glemus"  >					  
				  </div>
			  </td>
              <td align="left">
				<div align="left"><b>Most popular on Glemus	</b></div>
			  </td>
			  
              <td align="left">
				  <div align="right">
					<input type="checkbox" <?php if($edit_item['breakfast_delivery']==1) echo "checked=checked";?> value=1 name="breakfast_delivery"  >
				  </div>
			  </td>
              <td align="left"><div align="left"><b>Доставка завтрака</b></div></td>
			  
			<?php if($_GET['zona']=="first"){?>  
              <td align="left">
				  <div align="right">
					<input type="checkbox" <?php if($edit_item['on_home_banners']==1) echo "checked=checked";?> value=1 name="on_home_banners"  >					  
				  </div>
			  </td>
              <td align="left"><div align="left"><b>On main page First Choice Apartments </b></div></td>              
			<?php } ?>  

			<?php if($_GET['zona']=="city"){?>  
              <td align="left">
				  <div align="right">
					<input type="checkbox" <?php if($edit_item['on_home_banners']==1) echo "checked=checked";?> value=1 name="on_home_banners"  >					  
				  </div>
			  </td>
              <td align="left"><div align="left"><b>On main page City Spring Apartments </b></div></td>              
			<?php } ?> 
			
            </tr>			
			<!-- end new, hot popular-->
			
            <tr align="center" valign="middle">
              <td align="right" ><div align="right"></div></td>
			  <td align="left" ><div align="left"></div></td>
			  <td align="left"><div align="right"></div></td>
			  <td align="left"><div align="left"></div></td>
			  <td align="left"><div align="right"></div></td>
			  <td align="left"><div align="left"></div></td>
            </tr>
      </table>
    </td>
</tr>
<!------- Facilities ------ END -->



<tr>
<td colspan="10">
	<hr/>
</td>
</tr>

<!------- Description ------ Start -->
<tr>
	<td align="left" colspan="10"><div align="center">
	  <p><br />
	  </p>
<p> 
</p>
	</div>
	  <table  width="100%" border="0" align="left" cellPadding=2 cellSpacing="1" bgcolor="#FFF2F2" class="table2">
	    <tr align="center" valign="middle">
	      <td height="43" colspan="3" ><h3><strong><em>Описание и Дополнительная информация</em></strong></h3></td>
	      </tr>
	    <tr align="center" valign="middle">
	      <td height="43" >
		  
		  <h3><strong><em>Описание </em></strong></h3></td>
	      <td bgcolor="#FFFFFF"><h3>&nbsp;</h3></td>
	      <td>		  
		  <h3><strong><em>Дополнительная информация </em></strong></h3></td>
	      </tr>
	    <tr align="center" valign="middle">
	      <td colspan="3" ><hr /></td>
	      </tr>
	    <tr align="center" valign="middle">
	      <td height="43" >
<div align="center">
			    <p><span class="style1">English</span></p>
			    <p>
		   <?php $lang1="en";?>		
            <table class=table2 style="margin-left:128px;" >
			<tr>
			   <td align=right>
			    <b>Availability Data:</b>
			   </td>
			   <td>
			   <input type="text" id="liber_data" name="liber_data" value="<?php if($edit_item["liber_data"]) echo date('m.Y',strtotime($edit_item["liber_data"]))?>" style="width: 190px;" class="text">
			   </td>
			</tr>			
			<tr>
			   <td align=right>
			    <b>Availability :</b>
			   </td>
			   <td>
			   <input type="text" id="liber_<?=$lang1?>" name="liber_<?=$lang1?>" value="<?=($edit_item["liber_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			</tr>			
			  <tr>
			   <td align=right>
			    <b>Maximum capacity:</b>
			   </td>
			   <td>
			   <input type="text" name="max_cap_<?=$lang1?>" value="<?=$edit_item["max_cap_$lang1"]?>" style="width: 190px;" class="text">
			   </td>
			  </tr>
			 
			 <tr>
			   <td align=right>
			     <b>Payment:</b>
			   </td>
			   <td>
			     <input type="text" name="payment_<?=$lang1?>" value="<?=$edit_item["payment_$lang1"]?>" style="width: 190px;" class="text">
			   </td>
			 </tr>
		    
			<tr>
			   <td align=right>
			    <b>Minimum stay:</b>
			   </td>
			   <td>
			   <input type="text" name="min_sta_<?=$lang1?>" value="<?=$edit_item["min_sta_$lang1"]?>" style="width: 190px;" class="text">
			   </td>
			  </tr>
		    <tr>
			   <td align=right>
			    <b>Wheelchair accessible:</b>
			   </td>
			   <td>
			   <input type="text" name="wheel_<?=$lang1?>" value="<?=$edit_item["wheel_$lang1"]?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Pets accepted:</b>
			   </td>
			   <td>
			   <input type="text" name="pets_<?=$lang1?>" value="<?=$edit_item["pets_$lang1"]?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Parties allowed:</b>
			   </td>
			   <td>
			   <input type="text" name="parties_<?=$lang1?>" value="<?=$edit_item["parties_$lang1"]?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Check in time:</b>
			   </td>
			   <td>
			   <input type="text" name="check_in_<?=$lang1?>" value="<?=$edit_item["check_in_$lang1"]?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Check out time:</b>
			   </td>
			   <td>
			   <input type="text" name="check_out_<?=$lang1?>" value="<?=$edit_item["check_out_$lang1"]?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Pick up the keys:</b>
			   </td>
			   <td>
			   <input type="text" name="pick_up_<?=$lang1?>" value="<?=$edit_item["pick_up_$lang1"]?>" style="width: 190px;" class="text">
			   </td>
			  </tr>
			    <tr>
			   <td align=right valign=top>
			    <b>Utility costs + Internet:</b>
			   </td>
			   <td>
			    <input type="text" name="util_<?=$lang1?>"  style="width: 190px;" class="text" value="<?=$edit_item["util_$lang1"]?>" /><br />
				<input type="text" name="util1_<?=$lang1?>"  style="width: 190px;" class="text" value="<?=$edit_item["util1_$lang1"]?>" />
			   </td>
			  </tr>

		    <tr>
			   <td align=right valign=top>
			    <b>Cleaning: </b>
			   </td>
			   <td>
			    <input type="text" name="clean_<?=$lang1?>"  style="width: 190px;" class="text" value="<?=$edit_item["clean_$lang1"]?>" /><br />
				<input type="text" name="clean1_<?=$lang1?>"  style="width: 190px;" class="text" value="<?=$edit_item["clean1_$lang1"]?>" />
			   </td>
			  </tr>

	    <tr>
			   <td align=right>
			    <b>Tax:</b>
			   </td>
			   <td>
			   <input type="text" name="tax_<?=$lang1?>" value="<?=$edit_item["tax_$lang1"]?>" style="width: 190px;" class="text">
			   </td>
			  </tr>
		    <tr>
			   <td align=right valign=top>
			    <b>Parking availability:</b>
			   </td>
			   <td>
			    <input type="text" name="parking_<?=$lang1?>"  style="width: 190px;" class="text" value="<?=$edit_item["parking_$lang1"]?>" /><br />
			   </td>
			  </tr>
		    <tr>
			   <td align=right valign=top>
			    <b>Parking charges:</b>
			   </td>
			   <td>
			    <input type="text" name="parking_price_<?=$lang1?>"  style="width: 190px;" class="text" value="<?=$edit_item["parking_price_$lang1"]?>" /><br />
			   </td>
			  </tr>

		    <tr>
			   <td align=right valign=top>
			  
			   </td>
			   <td>
			    
			   </td>
			  </tr>

			  </table>
				
			<!--	
			      <textarea name="addinf_en" id="addinf_en" cols="45" rows="15"><?=$edit_item['addinf_en']?>
			      </textarea>
			-->   
             </p>
			    <p>&nbsp; </p>
              </div>
		  </td>
	      <td bgcolor="#FFFFFF"><div align="center" class="style1"><br />
	        </div></td>
	      <td><div align="center" class="style1">
	        <div align="center">
	          <p>&#1056;&#1091;&#1089;&#1089;&#1082;&#1080;&#1081;</p>
	          <?php $lang1="ru"?>
              <p>
             <table class=table2 >
			  <tr>
			   <td align=right>
			    <b>Готовность к заезду :</b>
			   </td>
			   <td>
			   <input type="text" id="liber_<?=$lang1?>" name="liber_<?=$lang1?>" value="<?=($edit_item["liber_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>
			  <tr>
			   <td align=right>
			    <b>Максимальная вместимость:</b>
			   </td>
			   <td>
			   <input type="text" name="max_cap_<?=$lang1?>" value="<?=($edit_item["max_cap_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>			  
			  <tr>
			   <td align=right>
			    <b>Оплата:</b>
			   </td>
			   <td>
			   <input type="text" name="payment_<?=$lang1?>" value="<?=($edit_item["payment_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>
		    <tr>
			   <td align=right>
			    <b>Минимальный срок проживания:</b>
			   </td>
			   <td>
			   <input type="text" name="min_sta_<?=$lang1?>" value="<?=($edit_item["min_sta_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>
		    <tr>
			   <td align=right>
			    <b>Возможность заезда на инвалидной коляске:</b>
			   </td>
			   <td>
			   <input type="text" name="wheel_<?=$lang1?>" value="<?=($edit_item["wheel_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Проживание с домашними животными:</b>
			   </td>
			   <td>
			   <input type="text" name="pets_<?=$lang1?>" value="<?=($edit_item["pets_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Проведение праздничных мероприятий:</b>
			   </td>
			   <td>
			   <input type="text" name="parties_<?=$lang1?>" value="<?=($edit_item["parties_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Время заезда:</b>
			   </td>
			   <td>
			   <input type="text" name="check_in_<?=$lang1?>" value="<?=($edit_item["check_in_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Время выезда:</b>
			   </td>
			   <td>
			   <input type="text" name="check_out_<?=$lang1?>" value="<?=($edit_item["check_out_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Передача ключей: </b>
			   </td>
			   <td>
			   <input type="text" name="pick_up_<?=$lang1?>" value="<?=($edit_item["pick_up_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>
			    <tr>
			   <td align=right valign=top>
			    <b>Коммунальные платежи + Интернет:</b>
			   </td>
			   <td>
			   <input type="text" name="util_<?=$lang1?>"  style="width: 190px;" value="<?=($edit_item["util_$lang1"])?>" class="text" ><br />
			   <input type="text" name="util1_<?=$lang1?>"  style="width: 190px;"value="<?=($edit_item["util1_$lang1"])?>" class="text" >
			   </td>
			  </tr>

		    <tr>
			   <td align=right valign=top>
			    <b>Уборка апартаментов: </b>
			   </td>
			   <td>
			    <input type="text" name="clean_<?=$lang1?>" style="width: 190px;" class="text" value="<?=($edit_item["clean_$lang1"])?>" ><br />
				<input type="text" name="clean1_<?=$lang1?>" style="width: 190px;" class="text" value="<?=($edit_item["clean1_$lang1"])?>" >
			   </td>
			  </tr>

	    <tr>
			   <td align=right>
			    <b>Налоги:</b>
			   </td>
			   <td>
			   <input type="text" name="tax_<?=$lang1?>" value="<?=($edit_item["tax_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		      <tr>
			   <td align=right valign=top>
					<b>Наличие парковки :</b>
			   </td>
			   <td>
					<input type="text" name="parking_<?=$lang1?>"  style="width: 190px;" class="text" value="<?=($edit_item["parking_$lang1"])?>" />
			   </td>
			  </tr>
			 
		      <tr>
			   <td align=right valign=top>
					<b>Стоимость парковки  :</b>
			   </td>
			   <td>
					<input type="text" name="parking_price_ru"  style="width: 190px;" class="text" value="<?=($edit_item["parking_price_ru"])?>" />
			   </td>
			  </tr>			 


			  </table>
			  <!--  	          
			  <textarea name="addinf_ru" id="addinf_ru" cols="45" rows="15"> <?=$edit_item["addinf_$lang1"]?>
	            </textarea>
			-->	
	          </p>
	          <p>	            <br />
	            </p>
            </div>
	      </div></td>
	      </tr>
			<tr align="center" valign="middle">
			  <td colspan="3" align="center" ><hr /></td>
			  </tr>
			<tr align="center" valign="middle">
			  <td align="right" >
				<!-- start map -->				  
				  <div align="center">
					<p class="style1" style='font-size:16px;font-weight:bold;' >Карта Google :</p>
					<p class="style1">				
						<script type="text/javascript" src="/include/js/jquery.js"></script>
						<script type="text/javascript" src="http://maps.google.com/maps/api/js?sensor=false"></script>

						   <?php 
						 
						 if(!$edit_item['map_x'] || !$edit_item['map_y'])
						  {
									
						   if($zona=="first") 
							 {
									$lat = 47.0113;
									$lng = 28.8434;
							}	
							else 
							{
									$lat = 47.0197;
									$lng = 28.8196;
							}	 

						 
						 }
						  else 
						  {
							$lat = $edit_item['map_x'];
							$lng = $edit_item['map_y'];
						  }
						  ?>

						<script type="text/javascript">
						$(function() {

									 
							var myLatLng = new google.maps.LatLng(<?=$lat?>, <?=$lng?>);
								MYMAP.init('#map_canvas', myLatLng, 25);
							
							
						  
						});

							



						var MYMAP = {
						  map: null,
							bounds: null
						}

						MYMAP.init = function(selector, latLng, zoom) {
							var myOptions = 
								{
								zoom:15,
								center: latLng,
								mapTypeId: google.maps.MapTypeId.ROADMAP
								}
							
							this.map = new google.maps.Map($(selector)[0], myOptions);
							this.bounds = new google.maps.LatLngBounds();
								

							var lat='<?=$lat?>'
							var lng='<?=$lng?>'
							
							var point = new google.maps.LatLng(parseFloat(lat),parseFloat(lng));
									
									// extend the bounds to include the new point
									MYMAP.bounds.extend(point);
									
									var marker = new google.maps.Marker({
										position: point,
										map: MYMAP.map,
										draggable: true
									});
									
									var infoWindow = new google.maps.InfoWindow();
									var html=lat+" / "+lng;
									google.maps.event.addListener(marker, 'click', function() {
										var coord=marker.position;
										$("#coord").val(coord);
									});
									
									google.maps.event.addListener(marker, "dragend", function() {
										var coord=marker.position;
										$("#coord").val(coord);
									});

									
									//MYMAP.map.fitBounds(MYMAP.bounds);
							
						}
							
						 
						</script>
						<div style="width:500px; height:400px;margin-bottom:20px;" id="map_canvas"></div> 
						 <input type="hidden" name="coord" id="coord" />
				  </div>

					</p>
				  </div>			
				<!-- end start map -->			  
			  </td>
			  <td align="left" bgcolor="#FFFFFF">&nbsp;</td>
			  <td align="left"><div align="center">
			    <p><span class="style1">Italiano</span></p>
			    <p>
		   <?php $lang1="it";?>		
            <table class=table2 style="margin-left:128px;" >
			
			 <tr>
			   <td align=right>
			    <b>Availability :</b>
			   </td>
			   <td>
					<input type="text" id="liber_<?=$lang1?>" name="liber_<?=$lang1?>" value="<?=($edit_item["liber_$lang1"])?>" style="width: 190px;" class="text">

					
			   </td>
			</tr>	
			
			  <tr>
			   <td align=right>
			    <b>Capienza  massima:</b>
			   </td>
			   <td>
			   <?php
			   $string=htmlspecialchars_decode($edit_item["max_cap_$lang1"]);
			   ?>
			   <input type="text" name="max_cap_<?=$lang1?>" value="<?php echo $string;?>" style="width: 190px;" class="text">
			   </td>
			  </tr>
			  
			<tr>
			   <td align=right>
			    <b>Saldo:</b>
			   </td>
			   <td>
			   <?php
			   $string=htmlspecialchars_decode($edit_item["payment_$lang1"]);
			   ?>
			   <input type="text" name="payment_<?=$lang1?>" value="<?php echo $string;?>" style="width: 190px;" class="text">
			   </td>
			</tr>
			  
		    <tr>
			   <td align=right>
			    <b>Permanenza minima:</b>
			   </td>
			   <td>
			   <input type="text" name="min_sta_<?=$lang1?>" value="<?=htmlspecialchars_decode($edit_item["min_sta_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>
		    <tr>
			   <td align=right>
			    <b>Accessibile carrozzella:</b>
			   </td>
			   <td>
			   <input type="text" name="wheel_<?=$lang1?>" value="<?=htmlspecialchars_decode($edit_item["wheel_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Si accettano animali:</b>
			   </td>
			   <td>
			   <input type="text" name="pets_<?=$lang1?>" value="<?=htmlspecialchars_decode($edit_item["pets_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Feste consentite:</b>
			   </td>
			   <td>
			   <input type="text" name="parties_<?=$lang1?>" value="<?=htmlspecialchars_decode($edit_item["parties_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Orario ingresso:</b>
			   </td>
			   <td>
			   <input type="text" name="check_in_<?=$lang1?>" value="<?=htmlspecialchars_decode($edit_item["check_in_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Orario uscita:</b>
			   </td>
			   <td>
			   <input type="text" name="check_out_<?=$lang1?>" value="<?=htmlspecialchars_decode($edit_item["check_out_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right>
			    <b>Ritirare le chiavi:</b>
			   </td>
			   <td>
			   <input type="text" name="pick_up_<?=$lang1?>" value="<?=htmlspecialchars_decode($edit_item["pick_up_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>
			    <tr>
			   <td align=right valign=top>
			    <b>Costi delle utenze + internet:</b>
			   </td>
			   <td>
			    <input type="text" name="util_<?=$lang1?>"  style="width: 190px;" class="text" value="<?=htmlspecialchars_decode($edit_item["util_$lang1"])?>" /><br />
				<input type="text" name="util1_<?=$lang1?>"  style="width: 190px;" class="text" value="<?=htmlspecialchars_decode($edit_item["util1_$lang1"])?>" />
			   </td>
			  </tr>

		    <tr>
			   <td align=right valign=top>
			    <b>Pulizia: </b>
			   </td>
			   <td>
			    <input type="text" name="clean_<?=$lang1?>"  style="width: 190px;" class="text" value="<?=htmlspecialchars_decode($edit_item["clean_$lang1"])?>" /><br />
				<input type="text" name="clean1_<?=$lang1?>"  style="width: 190px;" class="text" value="<?=htmlspecialchars_decode($edit_item["clean1_$lang1"])?>" />
			   </td>
			  </tr>

	    <tr>
			   <td align=right>
			    <b>Tasse:</b>
			   </td>
			   <td>
			    <input type="text" name="tax_<?=$lang1?>" value="<?=htmlspecialchars_decode($edit_item["tax_$lang1"])?>" style="width: 190px;" class="text">
			   </td>
			  </tr>

		    <tr>
			   <td align=right valign=top>
			    <b>Parking availability:</b>
			   </td>
			   <td>
			    <input type="text" name="parking_<?=$lang1?>" style="width: 190px;" class="text" value="<?=htmlspecialchars_decode($edit_item["parking_$lang1"])?>" /><br />
				
			   </td>
			  </tr>
				<tr>
			   <td align=right valign=top>
			    <b>Parking charges:</b>
			   </td>
			   <td>
			    <input type="text" name="parking_price_<?=$lang1?>"  style="width: 190px;" class="text" value="<?=$edit_item["parking_price_$lang1"]?>" /><br />
			   </td>
			  </tr>			  


			  </table>
				
				<!--
			      <textarea name="addinf_it" id="addinf_it" cols="45" rows="15"><?=htmlspecialchars_decode($edit_item['addinf_it'])?>
			      </textarea>
				 --> 
			    </p>
			  </div></td>
			  </tr>
<!-- maps by Spy -->
		<tr align="center" valign="middle">
		
		</tr>

			  </table>
</td>
</tr>



<!------- Description ------ START -->
<tr>
	<td align="left" colspan="10"><div align="center">
	  <p><br />
	    </p>
	  <h3><br />
	    <strong><em>&#1048;&#1079;&#1086;&#1073;&#1088;&#1072;&#1078;&#1077;&#1085;&#1080;&#1103;</em></strong><em><strong></strong></em><strong> </strong></h3>
	  <p> 
	    </p>
	</div>
	  <table  width="100%" border="0" align="left" cellPadding=2 cellSpacing="1" bgcolor="#E8FFFF" class="table2">

<tr align="center" valign="middle">              
 <td colspan="6" align="right">
            
<table border="0" width="100%" class="table2">
	<tbody>
	<tr>
    	<td colspan="5" align="right"><hr></td>
    </tr>
<!--	
	<tr>
	  <td rowspan="3" valign="middle"><div align="left"><b>
	    Фото Glemus	  </b>
	              <br>
				  <b>220px pe 170px</b>	
		  <?php
		  	$f=$picture_path.$edit_item['id']."_g.jpg";
	        $f_e=file_exists($f);
		  ?>
	      <? if ($f_e) { ?>
          <br />
          <br />
          <img src="<?=$f?>" width="50" /><br />
          <a href="<?=$page_item."&id=".$id."&del_fotog=g"?>" >Delete</a><br />		  
          <br />          
          <? } ?>
		  
          <br>          
          	  </div></td>
	  <td  align="left" ><div align="left"><input type="file" name="picture_g"></div></td>
	  <td></td>



	  <td align="right"></td>
	  <td align="left">       
      </td>
	</tr>
-->	  
	  
	<tr>
	  <td>
	   <div align="right">     
	    </div>
      </td>
	  <td>
     </td
      <td align="right"></td>
	  <td>
      </td>    
	  </tr>
	<tr>
	  	<td>&nbsp;</td>
	  	<td>&nbsp;</td>      
	  	<td align="right"></td>
		<td>     
        </td>
    </tr>
   
</tbody></table>
              
  </td>
</tr>	
			
			  
			<tr align="center" valign="middle">
			  <td colspan="6" align="center" ><hr /></td>
			  </tr>
             
<? for($i=1;$i<=21;$i++) {
    if($i==8) $i++;
	$f=$picture_path.$edit_item['id']."_".$i."l.jpg";
	$f_e=file_exists($f);
    
	$half=ceil($i/2)*2;

if ($half<>$i) { echo '<tr align="center" valign="middle">';}
	?>              

			                  <td colspan="6" align="right" >
            
<table border="0" width="100%" class="table2">
	<tr>
	  <td rowspan="3" valign="middle"><div align="left"><b>
	    <?

     if($i>8) $j = $i -1;else $j = $i ;
	 echo '&#1060;&#1086;&#1090;&#1086; '.$j;?>
	  </b>
	    <? if ($f_e) { ?>
          <br />
          <br />
          <img src="<?=$f?>" width="50" /><br />
		  <div style="width:60px;margin-top:5px;" >
			  <a style="float:left"  href="<?=$page_item."&id=".$id."&del_foto=".$i?>" >Delete</a>
			  <input type="checkbox" style="float:left"  name="delete[]" value="<?=$i?>" >
		  </div>	  
          <br />          
          <? } ?>
	  </div></td>
	  <td><div align="right">Photo
	  	    </div></td>
	  <td><input type="file" name="picture_<?=$i?>_b" /></td>



	  <td align="right">&#1053;&#1072;&#1079;&#1074;&#1072;&#1085;&#1080;&#1077; &#1092;&#1086;&#1090;&#1086;
<?php  if($i>8) $j = $i -1;else $j = $i ;echo $j?> (&#1088;&#1091;&#1089;)</td>
	  <td align="left">        
        <input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['ph'.$i.'title_ru']?>" name="ph<?=$i?>title_ru2" />

      
      </td>
	  </tr>
	<tr>
	  <td>
	  <div align="right">
			       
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
    <tr>
    	<td colspan="5" align="right" ><hr /></td>
    </tr>
</table>
              
              </td>
			</tr>

<?	} ?>
<!-- planul -->
<tr><td align="right" colspan="6">
            
<table width="100%" border="0" class="table2">
	<tbody><tr>
	  <td valign="middle" rowspan="3"><div align="left"><b>
	    Foto Plan  </b>
	      
		  <?php
		  	$f=$picture_path.$edit_item['id']."_8b.jpg";
	        $f_e=file_exists($f);
		  ?>

	    <? if ($f_e) { ?>
          <br />
          <br />
          <img src="<?=$f?>" width="50" /><br />          
		  <div style="width:60px;margin-top:5px;" >			 
			   <a style="float:left"  href="<?=$page_item."&id=".$id."&del_foto=8"?>" >Delete</a>
			  <input type="checkbox" style="float:left"  name="delete[]" value="8" >
		  </div>		  
          <br />          
          <? } ?>

		  
          	  </div></td>
	  <td></td>
	  <td></td>

      
      
	  </tr>
	<tr>
	  <td><div align="right">
        Foto
	   <br> max 1MB	    </div>
      </td>
	  <td>
      	<input type="file" name="picture_8_b"> 
      	</td>
	  
      
	  </tr>
	<tr>
	  	<td>&nbsp;</td>
	  	<td>&nbsp;</td>
        
        
    </tr>
    <tr>
    	<td align="right" colspan="5"><hr></td>
    </tr>
</tbody></table>
              
              </td>
			</tr>
			
<!-- end planul -->			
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

</table>
	</form>
					
<script type="text/javascript" src="/include/js/datepicker/jquery.js"></script>
<script type="text/javascript" src="/include/js/datepicker/jquery-ui.js"></script>
<script>
$(document).ready(function(){ 
	$( "#liber_data" ).datepicker({ dateFormat: "mm.yy" });	
	$('.meta_description_en').keyup(function() {
		$('.meta_description_en_count').text( this.value.replace(/{.*}/g, '').length );
	});	
	$('.meta_description_ru').keyup(function() {
		$('.meta_description_ru_count').text( this.value.replace(/{.*}/g, '').length );
	});	
	$('.meta_keywords_en').keyup(function() {
		$('.meta_keywords_en_count').text( this.value.replace(/{.*}/g, '').length );
	});	
	$('.meta_keywords_ru').keyup(function() {
		$('.meta_keywords_ru_count').text( this.value.replace(/{.*}/g, '').length );
	});	
});	
</script>