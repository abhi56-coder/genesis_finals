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

use eorisis_facebook_pixel\framework\install\lib\eorisis;

class language
{
	const DEFAULT_TAG = 'en-GB';
	public static $path = '';

	// --------------------------------------------------

	public function __construct() {}

	// --------------------------------------------------

	public function load(string $name)
	{
		$filesystem = eorisis::tool('filesystem');
		$text = eorisis::model('text');

		// Load the default first
		$ini_path = self::$path.'/language/'.self::DEFAULT_TAG.'/'.$name.'.ini';
		$arr = $filesystem->ini_to_array($ini_path);

		if ($arr)
		{
			$text->set($arr);
		}

		$current_tag = eorisis::cms('language')->current_tag();

		if (self::DEFAULT_TAG == $current_tag)
		{
			return;
		}

		// Load additional language

		$ini_path = self::$path.'/language/'.$current_tag.'/'.$name.'.ini';
		$arr = $filesystem->ini_to_array($ini_path);

		if ($arr)
		{
			$text->set($arr);
		}
	}
}
