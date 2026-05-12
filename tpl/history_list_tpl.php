<? if($_GET['ma']==1){?><script language="javascript">alert("Payment Confirmation Message sent to investor");</script> <? }?>
<? if($_GET['ma']==2){?><script language="javascript">alert("Error. Payment Confirmation Message not sent to investor");</script> <? }?>
<? if($_GET['ma']==3){?><script language="javascript">alert("No e-mail address for this investor");</script> <? }?>

<TABLE cellSpacing="0" cellPadding="5" align="center" width="100%"  border=0  >
	<tr><td><p><a href="<?=$page_item?>"><img src="/include/img/d1.gif" border="0"></a></p>
	  <p><a  href="index.php?module=history_list&house_id=<? echo idc();?>&an=07&luna=<? echo lunac();?>">2007</a>
	  <a  href="index.php?module=history_list&house_id=<? echo idc();?>&an=08&luna=<? echo lunac();?>">2008</a>
      <a  href="index.php?module=history_list&house_id=<? echo idc();?>&an=09&luna=<? echo lunac();?>">2009</a>
      <a  href="index.php?module=history_list&house_id=<? echo idc();?>&an=10&luna=<? echo lunac();?>">2010</a>
      <a  href="index.php?module=history_list&house_id=<? echo idc();?>&an=11&luna=<? echo lunac();?>">2011</a>
	  <a  href="index.php?module=history_list&house_id=<? echo idc();?>&an=12&luna=<? echo lunac();?>">2012</a>
	  <a  href="index.php?module=history_list&house_id=<? echo idc();?>&an=13&luna=<? echo lunac();?>">2013</a>
	  <a  href="index.php?module=history_list&house_id=<? echo idc();?>&an=14&luna=<? echo lunac();?>">2014</a>
	  <a  href="index.php?module=history_list&house_id=<? echo idc();?>&an=15&luna=<? echo lunac();?>">2015</a>	 
	  <a  href="index.php?module=history_list&house_id=<? echo idc();?>&an=16&luna=<? echo lunac();?>">2016</a>
	  <a  href="index.php?module=history_list&house_id=<? echo idc();?>&an=17&luna=<? echo lunac();?>">2017</a> 
	  <a  href="index.php?module=history_list&house_id=<? echo idc();?>&an=18&luna=<? echo lunac();?>">2018</a> 
	   <a  href="index.php?module=history_list&house_id=<? echo idc();?>&an=19&luna=<? echo lunac();?>">2019</a>
      </p>
	  <p><a  href="index.php?module=history_list&house_id=<? echo idc();?>&luna=1&an=<?  echo anc(); ?>">&#1071;&#1085;&#1074;&#1072;&#1088;&#1100;</a> 
	     <a  href="index.php?module=history_list&house_id=<? echo idc();?>&luna=2&an=<? echo anc();?>">&#1060;&#1077;&#1074;&#1088;&#1072;&#1083;&#1100;</a>
		 <a  href="index.php?module=history_list&house_id=<? echo idc();?>&luna=3&an=<? echo anc();?>">M&#1072;&#1088;&#1090;</a>
		 <a  href="index.php?module=history_list&house_id=<? echo idc();?>&luna=4&an=<? echo anc();?>">&#1040;&#1087;&#1088;&#1077;&#1083;&#1100;</a>
		 <a  href="index.php?module=history_list&house_id=<? echo idc();?>&luna=5&an=<? echo anc();?>">&#1052;&#1072;&#1081;</a>
		 <a  href="index.php?module=history_list&house_id=<? echo idc();?>&luna=6&an=<? echo anc();?>">&#1048;&#1102;&#1085;&#1100;</a>
		 <a  href="index.php?module=history_list&house_id=<? echo idc();?>&luna=7&an=<? echo anc();?>">&#1048;&#1102;&#1083;&#1100;</a>
		 <a  href="index.php?module=history_list&house_id=<? echo idc();?>&luna=8&an=<? echo anc();?>">A&#1074;&#1075;&#1091;&#1089;&#1090;</a>
		 <a  href="index.php?module=history_list&house_id=<? echo idc();?>&luna=9&an=<? echo anc();?>">&#1057;&#1077;&#1085;&#1090;&#1103;&#1073;&#1088;&#1100;</a>
		 <a  href="index.php?module=history_list&house_id=<? echo idc();?>&luna=10&an=<? echo anc();?>">O&#1082;&#1090;&#1103;&#1073;&#1088;&#1100;</a>
		 <a  href="index.php?module=history_list&house_id=<? echo idc();?>&luna=11&an=<? echo anc();?>">&#1053;&#1086;&#1103;&#1073;&#1088;&#1100;</a>
		 <a  href="index.php?module=history_list&house_id=<? echo idc();?>&luna=12&an=<? echo anc();?>">&#1044;&#1077;&#1082;&#1072;&#1073;&#1088;&#1100;</a>
		    </p></td></tr>
	<TR>
		<td>
			<TABLE cellSpacing="0" cellPadding="0" align="center"  border="0"   width="100%">
				<form name="TableEdit[]" action="<?=$page_list?>" method="post">

				<tr>
					<td valign="top">
						<TABLE class="tableList">
							<tr>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Edit</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Active</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Date</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Delete</b> </a></td>
							</TR>
							<? 
							
							function anc(){
								if((isset($_GET['an'])!=null)){
								//echo "tot bine an ";
								$an=$_GET['an'];
							}else{
								$an=date("y");
								//echo $an;
							}
							return $an;
							}
							
							function lunac(){
								if((isset($_GET['luna'])!=null)){
								//echo "tot bine luna";
								$luna=$_GET['luna'];
							}else{
								$luna=date("m");
								//echo $luna;
							}
							return $luna;
							}
							
							function idc(){
							if((isset($_GET['house_id']))){
								//echo "tot bine luna";
								$id_ap=$_GET['house_id'];
							}else{
								$id_ap=442;
								//echo $luna;
							}
							return $id_ap;
							}
							
							$an=anc();
							$luna=lunac();
							$ida=idc();
							echo $ida;
							
		$luni=array('&#1071;&#1085;&#1074;&#1072;&#1088;&#1100;','&#1060;&#1077;&#1074;&#1088;&#1072;&#1083;&#1100;','M&#1072;&#1088;&#1090;','&#1040;&#1087;&#1088;&#1077;&#1083;&#1100;','&#1052;&#1072;&#1081;','&#1048;&#1102;&#1085;&#1100;','&#1048;&#1102;&#1083;&#1100;','A&#1074;&#1075;&#1091;&#1089;&#1090;','&#1057;&#1077;&#1085;&#1090;&#1103;&#1073;&#1088;&#1100;','O&#1082;&#1090;&#1103;&#1073;&#1088;&#1100;','&#1053;&#1086;&#1103;&#1073;&#1088;&#1100;','&#1044;&#1077;&#1082;&#1072;&#1073;&#1088;&#1100;');
							echo "&#1048;&#1085;&#1092;&#1086;&#1088;&#1084;&#1072;&#1094;&#1080;&#1103; &#1079;&#1072;  ".$luni[$luna-1]." 20".$an ;
							
							//$luna=rand(1,12);
							foreach($edit_list as $edit_item) {
							
							if((date("m",$edit_item['check_in'])==$luna)and(date("y",$edit_item['check_in'])==$an)){
							
							?>
<TR style="cursor: default;" onMouseOver="setPointer(this, 1, 'over', '#CCCCCC', '#E3F0F9', '#C2D2E9');" onMouseOut="setPointer(this, 1, 'out', '#CCCCCC', '#E3F0F9', '#C2D2E9');" onMouseDown="setPointer(this, 1, 'click', '#CCCCCC', '#E3F0F9', '#C2D2E9');">
	<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;">
	<a title="&#1043;&#1106;&#1043;&#1168;&#1043;¤&#1043; &#1043;&#1028;&#1043;&#1030;&#1043;&#1025;&#1043;°&#1043;®&#1043;&#1118;&#1043; &#1043;&#1030;&#1043;&#1112;"   href="<?=$page_item?>&id=<?=$edit_item['id']?>" ><img border="0"  width="15" src="/include/img/edit.png" /></a>&nbsp;</TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;"  
title="&#1043;&#1039;&#1043;&#1110;&#1043;&#1038;&#1043;«&#1043;&#1025;&#1043;&#1028;&#1043;®&#1043;&#1118;&#1043; &#1043;&#1030;&#1043;&#1112;" href="<?=$page_list?>&id=<?=$edit_item['id']?>&action=show&update=<?=(($edit_item['publish']=="1")?"0":"1")?>" ><img border="0" src="/include/img/img/lnk_<?=$edit_item['publish']?>.gif"></TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><? //echo $edit_item['check_in'];?><?=put_date($edit_item['check_in'])." - ".put_date($edit_item['check_out'])?>&nbsp;</TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;" title="&#1043;“&#1043;¤&#1043; &#1043;«&#1043;&#1025;&#1043;&#1030;&#1043;&#1112;" href="#" onClick="javascript:if(confirm('&#1043;‚&#1043;» &#1043;µ&#1043;®&#1043;&#1030;&#1043;&#1025;&#1043;&#1030;&#1043;&#1168; &#1043;&#1110;&#1043;¤&#1043; &#1043;«&#1043;&#1025;&#1043;&#1030;&#1043;&#1112;?')){location.href='<?=$page_list?>&id=<?=$edit_item['id']?>&action=delete'} "><img  border="0" width="15" src="/include/img/trash.png" /></a>&nbsp;</TD>
							</TR>
							<? }
							}
							
							 ?>
