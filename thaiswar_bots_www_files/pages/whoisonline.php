<?php
if(!defined('INITIALIZED'))
	exit;

if(count($config['site']['worlds']) > 1)
{
	foreach($config['site']['worlds'] as $idd => $world_n)
	{
		if($idd == (int) $_REQUEST['world'])
		{
			$world_id = $idd;
			$world_name = $world_n;
		}
	}
}
if(!isset($world_id))
{
	$world_id = 0;
	$world_name = $config['server']['serverName'];
}
if(count($config['site']['worlds']) > 1)
{
	$main_content .= '<TABLE BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%><TR><TD></TD><TD>
	<FORM ACTION="" METHOD=get><INPUT TYPE="hidden" NAME="subtopic" VALUE="whoisonline"><TABLE WIDTH=100% BORDER=0 CELLSPACING=1 CELLPADDING=4><TR><TD BGCOLOR="'.$config['site']['vdarkborder'].'" CLASS=white><B>World Selection</B></TD></TR><TR><TD BGCOLOR="'.$config['site']['darkborder'].'">
	<TABLE BORDER=0 CELLPADDING=1><TR><TD>Players online on world:</TD><TD><SELECT SIZE="1" NAME="world">';
	foreach($config['site']['worlds'] as $id => $world_n)
	{
		if($id == $world_id)
			$main_content .= '<OPTION VALUE="'.htmlspecialchars($id).'" selected="selected">'.htmlspecialchars($world_n).'</OPTION>';
		else
			$main_content .= '<OPTION VALUE="'.htmlspecialchars($id).'">'.htmlspecialchars($world_n).'</OPTION>';
	}
	$main_content .= '</SELECT> </TD><TD><INPUT TYPE="image" NAME="Submit" ALT="Submit" SRC="'.$layout_name.'/images/buttons/sbutton_submit.gif">
		</TD></TR></TABLE></TABLE></FORM></TABLE>';
}
$orderby = 'name';
if(isset($_REQUEST['order']))
{
	if($_REQUEST['order']== 'level')
		$orderby = 'level';
	elseif($_REQUEST['order'] == 'vocation')
		$orderby = 'vocation';
}
$players_table = $SQL->tableName('players');
$storage_table = $SQL->tableName('player_storage');
$bot_marker = 'EXISTS (SELECT 1 FROM ' . $storage_table . ' AS `bot_storage` WHERE `bot_storage`.' . $SQL->fieldName('player_id') . ' = ' . $players_table . '.' . $SQL->fieldName('id') . ' AND `bot_storage`.' . $SQL->fieldName('key') . ' = 59432 AND `bot_storage`.' . $SQL->fieldName('value') . ' = ' . $SQL->quote('1') . ')';
$players_online_data = $SQL->query('SELECT ' . $SQL->tableName('accounts') . '.' . $SQL->fieldName('flag') . ', ' . $players_table . '.' . $SQL->fieldName('name') . ', ' . $players_table . '.' . $SQL->fieldName('vocation') . ', ' . $players_table . '.' . $SQL->fieldName('kills') . ', ' . $players_table . '.' . $SQL->fieldName('deaths') . ', ' . $players_table . '.' . $SQL->fieldName('assists') . ', ' . $players_table . '.' . $SQL->fieldName('tmp_kills') . ', ' . $players_table . '.' . $SQL->fieldName('tmp_deaths') . ', ' . $players_table . '.' . $SQL->fieldName('tmp_assists') . ', ' . $players_table . '.' . $SQL->fieldName('promotion') . ', ' . $players_table . '.' . $SQL->fieldName('level') . ', ' . $players_table . '.' . $SQL->fieldName('skull') . ', ' . $players_table . '.' . $SQL->fieldName('looktype') . ', ' . $players_table . '.' . $SQL->fieldName('lookaddons') . ', ' . $players_table . '.' . $SQL->fieldName('lookhead') . ', ' . $players_table . '.' . $SQL->fieldName('lookbody') . ', ' . $players_table . '.' . $SQL->fieldName('looklegs') . ', ' . $players_table . '.' . $SQL->fieldName('lookfeet') . ', ' . $bot_marker . ' AS ' . $SQL->fieldName('is_bot') . ' FROM ' . $SQL->tableName('accounts') . ', ' . $players_table . ' WHERE ' . $players_table . '.' . $SQL->fieldName('world_id') . ' = ' . $SQL->quote($world_id) . ' AND ' . $players_table . '.' . $SQL->fieldName('online') . ' = ' . $SQL->quote(1) . ' AND ' . $SQL->tableName('accounts') . '.' . $SQL->fieldName('id') . ' = ' . $players_table . '.' . $SQL->fieldName('account_id') . ' ORDER BY ' . $SQL->fieldName($orderby))->fetchAll();
$number_of_players_online = 0;
$number_of_bots_online = 0;
$vocations_online_count = array(0,0,0,0,0); // change it if you got more then 5 vocations
$players_rows = '';

