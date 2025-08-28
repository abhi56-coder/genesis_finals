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

class doc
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

	// --------------------------------------------------

	public function get()
	{
//		if (version_compare(JVERSION, '4.0', '>='))
//		{
//			return EorisisFactory::getApplication()->getDocument();
//		}

		return EorisisFactory::getDocument();
	}

	// --------------------------------------------------

	public function media_version()
	{
		if (version_compare(JVERSION, '3.2', '<'))
		{
			return '';
		}

		return $this->get()->getMediaVersion();
	}
}