<TR style="cursor: default;" onMouseOver="setPointer(this, 1, 'over', '#CCCCCC', '#E3F0F9', '#C2D2E9');" onMouseOut="setPointer(this, 1, 'out', '#CCCCCC', '#E3F0F9', '#C2D2E9');" onMouseDown="setPointer(this, 1, 'click', '#CCCCCC', '#E3F0F9', '#C2D2E9');">
 <TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;">
 <a title=""   href="index.php?module=month_item&house_id=<? echo $_GET['house_id'];?>&luna=<? echo lunac();?>&an=<? echo anc();?>" ><img border="0"  width="15" src="/include/img/edit.png" />
 </a>&nbsp;</TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><a style="text-decoration:none;"  title="&#1043;&#1039;&#1043;&#1110;&#1043;&#1038;&#1043;«&#1043;&#1025;&#1043;&#1028;&#1043;®&#1043;&#1118;&#1043; &#1043;&#1030;&#1043;&#1112;" href="<?=$page_list?>&id=<?=$edit_item['id']?>&action=show&update=<?=(($edit_item['publish']=="1")?"0":"1")?>" ><img border="0" src="/include/img/img/lnk_<?=$edit_item['publish']?>.gif"></TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"><? echo "&#1054;&#1073;&#1097;&#1072;&#1103; &#1080;&#1085;&#1092;&#1086;&#1088;&#1084;&#1072;&#1094;&#1080;&#1103; &#1079;&#1072; &#1084;&#1077;&#1089;&#1103;&#1094;"//echo $edit_item['check_in'];?><? //=put_date($edit_item['check_in'])." - ".put_date($edit_item['check_out'])?>&nbsp;</TD>
								<TD class="tdTop" bgcolor="#CCCCCC" class="tdTop" ALIGN="center" style="padding:5px;text-decoration:none;"></TD>
							</TR>
							<tr>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Edit</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Active</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Title</b> </a></td>
								<td class="tableListTdHed" align="left" nowrap="nowrap" width=""><a href="#" style="color: rgb(255, 255, 255);"><b>Delete</b> </a></td>
							</TR>
						</table>
					</td>
				</tr>
				</form>
			</table>
		</td>
	</tr>
</table>