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

class config
{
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
	}

	// -----------------------------------------------------

	public function obj()
	{
		static $obj = null;
		if ($obj === null)
		{
			if (version_compare(JVERSION, '4.0', '>='))
			{
				$obj = EorisisFactory::getContainer()->get('config');
			}
			else
			{
				$obj = EorisisFactory::getConfig();
			}
		}

		return $obj;
	}

	// --------------------------------------------------

	public function offset(string $default = 'UTC')
	{
		static $val = null;
		if ($val !== null)
		{
			return $val;
		}

		$val = (string)$this->obj()->get('offset');

		if (!$val)
		{
			$val = $default;
		}

		return $val;
	}
}
