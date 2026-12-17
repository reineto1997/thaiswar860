$(document).ready(function()
{
	$(".news").click(function()
	{
		var X=$(this).attr('id');
		if(X==1)
		{
			$(".submenu1").hide();
			$(this).attr('id', '0');	
		}
		else
		{
			$(".submenu1").show();
			$(this).attr('id', '1');
		}
	});

	$(".account").click(function()
	{
		var X=$(this).attr('id');
		if(X==1)
		{
			$(".submenu2").hide();
			$(this).attr('id', '0');	
		}
		else
		{
			$(".submenu2").show();
			$(this).attr('id', '1');
		}
	});

	$(".community").click(function()
	{
		var X=$(this).attr('id');
		if(X==1)
		{
			$(".submenu3").hide();
			$(this).attr('id', '0');	
		}
		else
		{
			$(".submenu3").show();
			$(this).attr('id', '1');
		}
	});

	$(".shop").click(function()
	{
		var X=$(this).attr('id');
		if(X==1)
		{
			$(".submenu4").hide();
			$(this).attr('id', '0');	
		}
		else
		{
			$(".submenu4").show();
			$(this).attr('id', '1');
		}
	});

	$(".submenu1,.submenu2,.submenu3,.submenu4").mouseup(function()
	{
		return false
	});

	$(".news,.account,.community,.shop").mouseup(function()
	{
		return false
	});

	$(document).mouseup(function()
	{
		$(".submenu1").hide();
		$(".submenu2").hide();
		$(".submenu3").hide();
		$(".submenu4").hide();
		$(".news").attr('id', '');
		$(".account").attr('id', '');
		$(".community").attr('id', '');
		$(".shop").attr('id', '');
	});	
});