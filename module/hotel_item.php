<?

$table="hotels";
$page_list="index.php?module=hotel_list";
$page_item="index.php?module=hotel_item";

$picture_path = "../services/hotels/";

if (isset($_POST['submit_x']))
{
	if ($_POST['id']<>"")
	{
		$id = ceil($_POST['id']);
	}
	else
	{
		mysql_query("insert into `$table`(`id`) values('')");
		$id = mysql_insert_id();
	}

	mysql_query("update `$table` set
	`hname_en`='".mysql_secure($_POST['hname_en'])."',
	`hname_ru`='".mysql_secure($_POST['hname_ru'])."',
	`hname_it`='".mysql_secure($_POST['hname_it'])."',

	`haddress_en`='".mysql_secure($_POST['haddress_en'])."',
	`haddress_ru`='".mysql_secure($_POST['haddress_ru'])."',
	`haddress_it`='".mysql_secure($_POST['haddress_it'])."',

	`hnewspapers_en`='".mysql_secure($_POST['hnewspapers_en'])."',
	`hnewspapers_ru`='".mysql_secure($_POST['hnewspapers_ru'])."',
	`hnewspapers_it`='".mysql_secure($_POST['hnewspapers_it'])."',

	`hcheckout_en`='".mysql_secure($_POST['hcheckout_en'])."',
	`hcheckout_ru`='".mysql_secure($_POST['hcheckout_ru'])."',
	`hcheckout_it`='".mysql_secure($_POST['hcheckout_it'])."',

	`hphone_en`='".mysql_secure($_POST['hphone_en'])."',
	`hphone_ru`='".mysql_secure($_POST['hphone_ru'])."',
	`hphone_it`='".mysql_secure($_POST['hphone_it'])."',

	`hroomserv_ru`='".mysql_secure($_POST['hroomserv_ru'])."',
	`hroomserv_en`='".mysql_secure($_POST['hroomserv_en'])."',
	`hroomserv_it`='".mysql_secure($_POST['hroomserv_it'])."',

	`hcards`='".mysql_secure($_POST['hcards'])."',
	`hqrooms`='".mysql_secure($_POST['hqrooms'])."',
	`hrating`='".mysql_secure($_POST['hrating'])."',
	`hdesttrain`='".mysql_secure($_POST['hdesttrain'])."',
	`hdestair`='".mysql_secure($_POST['hdestair'])."',
	`hcity`='".mysql_secure($_POST['hcity'])."',
	`district`='".mysql_secure($_POST['district'])."',
	`free_transfer`='".mysql_secure($_POST['free_transfer'])."',
	`access_point`='".mysql_secure($_POST['access_point'])."',
	`glemus_choice`='".mysql_secure($_POST['glemus_choice'])."',

	`htv_en`='".mysql_secure($_POST['htv_en'])."',
	`htv_ru`='".mysql_secure($_POST['htv_ru'])."',
	`htv_it`='".mysql_secure($_POST['htv_it'])."',

	`hbar_en`='".mysql_secure($_POST['hbar_en'])."',
	`hbar_ru`='".mysql_secure($_POST['hbar_ru'])."',
	`hbar_it`='".mysql_secure($_POST['hbar_it'])."',

	`hminibar_en`='".mysql_secure($_POST['hminibar_en'])."',
	`hminibar_ru`='".mysql_secure($_POST['hminibar_ru'])."',
	`hminibar_it`='".mysql_secure($_POST['hminibar_it'])."',

	`hrest_en`='".mysql_secure($_POST['hrest_en'])."',
	`hrest_ru`='".mysql_secure($_POST['hrest_ru'])."',
	`hrest_it`='".mysql_secure($_POST['hrest_it'])."',

	`hlaundry_en`='".mysql_secure($_POST['hlaundry_en'])."',
	`hlaundry_ru`='".mysql_secure($_POST['hlaundry_ru'])."',
	`hlaundry_it`='".mysql_secure($_POST['hlaundry_it'])."',

	`hfitclub_en`='".mysql_secure($_POST['hfitclub_en'])."',
	`hfitclub_ru`='".mysql_secure($_POST['hfitclub_ru'])."',
	`hfitclub_it`='".mysql_secure($_POST['hfitclub_it'])."',

	`hlaundrypr_en`='".mysql_secure($_POST['hlaundrypr_en'])."',
	`hlaundrypr_ru`='".mysql_secure($_POST['hlaundrypr_ru'])."',
	`hlaundrypr_it`='".mysql_secure($_POST['hlaundrypr_it'])."',


	`hfax_en`='".mysql_secure($_POST['hfax_en'])."',
	`hfax_ru`='".mysql_secure($_POST['hfax_ru'])."',
	`hfax_it`='".mysql_secure($_POST['hfax_it'])."',

	`helevator_en`='".mysql_secure($_POST['helevator_en'])."',
	`helevator_ru`='".mysql_secure($_POST['helevator_ru'])."',
	`helevator_it`='".mysql_secure($_POST['helevator_it'])."',

	`haircond_en`='".mysql_secure($_POST['haircond_en'])."',
	`haircond_ru`='".mysql_secure($_POST['haircond_ru'])."',
	`haircond_it`='".mysql_secure($_POST['haircond_it'])."',

	`hbcenter_en`='".mysql_secure($_POST['hbcenter_en'])."',
	`hbcenter_ru`='".mysql_secure($_POST['hbcenter_ru'])."',
	`hbcenter_it`='".mysql_secure($_POST['hbcenter_it'])."',

	`hopen24h_en`='".mysql_secure($_POST['hopen24h_en'])."',
	`hopen24h_ru`='".mysql_secure($_POST['hopen24h_ru'])."',
	`hopen24h_it`='".mysql_secure($_POST['hopen24h_it'])."',

	`hconf_en`='".mysql_secure($_POST['hconf_en'])."',
	`hconf_ru`='".mysql_secure($_POST['hconf_ru'])."',
	`hconf_it`='".mysql_secure($_POST['hconf_it'])."',

	`htennis_en`='".mysql_secure($_POST['htennis_en'])."',
	`htennis_ru`='".mysql_secure($_POST['htennis_ru'])."',
	`htennis_it`='".mysql_secure($_POST['htennis_it'])."',

	`hbaby_en`='".mysql_secure($_POST['hbaby_en'])."',
	`hbaby_ru`='".mysql_secure($_POST['hbaby_ru'])."',
	`hbaby_it`='".mysql_secure($_POST['hbaby_it'])."',

	`hpool_en`='".mysql_secure($_POST['hpool_en'])."',
	`hpool_ru`='".mysql_secure($_POST['hpool_ru'])."',
	`hpool_it`='".mysql_secure($_POST['hpool_it'])."',

	`hcasino_en`='".mysql_secure($_POST['hcasino_en'])."',
	`hcasino_ru`='".mysql_secure($_POST['hcasino_ru'])."',
	`hcasino_it`='".mysql_secure($_POST['hcasino_it'])."',

	`hcoffe_en`='".mysql_secure($_POST['hcoffe_en'])."',
	`hcoffe_ru`='".mysql_secure($_POST['hcoffe_ru'])."',
	`hcoffe_it`='".mysql_secure($_POST['hcoffe_it'])."',

	`hjacuzzi_en`='".mysql_secure($_POST['hjacuzzi_en'])."',
	`hjacuzzi_ru`='".mysql_secure($_POST['hjacuzzi_ru'])."',
	`hjacuzzi_it`='".mysql_secure($_POST['hjacuzzi_it'])."',

	`hsafe_en`='".mysql_secure($_POST['hsafe_en'])."',
	`hsafe_ru`='".mysql_secure($_POST['hsafe_ru'])."',
	`hsafe_it`='".mysql_secure($_POST['hsafe_it'])."',

	`hmassage_en`='".mysql_secure($_POST['hmassage_en'])."',
	`hmassage_ru`='".mysql_secure($_POST['hmassage_ru'])."',
	`hmassage_it`='".mysql_secure($_POST['hmassage_it'])."',


	`hpetsallow_en`='".mysql_secure($_POST['hpetsallow_en'])."',
	`hpetsallow_ru`='".mysql_secure($_POST['hpetsallow_ru'])."',
	`hpetsallow_it`='".mysql_secure($_POST['hpetsallow_it'])."',

	`hparking_en`='".mysql_secure($_POST['hparking_en'])."',
	`hparking_ru`='".mysql_secure($_POST['hparking_ru'])."',
	`hparking_it`='".mysql_secure($_POST['hparking_it'])."',

	`htransfer_en`='".mysql_secure($_POST['htransfer_en'])."',
	`htransfer_ru`='".mysql_secure($_POST['htransfer_ru'])."',
	`htransfer_it`='".mysql_secure($_POST['htransfer_it'])."',

	`hsauna_en`='".mysql_secure($_POST['hsauna_en'])."',
	`hsauna_ru`='".mysql_secure($_POST['hsauna_ru'])."',
	`hsauna_it`='".mysql_secure($_POST['hsauna_it'])."',

	`hhair_en`='".mysql_secure($_POST['hhair_en'])."',
	`hhair_ru`='".mysql_secure($_POST['hhair_ru'])."',
	`hhair_it`='".mysql_secure($_POST['hhair_it'])."',

	`hsol_en`='".mysql_secure($_POST['hsol_en'])."',
	`hsol_ru`='".mysql_secure($_POST['hsol_ru'])."',
	`hsol_it`='".mysql_secure($_POST['hsol_it'])."',

	`hbeauty_en`='".mysql_secure($_POST['hbeauty_en'])."',
	`hbeauty_ru`='".mysql_secure($_POST['hbeauty_ru'])."',
	`hbeauty_it`='".mysql_secure($_POST['hbeauty_it'])."',

	`hspoolpr_en`='".mysql_secure($_POST['hspoolpr_en'])."',
	`hspoolpr_ru`='".mysql_secure($_POST['hspoolpr_ru'])."',
	`hspoolpr_it`='".mysql_secure($_POST['hspoolpr_it'])."',

	`hspool_en`='".mysql_secure($_POST['hspool_en'])."',
	`hspool_ru`='".mysql_secure($_POST['hspool_ru'])."',
	`hspool_it`='".mysql_secure($_POST['hspool_it'])."',

	`hexch_en`='".mysql_secure($_POST['hexch_en'])."',
	`hexch_ru`='".mysql_secure($_POST['hexch_ru'])."',
	`hexch_it`='".mysql_secure($_POST['hexch_it'])."',

	`htitle1_en`='".mysql_secure($_POST['htitle1_en'])."',
	`htitle1_ru`='".mysql_secure($_POST['htitle1_ru'])."',
	`htitle1_it`='".mysql_secure($_POST['htitle1_it'])."',
	`hpr1`='".mysql_secure($_POST['hpr1'])."',

	`htitle2_en`='".mysql_secure($_POST['htitle2_en'])."',
	`htitle2_ru`='".mysql_secure($_POST['htitle2_ru'])."',
	`htitle2_it`='".mysql_secure($_POST['htitle2_it'])."',
	`hpr2`='".mysql_secure($_POST['hpr2'])."',

	`htitle3_en`='".mysql_secure($_POST['htitle3_en'])."',
	`htitle3_ru`='".mysql_secure($_POST['htitle3_ru'])."',
	`htitle3_it`='".mysql_secure($_POST['htitle3_it'])."',
	`hpr3`='".mysql_secure($_POST['hpr3'])."',

	`htitle4_en`='".mysql_secure($_POST['htitle4_en'])."',
	`htitle4_ru`='".mysql_secure($_POST['htitle4_ru'])."',
	`htitle4_it`='".mysql_secure($_POST['htitle4_it'])."',
	`hpr4`='".mysql_secure($_POST['hpr4'])."',

	`htitle5_en`='".mysql_secure($_POST['htitle5_en'])."',
	`htitle5_ru`='".mysql_secure($_POST['htitle5_ru'])."',
	`htitle5_it`='".mysql_secure($_POST['htitle5_it'])."',
	`hpr5`='".mysql_secure($_POST['hpr5'])."',

	`htitle6_en`='".mysql_secure($_POST['htitle6_en'])."',
	`htitle6_ru`='".mysql_secure($_POST['htitle6_ru'])."',
	`htitle6_it`='".mysql_secure($_POST['htitle6_it'])."',
	`hpr6`='".mysql_secure($_POST['hpr6'])."',

	`htitle7_en`='".mysql_secure($_POST['htitle7_en'])."',
	`htitle7_ru`='".mysql_secure($_POST['htitle7_ru'])."',
	`htitle7_it`='".mysql_secure($_POST['htitle7_it'])."',
	`hpr7`='".mysql_secure($_POST['hpr7'])."',

	`htitle8_en`='".mysql_secure($_POST['htitle8_en'])."',
	`htitle8_ru`='".mysql_secure($_POST['htitle8_ru'])."',
	`htitle8_it`='".mysql_secure($_POST['htitle8_it'])."',
	`hpr8`='".mysql_secure($_POST['hpr8'])."',

	`htitle9_en`='".mysql_secure($_POST['htitle9_en'])."',
	`htitle9_ru`='".mysql_secure($_POST['htitle9_ru'])."',
	`htitle9_it`='".mysql_secure($_POST['htitle9_it'])."',
	`hpr9`='".mysql_secure($_POST['hpr9'])."',

	`htitle10_en`='".mysql_secure($_POST['htitle10_en'])."',
	`htitle10_ru`='".mysql_secure($_POST['htitle10_ru'])."',
	`htitle10_it`='".mysql_secure($_POST['htitle10_it'])."',
	`hpr10`='".mysql_secure($_POST['hpr10'])."',

	`htitle11_en`='".mysql_secure($_POST['htitle11_en'])."',
	`htitle11_ru`='".mysql_secure($_POST['htitle11_ru'])."',
	`htitle11_it`='".mysql_secure($_POST['htitle11_it'])."',
	`hpr11`='".mysql_secure($_POST['hpr11'])."',


	`htitle12_en`='".mysql_secure($_POST['htitle12_en'])."',
	`htitle12_ru`='".mysql_secure($_POST['htitle12_ru'])."',
	`htitle12_it`='".mysql_secure($_POST['htitle12_it'])."',
	`hpr12`='".mysql_secure($_POST['hpr12'])."',

	`ph1title_en`='".mysql_secure($_POST['ph1title_en'])."',
	`ph1title_ru`='".mysql_secure($_POST['ph1title_ru'])."',
	`ph1title_it`='".mysql_secure($_POST['ph1title_it'])."',

	`ph2title_en`='".mysql_secure($_POST['ph2title_en'])."',
	`ph2title_ru`='".mysql_secure($_POST['ph2title_ru'])."',
	`ph2title_it`='".mysql_secure($_POST['ph2title_en'])."',

	`ph3title_en`='".mysql_secure($_POST['ph3title_en'])."',
	`ph3title_ru`='".mysql_secure($_POST['ph3title_ru'])."',
	`ph3title_it`='".mysql_secure($_POST['ph3title_it'])."',

	`ph4title_en`='".mysql_secure($_POST['ph4title_en'])."',
	`ph4title_ru`='".mysql_secure($_POST['ph4title_ru'])."',
	`ph4title_it`='".mysql_secure($_POST['ph4title_it'])."',

	`ph5title_en`='".mysql_secure($_POST['ph5title_en'])."',
	`ph5title_ru`='".mysql_secure($_POST['ph5title_ru'])."',
	`ph5title_it`='".mysql_secure($_POST['ph5title_it'])."',

	`ph6title_en`='".mysql_secure($_POST['ph6title_en'])."',
	`ph6title_ru`='".mysql_secure($_POST['ph6title_ru'])."',
	`ph6title_it`='".mysql_secure($_POST['ph6title_it'])."',

	`ph7title_en`='".mysql_secure($_POST['ph7title_en'])."',
	`ph7title_ru`='".mysql_secure($_POST['ph7title_ru'])."',
	`ph7title_it`='".mysql_secure($_POST['ph7title_it'])."',



	`page_title_en`='".mysql_secure($_POST['page_title_en'])."',
	`page_title_ru`='".mysql_secure($_POST['page_title_ru'])."',
	`page_title_it`='".mysql_secure($_POST['page_title_it'])."',

	`meta_keywords_en`='".mysql_secure($_POST['meta_keywords_en'])."',
	`meta_keywords_ru`='".mysql_secure($_POST['meta_keywords_ru'])."',
	`meta_keywords_it`='".mysql_secure($_POST['meta_keywords_it'])."',

	`meta_description_en`='".mysql_secure($_POST['meta_description_en'])."',
	`meta_description_ru`='".mysql_secure($_POST['meta_description_ru'])."',
	`meta_description_it`='".mysql_secure($_POST['meta_description_it'])."',

	`hmore_en`='".mysql_text_secure($_POST['hmore_en'])."',
	`hmore_ru`='".mysql_text_secure($_POST['hmore_ru'])."',
	`hmore_it`='".mysql_text_secure($_POST['hmore_it'])."'

	 where `id`='".$id."'");
	echo mysql_error();
	for($i=1;$i<=7;$i++)
	{
		if (is_uploaded_file($_FILES['picture_'.$i.'_s']['tmp_name']))
		{
			if (is_jpeg($_FILES['picture_'.$i.'_s']["name"]))
			{				move_uploaded_file($_FILES['picture_'.$i.'_s']['tmp_name'],$picture_path.$id."_".$i.".jpg");
				chmod($picture_path.$id."_".$i.".jpg",0644);
				mysql_query("update `$table` set `photo".$i."`='".$picture_path.$id."_".$i.".jpg' where `id`='".$id."'");
				echo mysql_error();
			}
		}
		if (is_uploaded_file($_FILES['picture_'.$i.'_b']['tmp_name']))
		{
			if (is_jpeg($_FILES['picture_'.$i.'_b']["name"]))
			{				move_uploaded_file($_FILES['picture_'.$i.'_b']['tmp_name'],$picture_path.$id."_".$i."b.jpg");
				chmod($picture_path.$id."_".$i."b.jpg",0644);
				mysql_query("update `$table` set `photo".$i."b`='".$picture_path.$id."_".$i."b.jpg' where `id`='".$id."'");
			}
		}
	}

	echo mysql_error();
	header("Location:".$page_list);
	exit();
}

$id = ceil($_GET['id']);

if ($id>0)
{
	$edit_item = get_item($table,$id);
	if (isset($_GET['del_foto']))
	{
		$num_foto = ceil($_GET['del_foto']);
		mysql_query("update `$table` set `photo".$num_foto."`='' where `id`='".$id."'");
		mysql_query("update `$table` set `photo".$num_foto."b`='' where `id`='".$id."'");
		@unlink($edit_item['photo'.$num_foto]);
		@unlink($edit_item['photo'.$num_foto.'b']);
	}
}
else
{
	$edit_item = array();
}

$small_size = 80;
$big_size = 190;

?>