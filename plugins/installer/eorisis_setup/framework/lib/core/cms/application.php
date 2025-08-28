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

use EorisisFactory, JLoader;

if (!\class_exists('EorisisFactory', false))
{
	if (\version_compare(JVERSION, '3.8', '>='))
	{
		JLoader::registerAlias('EorisisFactory', '\\Joomla\\CMS\\Factory');
	}
	else
	{
		JLoader::registerAlias('EorisisFactory', 'JFactory');
	}
}

class application
{
	public function __construct() {}

	// --------------------------------------------------

	public static function get()
	{
		return EorisisFactory::getApplication();
	}

	// --------------------------------------------------

	public static function dbo()
	{
		static $dbo = null;
		if ($dbo === null)
		{
			if (\version_compare(JVERSION, 4, '>='))
			{
				$dbo = EorisisFactory::getContainer()->get('DatabaseDriver');
			}
			else
			{
				$dbo = EorisisFactory::getDbo();
			}
		}

		return $dbo;
	}

	// --------------------------------------------------

	public static function set_message(string $txt, string $type = 'notice') // void
	{
		// message, notice, warning, error
		self::get()->enqueueMessage($txt, $type);
	}

	// --------------------------------------------------

	public static function add_backend_message(string $txt, string $type = 'error') // void
	{
		if (!\eorisis_setup\framework\lib\core\cms\document::is_backend())
		{
			return;
		}

		self::set_message($txt, $type);
	}

	// --------------------------------------------------

	public static function get_template()
	{
		return self::get()->getTemplate();
	}
}
