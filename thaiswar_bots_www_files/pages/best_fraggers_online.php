<?php
if(!defined('INITIALIZED'))
	exit;

$main_content .= '<div style="text-align: center; font-weight: bold;">Top 666 Fraggers Online on ' . htmlspecialchars($config['server']['serverName']) . '</div>
<table border="0" cellspacing="1" cellpadding="4" width="100%">
	<tr bgcolor="' . $config['site']['vdarkborder'] . '">
		<td class="white" style="width:68px;text-align: center; font-weight: bold;">Outfit</td>
		<td class="white" style="text-align: center; font-weight: bold;">Name</td>
		<td class="white" style="text-align: center; font-weight: bold;">Frags</td>
	</tr>';

$i = 0;
foreach($SQL->query('SELECT `name`, `looktype`, `lookaddons`, `lookhead`, `lookbody`, `looklegs`, `lookfeet`, `tmp_kills` AS kills, `tmp_deaths` AS deaths, `tmp_assists` AS assists FROM `players` WHERE `online` = 1 ORDER BY `kills` DESC, `assists` DESC, `deaths` ASC LIMIT 0,666') as $i => $player)
{
	$main_content .= '<tr bgcolor="' . (is_int($i / 2) ? $config['site']['lightborder'] : $config['site']['darkborder']) . '">
		<td><img src="' . $config['site']['outfit_images_url'] . '?id=' . $player['looktype'] . '&addons=' . $player['lookaddons'] . '&head=' . $player['lookhead'] . '&body=' . $player['lookbody'] . '&legs=' . $player['looklegs'] . '&feet=' . $player['lookfeet'] . '" alt="" /></td>
		<td>' . ($i+1) . '. <a href="?subtopic=characters&name=' . urlencode($player['name']) . '">' . htmlspecialchars($player['name']) . '</a></td>
		<td style="text-align: center;"><b>' . $player['kills'] . '</b> / ' . $player['assists'] . ' / ' . $player['deaths'] . '</td>
	</tr>';
}

$main_content .= '</table>';