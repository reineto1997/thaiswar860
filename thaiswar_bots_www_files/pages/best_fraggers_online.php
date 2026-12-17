<?php
if(!defined('INITIALIZED'))
	exit;

$players_table = $SQL->tableName('players');
$storage_table = $SQL->tableName('player_storage');
$bot_filter = 'NOT EXISTS (SELECT 1 FROM ' . $storage_table . ' AS `bot_storage` WHERE `bot_storage`.' . $SQL->fieldName('player_id') . ' = ' . $players_table . '.' . $SQL->fieldName('id') . ' AND `bot_storage`.' . $SQL->fieldName('key') . ' = 59432 AND `bot_storage`.' . $SQL->fieldName('value') . ' = ' . $SQL->quote('1') . ')';

$main_content .= '<div style="text-align: center; font-weight: bold;">Top 666 Human-Controlled Fraggers Online on ' . htmlspecialchars($config['server']['serverName']) . '</div>
<div style="text-align: center;">Server-controlled bots are excluded from this leaderboard and counted separately on the Who Is Online page.</div>
<table border="0" cellspacing="1" cellpadding="4" width="100%">
	<tr bgcolor="' . $config['site']['vdarkborder'] . '">
		<td class="white" style="width:68px;text-align: center; font-weight: bold;">Outfit</td>
		<td class="white" style="text-align: center; font-weight: bold;">Name</td>
		<td class="white" style="text-align: center; font-weight: bold;">Frags</td>
	</tr>';

$i = 0;
foreach($SQL->query('SELECT ' . $players_table . '.' . $SQL->fieldName('name') . ', ' . $players_table . '.' . $SQL->fieldName('looktype') . ', ' . $players_table . '.' . $SQL->fieldName('lookaddons') . ', ' . $players_table . '.' . $SQL->fieldName('lookhead') . ', ' . $players_table . '.' . $SQL->fieldName('lookbody') . ', ' . $players_table . '.' . $SQL->fieldName('looklegs') . ', ' . $players_table . '.' . $SQL->fieldName('lookfeet') . ', ' . $players_table . '.' . $SQL->fieldName('tmp_kills') . ' AS kills, ' . $players_table . '.' . $SQL->fieldName('tmp_deaths') . ' AS deaths, ' . $players_table . '.' . $SQL->fieldName('tmp_assists') . ' AS assists FROM ' . $players_table . ' WHERE ' . $players_table . '.' . $SQL->fieldName('online') . ' = ' . $SQL->quote(1) . ' AND ' . $bot_filter . ' ORDER BY kills DESC, assists DESC, deaths ASC LIMIT 0,666') as $i => $player)
{
	$main_content .= '<tr bgcolor="' . (is_int($i / 2) ? $config['site']['lightborder'] : $config['site']['darkborder']) . '">
		<td><img src="' . $config['site']['outfit_images_url'] . '?id=' . $player['looktype'] . '&addons=' . $player['lookaddons'] . '&head=' . $player['lookhead'] . '&body=' . $player['lookbody'] . '&legs=' . $player['looklegs'] . '&feet=' . $player['lookfeet'] . '" alt="" /></td>
		<td>' . ($i+1) . '. <a href="?subtopic=characters&name=' . urlencode($player['name']) . '">' . htmlspecialchars($player['name']) . '</a></td>
		<td style="text-align: center;"><b>' . $player['kills'] . '</b> / ' . $player['assists'] . ' / ' . $player['deaths'] . '</td>
	</tr>';
}

$main_content .= '</table>';