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

use extension_loaded, mb_substr, substr;
use eorisis_facebook_pixel\framework\lib\eorisis;

class strip
{
	public function __construct() {}

	// --------------------------------------------------

	public function substr($string, $start, $length = null)
	{
		if (extension_loaded('mbstring'))
		{
			return mb_substr((string)$string, $start, $length, 'UTF-8');
		}

		return substr((string)$string, $start, $length);
	}

	// --------------------------------------------------

	public function char_limit($string, int $limit, bool $keep_last_word = false, string $extra_str = '..')
	{
		if (eorisis::tool('math')->strlen($string) <= $limit)
		{
			return $string;
		}

		$string = $this->substr($string, 0, $limit);

		if ($keep_last_word)
		{
			$length = eorisis::tool('find')->strrpos(' ', $string);
			$string = $this->substr($string, 0, $length);
		}

		$string .= $extra_str;

		return $string;
	}
}
