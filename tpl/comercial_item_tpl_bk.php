

<TABLE cellSpacing="0" cellPadding="0" align="left" width="100%" border="0" class="" >
	<form name="TableAddSave" action="" method="post" enctype="multipart/form-data" name="salon" id="salon">
	<tr>
		<td valign="top"  width="100%">
			<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
				<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"></td></tr>

				
<tr>
  <td align="left"><b>Название объекта ru:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['name_ru']?>" name="name_ru"  > </td>
  <td align="left"><b>Название объекта английская версия:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['name_en']?>" name="name_en"  > </td>
  <td align="left"> <b>Цена:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['price']?>" name="price"  > </td> 
</tr>
<tr>
  <td align="left"><b>Keywords русская версия:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['meta_keywords_ru']?>" name="meta_keywords_ru"  > </td>
  <td align="left"><b>Keywords английская версия:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['meta_keywords_en']?>" name="meta_keywords_en"  > </td>    
  <td align="left"> <b>Тип</b> <br>  
  <!--
  <select name="type" style="width:<?=$small_size?>">
  -->
  <? /*
  $i=1;
  foreach($type_list as $k=>$type_item) { ?>
  <input type="checkbox"  <?php  if($edit_item['type1'] || $edit_item['type1'] || $edit_item['type1']) echo "checked=checked";?>" value='<?=$k?>' name='type<?=$i?>'  /> <?=$type_item?>
  <!--
  <option value="<?=$k?>"<?php if($k==$edit_item['type']) echo "selected"; ?> ?><?=$type_item?></option>
  -->
  <? 
  $i++;
  } 
  */
  //echo "t1".$edit_item['type1'];
  ?>
  <input type="checkbox"  <?php  if($edit_item['type1']==1) echo "checked=checked";?> value='1' name='type1'  />Retail 
  <input type="checkbox"  <?php  if($edit_item['type2']==2) echo "checked=checked";?> value='2' name='type2'  />Офис в офисном здании 
  <input type="checkbox"  <?php  if($edit_item['type3']==3) echo "checked=checked";?> value='3' name='type3'  />Офис в отдельном здании
  </td>
</tr>
<tr>
  <td align="left"><b>Title русская версия:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['page_title_ru']?>" name="page_title_ru"  > </td> 
  <td align="left"><b>Title английская версия:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['page_title_en']?>" name="page_title_en"  > </td>
  <td align="left"> <b>Offered spaces from:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['from']?>" name="from"  > sq.m. </td>
</tr>
<tr>
  <td align="left"><b>Description русская версия:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['meta_description_ru']?>" name="meta_description_ru"  > </td>
  <td align="left"><b>Description английская версия:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['meta_description_en']?>" name="meta_description_en"   > </td>
  <td align="left"><b>Offered spaces to:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['to']?>" name="to"  > sq.m. </td>
</tr>
<tr>  
  <td align="left"><b>Расположение русская версия:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['loc_ru']?>" name="loc_ru"  > </td>  
  <td align="left"><b>Расположение английская версия:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['loc_en']?>" name="loc_en"  > </td>  
  <td align="left"><b>Offered Fixed :</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['from_to']?>" name="from_to"  > sq.m. </td>
  <td></td>
</tr>
<tr>
  <td align="left"><b>Management fee русская версия:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['fee_ru']?>" name="fee_ru"  > </td>
  <td align="left"><b>Management fee английская версия:</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['fee_en']?>" name="fee_en"  > </td> 
  <td align="left"><input type="checkbox" <?php if($edit_item['s3']==1) echo "checked=checked";?>" value=1 name="s3"  > <b>100 - 200 m2:</b>&nbsp;&nbsp;&nbsp;<input type="checkbox" <?php if($edit_item['s4']==1) echo "checked=checked";?>" value=1 name="s4"  > <b>200 - 300 m2:</b></td>  
  <td></td>  
