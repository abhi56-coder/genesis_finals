<?php
namespace eorisis_facebook_pixel\framework\lib\model;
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

use is_numeric;

class params
{
	public function __construct() {}

	// --------------------------------------------------

	public function get(string $key, $item, $default = '')
	{
		$item = (array)$item;

		if (isset($item[$key]))
		{
			if ($item[$key] or is_numeric($item[$key]))
			{
				return $item[$key];
			}
		}

		return $default;
	}

	// --------------------------------------------------

	public function xml_attr(string $key, $obj, $default = '')
	{
		// Get params from xml
		// Especially good for attributes()

		if (isset($obj->{$key}))
		{
			$val = (string)$obj->{$key};

			if ($val or is_numeric($val))
			{
				return $val;
			}
		}

		return $default;
	}

	// --------------------------------------------------

	public function field_value(string $key, $obj, $default = '')
	{
		// Get params from xml
		// Especially good for attributes()

		$arr = (array)$obj;

		if (isset($arr['@attributes']))
		{
			$arr = $arr['@attributes'];
		}

		if (isset($arr[$key]))
		{
			$val = (string)$arr[$key];

			if ($val or is_numeric($val))
			{
				return $val;
			}
		}

		return $default;
	}
}
