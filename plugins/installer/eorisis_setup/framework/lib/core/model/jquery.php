<?php
/*
 * Software Name: Eorisis Setup
 * Software URI: https://eorisis.com/shop/software/joomla/setup
 * Author: Eorisis
 * Author URI: https://eorisis.com
 * Copyright: Copyright (C) 2011-2025 EORISIS. All Rights Reserved.
 * License: GNU General Public License version 2; See https://eorisis.com/gpl
 * Terms of Service: https://eorisis.com/tos
 */
namespace eorisis_setup\framework\lib\core\model;
\defined('_JEXEC') or die;

use Throwable;

class jquery
{
	public function __construct() {}

	// --------------------------------------------------

	public static function load() // void
	{
		if (\defined('EORISIS_JQUERY'))
		{
			return;
		}

		// Use try/catch just in case it is locked
		try
		{
			\eorisis_setup\framework\lib\core\cms\document::html_display('jquery.framework');
		}
		catch(Throwable $exception)
		{
			\eorisis_setup\framework\lib\core\model\exceptions::log_exception($exception);
		}
	}
}
