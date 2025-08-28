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
namespace eorisis_setup\framework\lib\core\app;
\defined('_JEXEC') or die;

class user
{
	private static $user_params = [];

	// --------------------------------------------------

	public function __construct() {}

	// --------------------------------------------------

	public static function set_params() // void
	{
		$name = \eorisis_setup\framework\lib\core\app\config::INSTALLER_PLUGIN_NAME;
		self::$user_params = \eorisis_setup\framework\lib\core\cms\plugin::get_params($name, 'installer');
	}

	// --------------------------------------------------

	public static function param(string $key, $default = '')
	{
		return \eorisis_setup\framework\lib\core\model\params::get($key, self::$user_params, $default);
	}
}