</tr>
<tr>
  <td align="left"><b>Availability :</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['disponibil_en']?>" name="disponibil_en"  > </td>
  <td align="left"><b>Наличие вакантных площадей :</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['disponibil_ru']?>" name="disponibil_ru"  > </td> 
  <td align="left"><input type="checkbox" <?php if($edit_item['s5']==1) echo "checked=checked";?>" value=1 name="s5"  > <b>over 300 m2:</b></td>    
  <td></td>  
</tr>
<tr>
  <td align="left"><b>Коммунальные услуги :</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['util_ru']?>" name="util_ru"  > </td>
  <td align="left"><b>Utilities  :</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['util_en']?>" name="util_en"  > </td> 
  <td align="left"><input type="checkbox" <?php if($edit_item['s1']==1) echo "checked=checked";?>" value=1 name="s1"  > <b> - 50 m2</b>&nbsp;&nbsp;&nbsp;<input type="checkbox" <?php if($edit_item['s2']==1) echo "checked=checked";?>" value=1 name="s2"  > <b>50 - 100 m2:</b></td>    
  <td></td>  
</tr>
<tr>
  <td align="left"><b>Url(without space):</b> <br><input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['url']?>" name="url"  > </td>    
			   <td align="left"   >
			     <b>New on Glemus:</b> <input type="checkbox" <?php if($edit_item['new_on_glemus']==1) echo "checked=checked";?>" value=1 name="new_on_glemus"  >
				 <br />	
			     <b>Hot offer on Glemus:</b> <input type="checkbox" <?php if($edit_item['hot_on_glemus']==1) echo "checked=checked";?>" value=1 name="hot_on_glemus"  >				 
			   </td>   
			   <td align="left"    ><b>Price (hot/new offert on glemus):</b> 
			    &nbsp;<input class="text" style="width:100px" type="text" value="<?=$edit_item['price_on_glemus']?>" name="price_on_glemus"  >
				<br />
			     <b style="margin-left:0px;" >Show on the home page:</b> <input type="checkbox" <?php if($edit_item['on_home_glemus']==1) echo "checked=checked";?>" value=1 name="on_home_glemus"  >				
			   </td>  
  <td></td>  
</tr>
			<tr>
			  <td align="left" ><b>Property name ru:</b>
			  <input class="text" style="width:<?=$big_size?>" type="text" value='<?=($edit_item['name2_ru'])?>' name="name2_ru" /></td>
			  <td align="left"><b>Property name en:</b>
			    <input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['name2_en']?>' name="name2_en" />
			    </div></td>
			  <td align="left"><b>Property name it:</b><input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['name2_it']?>' name="name2_it" /></td>
			</tr>
			<tr>
			  <td align="left" ><b>Address glemus ru:</b>
			  <input class="text" style="width:<?=$big_size?>" type="text" value='<?=($edit_item['address_glemus_ru'])?>' name="address_glemus_ru" /></td>
			  <td align="left"><b>Address glemus name en:</b>
			    <input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['address_glemus_en']?>' name="address_glemus_en" />
			    </div></td>
			  <td align="left"><b>Address glemus name it:</b><input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['address_glemus_it']?>' name="address_glemus_it" /></td>
			</tr>
			<tr>
			  <td align="left" ><b>A-Z ru:<br /></b>
			  <input class="text" style="width:<?=$big_size?>" type="text" value='<?=($edit_item['az_ru'])?>' name="az_ru" /></td>
			  <td align="left"><b>A-Z en:<br /></b>
			    <input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['az_en']?>' name="az_en" />
			    </div>
			  </td>			  
			</tr>			
			<tr>
			  <td align="left" ><b>Comments ru on Glemus:</b><br />
			 
				<textarea name="comments_ru" style="width:300px" rows="4"><?=($edit_item['comments_ru'])?></textarea>
			  </td>
			  <td align="left"><b>Comments on Glemus:</b><br />
				<textarea name="comments_en" style="width:300px" rows="4"><?=($edit_item['comments_en'])?></textarea>
			    </div>
			  </td>
			  <td align="left">
			  <b>Comments it on Glemus:</b><br />
			  <textarea name="comments_it" style="width:300px" rows="4"><?=($edit_item['comments_it'])?></textarea>
			  </td>
			</tr>

			<tr>
			  <td align="left" ><b>Agent Notes ru on Glemus:</b><br />
			 
				<textarea name="agent_note_ru" style="width:300px" rows="4"><?=($edit_item['agent_note_ru'])?></textarea>
			  </td>
			  <td align="left"><b>Agent Notes on Glemus:</b><br />
				<textarea name="agent_note_en" style="width:300px" rows="4"><?=($edit_item['agent_note_en'])?></textarea>
			    </div>
			  </td>
			  <td align="left">
			  <b>Agent Notes it on Glemus:</b><br />
			  <textarea name="agent_note_it" style="width:300px" rows="4"><?=($edit_item['agent_note_it'])?></textarea>
			  </td>
			</tr>
			
	<tr bgcolor="#E8FFFF">	
	<td align="left"  colspan="6" > 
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
</tr>
		
			
<tr>



	

 </tr>
