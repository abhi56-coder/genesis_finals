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

use version_compare;
use JRequest;
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class request
{
	public function __construct() {}

	// --------------------------------------------------

	public function get(string $key, $default = null, $filter = 'cmd')
	{
		if (version_compare(JVERSION, '1.7.1', '>='))
		{
			return $this->input()->get($key, $default, $filter);
		}

		return JRequest::getVar($key, $default);
	}

	// --------------------------------------------------

	public function input()
	{
		static $val = null;
		if ($val === null)
		{
			$val = eorisis::cms('core')->app()->input;
		}

		return $val;
	}
}
