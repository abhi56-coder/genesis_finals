<?php
namespace eorisis_facebook_pixel\framework\lib\app;
use defined;
defined('_JEXEC') or die;
// --------------------------------------------------------------------------
// Software: Eorisis Facebook Pixel
// Software URI: https://eorisis.com/applications/facebook-pixel
// Type: Joomla Extension
// Author: Eorisis
// Author URI: https://eorisis.com
// Copyright: Copyright (C) 2011-2024 EORISIS. All Rights Reserved.
// License: GNU General Public License version 2; See https://eorisis.com/gpl
// Terms of Service: https://eorisis.com/tos
// --------------------------------------------------------------------------

use eorisis_facebook_pixel\framework\lib\eorisis;

class user
{
	private static $user_params = [];

	// --------------------------------------------------

	public function __construct() {}

	// --------------------------------------------------

	public function set_params()
	{
		$name = eorisis::app('config')::SYSTEM_PLUGIN_NAME;
		self::$user_params = eorisis::cms('plugin')->params($name, 'system');
	}

	// --------------------------------------------------

	public function param(string $key, $default = '')
	{
		return eorisis::model('params')->get($key, self::$user_params, $default);
	}
}
