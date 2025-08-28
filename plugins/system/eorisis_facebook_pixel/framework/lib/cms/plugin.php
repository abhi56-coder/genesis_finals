<?php
namespace eorisis_facebook_pixel\framework\lib\cms;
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

use version_compare, json_decode;
use EorisisPluginHelper, JLoader;

class plugin
{
	public function __construct()
	{
		if (version_compare(JVERSION, '3.8', '>='))
		{
			JLoader::registerAlias('EorisisPluginHelper', '\\Joomla\\CMS\\Plugin\\PluginHelper'); // JPluginHelper
		}
		else
		{
			JLoader::registerAlias('EorisisPluginHelper', 'JPluginHelper');
		}
	}

	// -----------------------------------------------------

	public function obj(string $name, string $group)
	{
		return EorisisPluginHelper::getPlugin($group, $name);
	}

	// --------------------------------------------------

	public function enabled(string $name, string $group)
	{
		return EorisisPluginHelper::isEnabled($group, $name);
	}

	// --------------------------------------------------

	public function params(string $name, string $group, bool $check_enabled = true)
	{
		if ($check_enabled and !$this->enabled($name, $group))
		{
			return;
		}

		$plugin = $this->obj($name, $group);

		if (empty($plugin->params))
		{
			return [];
		}

		return (array)json_decode((string)$plugin->params, true);
	}
}
