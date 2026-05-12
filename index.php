<?
include "../include/mysql.php";
include "../include/function.php";

session_start();
	if (!$_SESSION['ADMIN_loged']){
		header('Location: login.php');
		exit();
	}

if (isset($_GET['module']))
{
	$module = $_GET['module'];
}
else
{
	$module = "investor_list";
}

db_open();

include "module/".$module.".php";

$comercial_street_list = get_list("*",$db_prefix."_comercial_street","","title_en","asc");

$i=0;


// send email one month before aviability
$today = date('Y-m-d');
$query="SELECT id,liber_data,
                    DATEDIFF(
                       (liber_data),'$today'          
                       ) AS days_left              
                 FROM houses";
$res = mysql_query($query);
	if ($res)
	{
		if (mysql_num_rows($res)>0)
		{			$result = array();
			while ($arr = mysql_fetch_assoc($res))
			{
				if($arr['days_left']==30) {
					/*
					 $id_hou = $arr['id'];
				     $to = 'batter@glemus.com';			
					 $body = "House ".$arr['title_en']." with id $id_hou expired after one week.";
					 $subject = "Expired ID ".$arr['id'];
					 $headers  = 'MIME-Version: 1.0' . "\r\n";
					 $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
					 $headers .= 'From: GLEMUS <support@glemus.com>' . "\r\n";
				     mail($to,$subject, $body,$headers);	
						*/
				}
			}			
		}
	}
?>
        <HTML>
        <HEAD>
        <TITLE>Admin zone</TITLE>
        <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=windows-1251">
        <LINK REL="STYLESHEET" TYPE="TEXT/CSS" HREF="/include/css/admin_style.css">
        
		<script type="text/javascript" src="/include/js/jquery.js"></script>

        <script language="JavaScript" src="/include/js/fieldBG.js" type="text/javascript"></script>

        <link rel="StyleSheet" href="/include/js/dtree/dtree.css" type="text/css" />
        <script type="text/javascript" src="/include/js/dtree/dtree.js"></script>
	
<!-- by Spy  -->
<script type="text/javascript" src="/include/editor/tiny_mce.js"></script>
<script type="text/javascript">
	// O2k7 skin
	tinyMCE.init({
		// General options
		mode : "exact",
		elements : "local_en,local_ru,addinf_en,addinf_ru,addinf_it,ph8title_ru,ph8title_en,ph8title_it",
		theme : "advanced",
		skin : "o2k7",
		plugins : "pagebreak,style,advimage,advlink,media,paste,visualchars,inlinepopups",

		// Theme options
		theme_advanced_buttons1 : "bold,|,italic,|,underline,|,strikethrough,|,&nbsp;,justifyleft,|,justifycenter,|,justifyright,|,justifyfull,|,bullist,|,numlist,|,blockquote,|,cleanup,|,removeformat,|,code,|,undo,|,redo",
		theme_advanced_buttons2 : "pastetext,|,pasteword,|,link,|,unlink,|,image,|,media,|,charmap,|,forecolor,|,backcolor,|,outdent,|,indent",
		theme_advanced_buttons3 : "formatselect,|,fontsizeselect",
		theme_advanced_buttons4 : "",

		theme_advanced_toolbar_location : "top",
		theme_advanced_toolbar_align : "left",
		theme_advanced_statusbar_location : "bottom",
		theme_advanced_resizing : true,
		theme_advanced_resize_horizontal : false,


		// Example content CSS (should be your site CSS)
		content_css : "css/content.css",

		// Drop lists for link/image/media/template dialogs
		external_link_list_url : "lists/link_list.js",
		external_image_list_url : "lists/image_list.js",
		media_external_list_url : "lists/media_list.js",
		convert_urls : false

	});
</script>
<!-- /TinyMCE -->


        </HEAD>
        <body >
<table class="table"  width="100%" height="100%"  >
		<tr>
			<td valign="top" height="25" background="/include/img/logo_bg.jpg" class="tableTop">
				<table   width="100%"    cellpadding="0" cellspacing="0" style="padding:0px; margin:0px;">

					<tr>
					<td align="Left" valign="middle"   >&nbsp;&nbsp;&nbsp;<img src="/img/logotip.jpg" border="0" height="50"></td>
					<td height="35" align="Left" valign="middle"   style="color:#ffffff">&nbsp;&nbsp;
					<!-- <font style="font-size:10px;">Вы находитесь в разделе:</font> <span class="header"><b> / Каталог Автомобилей</b><b> // Доб. японские авто</b></span>-->
					</TD>
<td align="right" style="padding-right:15px;color:#ffffff">&nbsp;&nbsp;<font style="font-size:10px;">Today: <strong><?=date("d F Y",time())?>г.</strong><br/></font></td>

					<td  align="center"valign="middle"  width="50">
											<form name="exit" action="login.php" method="get" style="padding:0; margin:0;">
						<input type="hidden" value="exit" name="exit">
						<input type="submit" value="Выход" name="exit_value" class="" style="height:60px;width:60px;">
						</form>

						</td>
					</tr>
				</table>

			</TD>
		</tr>
		<tr>
			<td valign="top"  height="1"></TD>
		</tr>

		<tr>
			<td valign="top" height="100%"   >
				<table class="table" width="100%"   >

					<tr>
						<td  align="Left" valign="top" class="table2" width="200" ><div class="dtree"><center><!--<p><a href="javascript: d.openAll();">Раскрыть меню</a> | <a href="javascript: d.closeAll();">Свернуть Меню</a></p> -->
        </center>
        <? include "left_menu.php"; ?>
        </TD>
						<td valign="top" align="left"  class="table2"   >&nbsp;<center>
		<? include "tpl/".$module."_tpl.php"; ?>
</center>
 </td>

					</tr>
				</table>


			</TD>
		</tr>
		<tr  bgcolor="#cfcfcf" >
			<td  class="table2" align="center" valign="middle" height="15">2006 &copy;</TD>
		</tr>
	</table>

</body></html><!-//FOOTER//-->