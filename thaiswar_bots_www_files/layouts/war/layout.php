<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
	<head>
		<meta http-equiv="content-language" content="en" />
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<title><?PHP echo ucwords(str_replace('_', ' ', $title)) ?></title>

		<meta name="author" content="Jerzy Skalski & Bufostudio.pl">
		<meta name="robots" content="index,follow">
		<meta name="description" content="WarOTS.net - The best tibia war server!">
		<meta name="keywords" content="ots,war,warots,tibia,server,best,pvp">

		<script type="text/javascript" src="<?PHP echo $layout_name; ?>/js/jquery.min.js"></script>
		<script type="text/javascript" src="<?PHP echo $layout_name; ?>/js/menu.js"></script>

		<?PHP echo $layout_header; ?>

		<link href="<?PHP echo $layout_name; ?>/css/basic.css" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" type="text/css" href="<?PHP echo $layout_name; ?>/css/style.css" />
	</head>
	<body>
		<div id="logo" style="text-align:center;margin-bottom:-50px;"><a href="http://warots.net/"><img src="<?PHP echo $layout_name; ?>/images/logo.png" alt=""/></a></div>
		<div id="background"></div>
			<div id="page">
				<div id="menu">

					<table align="center" width="900px" height="100px" CELLPaDDING="0" CELLSPACING="0" border="0px">
						<tr>
							<td width="135px">
								<div class="dropdown">
									<a class="news" ><img src="<?PHP echo $layout_name; ?>/images/menu/news.png" /></a>
									<div class="submenu1" style="display: none; ">
										<ul class="root">
											<li><a href="?subtopic=latestnews">News</a></li>
											<li><a href="?subtopic=archive">News Archive</a></li>
										</ul>
									</div>
								</div>
							</td>
							<td width="135px">
								<div class="dropdown">
									<a class="account" ><img src="<?PHP echo $layout_name; ?>/images/menu/account.png" /></a>
									<div class="submenu2" style="display: none; ">
										<ul class="root">
											<li><a href="?subtopic=accountmanagement">Account Management</a></li>
											<li><a href="?subtopic=createaccount" style="color:#BB0000">Create Account</a></li>
											<li><a href="?subtopic=lostaccount">Lost Account</a></li>
											<li><a href="?subtopic=tibiarules">Server Rules</a></li>
										</ul>
									</div>
								</div>
							</td>
							
							<td width="360px" align="center"><a href="?subtopic=whoisonline"><img src="<?PHP echo $layout_name; ?>/images/online.png" /></a></td>

							<td width="135px">
								<div class="dropdown">
									<a class="community" ><img src="<?PHP echo $layout_name; ?>/images/menu/community.png" /></a>
									<div class="submenu3" style="display: none; ">
										<ul class="root">
											<li><a href="?subtopic=guilds">Guilds</a></li>
											<li><a href="?subtopic=wars">Wars</a></li>
											<li><a href="?subtopic=best_guilds">Best Guilds</a></li>
											<li><a href="?subtopic=best_fraggers">Best Fraggers</a></li>
											<li><a href="?subtopic=best_fraggers_online">Best Fraggers Online</a></li>
											<li><a href="?subtopic=time_alive_records">Time Alive Records</a></li>
											<li><a href="?subtopic=highscores">Highscores</a></li>
											<li><a href="?subtopic=whoisonline">Who is online?</a></li>
											<li><a href="?subtopic=characters">Search Character</a></li>
											<li><a href="?subtopic=team">Support Team</a></li>
										</ul>
									</div>
								</div>
							</td>
							<td width="135px">
								<div class="dropdown">
									<a class="shop" ><img src="<?PHP echo $layout_name; ?>/images/menu/shop.png" /></a>
									<div class="submenu4" style="display: none; ">
										<ul class="root">
											<li><a href="?subtopic=buypoints">Buy Points</a></li>
											<li><a href="?subtopic=shopsystem">Shop Offer</a></li>
											<li><a href="?subtopic=shopsystem&action=show_history">Transactions History</a></li>
										</ul>
									</div>
								</div>
							</td>
						</tr>
					</table>
				</div>
				
					<div class="height_20"></div>
					
				<div id="menu_left">
					<div class="top">
						<span>Top Guilds</span>
					</div>
					<div class="cnt">
						<ul>
						<?PHP
							foreach($SQL->query('SELECT `g`.`name`, `g`.`id`, SUM(`p`.`kills`) AS kills, SUM(`p`.`deaths`) AS deaths, SUM(`p`.`assists`) AS assists FROM `players` p, `guilds` g, `guild_ranks` gr WHERE `p`.`rank_id` != 0 AND `p`.`rank_id` = `gr`.`id` AND `g`.`id` = `gr`.`guild_id` GROUP BY `g`.`id` ORDER BY `kills` DESC, `assists` DESC, `deaths` ASC LIMIT 0,5') as $i => $data)
							{
								echo '<a href="?subtopic=guilds&action=show&guild=' . $data['id'] . '"><li><img src="guild_image.php?id=' . $data['id'] . '" style="max-width:32px;max-height:32px"><div style="width:190px;float:right">' . ($i+1) . '. ' . htmlspecialchars($data['name']) . ' - [<b>' . $data['kills'] . '</b> / ' . $data['assists'] . ' / ' . $data['deaths'] . ']</div></li></a>';
							}
						?>
						</ul>
					</div>
					<div class="bot">
					</div>

					<div class="top">
						<span>Top Fraggers</span>
					</div>
					<div class="cnt">
						<ul>
						<?PHP
							foreach($SQL->query('SELECT `name`, `kills`, `deaths`, `assists` FROM `players` ORDER BY `kills` DESC, `assists` DESC, `deaths` ASC LIMIT 0,5') as $i => $data)
							{
								echo '<a href="?subtopic=characters&name=' . urlencode($data['name']) . '"><li>' . ($i+1) . '. ' . htmlspecialchars($data['name']) . ' - [<b>' . $data['kills'] . '</b> / ' . $data['assists'] . ' / ' . $data['deaths'] . ']</li></a>';
							}
						?>
						</ul>
					</div>
					<div class="bot"></div>

					<div class="top">
						<span>Top Fraggers In Game</span>
					</div>
					<div class="cnt">
						<ul>
						<?PHP
							foreach($SQL->query('SELECT `name`, `tmp_kills`, `tmp_deaths`, `tmp_assists` FROM `players` ORDER BY `tmp_kills` DESC, `tmp_assists` DESC, `tmp_deaths` ASC LIMIT 0,5') as $i => $data)
							{
								echo '<a href="?subtopic=characters&name=' . urlencode($data['name']) . '"><li>' . ($i+1) . '. ' . htmlspecialchars($data['name']) . ' - [<b>' . $data['tmp_kills'] . '</b> / ' . $data['tmp_assists'] . ' / ' . $data['tmp_deaths'] . ']</li></a>';
							}
						?>
						</ul>
					</div>
					<div class="bot"></div>
				</div>
				
				<div id="cnt">
					<div class="top">
						<span><?PHP echo ucwords(str_replace('_', ' ', $subtopic)); ?></span>
					</div>
					
					<div class="cnt">
						<?PHP echo $main_content; ?> 
					</div>
					
					<div class="bot"></div>
				</div>
				
			</div>
	</body>
</html>