<tr>
 <td colspan="2">
  Доп. информация Рус.<br>
  <textarea name="addinf_ru" id="addinf_ru" cols="50" rows="15"><?=$edit_item['addinf_ru']?></textarea>
 </td>
 <td colspan="2">
  Доп. информация Eng.<br>
  <textarea id="addinf_en" name="addinf_en" cols="50" rows="15"><?=$edit_item['addinf_en']?></textarea>
 </td>
</tr>
<tr>
 <td colspan="2">
 План на карте :
 <!-- map -->
 <script type="text/javascript" src="/include/js/jquery.js"></script>
 <script type="text/javascript" src="http://maps.google.com/maps/api/js?sensor=false"></script>

   <?php 
 
  if(!$edit_item['map_x'] || !$edit_item['map_y'])
  {
            $lat = 47.0113;
			$lng = 28.8434;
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
		MYMAP.init('#map_canvas', myLatLng, 8);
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
<div style="width:470px; height:400px;margin-bottom:20px;margin-top:10px;" id="map_canvas"></div> 
 <input type="hidden" name="coord" id="coord" />
</div>
<!-- end map -->
</td>
<td colspan="2">

</tr>
<!-- foto glemus -->
<tr align="center" valign="middle">              
 <td colspan="6" align="right">
            
<table border="0" width="100%" class="table2">
	<tbody>
	<tr>
    	<td colspan="5" align="right"><hr></td>
    </tr>	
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
<!-- end foto glemus -->
<? for($i=1;$i<=10;$i++) {
	$p1=$i*2-1;
	
	
	
	
	$p2=$i*2;
	$f1=$picture_path.$edit_item['id']."_".$p1.".jpg";
	$f2=$picture_path.$edit_item['id']."_".$p2.".jpg";
	$f_e_1=file_exists($f1);
	$f_e_2=file_exists($f2);
	?>
<tr>
<td colspan="2">

<table border="1" width="100%" class="table2">
<tr><td>
<table border="0" width="100%" class="table2">
<tr>
<td width="40%" style='height:90px;'  ><br>
<b>Фото <?=$p1?></b>
<? if ($f_e_1) { ?>
<br>
<a href="<?=$page_item."&id=".$id."&del_foto=".$p1?>" >Delete</a><br>
<img src="<?=$f1?>" width=50 height=50 ><br><br>
<? } ?>
</td>
<td>
<!--
Маленькое<br>
<input type="file" name="picture_<?=$p1?>_s"><br>
-->
Большое<br>
<input type="file" name="picture_<?=$p1?>_b"><br>
</td>
</tr>
</table>
</td></tr>
</table>

</td>
<td colspan="2">

<table border="1" width="100%" class="table2">
<tr><td>
<table border="0" width="100%" class="table2">
<tr>
<td width="40%"  style='height:90px;' ><br>

<b>Фото <?=$p2?></b>
<? if ($f_e_2) { ?>
<br>
<a href="<?=$page_item."&id=".$id."&del_foto=".$p2?>" >Delete</a><br>
<img src="<?=$f2?>" width=50 height=50  ><br><br>
<? } ?>
</td>
<td>
<!--
Маленькое<br>
<input type="file" name="picture_<?=$p2?>_s"><br>
-->
Большое<br>
<input type="file" name="picture_<?=$p2?>_b"><br>
</td>
</tr>
</table>
</td></tr>
</table>

</td>
</tr>

<? }  ?>
<!-- street -->
<? 
$j = 0;
for($i=12;$i<=14;$i++) {
	$p1=$i*2-1;	
	//$j = $j*2-1;
	$j++;
	$p2=$i*2;
	$f1=$picture_path.$edit_item['id']."_".$p1.".jpg";
	$f2=$picture_path.$edit_item['id']."_".$p2.".jpg";
	$f_e_1=file_exists($f1);
	$f_e_2=file_exists($f2);
	?>
<tr>

<td colspan="2">

<table border="1" width="100%" class="table2">
<tr><td>
<table border="0" width="100%" class="table2">
<tr>
<td width="40%" style='height:90px;'  ><br>
<?php
if($p1!=28)
{
?>
<b>Фото Street</b>
<? 

if ($f_e_1) { ?>
<br>
<a href="<?=$page_item."&id=".$id."&del_foto=".$p1?>" >Delete</a><br>
<img src="<?=$f1?>" width=50 height=50 ><br><br>
<? 
} 
}
?>
</td>
<td>
<?php
if($p1!=28)
{
?>
<!--
Маленькое<br>
<input type="file" name="picture_<?=$p1?>_s"><br>
-->
Большое<br>
<input type="file" name="picture_<?=$p1?>_b"><br>
<?php
}
?>

</td>
</tr>
</table>
</td></tr>
</table>

</td>
<td colspan="2">

<table border="1" width="100%" class="table2">
<tr><td>
<table border="0" width="100%" class="table2">
<tr>
<td width="40%"  style='height:90px;' >
<?php
if($p2!=28)
{

?>
<br>
<b>Фото Street </b>
<? if ($f_e_2) { ?>
<br>
<a href="<?=$page_item."&id=".$id."&del_foto=".$p2?>" >Delete</a><br>
<img src="<?=$f2?>" width=50 height=50  ><br><br>
<? } }?>
</td>
<td>
<!--
Маленькое<br>
<input type="file" name="picture_<?=$p2?>_s"><br>
-->
<?php
if($p2!=28)
{

?>
Большое<br>
<input type="file" name="picture_<?=$p2?>_b"><br>
<?php
}
?>
</td>
</tr>
</table>
</td></tr>
</table>

</td>
</tr>

<? }  ?>
<!-- end street -->

				<tr><td align="left"><input type="hidden" value="<?=$_GET['id']?>" name="id" class="login"></td></tr>
			</table>
		</td>
	</tr>
	<!-- planul -->
<tr><td align="right" colspan="6">
            
<table width="100%" border="0" class="table2">
	<tbody><tr>
	  <td valign="middle" rowspan="3"><div align="left"><b>
	    Foto Plan  </b>
	      
		  <?php
		  	$f=$picture_path.$edit_item['id']."_21.jpg";
	        $f_e=file_exists($f);

		  ?>

	    <? if ($f_e) { ?>
          <br />
          <br />
          <img src="<?=$f?>" width="50" /><br />
          <a href="<?=$page_item."&id=".$id."&del_foto=21"?>" >Delete</a><br />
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
      	<input type="file" name="picture_21_b"> 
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
	
	<tr>
		<td valign="top">
			<input type="image" src="/include/img/d<?=((ceil($_GET['id'])==0)?1:2)?>.gif" border="0" name="submit">
		</td>
	</tr>
	</form>
</table>
