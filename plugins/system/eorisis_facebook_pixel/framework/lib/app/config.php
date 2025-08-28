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

class config
{
	const SYSTEM_PLUGIN_NAME = 'eorisis_facebook_pixel';
	const EXTENSION_TYPE = 'plugin';

	public static $element_full = '';
	public static $base_path = '';
	public static $abort = false;

	private static $xml;

	// --------------------------------------------------

	public function __construct()
	{
		static $done = false;
		if ($done)
		{
			return;
		}

		self::$element_full = 'plg_system_'.self::SYSTEM_PLUGIN_NAME;
		self::$base_path = JPATH_PLUGINS.'/system/'.self::SYSTEM_PLUGIN_NAME.'/';
		$path = self::$base_path.self::SYSTEM_PLUGIN_NAME.'.xml';
		self::$xml = eorisis::model('xml')->element_from_file($path, false);

		$done = true;
	}

	// --------------------------------------------------

	public function get(string $key, $default = '')
	{
		return eorisis::model('params')->xml_attr($key, self::$xml, $default);
	}

	// --------------------------------------------------

	public function media_destination() : string
	{
		return (string)self::$xml->media['destination'];
	}

	// --------------------------------------------------

	public function media_uri_relative(bool $use_webroot_relative = false) : string
	{
		if ($use_webroot_relative)
		{
			$uri = eorisis::cms('uri')->webroot_relative();
		}
		else
		{
			$uri = '';
		}

		return $uri.'media/'.self::$xml->media['destination'];
	}

	// --------------------------------------------------

	public function is_plugin_enabled()
	{
		return eorisis::cms('plugin')->enabled(self::SYSTEM_PLUGIN_NAME, 'system');
	}
}
