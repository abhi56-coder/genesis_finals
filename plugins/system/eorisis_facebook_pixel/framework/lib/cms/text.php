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

use version_compare, class_exists;
use EorisisText, JLoader;

class text
{
	public function __construct()
	{
		if (!class_exists('EorisisText', false))
		{
			if (version_compare(JVERSION, '3.8', '>='))
			{
				JLoader::registerAlias('EorisisText', '\\Joomla\\CMS\\Language\\Text'); // JText
			}
			else
			{
				JLoader::registerAlias('EorisisText', 'JText');
			}
		}
	}

	// --------------------------------------------------

	public function get(string $key)
	{
		return EorisisText::_($key);
	}
}
