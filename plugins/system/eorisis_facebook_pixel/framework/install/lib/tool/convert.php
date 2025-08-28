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

use extension_loaded, mb_convert_case, mb_strtolower, strtolower, ucfirst;

class convert
{
	public function __construct() {}

	// --------------------------------------------------

	public function to_lowercase($string, bool $advanced = false, bool $utf8 = true) : string
	{
		if (!$utf8 or !extension_loaded('mbstring'))
		{
			return strtolower((string)$string);
		}

		if (!$advanced)
		{
			return mb_strtolower((string)$string, 'UTF-8');
		}

		return mb_convert_case((string)$string, MB_CASE_LOWER, 'UTF-8');
	}

	// --------------------------------------------------

	public function to_camelcase_first($string, bool $to_lowercase = true) : string
	{
		if ($to_lowercase)
		{
			$string = $this->to_lowercase($string);
		}

		return ucfirst((string)$string);
	}
}
