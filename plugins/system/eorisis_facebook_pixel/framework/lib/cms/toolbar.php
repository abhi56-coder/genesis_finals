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

use version_compare;
use EorisisToolbar, JLoader;

class toolbar
{
	public function __construct()
	{
		if (version_compare(JVERSION, '3.9.2', '>='))
		{
			JLoader::registerAlias('EorisisToolbar', '\\Joomla\\CMS\\Toolbar\\Toolbar'); // JToolbar
		}
		else
		{
			JLoader::registerAlias('EorisisToolbar', 'JToolbar');
		}
	}

	// --------------------------------------------------

	public function instance()
	{
		static $obj = null;
		if ($obj === null)
		{
			$obj = EorisisToolbar::getInstance('toolbar');
		}

		return $obj;
	}

	// --------------------------------------------------

	public function add_button(string $icon, string $txt_constant, string $uri)
	{
		$this->instance()->appendButton('Popup', $icon, $txt_constant, $uri);
	}
}