foreach($players_online_data as $player)
{
	if((int) $player['is_bot'] === 1)
	{
		$number_of_bots_online++;
		continue;
	}

	$vocations_online_count[$player['vocation']] += 1;
	$bgcolor = (($number_of_players_online++ % 2 == 1) ?  $config['site']['darkborder'] : $config['site']['lightborder']);
	$skull = '';
	if ($player['skull'] == 4)
		$skull = "<img style='border: 0;' src='./images/skulls/redskull.gif'/>";
	else if ($player['skull'] == 5)
		$skull = "<img style='border: 0;' src='./images/skulls/blackskull.gif'/>";

	$players_rows .= '<TR BGCOLOR='.$bgcolor.'><TD WIDTH=5%><img src="' . $config['site']['outfit_images_url'] . '?id=' . $player['looktype'] . '&addons=' . $player['lookaddons'] . '&head=' . $player['lookhead'] . '&body=' . $player['lookbody'] . '&legs=' . $player['looklegs'] . '&feet=' . $player['lookfeet'] . '" alt="" /></td><TD WIDTH=32%><A HREF="?subtopic=characters&name='.urlencode($player['name']).'">'.htmlspecialchars($player['name']).$skull.'<img src="' . $config['site']['flag_images_url'] . $player['flag'] . $config['site']['flag_images_extension'] . '" title="Country: ' . $player['flag'] . '" alt="' . $player['flag'] . '" /></A></TD><TD WIDTH=7%>'.$player['level'].'</TD>
	<TD WIDTH=24%>[' . $player['kills'] . ' / ' . $player['assists'] . ' / ' . $player['deaths'] . ']</TD>
	<TD WIDTH=15%>[<b>' . $player['tmp_kills'] . '</b> / ' . $player['tmp_assists'] . ' / ' . $player['tmp_deaths'] . ']</TD>
	<TD WIDTH=17%>'.htmlspecialchars($vocation_name[$player['promotion']][$player['vocation']]).'</TD></TR>';
}		
if($number_of_players_online == 0)
{
	$status_message = 'No human-controlled characters are online on <b>' . htmlspecialchars($config['site']['worlds'][$world_id]) . '</b>.';
	if($number_of_bots_online > 0)
		$status_message .= ' <b>' . $number_of_bots_online . '</b> server-controlled bot characters are online and counted separately.';
	$main_content .= '<TABLE BORDER=0 CELLSPACING=1 CELLPADDING=4 WIDTH=100%><TR BGCOLOR="'.$config['site']['vdarkborder'].'"><TD CLASS=white><B>Server Status</B></TD></TR><TR BGCOLOR='.$config['site']['darkborder'].'><TD><TABLE BORDER=0 CELLSPACING=1 CELLPADDING=1><TR><TD>' . $status_message . '</TD></TR></TABLE></TD></TR></TABLE><BR>';
}
else
{
	$status_message = 'Currently <b>' . $number_of_players_online . '</b> human-controlled characters and <b>' . $number_of_bots_online . '</b> server-controlled bot characters are online on <b>' . htmlspecialchars($config['site']['worlds'][$world_id]) . '</b>. Bots are counted separately and are not listed as players below.';
	$main_content .= '<TABLE BORDER=0 CELLSPACING=1 CELLPADDING=4 WIDTH=100%><TR BGCOLOR="'.$config['site']['vdarkborder'].'"><TD CLASS=white><B>Server Status</B></TD></TR><TR BGCOLOR='.$config['site']['darkborder'].'><TD><TABLE BORDER=0 CELLSPACING=1 CELLPADDING=1><TR><TD>' . $status_message . '</TD></TR></TABLE></TD></TR></TABLE><BR>';


	$main_content .= '<table width="200" cellspacing="1" cellpadding="0" border="0" align="center">
		<tbody>
			<tr>
				<tr bgcolor="'.$config['site']['darkborder'].'">
				<td><img src="images/vocations/sorcerer.png" /></td>
				<td><img src="images/vocations/druid.png" /></td>
				<td><img src="images/vocations/paladin.png" /></td>
				<td><img src="images/vocations/knight.png" /></td>
			</tr>
			<tr>
				<tr bgcolor="'.$config['site']['vdarkborder'].'">
				<td style="text-align: center;"><strong style="color:white">Sorcerers</strong></td>
				<td style="text-align: center;"><strong style="color:white">Druids</strong></td>
				<td style="text-align: center;"><strong style="color:white">Paladins</strong></td>
				<td style="text-align: center;"><strong style="color:white">Knights</strong></td>
			</tr>
			<tr>
				<TR BGCOLOR="'.$config['site']['lightborder'].'">
				<td style="text-align: center;">'.$vocations_online_count[1].'</td>
				<td style="text-align: center;">'.$vocations_online_count[2].'</td>
				<td style="text-align: center;">'.$vocations_online_count[3].'</td>
				<td style="text-align: center;">'.$vocations_online_count[4].'</td>
			</tr>
		</tbody>
	</table>
	<div style="text-align: center;">&nbsp;</div>';

	//list of players
	$main_content .= '<TABLE BORDER=0 CELLSPACING=1 CELLPADDING=4 WIDTH=100%><TR BGCOLOR="'.$config['site']['vdarkborder'].'"><TD CLASS="white"><b>Outfit</b></TD><TD><A HREF="?subtopic=whoisonline&order=name&world='.$world_id.'" CLASS=white>Name</A></TD><TD><A HREF="?subtopic=whoisonline&order=level&world='.urlencode($world_id).'" CLASS=white>Level</A></TD><td class="white">Stats</td><td class="white">Stats Online</td><TD><A HREF="?subtopic=whoisonline&order=vocation&world='.urlencode($world_id).'" CLASS=white>Vocation</TD></TR>'.$players_rows.'</TABLE>';
	//search bar
	$main_content .= '<BR><FORM ACTION="?subtopic=characters" METHOD=post>  <TABLE WIDTH=100% BORDER=0 CELLSPACING=1 CELLPADDING=4><TR><TD BGCOLOR="'.$config['site']['vdarkborder'].'" CLASS=white><B>Search Character</B></TD></TR><TR><TD BGCOLOR="'.$config['site']['darkborder'].'"><TABLE BORDER=0 CELLPADDING=1><TR><TD>Name:</TD><TD><INPUT NAME="name" VALUE="" SIZE="29" MAXLENGTH="29"></TD><TD><INPUT TYPE="image" NAME="Submit" SRC="'.$layout_name.'/images/buttons/sbutton_submit.gif" BORDER=0 WIDTH=120 HEIGHT=18></TD></TR></TABLE></TD></TR></TABLE></FORM>';
}