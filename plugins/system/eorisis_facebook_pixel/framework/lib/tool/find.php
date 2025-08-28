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

use mb_strrpos, strrpos, extension_loaded;

class find
{
	private $mbstring = false;

	// --------------------------------------------------

	public function __construct()
	{
		$this->mbstring = extension_loaded('mbstring');
	}

	// --------------------------------------------------

	public function strrpos($needle, $haystack, int $offset = 0)
	{
		if ($this->mbstring)
		{
			return mb_strrpos((string)$haystack, $needle, $offset, 'UTF-8');
		}

		return strrpos((string)$haystack, $needle, $offset);
	}
}
