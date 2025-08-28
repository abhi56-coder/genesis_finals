<?php
namespace eorisis_facebook_pixel\framework\lib\tool;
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

use extension_loaded, is_numeric, in_array, mb_strlen, strlen;

class math
{
	public function __construct() {}

	// --------------------------------------------------

	public function bin($num, $default = 0)
	{
		if (!is_numeric($num))
		{
			$num = (int)$num;
		}

		return $this->is_bin($num) ? (int)$num : $default;
	}

	// --------------------------------------------------

	private function is_bin($num)
	{
		return in_array($num, [0,1]);
	}

	// --------------------------------------------------

	public function whole_number($num, $default = 0)
	{
		// Whole numbers are all the natural numbers plus 0

		if (!is_numeric($num))
		{
			return $default;
		}

		return $num >= 0 ? (int)$num : $default;
	}

	// --------------------------------------------------

	public function natural_number($num, $default = 1)
	{
		// Natural numbers are the numbers you can count on your hand
		// They start at 1 and go up by 1

		if (!is_numeric($num))
		{
			return $default;
		}

		return $num > 0 ? (int)$num : $default;
	}

	// --------------------------------------------------

	public function strlen($str)
	{
		if (extension_loaded('mbstring'))
		{
			return mb_strlen((string)$str, 'UTF-8');
		}

		return strlen((string)$str);
	}
}
