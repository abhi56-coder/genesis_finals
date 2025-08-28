<?php
namespace eorisis_facebook_pixel\framework\install\lib;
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

use str_replace, dirname;

class eorisis
{
	private static $path = '';

	// --------------------------------------------------

	public function __construct()
	{
		self::$path = str_replace('\\', '/', dirname(__FILE__)).'/';
	}

	// --------------------------------------------------

	public static function cms(string $class_name)
	{
		return self::new_class(__FUNCTION__, $class_name);
	}

	// --------------------------------------------------

	public static function model(string $class_name)
	{
		return self::new_class(__FUNCTION__, $class_name);
	}

	// --------------------------------------------------

	public static function tool(string $class_name)
	{
		return self::new_class(__FUNCTION__, $class_name);
	}

	// --------------------------------------------------

	public static function view(string $class_name)
	{
		return self::new_class(__FUNCTION__, $class_name);
	}

	// --------------------------------------------------

	public static function update(string $class_name)
	{
		return self::new_class(__FUNCTION__, $class_name);
	}

	// --------------------------------------------------

	private static function new_class(string $section, string $class_name)
	{
		include_once self::$path.$section.'/'.$class_name.'.php';
		$class = __NAMESPACE__.'\\'.$section.'\\'.$class_name;
		return new $class();
	}
}
