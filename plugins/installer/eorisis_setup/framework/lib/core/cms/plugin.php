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
namespace eorisis_setup\framework\lib\core\cms;
\defined('_JEXEC') or die;

use EorisisPluginHelper, JLoader;

if (\version_compare(JVERSION, '3.8', '>='))
{
	JLoader::registerAlias('EorisisPluginHelper', '\\Joomla\\CMS\\Plugin\\PluginHelper');
}
else
{
	JLoader::registerAlias('EorisisPluginHelper', 'JPluginHelper');
}

class plugin
{
	public function __construct() {}

	// -----------------------------------------------------

	public static function obj(string $name, string $group)
	{
		return EorisisPluginHelper::getPlugin($group, $name);
	}

	// --------------------------------------------------

	public static function enabled(string $name, string $group)
	{
		return EorisisPluginHelper::isEnabled($group, $name);
	}

	// --------------------------------------------------

	public static function get_params(string $name, string $group, bool $check_enabled = true) : array
	{
		if ($check_enabled and !self::enabled($name, $group))
		{
			return [];
		}

		$plugin = self::obj($name, $group);
		if (empty($plugin->params))
		{
			return [];
		}

		return (array)\json_decode((string)$plugin->params, true);
	}
}
