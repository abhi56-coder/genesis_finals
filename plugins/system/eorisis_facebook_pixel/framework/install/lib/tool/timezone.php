<?php
namespace eorisis_facebook_pixel\framework\install\lib\tool;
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

use DateTimeZone;
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class timezone
{
	public function __construct() {}

	// --------------------------------------------------

	public function get(string $string = '')
	{
		if (!$string)
		{
			$string = eorisis::cms('config')->offset();
		}

		return new DateTimeZone($string);
	}
}
