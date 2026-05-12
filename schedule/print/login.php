<?
include "../../../include/mysql.php";
include "../../../include/function.php";
session_start();

if ($_GET['exit']=='exit'){session_destroy();
header('Location: ../../../schedule/index.php');
		exit();
}

if(isset($_POST["fpassword"]))
{
	db_open();
	$config = get_item($db_prefix.'_config',1);
	if($_POST["fpassword"]==$config['admin_password'])
	{
		$_SESSION['ADMIN_loged']=true;
		header('Location: index.php');
		exit();
	}
}

$msg="Password:";
if(isset($_POST["fpassword"]) )
{
$msg="Correct password: ";
}

$logo = "../../../img/glemus_fax.gif";

?>
<html>
<head>
<title>.:: LOGISTICSMOLCOVA.COM Schedule-Password protected area ::.</title>
<script language="JavaScript">
<!--
function MM_swapImgRestore() { //v3.0
  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
}

function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}

function MM_findObj(n, d) { //v4.0
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && document.getElementById) x=document.getElementById(n); return x;
}

function MM_swapImage() { //v3.0
  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)
   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}
}

//-->
</script>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1251">
<link rel="stylesheet" href="../pic/style.css" type="text/css">
</head>

<body bgcolor="#FFFFFF" text="#000000" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" onLoad="f1.fpassword.focus();">
<table width="100%" border="0" cellspacing="0" cellpadding="0" height="100%">
  <tr>
    <td>
    <form action="login.php" method="POST" id="f1">
      <div align="center">
        <p><a href="index.php"><img src=<?=$logo?>></a></p>
        <p><strong>Schedule-Password protected area</strong><br>
        </p>
        <table width="220" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td class="small02" width="3">&nbsp;</td>
            <td class="small02">&nbsp;</td>
          </tr>
          <tr>
            <td class="small02">&nbsp;</td>
            <td class="small02"><b><font color="#000066"><?=$msg?></font></b></td>
          </tr>
          <tr>
            <td class="small02">&nbsp;</td>
            <td class="small02">
              <input name="fpassword" id="fpassword" type="password" class="barr">
            </td>
          </tr>
        </table>
        <table width="220" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td class="small01" height="5">&nbsp;</td>
          </tr>
          <tr>
            <td class="small02">
            	<input type="image" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image2','','/include/img/b_enter_h.gif',1)" name="Image2" border="0" src="/include/img/b_enter_p.gif" width="128" height="37">
            </td>
          </tr>
        </table>
        <br>
      </div>
      </form>
    </td>
  </tr>
</table>
</body>
</html>
