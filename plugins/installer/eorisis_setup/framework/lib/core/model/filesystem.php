<?php
/*
 * Software Name: Eorisis Setup
 * Software URI: https://eorisis.com/shop/software/joomla/setup
 * Author: Eorisis
 * Author URI: https://eorisis.com
 * Copyright: Copyright (C) 2011-2025 EORISIS. All Rights Reserved.
 * License: GNU General Public License version 2; See https://eorisis.com/gpl
 * Terms of Service: https://eorisis.com/tos
 */
namespace eorisis_setup\framework\lib\core\model;
\defined('_JEXEC') or die;

class filesystem
{
	public function __construct() {}

	// ----------------------------------------------------------

	public static function read_file(string $path) : string
	{
		if (!\is_file($path))
		{
			return '';
		}

		return (string)\file_get_contents($path);
	}

	// --------------------------------------------------

	public static function ini_to_array(string $path) : array
	{
		if (!\is_file($path))
		{
			return [];
		}

		return (array)\parse_ini_file($path);
	}
}
