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

use EorisisToolbar, JLoader;

if (\version_compare(JVERSION, '3.9.2', '>='))
{
	JLoader::registerAlias('EorisisToolbar', '\\Joomla\\CMS\\Toolbar\\Toolbar');
}
else
{
	JLoader::registerAlias('EorisisToolbar', 'JToolbar');
}

class toolbar
{
	public function __construct() {}

	// --------------------------------------------------

	public static function instance()
	{
		static $obj = null;
		if ($obj === null)
		{
			$obj = EorisisToolbar::getInstance('toolbar');
		}

		return $obj;
	}

	// --------------------------------------------------

	public static function add_button(string $icon, string $txt_constant, string $uri) // void
	{
		self::instance()->appendButton('Popup', $icon, $txt_constant, $uri);
	}
}
