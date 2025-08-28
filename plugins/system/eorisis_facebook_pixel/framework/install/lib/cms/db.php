<?php
namespace eorisis_facebook_pixel\framework\install\lib\cms;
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

use version_compare, class_exists;
use EorisisFactory, JLoader;

class db
{
	private static $dbo;

	// --------------------------------------------------

	public function __construct()
	{
		if (!class_exists('EorisisFactory', false))
		{
			if (version_compare(JVERSION, '3.8', '>='))
			{
				JLoader::registerAlias('EorisisFactory', '\\Joomla\\CMS\\Factory'); // JFactory
			}
			else
			{
				JLoader::registerAlias('EorisisFactory', 'JFactory');
			}
		}

		$this->dbo();
	}

	// --------------------------------------------------

	public function dbo()
	{
		if (self::$dbo === null)
		{
			if (version_compare(JVERSION, '4.0', '>='))
			{
				self::$dbo = EorisisFactory::getContainer()->get('DatabaseDriver');
			}
			else
			{
				self::$dbo = EorisisFactory::getDbo();
			}
		}

		return self::$dbo;
	}

	// --------------------------------------------------

	public function quote_name($name) // can be string or array
	{
		if (version_compare(JVERSION, '1.7', '>='))
		{
			return self::$dbo->quoteName($name);
		}

		return self::$dbo->nameQuote($name);
	}
}
