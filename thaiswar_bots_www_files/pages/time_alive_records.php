<?php
if(!defined('INITIALIZED'))
	exit;

$main_content .= '<div style="text-align: center; font-weight: bold;">Top 666 Time Alive Records on ' . htmlspecialchars($config['server']['serverName']) . '</div><br />
Time Alive is time from login/death to logout/death.
<table border="0" cellspacing="1" cellpadding="4" width="100%">
	<tr bgcolor="' . $config['site']['vdarkborder'] . '">
		<td class="white" style="text-align: center; font-weight: bold;">Name</td>
		<td class="white" style="text-align: center; font-weight: bold;">Date</td>
		<td class="white" style="text-align: center; font-weight: bold;">Time Alive</td>
		<td class="white" style="text-align: center; font-weight: bold;">Kills</td>
		<td class="white" style="text-align: center; font-weight: bold;">Assists</td>
	</tr>';

$i = 0;
foreach($SQL->query('SELECT `p`.`name`, `ar`.`date`, `ar`.`alive_time`, `ar`.`kills`, `ar`.`assists`  FROM `zotsme_alive_records` ar, `players` p WHERE `ar`.`player_id` = `p`.`id` ORDER BY `ar`.`kills` DESC, `ar`.`assists` DESC, `ar`.`alive_time` ASC LIMIT 0,666') as $i => $data)
{
	$timeAlive = '';
	if($data['alive_time'] >= 3600)
		$timeAlive .= floor($data['alive_time'] / 3600) . 'h ';
	if($data['alive_time'] >= 60)
		$timeAlive .= floor(($data['alive_time'] % 3600) / 60) . 'm ';
	$timeAlive .= floor($data['alive_time'] % 60) . 's ';
	
	
	$main_content .= '<tr bgcolor="' . (is_int($i / 2) ? $config['site']['lightborder'] : $config['site']['darkborder']) . '">
		<td>' . ($i+1) . '. <a href="?subtopic=characters&name=' . urlencode($data['name']) . '">' . htmlspecialchars($data['name']) . '</a></td>
		<td style="text-align: center;font-weight:bold">' . date('d.m.Y', $data['date']) . '</td>
		<td style="text-align: center;">' . $timeAlive . '</td>
		<td style="text-align: center;font-weight:bold">' . $data['kills'] . '</td>
		<td style="text-align: center;">' . $data['assists'] . '</td>
	</tr>';
}

$main_content .= '</table>';