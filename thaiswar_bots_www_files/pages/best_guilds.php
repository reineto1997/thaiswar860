<?php
if(!defined('INITIALIZED'))
	exit;

$main_content .= '<div style="text-align: center; font-weight: bold;">Top 666 Guilds on ' . htmlspecialchars($config['server']['serverName']) . '</div>
<table border="0" cellspacing="1" cellpadding="4" width="100%">
	<tr bgcolor="' . $config['site']['vdarkborder'] . '">
		<td class="white" style="width:68px;text-align: center; font-weight: bold;">Logo</td>
		<td class="white" style="text-align: center; font-weight: bold;">Name</td>
		<td class="white" style="text-align: center; font-weight: bold;">Frags</td>
	</tr>';

$i = 0;
foreach($SQL->query('SELECT  `p`.`looktype`, `p`.`lookaddons`, `p`.`lookhead`, `p`.`lookbody`, `p`.`looklegs`, `p`.`lookfeet`, `g`.`name`, `g`.`id`, SUM(`p`.`kills`) AS kills, SUM(`p`.`deaths`) AS deaths, SUM(`p`.`assists`) AS assists FROM `players` p, `guilds` g, `guild_ranks` gr WHERE `p`.`rank_id` != 0 AND `p`.`rank_id` = `gr`.`id` AND `g`.`id` = `gr`.`guild_id` GROUP BY `g`.`id` ORDER BY `kills` DESC, `assists` DESC, `deaths` ASC LIMIT 0,666') as $i => $guild)
{
	$main_content .= '<tr bgcolor="' . (is_int($i / 2) ? $config['site']['lightborder'] : $config['site']['darkborder']) . '">
		<td><img src="guild_image.php?id=' . $guild['id'] . '" style="max-width:64px;max-height:64px"></td>
		<td>' . ($i+1) . '. <a href="?subtopic=guilds&action=show&guild=' . $guild['id'] . '">' . htmlspecialchars($guild['name']) . '</a></td>
		<td style="text-align: center;"><b>' . $guild['kills'] . '</b> / ' . $guild['assists'] . ' / ' . $guild['deaths'] . '</td>
	</tr>';
}

$main_content .= '</table>';