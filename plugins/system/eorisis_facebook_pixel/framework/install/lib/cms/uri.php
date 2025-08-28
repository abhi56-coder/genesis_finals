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

use version_compare, rtrim;
use EorisisUri, JLoader;

class uri
{
	public function __construct()
	{
		if (version_compare(JVERSION, '3.8', '>='))
		{
			JLoader::registerAlias('EorisisUri', '\\Joomla\\CMS\\Uri\\Uri'); // JUri
		}
		else
		{
			JLoader::registerAlias('EorisisUri', 'JUri');
		}
	}

	// --------------------------------------------------

	public function webroot_relative() : string
	{
		static $val = null;
		if ($val === null)
		{
			$val = rtrim($this->root(true), '/').'/';
		}

		return $val;
	}

	// --------------------------------------------------

	private function root(bool $pathonly = false, $path = null)
	{
		return EorisisUri::root($pathonly, $path);
	}
}
