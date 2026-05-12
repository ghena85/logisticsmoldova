<?
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
 
function get_max_id($table)
{  
  $query="select MAX(id) AS id from `$table`";  
  $res = mysql_fetch_row(mysql_query($query));
  return $res['0'];  
} 
 
function get_rind($row,$id)
{  
  $query="select `$row` from `houses` where `id` = $id ";  
  $res = mysql_fetch_row(mysql_query($query));
  return $res['0'];  
} 


$table="houses";
$zona=$_POST['zona'];



$config_table = $db_prefix."_config";
$history_table = $db_prefix."_history";
$page_list="index.php?module=houses_list&zona=".$zona;
$page_item="index.php?module=houses_item&zona=".$zona;
$picture_path = "../services/houses/";
$tip = '';
$abonati_list = get_list("*",'abonati',"","name","asc");

$id = ceil($_GET['id']);
// del with post
if (isset($_POST['submit_x']) && $_POST['delete']) {	
	foreach($_POST['delete'] as $key => $value) {
		
	    $num_foto = $value;			
		// echo "test=".$num_foto;
	    // glemus
	    if (file_exists($picture_path.$id."_g.jpg"))
	    {
		    unlink($picture_path.$id."_g.jpg");
	    }	
		
		if (file_exists($picture_path.$id."_".$num_foto.".jpg"))
		{
			unlink($picture_path.$id."_".$num_foto.".jpg");
		}		
		if (file_exists($picture_path.$id."_".$num_foto."b.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."b.jpg");
		}
		// default
		if (file_exists($picture_path.$id."_".$num_foto."big.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."big.jpg");
		}		
		// littlle
		if (file_exists($picture_path.$id."_".$num_foto."l.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."l.jpg");
		}
		// list
		if (file_exists($picture_path.$id."_".$num_foto."list.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."list.jpg");
		}
		// glemus
		if (file_exists($picture_path.$id."_".$num_foto."g.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."g.jpg");
		}
		
		// available
		if (file_exists($picture_path.$id."_".$num_foto."a.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."a.jpg");
		}
	}	

	
	// exit();	
}	
// end del with post


if (isset($_POST['submit_x']))
{
	// DEBUG LOG - VISIBLE OUTPUT
	echo "<div style='background:yellow;padding:10px;border:2px solid red;'>";
	echo "<h3>DEBUG INFO:</h3>";
	echo "<strong>price_on_glemus_ru POST value:</strong> " . (isset($_POST['price_on_glemus_ru']) ? $_POST['price_on_glemus_ru'] : 'NOT SET') . "<br>";
	echo "</div>";
	
	// Helper function to convert empty strings to 0 for numeric fields
	function safe_num($value) {
		return ($value !== '' && $value !== null) ? mysql_text_secure($value) : '0';
	}

	if ($_POST['id']<>"")
	{
		$id = ceil($_POST['id']);

	}
	else
	{
		$id = get_max_id($table,'id');		
		if($id<583) $id = 583;
		$id = $id + 1;
		$tip = 'add';
		mysql_query("insert into `$table`(`id`,`zona`) values('".$id."','".$zona."')");
		//$id = mysql_insert_id();
	}

   // echo "Coord :".$_POST['coord'];
	$coord=$_POST['coord'];
	$coord=str_replace("(","",$coord);
	$coord=str_replace(")","",$coord);
	$coord=str_replace(" ","",$coord);
	$arr=explode(",",$coord);
   //echo "titlu ru:".$_POST['ph8title_ru'];
     
    if($_POST['coord']) {
     $q1="update `$table` set `map_x`='$arr[0]' , `map_y`='$arr[1]' where `id`='".$id."' ";   
	 $res=mysql_query($q1); 	
	 }
    if($_POST['liber_data']) {
	   $l_data = explode('.',$_POST['liber_data']);
	   $liber_data = $l_data[1].'-'.$l_data[0].'-01'; 
	}   
  // echo "str=".$liber_data;
   
   if($_POST['maket']=='on') $maket = 1; else $maket = 0;

	// var_dump(mysql_text_secure($_POST['season_text_en']));
// exit(1);

		foreach($_POST as $ek => $ei) {

	   $_POST[$ek] = mb_convert_encoding($_POST[$ek],"windows-1251","utf-8");
	    }
	
	$querys="update `$table` set 
	`zona`='".mysql_text_secure($_POST['zona'])."',
	    `maket`='".$maket."',
	    `totalPhotos`='".safe_num($_POST['totalPhotos'])."',
	    `liber_ru`='".mysql_text_secure($_POST['liber_ru'])."',
		`liber_en`='".mysql_text_secure($_POST['liber_en'])."',
		`liber_it`='".mysql_text_secure($_POST['liber_it'])."',
		
		`info_proprietar`='".mysql_text_secure($_POST['info_proprietar'])."',	

	    `az_ru`='".mysql_text_secure($_POST['az_ru'])."',
		`az_en`='".mysql_text_secure($_POST['az_en'])."',
		`liber_data`='".$liber_data."',		
		
		`new_on_glemus`='".(($_POST['new_on_glemus']!='')?mysql_text_secure($_POST['new_on_glemus']):'0')."',
		`hot_on_glemus`='".(($_POST['hot_on_glemus']!='')?mysql_text_secure($_POST['hot_on_glemus']):'0')."',
		`breakfast_delivery`='".(($_POST['breakfast_delivery']!='')?mysql_text_secure($_POST['breakfast_delivery']):'0')."',
		`popular_on_glemus`='".(($_POST['popular_on_glemus']!='')?mysql_text_secure($_POST['popular_on_glemus']):'0')."',
		`rented_on_glemus`='".(($_POST['rented_on_glemus']!='')?mysql_text_secure($_POST['rented_on_glemus']):'0')."',
		`rented`='".(($_POST['rented']!='')?mysql_text_secure($_POST['rented']):'0')."',
		
		`on_home_banners`='".(($_POST['on_home_banners']!='')?mysql_text_secure($_POST['on_home_banners']):'0')."',
		
		`noindex`='".mysql_text_secure((((($_POST['noindex'])=='0'))?'0':1))."',
		
        `gym`='".mysql_text_secure((((($_POST['gym'])=='0'))?'0':1))."',
	    `open_balcony`='".mysql_text_secure((((($_POST['open_balcony'])=='0'))?'0':1))."',		 
		
		`price_on_glemus_ru`='".mysql_text_secure($_POST['price_on_glemus_ru'])."',
		`price_on_glemus_en`='".mysql_text_secure($_POST['price_on_glemus_en'])."',
		
		`address_glemus_en`='".mysql_text_secure($_POST['address_glemus_en'])."',
		`address_glemus_ru`='".mysql_text_secure($_POST['address_glemus_ru'])."',
		`address_glemus_it`='".mysql_text_secure($_POST['address_glemus_it'])."',
		
		`parking_price_en`='".mysql_text_secure($_POST['parking_price_en'])."',
		`parking_price_ru`='".mysql_text_secure($_POST['parking_price_ru'])."',
		`parking_price_it`='".mysql_text_secure($_POST['parking_price_it'])."',
		
		`sharing_title_ru`='".mysql_text_secure($_POST['sharing_title_ru'])."',
		`sharing_title_it`='".mysql_text_secure($_POST['sharing_title_it'])."',
		`sharing_title_en`='".mysql_text_secure($_POST['sharing_title_en'])."',
		
		`sharing_text_ru`='".mysql_text_secure($_POST['sharing_text_ru'])."',
		`sharing_text_en`='".mysql_text_secure($_POST['sharing_text_en'])."',
		`sharing_text_it`='".mysql_text_secure($_POST['sharing_text_it'])."',
		
	    `comments_en`='".mysql_text_secure($_POST['comments_en'])."',
		`comments_ru`='".mysql_text_secure($_POST['comments_ru'])."',
		`comments_it`='".mysql_text_secure($_POST['comments_it'])."',	
		
	    `agent_note_en`='".mysql_text_secure($_POST['agent_note_en'])."',
		`agent_note_ru`='".mysql_text_secure($_POST['agent_note_ru'])."',
		`agent_note_it`='".mysql_text_secure($_POST['agent_note_it'])."',
		`agent_id`='".safe_num($_POST['agent_id'])."',
		`management`='".safe_num($_POST['management'])."',
		
	    `parking_en`='".mysql_text_secure($_POST['parking_en'])."',
		`parking_ru`='".mysql_text_secure($_POST['parking_ru'])."',
		`parking_it`='".mysql_text_secure($_POST['parking_it'])."',		

		
	    `name2_en`='".mysql_text_secure($_POST['name2_en'])."',
		`name2_ru`='".mysql_text_secure($_POST['name2_ru'])."',
		`name2_it`='".mysql_text_secure($_POST['name2_it'])."',
		`on_home_glemus`='".(($_POST['on_home_glemus']!='')?mysql_text_secure($_POST['on_home_glemus']):'0')."',
		
	    `max_cap_ru`='".mysql_text_secure($_POST['max_cap_ru'])."',
		`max_cap_en`='".mysql_text_secure($_POST['max_cap_en'])."',
		`max_cap_it`='".mysql_text_secure($_POST['max_cap_it'])."',
		`min_sta_en`='".mysql_text_secure($_POST['min_sta_en'])."',
		`min_sta_ru`='".mysql_text_secure($_POST['min_sta_ru'])."',
		`min_sta_it`='".mysql_text_secure($_POST['min_sta_it'])."',
		`wheel_en`='".mysql_text_secure($_POST['wheel_en'])."',
		`wheel_ru`='".mysql_text_secure($_POST['wheel_ru'])."',
		`wheel_it`='".mysql_text_secure($_POST['wheel_it'])."',
		`pets_en`='".mysql_text_secure($_POST['pets_en'])."',
		`pets_ru`='".mysql_text_secure($_POST['pets_ru'])."',
		`pets_it`='".mysql_text_secure($_POST['pets_it'])."',
		`payment_en`='".mysql_text_secure($_POST['payment_en'])."',
		`payment_ru`='".mysql_text_secure($_POST['payment_ru'])."',
		`payment_it`='".mysql_text_secure($_POST['payment_it'])."',
		`parties_en`='".mysql_text_secure($_POST['parties_en'])."',
		`parties_ru`='".mysql_text_secure($_POST['parties_ru'])."',
		`parties_it`='".mysql_text_secure($_POST['parties_it'])."',
		`check_in_en`='".mysql_text_secure($_POST['check_in_en'])."',
		`check_in_ru`='".mysql_text_secure($_POST['check_in_ru'])."',
		`check_in_it`='".mysql_text_secure($_POST['check_in_it'])."',
		`check_out_en`='".mysql_text_secure($_POST['check_out_en'])."',
		`check_out_ru`='".mysql_text_secure($_POST['check_out_ru'])."',
		`check_out_it`='".mysql_text_secure($_POST['check_out_it'])."',
		`pick_up_en`='".mysql_text_secure($_POST['pick_up_en'])."',
		`pick_up_ru`='".mysql_text_secure($_POST['pick_up_ru'])."',
		`pick_up_it`='".mysql_text_secure($_POST['pick_up_it'])."',
		`util_en`='".mysql_text_secure($_POST['util_en'])."',
		`util_ru`='".mysql_text_secure($_POST['util_ru'])."',
		`util_it`='".mysql_text_secure($_POST['util_it'])."',
		`clean_en`='".mysql_text_secure($_POST['clean_en'])."',
		`clean_ru`='".mysql_text_secure($_POST['clean_ru'])."',
		`clean_it`='".mysql_text_secure($_POST['clean_it'])."',
		`util1_en`='".mysql_text_secure($_POST['util1_en'])."',
		`util1_ru`='".mysql_text_secure($_POST['util1_ru'])."',
		`util1_it`='".mysql_text_secure($_POST['util1_it'])."',
		`clean1_en`='".mysql_text_secure($_POST['clean1_en'])."',
		`clean1_ru`='".mysql_text_secure($_POST['clean1_ru'])."',
		`clean1_it`='".mysql_text_secure($_POST['clean1_it'])."',
		`tax_en`='".mysql_text_secure($_POST['tax_en'])."',
		`tax_ru`='".mysql_text_secure($_POST['tax_ru'])."',
		`tax_it`='".mysql_text_secure($_POST['tax_it'])."',
		`spec_ru`='".mysql_text_secure($_POST['spec_ru'])."',
		`spec_en`='".mysql_text_secure($_POST['spec_en'])."',
		`spec_it`='".mysql_text_secure($_POST['spec_it'])."',
	    `spec1_ru`='".mysql_text_secure($_POST['spec1_ru'])."',
		`spec1_en`='".mysql_text_secure($_POST['spec1_en'])."',
		`spec1_it`='".mysql_text_secure($_POST['spec1_it'])."',
		`address_en`='".mysql_text_secure($_POST['address_en'])."',
		`address_ru`='".mysql_text_secure($_POST['address_ru'])."',
		`address_it`='".mysql_text_secure($_POST['address_it'])."',
		`type`='".safe_num($_POST['type'])."',
		`qstores`='".safe_num($_POST['qstores'])."',
		`floornum`='".safe_num($_POST['floornum'])."',
		`qrooms`='".safe_num($_POST['qrooms'])."',
		`livspace`='".safe_num($_POST['livspace'])."',
		`hall`='".safe_num($_POST['hall'])."',
		`bedroom1`='".safe_num($_POST['bedroom1'])."',
		`bedroom2`='".safe_num($_POST['bedroom2'])."',
		`bedroom3`='".safe_num($_POST['bedroom3'])."',
		`proffice`='".safe_num($_POST['proffice'])."',
		`kitchen`='".safe_num($_POST['kitchen'])."',
		`dining`='".safe_num($_POST['dining'])."',
		`other`='".safe_num($_POST['other'])."',
		`qbathrooms`='".safe_num($_POST['qbathrooms'])."',
		`qtoilets`='".safe_num($_POST['qtoilets'])."',
		`qbalconies`='".safe_num($_POST['qbalconies'])."',
		`garage`='".safe_num($_POST['garage'])."',
		`furniture`='".safe_num($_POST['furniture'])."',
		`qfurniture`='".safe_num($_POST['qfurniture'])."',
		`equipment`='".safe_num($_POST['equipment'])."',
		`signaling`='".safe_num($_POST['signaling'])."',
		`tv`='".safe_num($_POST['tv'])."',
		`whashmash`='".safe_num($_POST['whashmash'])."',
		`cablecast`='".safe_num($_POST['cablecast'])."',
		`cd`='".safe_num($_POST['cd'])."',
		`washmach`='".safe_num($_POST['washmach'])."',
		`aircond`='".safe_num($_POST['aircond'])."',
		`heatsys`='".safe_num($_POST['heatsys'])."',
		`boiler`='".safe_num($_POST['boiler'])."',
		`microwave`='".safe_num($_POST['microwave'])."',
		`refrigerator`='".safe_num($_POST['refrigerator'])."',
		`cookbatt`='".safe_num($_POST['cookbatt'])."',
		`bedlinen`='".safe_num($_POST['bedlinen'])."',
		`addinf_en`='".mysql_text_secure($_POST['addinf_en'])."',
		`addinf_ru`='".mysql_text_secure($_POST['addinf_ru'])."',
		`addinf_it`='".mysql_text_secure($_POST['addinf_it'])."',
		`doorarmored`='".safe_num($_POST['doorarmored'])."',
		`security`='".safe_num($_POST['security'])."',
		`internet`='".safe_num($_POST['internet'])."',
		
		`mprice`='".safe_num($_POST['mprice'])."',
		`h24price`='".safe_num($_POST['h24price'])."',
		
		`mprice_new`='".safe_num($_POST['mprice_new'])."',
		`h24price_new`='".safe_num($_POST['h24price_new'])."',
                `season_text_en`='".mysql_text_secure($_POST['season_text_en'])."',
                `season_text_ru`='".mysql_text_secure($_POST['season_text_ru'])."',
                `season_text_it`='".mysql_text_secure($_POST['season_text_it'])."',
		
		`ph1title_en`='".mysql_text_secure($_POST['ph1title_en'])."',
		`ph2title_en`='".mysql_text_secure($_POST['ph2title_en'])."',
		`ph3title_en`='".mysql_text_secure($_POST['ph3title_en'])."',
		`ph4title_en`='".mysql_text_secure($_POST['ph4title_en'])."',
		`ph5title_en`='".mysql_text_secure($_POST['ph5title_en'])."',
		`ph6title_en`='".mysql_text_secure($_POST['ph6title_en'])."',
		`ph7title_en`='".mysql_text_secure($_POST['ph7title_en'])."',
		`ph8title_en`='".mysql_text_secure($_POST['ph8title_en'])."',

		`ph1title_ru`='".mysql_text_secure($_POST['ph1title_ru'])."',
		`ph2title_ru`='".mysql_text_secure($_POST['ph2title_ru'])."',
		`ph3title_ru`='".mysql_text_secure($_POST['ph3title_ru'])."',
		`ph4title_ru`='".mysql_text_secure($_POST['ph4title_ru'])."',
		`ph5title_ru`='".mysql_text_secure($_POST['ph5title_ru'])."',
		`ph6title_ru`='".mysql_text_secure($_POST['ph6title_ru'])."',
		`ph7title_ru`='".mysql_text_secure($_POST['ph7title_ru'])."',
		`ph8title_ru`='".mysql_text_secure($_POST['ph8title_ru'])."',

		`ph1title_it`='".mysql_text_secure($_POST['ph1title_it'])."',
		`ph2title_it`='".mysql_text_secure($_POST['ph2title_it'])."',
		`ph3title_it`='".mysql_text_secure($_POST['ph3title_it'])."',
		`ph4title_it`='".mysql_text_secure($_POST['ph4title_it'])."',
		`ph5title_it`='".mysql_text_secure($_POST['ph5title_it'])."',
		`ph6title_it`='".mysql_text_secure($_POST['ph6title_it'])."',
		`ph7title_it`='".mysql_text_secure($_POST['ph7title_it'])."',
		`ph8title_it`='".mysql_text_secure($_POST['ph8title_it'])."',

		`district`='".safe_num($_POST['district'])."',
		`studio`='".safe_num($_POST['studio'])."',
		`nearattr_en`='".mysql_text_secure($_POST['nearattr_en'])."',
		`nearattr_ru`='".mysql_text_secure($_POST['nearattr_ru'])."',
		`nearattr_it`='".mysql_text_secure($_POST['nearattr_it'])."',
		`glemus_choice`='".(($_POST['glemus_choice']!='')?mysql_text_secure($_POST['glemus_choice']):'0')."',
		`page_title_en`='".mysql_text_secure($_POST['page_title_en'])."',
		`page_title_ru`='".mysql_text_secure($_POST['page_title_ru'])."',
		`page_title_it`='".mysql_text_secure($_POST['page_title_it'])."',
		`id_building`='".safe_num($_POST['id_building'])."',
		`meta_keywords_en`='".mysql_text_secure($_POST['meta_keywords_en'])."',
		`meta_keywords_ru`='".mysql_text_secure($_POST['meta_keywords_ru'])."',
		`meta_keywords_it`='".mysql_text_secure($_POST['meta_keywords_it'])."',

		`meta_description_en`='".mysql_text_secure($_POST['meta_description_en'])."',
		`meta_description_ru`='".mysql_text_secure($_POST['meta_description_ru'])."',
		`meta_description_it`='".mysql_text_secure($_POST['meta_description_it'])."',
		`investor`='".safe_num($_POST['investor'])."',
		`location`='".safe_num($_POST['location'])."',
		`appartment`='".safe_num($_POST['appartment'])."',
		`title_en`='".mysql_text_secure($_POST['title_en'])."',
		`title_ru`='".mysql_text_secure($_POST['title_ru'])."',
		`title_it`='".mysql_text_secure($_POST['title_it'])."',
		`num_dorm`='".safe_num($_POST['num_dorm'])."',
		
		`wprice`='".safe_num($_POST['wprice'])."',
		
		`wprice_new`='".safe_num($_POST['wprice_new'])."',		
		
		`pid_gallery`='".safe_num($_POST['pid_gallery'])."',

		`qphone`='".mysql_text_secure((((($_POST['qphone'])=='0'))?'0':1))."',
		`qstereo`='".mysql_text_secure((((($_POST['qstereo'])=='0'))?'0':1))."',
		`qlift` ='".mysql_text_secure((((($_POST['qlift'])=='0'))?'0':1))."',
		`qpilisos`='".mysql_text_secure((((($_POST['qpilisos'])=='0'))?'0':1))."',
		`qiron`='".mysql_text_secure((((($_POST['qiron'])=='0'))?'0':1))."',
		`qironboards`='".mysql_text_secure((((($_POST['qironboards'])=='0'))?'0':1))."',

		`qsafe`='".mysql_text_secure((((($_POST['qsafe'])=='0'))?'0':1))."',
		
		`season_price`='".mysql_text_secure((((($_POST['season_price'])=='0'))?'0':1))."',
		
		`qshowercabine` ='".mysql_text_secure((((($_POST['qshowercabine'])=='0'))?'0':1))."',
		`qshowercabinehido`='".mysql_text_secure((((($_POST['qshowercabinehido'])=='0'))?'0':1))."',
		`qbathtub`='".mysql_text_secure((((($_POST['qbathtub'])=='0'))?'0':1))."',
		`qbathtubhidro`='".mysql_text_secure((((($_POST['qbathtubhidro'])=='0'))?'0':1))."',
		`qwashingmashine`='".mysql_text_secure((((($_POST['qwashingmashine'])=='0'))?'0':1))."',
		`qwashingmashinedrier`='".mysql_text_secure((((($_POST['qwashingmashinedrier'])=='0'))?'0':1))."',

		`qhairdryer`='".mysql_text_secure((((($_POST['qhairdryer'])=='0'))?'0':1))."',
		`qtowels`='".mysql_text_secure((((($_POST['qtowels`='])=='0'))?'0':1))."',

		`qbedlinen`='".mysql_text_secure((((($_POST['qbedlinen'])=='0'))?'0':1))."',
		`qKitchenutensils`='".mysql_text_secure((((($_POST['qKitchenutensils'])=='0'))?'0':1))."',
		`qRefrigerator`='".mysql_text_secure((((($_POST['qRefrigerator'])=='0'))?'0':1))."',
		`qOven`='".mysql_text_secure((((($_POST['qOven'])=='0'))?'0':1))."',
		`qToaster`='".mysql_text_secure((((($_POST['qToaster'])=='0'))?'0':1))."',
		`qElectric_kettle`='".mysql_text_secure((((($_POST['qElectric_kettle'])=='0'))?'0':1))."',
		`qSecurity`='".mysql_text_secure((((($_POST['qSecurity'])=='0'))?'0':1))."',
		`qSwimming_pool`='".mysql_text_secure((((($_POST['qSwimming_pool'])=='0'))?'0':1))."',
		`qCoffee_press`='".mysql_text_secure((((($_POST['qCoffee_press'])=='0'))?'0':1))."',

		`qCoffee_maker`='".mysql_text_secure((((($_POST['qCoffee_maker'])=='0'))?'0':1))."',
		`qPlasma_TV`='".mysql_text_secure((((($_POST['qPlasma_TV'])=='0'))?'0':1))."',
		`qSimple_TV`='".mysql_text_secure((((($_POST['qSimple_TV'])=='0'))?'0':1))."',
		`qRadio`='".mysql_text_secure((((($_POST['qRadio'])=='0'))?'0':1))."',
		`qTerrace`='".mysql_text_secure((((($_POST['qTerrace'])=='0'))?'0':1))."',
		`qCard`='".mysql_text_secure((((($_POST['qCard'])=='0'))?'0':1))."',
		`double_sofa_bed`='".safe_num($_POST['double_sofa_bed'])."',
		`double_beds` ='".safe_num($_POST['double_beds'])."',
		`type_app` ='".safe_num($_POST['type_app'])."',
		
		`q_heating`='".mysql_text_secure((((($_POST['q_heating'])=='0'))?'0':1))."',
		`qcable_TV`='".mysql_text_secure((((($_POST['qcable_TV'])=='0'))?'0':1))."',
		`qfire_place`='".mysql_text_secure((((($_POST['qfire_place'])=='0'))?'0':1))."',
		`q_wifi`='".mysql_text_secure((((($_POST['q_wifi'])=='0'))?'0':1))."',
		`q_landline`='".mysql_text_secure((((($_POST['q_landline'])=='0'))?'0':1))."',
		`qsafe_box`='".mysql_text_secure((((($_POST['qsafe_box'])=='0'))?'0':1))."',
		`qwasher`='".mysql_text_secure((((($_POST['qwasher'])=='0'))?'0':1))."',		
		`qp_available`='".mysql_text_secure((((($_POST['qp_available'])=='0'))?'0':1))."',
		`q_wheelchair`='".mysql_text_secure((((($_POST['q_wheelchair'])=='0'))?'0':1))."',
		`type_term` ='".$_POST['type_term']."',		
		
		`max_capacity`='".safe_num($_POST['max_capacity'])."'
		 ,`url`='".str_replace('/','_',str_replace('.','_',str_replace(',','_',str_replace(' ','_',$_POST['url']))))."'
		 ,`bonus`='".safe_num($_POST['bonus'])."'

		where `id`='".$id."'";
		echo "<div style='background:lightblue;padding:10px;border:2px solid blue;'>";
		echo "<strong>Query snippet:</strong> " . substr($querys, 0, 200) . "...<br>";
		$rezult=mysql_query($querys);
		echo "<strong>Query result:</strong> " . ($rezult ? 'SUCCESS' : 'FAILED') . "<br>";
		$error = mysql_error();
		echo "<strong>MySQL Error:</strong> " . ($error ? $error : 'NONE') . "<br>";
		echo "</div>";
//		exit(1);

	  $url = $_POST['url'];	
	  $send_rss = '';
	  $send_rss = get_rind('send_rss',$id);
	
if($rezult and $url !='' and $send_rss ==0 )
{

	// send to abonati
	if($abonati_list)
	{
		foreach($abonati_list as $item)
		{
		if($item['id']>0)	
		{
			$str_search = "`id`='$id' ";
			
			if($item['type']>-1) $str_search = $str_search.((ceil($item['type'])>=0)?" and type = '".ceil($item['type'])."'":"");
			$str_search = $str_search.((ceil($item['num_room'])>0)?" and qrooms = '".ceil($item['num_room'])."'":"");
			$str_search = $str_search.((ceil($item['price_min'])>0)?" and ".((ceil($item['type_rent']))?"mprice":"h24price")." >=".ceil($item['price_min'])."":"");
			$str_search = $str_search.((ceil($item['price_max'])>0)?" and ".((ceil($item['type_rent']))?"mprice":"h24price")." <=".ceil($item['price_max'])."":"");
			$houses_list = get_list("*","houses",$str_search);			
			if($houses_list)
			{
				$to      = $item['email'];
			    $uid = $item['id'];
				$cod = $item['cod'];
				$h_url = $houses_list[0]['url'];				
				$h_id = $houses_list[0]['id'];
				$h_h24price	= $houses_list[0]['h24price'];
				$h_mprice	= $houses_list[0]['mprice'];
				$h_wprice	= $houses_list[0]['wprice'];
				
				if($item['lang']=='ru')
				{	
					 $h_name = $houses_list[0]['address_ru'];	
					 $h_name = $houses_list[0]['address_en'];	
					 $body = "Новый объект недвижимости, соответствующий указанным вами критериям, был добавлен на";
					 $body .= "<a href='http://glemus.com/' >www.glemus.com</a><br />";
					 $body .='
						 <table width="480"  border="1" cellpadding="4"  cellspacing="0" bordercolor="#edede9" >
							<tr>
								<td style="width: 188px;" >	
										  <div style="height: 143px;overflow: hidden;text-align: center;margin-top: 5px !important;margin-bottom: 5px !important;margin-left: 5px;padding: 0px;width: 186px;" >
															<a href="http://glemus.com/houses/'.$h_url.'.html" target="_blank">                                      
															  <img src="http://logisticsmoldova.com/services/houses/'.$h_id.'_1list.jpg" style="border: 5px solid #edede9;max-width: 180px;">
															</a>  
										  </div>												
								</td>
								<td style="float: left;width: 285px;font-size: 17px;" >			    
														<table width="285" style="font-family: Tahoma;font-size: 11px;color: #5C5C5C;text-decoration: none;text-align: justify;margin-left: 10px;" border="0" align="left" cellpadding="3" cellspacing="3">                                                        
														  <tbody><tr>
															<td style="width:170px;">&nbsp;&nbsp;<strong>ID</strong></td>
															<td>'.$h_id.'</td>
															 <td rowspan="6" style="width:30px;">
																  <a title="Click here to check the reservation schedule" style="cursor:pointer" onclick="openWin('.$h_id.',index-2);">
																	  <img alt="Click here to check the reservation schedule" src="http://glemus.com/img/calendar.gif" width="18" border="0">
																  </a>                                         
															 </td>
														  </tr>                                    
														  <tr>
															<td colspan="2">
																	<h2 style="color: #585C27;margin: 0;padding: 0;font-size: 12px;text-align: center;padding: 0px;margin: 0px;margin-top: 5px;" >
																	  <a style="color: #585C27;margin: 0;padding: 0;font-size: 12px;text-align: center;padding: 0px;margin: 0px;text-decoration: none;" 
																	    href="http://glemus.com/houses/'.$h_url.'.html" target="_blank">  
																			   '.$h_name.'                                              
																	   </a>    
																	</h2>
															</td>
														  </tr>                            
														  <tr>
															<td style="width:170px;"><strong>Num of bedrooms</strong></td>
															<td>'.$h_room.'</td>
														  </tr>
														  <tr>
															<td style="width:170px;"><strong>Monthly Rate</strong></td>
															<td>'.$h_mprice.' €                                    </td>
														  </tr>
														  <tr>
															<td style="width:170px;"><strong>Weekly Rate</strong></td>
															<td>'.$h_wprice.' €</td>
														  </tr>
														  <tr>
															<td style="width:170px;"><strong>Daily Rate</strong></td>
															<td>'.$h_h24price.' €</td>
														  </tr>                                 
														 </tbody>
												  </table>
								</td>
							</tr>	
						</table>					 
					 ';
					 $body .= "<div style='clear:both'></div><br /><a href='http://glemus.com/rent_edit.php?email=$to&cod=$cod#rss' >Изменить параметры поиска</a>";
					 $body .= "<br /><a href='http://glemus.com/en/index.php?cancel_member=$uid' >Отказаться от регистрации</a>";
					 $subject = "Новый объект недвижимости на glemus.com ";
					 $headers  = 'MIME-Version: 1.0' . "\r\n";
					 $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
					 $headers .= 'From: GLEMUS <support@glemus.com>' . "\r\n";				
				}
				else
				{	
					 $h_name = $houses_list[0]['address_en'];	
					 $body = "New property option that may correspond to your requirements has been added to the listing on ";
					 $body .= "<a href='http://glemus.com/' >www.glemus.com</a><br />";
					 $body .='
						 <table width="480"  border="1" cellpadding="4"  cellspacing="0" bordercolor="#edede9" >
							<tr>
								<td style="width: 188px;" >						 										
										  <div style="height: 143px;overflow: hidden;text-align: center;margin-top: 5px !important;margin-bottom: 5px !important;margin-left: 5px;padding: 0px;width: 186px;" >
															<a href="http://glemus.com/en/houses/'.$h_url.'.html" target="_blank">                                      
															  <img src="http://logisticsmoldova.com/services/houses/'.$h_id.'_1list.jpg" style="border: 5px solid #edede9;max-width: 180px;">
															</a>  
										  </div>
								</td>
								<td style="float: left;width: 285px;font-size: 17px;" >									
									    
														<table width="285" style="font-family: Tahoma;font-size: 11px;color: #5C5C5C;text-decoration: none;text-align: justify;margin-left: 10px;" border="0" align="left" cellpadding="3" cellspacing="3">                                                        
														  <tbody><tr>
															<td style="width:170px;">&nbsp;&nbsp;<strong>ID</strong></td>
															<td>'.$h_id.'</td>
															 <td rowspan="6" style="width:30px;">
																  <a title="Click here to check the reservation schedule" style="cursor:pointer" onclick="openWin('.$h_id.',index-2);">
																	  <img alt="Click here to check the reservation schedule" src="http://glemus.com/img/calendar.gif" width="18" border="0">
																  </a>                                         
															 </td>
														  </tr>                                    
														  <tr>
															<td colspan="2">
																	<h2 style="color: #585C27;margin: 0;padding: 0;font-size: 12px;text-align: center;padding: 0px;margin: 0px;margin-top: 5px;" >
																	  <a style="color: #585C27;margin: 0;padding: 0;font-size: 12px;text-align: center;padding: 0px;margin: 0px;text-decoration: none;" 
																	    href="http://glemus.com/en/houses/'.$h_url.'.html" target="_blank">  
																			   '.$h_name.'                                              
																	   </a>    
																	</h2>
															</td>
														  </tr>                            
														  <tr>
															<td style="width:170px;"><strong>Num of bedrooms</strong></td>
															<td>'.$h_room.'</td>
														  </tr>
														  <tr>
															<td style="width:170px;"><strong>Monthly Rate</strong></td>
															<td>'.$h_mprice.' €                                    </td>
														  </tr>
														  <tr>
															<td style="width:170px;"><strong>Weekly Rate</strong></td>
															<td>'.$h_wprice.' €</td>
														  </tr>
														  <tr>
															<td style="width:170px;"><strong>Daily Rate</strong></td>
															<td>'.$h_h24price.' €</td>
														  </tr>                                 
														 </tbody>
													  </table>
								</td>
							</tr>	
						</table>				 
					 ';
					 $body .= "<div style='clear:both'></div><br /><a href='http://glemus.com/en/rent_edit.php?email=$to&cod=$cod#rss' >Refine search</a>";
					 $body .= "<br /><a href='http://glemus.com/en/index.php?cancel_member=$uid' >Cancel membership</a>";
					 $subject = "New property option on glemus.com ";
					 $headers  = 'MIME-Version: 1.0' . "\r\n";
					 $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
					 $headers .= 'From: GLEMUS <support@glemus.com>' . "\r\n";	
			    }						    
				mail($to,$subject, $body,$headers);				
		    }		
			}		 
				
		}
		//insemnam ca sa transmis
		
		$qq1="update `houses` set `send_rss`='1' where `id`='".$id."' ";   
		$ress=mysql_query($qq1); 		
	}
	// end send to abonati
}		
	
	// incarcam foto pt glemus
		if (is_uploaded_file($_FILES['picture_g']['tmp_name']))
		{
			move_uploaded_file($_FILES['picture_g']['tmp_name'],$picture_path.$id."_g.jpg"); 	
		}
	// initializam clasa de resize
	$obj  = new ImgUtils();
	
	for($i=1;$i<=22;$i++)
	{
		
		if (is_uploaded_file($_FILES['picture_'.$i.'_b']['tmp_name']))
		{
		
		
                    // plan
                    if($i==8)
                    {
								move_uploaded_file($_FILES['picture_'.$i.'_b']['tmp_name'],$picture_path.$id."_".$i.".jpg");                                
                                // big
                                ImageThumb($picture_path.$id."_".$i.".jpg",$picture_path.$id."_".$i."b.jpg", "jpg",1024);				
								mysql_query("update `$table` set `photo".$i."b`='".$picture_path.$id."_".$i."b.jpg' where `id`='".$id."'");
                                
                                //little				
								ImageThumb($picture_path.$id."_".$i.".jpg",$picture_path.$id."_".$i.".jpg", "jpg",300);	
								mysql_query("update `$table` set `photo".$i."`='".$picture_path.$id."_".$i.".jpg' where `id`='".$id."'");                                
					}   
                    else
                   // restul
                    {    
					   if (is_jpeg($_FILES['picture_'.$i.'_b']["name"]))
					   {
							
							// 1 img original   _b$i
						    move_uploaded_file($_FILES['picture_'.$i.'_b']['tmp_name'],$picture_path.$id."_".$i."b.jpg");                                
							$file_b = $picture_path.$id."_".$i."b.jpg";	
							$file_new = $picture_path.$id."_".$i;
							
						    // 2 img big slider in detail _$ibig
							$obj->Make($file_b,$file_new.'big.jpg', 0,0,272,181, 1, false);
							// 3 - foto mici din detatlii 76px pe 58px  var _l = little
							$obj->Make($file_b,$file_new.'l.jpg', 0,0,76,58, 1, false);
							
							//4 - foto pentru aviable now 200px pe proportie va fi _a = available							
							$obj->Make($file_b,$file_new.'a.jpg', 0,0,200,200, 1, false);
							
							//5 - foto pentru lista catalog now 175px pe 116 px proportie va fi _a = available
							$obj->Make($file_b,$file_new.'list.jpg', 0,0,175,116, 1, false);

					        if($i==1)
							{
								//5 - foto pentru lista prima pagina glemus 220px pe 170px
								$obj->Make($file_b,$file_new.'g.jpg', 0,0,220,170, 1, false);

								//6 - foto pentru lista prima pagina glemus 480px pe 257px
								$obj->Make($file_b,$file_new.'h.jpg', 0,0,480,257, 0, false);									
							}
							
							//punem water_mark
							$path = $file_b;								
							$image = imagecreatefromstring(file_get_contents($path));
							$w = imagesx($image);
							$h = imagesy($image);
							$watermark = imagecreatefrompng($_SERVER['DOCUMENT_ROOT'].'/img/watermark.png');
							$ww = imagesx($watermark);
							$wh = imagesy($watermark);
							imagecopy($image, $watermark, (($w/2)-($ww/2)), $h/2-$wh/2, 0, 0, $ww, $wh);
							imagejpeg($image,$path);
							// end watermark
							
							/*
							// big
 						    ImageThumb($picture_path.$id."_".$i.".jpg",$picture_path.$id."_".$i."b.jpg", "jpg",1024);		
							// echo "=mic".$picture_path.$id."_".$i.".jpg";
							//little				
						    ImageThumb($picture_path.$id."_".$i.".jpg",$picture_path.$id."_".$i.".jpg", "jpg",125);	
						   */
					  }
                  }    
	      }
        }
        

	mysql_query("delete from `".$db_prefix."_credit_method` where `house_id`='".$id."'");
	echo mysql_error();
	$cart_arr = $_POST['cart'];
	if (is_array($cart_arr))
	{
		foreach($cart_arr as $cart_item)
		{
			mysql_query("insert into `".$db_prefix."_credit_method` values('','".$id."','".$cart_item."')");
		}
	}

	echo mysql_error();
     header("Location:".$page_list);
	exit();
}



if ($id>0)
{
	if(isset($_GET['del_fotog']))
	{
	  // glemus
	  if (file_exists($picture_path.$id."_g.jpg"))
	  {
		 unlink($picture_path.$id."_g.jpg");
	  }	
	}
	
	$edit_item = get_item($table,$id);
	
	// define('RESTORE_CHARSET', 'cp1251');
	
	
	
	foreach($edit_item as $ek => $ei) {

	   $edit_item[$ek] = mb_convert_encoding($edit_item[$ek], "utf-8", "windows-1251");
	}

	if (isset($_GET['del_foto']))
	{
		$num_foto = ceil($_GET['del_foto']);
		mysql_query("update `$table` set `photo".$num_foto."`='' where `id`='".$id."'");
		mysql_query("update `$table` set `photo".$num_foto."b`='' where `id`='".$id."'");
		
		if (file_exists($picture_path.$id."_".$num_foto.".jpg"))
		{
			unlink($picture_path.$id."_".$num_foto.".jpg");
		}		
		if (file_exists($picture_path.$id."_".$num_foto."b.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."b.jpg");
		}
		// default
		if (file_exists($picture_path.$id."_".$num_foto."big.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."big.jpg");
		}		
		// littlle
		if (file_exists($picture_path.$id."_".$num_foto."l.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."l.jpg");
		}
		// list
		if (file_exists($picture_path.$id."_".$num_foto."list.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."list.jpg");
		}
		// glemus
		if (file_exists($picture_path.$id."_".$num_foto."g.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."g.jpg");
		}
		
		// available
		if (file_exists($picture_path.$id."_".$num_foto."a.jpg"))
		{
			unlink($picture_path.$id."_".$num_foto."a.jpg");
		}		
		
	}
}
else
{
	$edit_item = array();
}
//echo mysql_error();
//echo "<pre>";print_r($edit_item);echo"</pre>";
/*
$type_list = array("rent"=>"Аренда","sell"=>"Продажа");
$comercial_type = array("");


$office_type_list = array("В офисном здании","Отдельностоящий");*/

$credit_cart_list = get_list("*",$db_prefix."_credit_cart","","id","ASC");
$credit_method_list = get_list("*","`".$db_prefix."_credit_method`","`house_id`='$id'");
$credit_method_arr = array();
foreach($credit_method_list as $credit_method_item)
{
	$credit_method_arr[] = $credit_method_item['credit_cart_id'];
}
//echo "<pre>";print_r($credit_method_list);echo"</pre>";

$investor_list = get_list("*",$db_prefix."_investor","","name","asc");
$location_list = get_list("*",$db_prefix."_location","","title","asc");

$bonus_group = get_rows("bonus_group");

$agent_list = get_rows("agent");

$buildings = get_rows("tbl_building");

$houses_type_list = array("Дом","Квартира","Townhouses");

$mebeli_type_list = array("Плохое","Хорошее","Отличное");

$yes_no_list = array("Да","Нет");
$glemus_chois_list = array("Y"=>"Да","N"=>"Нет");
$reverce_yes_no_list = array("Нет","Да");
$yes_no_list_funiture = array('2'=>"Нет",'1'=>"Да",'3'=>"Частично меблировано");
$yes_no_list_furnishing  = array('1'=>"Furnishing ",'2'=>"Unfurnished ",'3'=>"Partly Furnished ");
//echo "<pre>";print_r($disctict_list);echo"</pre>";

$small_bize = 80;
$big_bize = 190;

class ImgUtils
{  
   static function Make($imgPath,$imgThumbPath, $top = 0, $left = 0, $t_wd = 0, $t_ht = 0, $type = 0, $copyright=false)
    // type = 0 foratat la inaltimea sau latima specificata 
    // type = 1 scaleaza dupa inaltime sau latima
    // type = 2 copie o bucata din imagine   
    {      	  	
     $image_info = self::GetImgSize($imgPath); // see EXIF for faster way
   
     switch ($image_info['mime']) {
        case 'image/gif':
            if (imagetypes() & IMG_GIF)  { // not the same as IMAGETYPE
                $im = imageCreateFromGIF($imgPath) ;                 
            } else {
                $ermsg = 'GIF images are not supported<br />';
            }
            break;
        case 'image/jpeg':
            if (imagetypes() & IMG_JPG)  {
                $im = imageCreateFromJPEG($imgPath) ;
            } else {
                $ermsg = 'JPEG images are not supported<br />';
            }
            break;
        case 'image/png':
            if (imagetypes() & IMG_PNG)  {
                $im = imageCreateFromPNG($imgPath) ;
            } else {
                $ermsg = 'PNG images are not supported<br />';
            }
            break;
        case 'image/wbmp':
            if (imagetypes() & IMG_WBMP)  {
                $im = imageCreateFromWBMP($imgPath) ;
            } else {
                $ermsg = 'WBMP images are not supported<br />';
            }
            break;        
        default:
            $ermsg = $image_info['mime'].' images are not supported<br />';
            break;
    }
    
    if (!isset($ermsg)) 
    {    	 
    	if     ( $type == 1 )  $finim = self::rezWidthOrHeght($im,$t_wd, $t_ht);  
    	elseif ( $type == 2 )  $finim = self::rezCopy($im, $top, $left, $t_wd, $t_ht);   	        
        else 			       $finim = self::rezWidthAndHeght($im,$t_wd, $t_ht);

        if ($copyright) $finim = self::GetCopyright($finim, $copyright);
        
        //self::CreateRecursiveDirectory($imgThumbPath);
          
        switch ($image_info['mime'])
		{
	     case 'image/gif' : if (imagetypes() & IMG_GIF) imagegif ($finim, $imgThumbPath, 80); break;
		 case 'image/jpeg':	if (imagetypes() & IMG_JPG) imagejpeg($finim, $imgThumbPath, 80); break;
		 case 'image/png' :	if (imagetypes() & IMG_PNG) imagepng ($finim, $imgThumbPath, 8, NULL); break;
		 case 'image/wbmp':	if (imagetypes() & IMG_WBMP) imagewbmp($finim, $imgThumbPath, ImageColorClosest(255,255,255)); break;
		 case 'image/bmp' :	if (imagetypes() & IMG_WBMP) imagejpeg($finim, $imgThumbPath, 80); break;
		 default: imagejpeg($finim, $imgThumbPath, 80); break;
		}
		imageDestroy($im);
		imageDestroy($finim);
    }
    
    return isset($ermsg)?$ermsg:NULL;    
  }
  
  static function GetImgSize($imgPath) 
  {
  	return getImageSize($imgPath) ; // see EXIF for faster way
  }
  
  static function rezWidthOrHeght($im,$t_wd, $t_ht)
  {
    	$o_wd = imagesx($im);  $o_ht = imagesy($im);
        
          if ($o_wd < $t_wd) $t_wd = $o_wd;
          if ($o_ht < $t_ht) $t_ht = $o_ht;
        
          if ($o_ht > $o_wd)
          {        
            if ($t_ht < $o_ht) $t_wd = round( $o_wd * $t_ht / $o_ht);          
            if ($t_wd < $o_wd) $t_ht = round( $o_ht * $t_wd / $o_wd);
          }
          else
          {
            if ($t_wd < $o_wd) $t_ht = round( $o_ht * $t_wd / $o_wd);          
            if ($t_ht < $o_ht) $t_wd = round( $o_wd * $t_ht / $o_ht);          
          }
          $finim = imageCreateTrueColor($t_wd,$t_ht);  
          self::setTransparency($finim, $im);
               
          imageCopyResampled($finim, $im, 0, 0, 0, 0, $t_wd, $t_ht, $o_wd, $o_ht);
   	return $finim;
  }
  
  static function rezWidthAndHeght($im,$t_wd, $t_ht)
  {
    	$w0 = imagesx($im);  $h0 = imagesy($im); 
    	if ($w0/$h0 < $t_wd/$t_ht) 
    	  { $rap = $t_wd/$w0; $dstW = $t_wd;         $dstH = $h0*$t_wd/$w0; }
		else 					   
		  { $rap = $t_ht/$h0; $dstW = $w0*$t_ht/$h0; $dstH = $t_ht; }
		
		if ($w0/$h0 < $t_wd/$t_ht)	
		  { $rap = $t_wd/$w0; $dstW = $t_wd;         $dstH = $h0*$t_wd/$w0; }
		else 						
		  { $rap = $t_ht/$h0; $dstW = $w0*$t_ht/$h0; $dstH = $t_ht; }

		$finim = imagecreatetruecolor($t_wd,$t_ht);
		self::setTransparency($finim, $im);
		
		imagecopyresampled($finim, $im, 0, 0,($dstW/2-$t_wd/2)/$rap, ($dstH/2 - $t_ht/2)/$rap, $t_wd, $t_ht, $t_wd/$rap, $t_ht/$rap);
	 return $finim;
  }
  
  static function rezCopy($im, $top, $left, $t_wd, $t_ht)
  {
  	$finim = imagecreatetruecolor($t_wd,$t_ht);
  	self::setTransparency($finim, $im);
	imagecopyresampled($finim, $im, 0, 0, $left, $top, $t_wd, $t_ht, $t_wd, $t_ht );
	  
	return $finim;
  } 
  
  static function GetCopyright($im, $src)
  {	
    	$copyright = imagecreatefrompng($src);
    	$wc = imagesx($copyright);  $hc = imagesy($copyright);
    	$w0 = imagesx($im);  $h0 = imagesy($im);    	    	
    	imagecopy($im, $copyright, $w0-$wc, $h0-$hc, 0, 0, $wc, $hc);    	    	    	
    	return $im;
  }
  
  static function setTransparency($new_image,$image_source)
  {
    imagecolortransparent($new_image, imagecolorallocatealpha($new_image, 0, 0, 0, 127));
    imagealphablending($new_image, false);
    imagesavealpha($new_image, true);
  }
  
}



function ImageThumb($sourceImage, $destImage, $type = "png",$w) {

$type = strtolower($type);
$imageSize = getimagesize($sourceImage);
$wi=$imageSize[0];$hi=$imageSize[1];

$newWidth=$w; $newHeight=$w;
if ($wi>$newWidth || $hi>$newHeight) 
  {
  if($wi<$hi)			$newWidth=($newHeight/$hi)*$wi;
  elseif ($wi>$hi)	$newHeight=($newWidth/$wi)*$hi;
  } 
else { $newWidth=$wi; $newHeight=$hi;}

switch(image_type_to_mime_type($imageSize[2])) {
case "image/jpeg":
$image = imagecreatefromjpeg($sourceImage);
break;
case "image/gif":
$image = imagecreatefromgif($sourceImage);
break;
case "image/png":
$image = imagecreatefrompng($sourceImage);
break;
default:
$t = image_type_to_mime_type($imageSize[2]);
echo "The file type {$t} is not supported, please use either jpeg, gif, or png";
break;}
$thumb = imagecreatetruecolor($newWidth, $newHeight);
imagecopyresampled($thumb, $image, 0, 0, 0, 0, $newWidth, $newHeight, $imageSize[0], $imageSize[1]);
switch($type) {
case "jpg":
case "jpeg":
imagejpeg($thumb, $destImage);
break;
case "gif":
imagegif($thumb, $destImage);
break;
case "png":
imagepng($thumb, $destImage);
break;
default:
"The image type {$type} is not supported, please choose another.";
break;}
imagedestroy($image);
imagedestroy($thumb);

}
?>