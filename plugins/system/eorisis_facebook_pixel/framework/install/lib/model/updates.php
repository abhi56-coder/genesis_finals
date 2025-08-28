<?php
namespace eorisis_facebook_pixel\framework\install\lib\model;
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

use version_compare, str_replace;
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class updates
{
	public function __construct() {}

	// --------------------------------------------------

	public function process(array $updates)
	{
		$ext_version_old = eorisis::model('data')::$ext_version_old;

		if (!$ext_version_old || eorisis::model('setup')::$setup_type != 'update')
		{
			return;
		}

		foreach ($updates as $version)
		{
			if (version_compare($ext_version_old, $version, '>='))
			{
				continue;
			}

			$class_name = 'v'.str_replace('.', '_', $version);
			eorisis::update($class_name)->execute($version);
		}
	}
}
