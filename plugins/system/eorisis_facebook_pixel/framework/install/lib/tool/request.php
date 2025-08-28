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

use getenv;
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class request
{
	public function __construct() {}

	// --------------------------------------------------

	public function header(string $key, $default = '')
	{
		if (isset($_SERVER[$key]))
		{
			return $_SERVER[$key];
		}

		// Returns the value of the environment variable varname,
		// or FALSE if the environment variable varname does not exist
		$val = getenv($key);
		if ($val !== false)
		{
			return $val;
		}

		return $default;
	}

	// --------------------------------------------------

	public function hostname() : string
	{
		$string = eorisis::tool('clean')->uri($this->header('SERVER_NAME'), false);
		if ($string)
		{
			return $string;
		}

		return eorisis::tool('clean')->uri($this->header('HTTP_HOST'), false);
	}
}
