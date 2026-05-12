<?

$table="houses";
include "../../include/mysql.php";
db_open();

$houses_list = get_list("*",$table);
foreach($houses_list as $houses_item)
{
	for($i=1;$i<=7;$i++)
	{
		echo "update `houses` set `photo".$i."b`='".$houses_item['photo'.$i.'b']."' where `id`='".$houses_item['id']."';<br>";
	}
}

db_close();
?>
