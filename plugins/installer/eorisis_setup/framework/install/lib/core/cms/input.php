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
namespace eorisis_setup\framework\install\lib\core\cms;
\defined('_JEXEC') or die;

use eorisis_setup\framework\install\lib\core\cms\application;

class input
{
	public function __construct() {}

	// --------------------------------------------------

	public static function get(string $key, $default = null, $filter = 'cmd')
	{
		return self::input()->get($key, $default, $filter); // Joomla >= 1.7.1
	}

	// --------------------------------------------------

	public static function input()
	{
		static $val = null;
		if ($val === null)
		{
			$val = application::get()->input;
		}

		return $val;
	}
}
