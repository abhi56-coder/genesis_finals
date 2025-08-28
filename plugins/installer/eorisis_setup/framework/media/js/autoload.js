var loaded = false;
(function jquery_autoload()
{
	if (loaded)
	{
		var head = document.getElementsByTagName("head")[0];
		script = document.createElement("script");
		script.type = "text/javascript";
		script.src = "//code.jquery.com/jquery-migrate-1.4.1.min.js";
		head.insertBefore(script, head.childNodes[1]);

		var head = document.getElementsByTagName("head")[0];
		script = document.createElement("script");
		script.type = "text/javascript";
		script.innerHTML = "jQuery.noConflict();";
		head.insertBefore(script, head.childNodes[2]);

		eorisis_info();
	}

	if (typeof(jQuery) === "undefined")
	{
		var head = document.getElementsByTagName("head")[0];
		script = document.createElement("script");
		script.type = "text/javascript";
		script.src = "//code.jquery.com/jquery-1.12.4.min.js";
		head.insertBefore(script, head.firstChild);

		loaded = true;

		script.onload = function()
		{
			jquery_autoload();
		};
	}
})();
