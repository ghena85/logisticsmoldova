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
	<form name="TableAddSave" action="" method="post" enctype="multipart/form-data">
	<tr>
		<td valign="top"  width="100%">
			<TABLE cellSpacing="0" align="left" cellPadding="0"  width="100%" border="0" class="table2">
				<tr>
					<td align="center" colspan="10">
						<h1>ОБЩИЕ ДАННЫЕ</h1><br>
						<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
						<tr>
							<td align="left"  colspan="2"> <b>Выбор Glemus</b> <br>
								<select name="glemus_choice" style="width:<?=$big_size?>">
									<? foreach($glemus_chois_list as $k=>$glemus_chois_item) { ?>
									<option value="<?=$k?>" <?=(($k==$edit_item['glemus_choice'])?"selected":"")?>><?=$glemus_chois_item?></option>
									<? } ?>
								</select>
							</td>
							<td align="left" colspan="2"> <b>Беспроводной Internet</b> <br>
								<select name="access_point" style="width:<?=$big_size?>">
									<? foreach($has_no_list as $k=>$has_no_item) { ?>
									<option value="<?=$k?>" <?=(($k==$edit_item['access_point'])?"selected":"")?>><?=$has_no_item?></option>
									<? } ?>
								</select>
							</td>
							<td align="left" colspan="2"> <b>Бесплатный трансферт</b> <br>
								<select name="free_transfer" style="width:<?=$big_size?>">
									<? foreach($has_no_list as $k=>$has_no_item) { ?>
									<option value="<?=$k?>" <?=(($k==$edit_item['free_transfer'])?"selected":"")?>><?=$has_no_item?></option>
									<? } ?>
								</select>
							</td>
							<td align="left" colspan="2"> <b>Город</b> <br>
								<select name="hcity" style="width:<?=$big_size?>">
									<? foreach($city_list as $k=>$city_item) { ?>
									<option value="<?=$k?>" <?=(($k==$edit_item['hcity'])?"selected":"")?>><?=$city_item['title_ru']?></option>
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
						</tr>
						<tr valigh="bottom">
							<td align="left" colspan="2" valigh="bottom"> <b>Кол-во звёзд</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hrating']?>" name="hrating"  >
							</td>
							<td align="left" colspan="2"> <b>Кол-во комнат</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hqrooms']?>" name="hqrooms"  >
							</td>
							<td align="left" colspan="2"> <b>Расстояние до аэропорта</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hdestair']?>" name="hdestair"  >
							</td>
							<td align="left" colspan="2"> <b>Расстояние до вокзала</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hdesttrain']?>" name="hdesttrain"  >
							</td>
							<td align="left" colspan="2">
								<b>виды карточек в отеле написать<br>через пробел, пример:<br>visa mastercard somecard</b><br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hcards']?>" name="hcards"  >
							</td>
						</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td align="center" colspan="10">
						<br><h1>АНГЛИЙСКИЕ ДАННЫЕ</h1><br>
						<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
						<tr>
							<td align="left" colspan="2"> <b>Название</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['hname_en']?>' name="hname_en"  >
							</td>
							<td align="left" colspan="2"> <b>Адрес</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['haddress_en']?>" name="haddress_en"  >
							</td>
							<td align="left" colspan="2"> <b>иностранные газеты</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hnewspapers_en']?>" name="hnewspapers_en"  >
							</td>
							<td align="left" colspan="2"> <b>время перерегистрации</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hcheckout_en']?>" name="hcheckout_en"  >
							</td>
							<td align="left" colspan="2"> <b>уборка номера и др.</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hroomserv_en']?>" name="hroomserv_en"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>телефон</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hphone_en']?>" name="hphone_en"  >
							</td>
							<td align="left" colspan="2"> <b>телевизор</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htv_en']?>" name="htv_en"  >
							</td>
							<td align="left" colspan="2"> <b>минибар</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hminibar_en']?>" name="hminibar_en"  >
							</td>
							<td align="left" colspan="2"> <b>бар</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hbar_en']?>" name="hbar_en"  >
							</td>
							<td align="left" colspan="2"> <b>ресторан</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hrest_en']?>" name="hrest_en"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>фитнес клуб</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hfitclub_en']?>" name="hfitclub_en"  >
							</td>
							<td align="left" colspan="2"> <b>стирка (есть/нет)</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hlaundry_en']?>" name="hlaundry_en"  >
							</td>
							<td align="left" colspan="2"> <b>стирка (вкл./не вкл. в цену)</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hlaundrypr_en']?>" name="hlaundrypr_en"  >
							</td>
							<td align="left" colspan="2"> <b>лифт</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['helevator_en']?>" name="helevator_en"  >
							</td>
							<td align="left" colspan="2"> <b>факс</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hfax_en']?>" name="hfax_en"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>кондиционер</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['haircond_en']?>" name="haircond_en"  >
							</td>
							<td align="left" colspan="2"> <b>открыты 24 часа</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hopen24h_en']?>" name="hopen24h_en"  >
							</td>
							<td align="left" colspan="2"> <b>бизнес центр</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hbcenter_en']?>" name="hbcenter_en"  >
							</td>
							<td align="left" colspan="2"> <b>зал конференций</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hconf_en']?>" name="hconf_en"  >
							</td>
							<td align="left" colspan="2"> <b>сиделка с детьми</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hbaby_en']?>" name="hbaby_en"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>теннисный корт</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htennis_en']?>" name="htennis_en"  >
							</td>
							<td align="left" colspan="2"> <b>бильярд</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpool_en']?>" name="hpool_en"  >
							</td>
							<td align="left" colspan="2"> <b>магазин кофе</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hcoffe_en']?>" name="hcoffe_en"  >
							</td>
							<td align="left" colspan="2"> <b>казино</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hcasino_en']?>" name="hcasino_en"  >
							</td>
							<td align="left" colspan="2"> <b>джакузи</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hjacuzzi_en']?>" name="hjacuzzi_en"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>массаж</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hmassage_en']?>" name="hmassage_en"  >
							</td>
							<td align="left" colspan="2"> <b>сейф</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hsafe_en']?>" name="hsafe_en"  >
							</td>
							<td align="left" colspan="2"> <b>домашние животные</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpetsallow_en']?>" name="hpetsallow_en"  >
							</td>
							<td align="left" colspan="2"> <b>бесплатная доставка из аэропорта</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htransfer_en']?>" name="htransfer_en"  >
							</td>
							<td align="left" colspan="2"> <b>закрытая стоянка</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hparking_en']?>" name="hparking_en"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>сауна</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hsauna_en']?>" name="hsauna_en"  >
							</td>
							<td align="left" colspan="2"> <b>солярий</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hsol_en']?>" name="hsol_en"  >
							</td>
							<td align="left" colspan="2"> <b>парикмахерская</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hhair_en']?>" name="hhair_en"  >
							</td>
							<td align="left" colspan="2"> <b>салон красоты</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hbeauty_en']?>" name="hbeauty_en"  >
							</td>
							<td align="left" colspan="2"> <b>обмен денег</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hexch_en']?>" name="hexch_en"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>бассейн (есть/нет)</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hspool_en']?>" name="hspool_en"  >
							</td>
							<td align="left" colspan="2"> <b>бассейн (вкл./не вкл. в цену)</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hspoolpr_en']?>" name="hspoolpr_en"  >
							</td>
							<td align="left" colspan="2">&nbsp; </td>
							<td align="left" colspan="2">&nbsp; </td>
							<td align="left" colspan="2">&nbsp; </td>
						</tr>
						<tr>
							<td colspan="10" align="center">
								<b>развлечения, цирк, кино, театры и т.д.</b><br>
								<textarea name="hmore_en" cols="70" rows="15"><?=$edit_item['hmore_en']?></textarea>
							</td>
						</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td align="center" colspan="10">
						<br><h1>РУССКИЕ ДАННЫЕ</h1><br>
						<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
						<tr>
							<td align="left" colspan="2"> <b>Название</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['hname_ru']?>' name="hname_ru"  >
							</td>
							<td align="left" colspan="2"> <b>Адрес</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['haddress_ru']?>" name="haddress_ru"  >
							</td>
							<td align="left" colspan="2"> <b>иностранные газеты</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hnewspapers_ru']?>" name="hnewspapers_ru"  >
							</td>
							<td align="left" colspan="2"> <b>время перерегистрации</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hcheckout_ru']?>" name="hcheckout_ru"  >
							</td>
							<td align="left" colspan="2"> <b>уборка номера и др.</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hroomserv_ru']?>" name="hroomserv_ru"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>телефон</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hphone_ru']?>" name="hphone_ru"  >
							</td>
							<td align="left" colspan="2"> <b>телевизор</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htv_ru']?>" name="htv_ru"  >
							</td>
							<td align="left" colspan="2"> <b>минибар</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hminibar_ru']?>" name="hminibar_ru"  >
							</td>
							<td align="left" colspan="2"> <b>бар</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hbar_ru']?>" name="hbar_ru"  >
							</td>
							<td align="left" colspan="2"> <b>ресторан</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hrest_ru']?>" name="hrest_ru"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>фитнес клуб</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hfitclub_ru']?>" name="hfitclub_ru"  >
							</td>
							<td align="left" colspan="2"> <b>стирка (есть/нет)</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hlaundry_ru']?>" name="hlaundry_ru"  >
							</td>
							<td align="left" colspan="2"> <b>стирка (вкл./не вкл. в цену)</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hlaundrypr_ru']?>" name="hlaundrypr_ru"  >
							</td>
							<td align="left" colspan="2"> <b>лифт</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['helevator_ru']?>" name="helevator_ru"  >
							</td>
							<td align="left" colspan="2"> <b>факс</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hfax_ru']?>" name="hfax_ru"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>кондиционер</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['haircond_ru']?>" name="haircond_ru"  >
							</td>
							<td align="left" colspan="2"> <b>открыты 24 часа</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hopen24h_ru']?>" name="hopen24h_ru"  >
							</td>
							<td align="left" colspan="2"> <b>бизнес центр</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hbcenter_ru']?>" name="hbcenter_ru"  >
							</td>
							<td align="left" colspan="2"> <b>зал конференций</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hconf_ru']?>" name="hconf_ru"  >
							</td>
							<td align="left" colspan="2"> <b>сиделка с детьми</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hbaby_ru']?>" name="hbaby_ru"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>теннисный корт</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htennis_ru']?>" name="htennis_ru"  >
							</td>
							<td align="left" colspan="2"> <b>бильярд</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpool_ru']?>" name="hpool_ru"  >
							</td>
							<td align="left" colspan="2"> <b>магазин кофе</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hcoffe_ru']?>" name="hcoffe_ru"  >
							</td>
							<td align="left" colspan="2"> <b>казино</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hcasino_ru']?>" name="hcasino_ru"  >
							</td>
							<td align="left" colspan="2"> <b>джакузи</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hjacuzzi_ru']?>" name="hjacuzzi_ru"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>массаж</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hmassage_ru']?>" name="hmassage_ru"  >
							</td>
							<td align="left" colspan="2"> <b>сейф</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hsafe_ru']?>" name="hsafe_ru"  >
							</td>
							<td align="left" colspan="2"> <b>домашние животные</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpetsallow_ru']?>" name="hpetsallow_ru"  >
							</td>
							<td align="left" colspan="2"> <b>бесплатная доставка из аэропорта</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htransfer_ru']?>" name="htransfer_ru"  >
							</td>
							<td align="left" colspan="2"> <b>закрытая стоянка</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hparking_ru']?>" name="hparking_ru"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>сауна</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hsauna_ru']?>" name="hsauna_ru"  >
							</td>
							<td align="left" colspan="2"> <b>солярий</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hsol_ru']?>" name="hsol_ru"  >
							</td>
							<td align="left" colspan="2"> <b>парикмахерская</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hhair_ru']?>" name="hhair_ru"  >
							</td>
							<td align="left" colspan="2"> <b>салон красоты</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hbeauty_ru']?>" name="hbeauty_ru"  >
							</td>
							<td align="left" colspan="2"> <b>обмен денег</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hexch_ru']?>" name="hexch_ru"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>бассейн (есть/нет)</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hspool_ru']?>" name="hspool_ru"  >
							</td>
							<td align="left" colspan="2"> <b>бассейн (вкл./не вкл. в цену)</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hspoolpr_ru']?>" name="hspoolpr_ru"  >
							</td>
							<td align="left" colspan="2">&nbsp; </td>
							<td align="left" colspan="2">&nbsp; </td>
							<td align="left" colspan="2">&nbsp; </td>
						</tr>
						<tr>
							<td colspan="10" align="center">
								<b>развлечения, цирк, кино, театры и т.д.</b><br>
								<textarea name="hmore_ru" cols="70" rows="15"><?=$edit_item['hmore_ru']?></textarea>
							</td>
						</tr>
						</table>
					</td>
				</tr>
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                <tr>
					<td align="center" colspan="10">
						<br><h1>ИТАЛЬЯНСКИЕ  ДАННЫЕ</h1><br>
						<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
						<tr>
							<td align="left" colspan="2"> <b>Название</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['hname_it']?>' name="hname_it"  >
							</td>
							<td align="left" colspan="2"> <b>Адрес</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['haddress_it']?>" name="haddress_it"  >
							</td>
							<td align="left" colspan="2"> <b>иностранные газеты</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hnewspapers_it']?>" name="hnewspapers_it"  >
							</td>
							<td align="left" colspan="2"> <b>время перерегистрации</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hcheckout_it']?>" name="hcheckout_it"  >
							</td>
							<td align="left" colspan="2"> <b>уборка номера и др.</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hroomserv_it']?>" name="hroomserv_it"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>телефон</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hphone_it']?>" name="hphone_it"  >
							</td>
							<td align="left" colspan="2"> <b>телевизор</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htv_it']?>" name="htv_it"  >
							</td>
							<td align="left" colspan="2"> <b>минибар</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hminibar_it']?>" name="hminibar_it"  >
							</td>
							<td align="left" colspan="2"> <b>бар</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hbar_it']?>" name="hbar_it"  >
							</td>
							<td align="left" colspan="2"> <b>ресторан</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hrest_it']?>" name="hrest_it"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>фитнес клуб</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hfitclub_it']?>" name="hfitclub_it"  >
							</td>
							<td align="left" colspan="2"> <b>стирка (есть/нет)</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hlaundry_it']?>" name="hlaundry_it"  >
							</td>
							<td align="left" colspan="2"> <b>стирка (вкл./не вкл. в цену)</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hlaundrypr_it']?>" name="hlaundrypr_it"  >
							</td>
							<td align="left" colspan="2"> <b>лифт</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['helevator_it']?>" name="helevator_it"  >
							</td>
							<td align="left" colspan="2"> <b>факс</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hfax_it']?>" name="hfax_it"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>кондиционер</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['haircond_it']?>" name="haircond_it"  >
							</td>
							<td align="left" colspan="2"> <b>открыты 24 часа</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hopen24h_it']?>" name="hopen24h_it"  >
							</td>
							<td align="left" colspan="2"> <b>бизнес центр</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hbcenter_it']?>" name="hbcenter_it"  >
							</td>
							<td align="left" colspan="2"> <b>зал конференций</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hconf_it']?>" name="hconf_it"  >
							</td>
							<td align="left" colspan="2"> <b>сиделка с детьми</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hbaby_it']?>" name="hbaby_it"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>теннисный корт</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htennis_it']?>" name="htennis_it"  >
							</td>
							<td align="left" colspan="2"> <b>бильярд</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpool_it']?>" name="hpool_it"  >
							</td>
							<td align="left" colspan="2"> <b>магазин кофе</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hcoffe_it']?>" name="hcoffe_it"  >
							</td>
							<td align="left" colspan="2"> <b>казино</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hcasino_it']?>" name="hcasino_it"  >
							</td>
							<td align="left" colspan="2"> <b>джакузи</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hjacuzzi_it']?>" name="hjacuzzi_it"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>массаж</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hmassage_it']?>" name="hmassage_it"  >
							</td>
							<td align="left" colspan="2"> <b>сейф</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hsafe_it']?>" name="hsafe_it"  >
							</td>
							<td align="left" colspan="2"> <b>домашние животные</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpetsallow_it']?>" name="hpetsallow_it"  >
							</td>
							<td align="left" colspan="2"> <b>бесплатная доставка из аэропорта</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htransfer_it']?>" name="htransfer_it"  >
							</td>
							<td align="left" colspan="2"> <b>закрытая стоянка</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hparking_it']?>" name="hparking_it"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>сауна</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hsauna_it']?>" name="hsauna_it"  >
							</td>
							<td align="left" colspan="2"> <b>солярий</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hsol_it']?>" name="hsol_it"  >
							</td>
							<td align="left" colspan="2"> <b>парикмахерская</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hhair_it']?>" name="hhair_it"  >
							</td>
							<td align="left" colspan="2"> <b>салон красоты</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hbeauty_it']?>" name="hbeauty_it"  >
							</td>
							<td align="left" colspan="2"> <b>обмен денег</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hexch_it']?>" name="hexch_it"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>бассейн (есть/нет)</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hspool_it']?>" name="hspool_it"  >
							</td>
							<td align="left" colspan="2"> <b>бассейн (вкл./не вкл. в цену)</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hspoolpr_it']?>" name="hspoolpr_it"  >
							</td>
							<td align="left" colspan="2">&nbsp; </td>
							<td align="left" colspan="2">&nbsp; </td>
							<td align="left" colspan="2">&nbsp; </td>
						</tr>
						<tr>
							<td colspan="10" align="center">
								<b>развлечения, цирк, кино, театры и т.д.</b><br>
								<textarea name="hmore_it" cols="70" rows="15"><?=$edit_item['hmore_it']?></textarea>
							</td>
						</tr>
						</table>
					</td>
				</tr>
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
				<tr>
					<td align="center" colspan="10">
						<br><h1>СОВМЕЩЕННЫЕ ДАННЫЕ</h1><br>
						<TABLE cellSpacing="1" align="left" cellPadding=2  width="100%" border="0" class="table2">
						<tr>
							<td align="left" colspan="2"> <b>цена 1</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['hpr1']?>' name="hpr1"  >
							</td>
							<td align="left" colspan="2"> <b>цена 2</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpr2']?>" name="hpr2"  >
							</td>
							<td align="left" colspan="2"> <b>цена 3</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpr3']?>" name="hpr3"  >
							</td>
							<td align="left" colspan="2"> <b>цена 4</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpr4']?>" name="hpr4"  >
							</td>
							<td align="left" colspan="2"> <b>цена 5</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpr5']?>" name="hpr5"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>описание цена 1 en:</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle1_en']?>" name="htitle1_en"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 2 en:</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle2_en']?>" name="htitle2_en"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 3 en:</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle3_en']?>" name="htitle3_en"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 4 en:</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle4_en']?>" name="htitle4_en"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 5 en:</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle5_en']?>" name="htitle5_en"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>описание цена 1 ru</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle1_ru']?>" name="htitle1_ru"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 2 ru</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle2_ru']?>" name="htitle2_ru"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 3 ru</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle3_ru']?>" name="htitle3_ru"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 4 ru</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle4_ru']?>" name="htitle4_ru"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 5 ru</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle5_ru']?>" name="htitle5_ru"  >
							</td>
						</tr>
						<tr><td colspan="10" height="20"></td></tr>
						<tr>
							<td align="left" colspan="2"> <b>цена 6</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['hpr6']?>' name="hpr6"  >
							</td>
							<td align="left" colspan="2"> <b>цена 7</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpr7']?>" name="hpr7"  >
							</td>
							<td align="left" colspan="2"> <b>цена 8</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpr8']?>" name="hpr8"  >
							</td>
							<td align="left" colspan="2"> <b>цена 9</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpr9']?>" name="hpr9"  >
							</td>
							<td align="left" colspan="2"> <b>цена 10</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpr10']?>" name="hpr10"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>описание цена 6 en:</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle6_en']?>" name="htitle6_en"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 7 en:</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle7_en']?>" name="htitle7_en"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 8 en:</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle8_en']?>" name="htitle8_en"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 9 en:</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle9_en']?>" name="htitle9_en"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 10 en:</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle10_en']?>" name="htitle10_en"  >
							</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>описание цена 6 ru</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle6_ru']?>" name="htitle6_ru"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 7 ru</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle7_ru']?>" name="htitle7_ru"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 8 ru</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle8_ru']?>" name="htitle8_ru"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 9 ru</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle9_ru']?>" name="htitle9_ru"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 10 ru</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle10_ru']?>" name="htitle10_ru"  >
							</td>
						</tr>
						<tr><td colspan="10" height="20"></td></tr>
						<tr>
							<td align="left" colspan="2"> <b>цена 11</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value='<?=$edit_item['hpr11']?>' name="hpr11"  >
							</td>
							<td align="left" colspan="2"> <b>цена 12</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['hpr12']?>" name="hpr12"  >
							</td>
							<td align="left" colspan="2">&nbsp;</td>
							<td align="left" colspan="2">&nbsp;</td>
							<td align="left" colspan="2">&nbsp;</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>описание цена 11 en:</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle11_en']?>" name="htitle11_en"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 12 en:</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle12_en']?>" name="htitle12_en"  >
							</td>
							<td align="left" colspan="2">&nbsp;</td>
							<td align="left" colspan="2">&nbsp;</td>
							<td align="left" colspan="2">&nbsp;</td>
						</tr>
						<tr>
							<td align="left" colspan="2"> <b>описание цена 11 ru</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle11_ru']?>" name="htitle11_ru"  >
							</td>
							<td align="left" colspan="2"> <b>описание цена 12 ru</b> <br>
								<input class="text" style="width:<?=$big_size?>" type="text" value="<?=$edit_item['htitle12_ru']?>" name="htitle12_ru"  >
							</td>
							<td align="left" colspan="2">&nbsp;</td>
							<td align="left" colspan="2">&nbsp;</td>
							<td align="left" colspan="2">&nbsp;</td>
						</tr>

                        <? for($i=1;$i<=7;$i++) {
	//$f=$picture_path.$edit_item['id']."_".$i.".jpg";
	$f = $edit_item['photo'.$i];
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

						</table>
					</td>
				</tr>
				<tr>
					<td align="left">
						<input type="hidden" value="<?=$_GET['id']?>" name="id" class="login">
					</td>
				</tr>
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
