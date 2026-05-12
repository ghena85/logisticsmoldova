
<div class="dtree">
	<center>
	<p><a href="javascript: d.openAll();">open ALL</a> | <a href="javascript: d.closeAll();">close ALL</a></p>
	</center>

<script type="text/javascript">
                <!--
		d = new dTree('d','/include/js/dtree/img/');
		d.add(0,-1,'www.logisticsmoldova.com','http://www.logisticsmoldova.com.com','','_blank');
		d.add(4,0,'Импорт','index.php?module=import_file');
		d.add(5,0,'Apartments','');
			<?
            $zona_list['offices']   = 'Offices';
			$zona_list['buildigns']  = 'Buildings';
			
			foreach($zona_list as $k=>$zona_item) {
			 //echo $k.'<br />';
             if($k=='offices')  
             {
			 ?>			   		  
    		    d.add(<?=(10+$i*5)?>,5,'<?=$zona_item?>','');
				d.add(<?=(11+$i*5)?>,<?=(10+$i*5)?>,'Properties','index.php?module=comercial_list');
			 <?php $i++; 
             }
			 
             elseif($k=='buildigns')
             { 		 
			?>                                    
    		    d.add(<?=(10+$i*5)?>,5,'<?=$zona_item?>','');
				d.add(<?=(11+$i*5)?>,<?=(10+$i*5)?>,'Properties','index.php?module=building_list');
			<? $i++; 
			 }
             else
             { 		 
			?>                                    
			    d.add(<?=(10+$i*5)?>,5,'<?=$zona_item?>','');
				d.add(<?=(11+$i*5)?>,<?=(10+$i*5)?>,'Properties','index.php?module=houses_list&zona=<?=$k?>');
				d.add(<?=(12+$i*5)?>,<?=(10+$i*5)?>,'investors','index.php?module=investor_list&zona=<?=$k?>');
				
			<? $i++; 
			 }
			
			
			} ?>
			
			
			/*
		d.add(30,0,'Offices','');
			<? foreach($comercial_street_list as $k=>$comercial_street_item){?>
				d.add(<?=(31+$k)?>,30,'<?=$comercial_street_item['title_en']?>','index.php?module=comercial_list&address_id=<?=$comercial_street_item['id']?>','','_parent');
			<? } ?>*/
	    // d.add(57,0,'Buildings','index.php?module=building_list','','_parent');
		d.add(57,0,'Best Apartments','index.php?module=best_list','','_parent');
		d.add(57,0,'Client Testimonials','index.php?module=review_list','','_parent');
		d.add(57,0,'Featured Article','index.php?module=article_list','','_parent');		
	    d.add(57,0,'Phone Contact','index.php?module=phone_list','','_parent');
		d.add(57,0,'Bonus Group','index.php?module=bonus_list','','_parent');

		d.add(57,0,'Blog Comments','index.php?module=blog_comments_list','','_parent');		
		
		d.add(58,0,'Agents','index.php?module=agents_list','','_parent');
		d.add(58,0,'Users','index.php?module=users_list','','_parent');
		d.add(58,0,'Abonati','index.php?module=abonati_list','','_parent');
		d.add(59,0,'Offices streets','index.php?module=comercial_street_list','','_parent');
		d.add(60,0,'Достопримечательности','index.php?module=sightseeing_list','','_parent');
		d.add(61,0,'Аэропорт','index.php?module=flight_list','','_parent');
		d.add(62,0,'Гостевая','index.php?module=guestbk_list','','_parent');
		d.add(63,0,'Ссылки','index.php?module=links_list','','_parent');
		d.add(64,0,'Курс валют','index.php?module=currency_list','','_parent');
		d.add(65,0,'Фильтры для гостевой','index.php?module=guestbook_filters_list','','_parent');
		d.add(66,0,'Клиенты','index.php?module=logotypes_list','','_parent');
		d.add(67,0,'Новости','index.php?module=news_list&lang=1','','_parent');
		d.add(68,0,'Развлечения','index.php?module=leisure_list','','_parent');
		d.add(100,0,'Отели','index.php?module=hotel_list','','_parent');
		d.add(101,0,'Credit carts','index.php?module=credit_cart_list','','_parent');


		d.add(160,0,'Change password','index.php?module=password','','_parent');

		document.write(d);

		d.openAll();

			//-->
			</script>
			<?php/*
			echo "<pre>";
			print_r($zona_list);
			echo "</pre>";*/
			?>