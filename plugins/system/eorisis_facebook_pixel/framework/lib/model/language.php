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

use in_array;
use eorisis_facebook_pixel\framework\lib\eorisis;

class language
{
	private static $path = '';
	private static $element_full = '';
	private static $suffixes = [];

	// --------------------------------------------------

	public function __construct()
	{
		static $done = false;
		if ($done)
		{
			return;
		}

		$config = eorisis::app('config');
		self::$path = $config::$base_path.'framework';
		self::$element_full = $config::$element_full;

		$done = true;
	}

	// --------------------------------------------------

	public function jload(
		string $suffix,
		string $tag = 'en-GB')
	{
		$item = $tag.'.'.$suffix;

		if (in_array($item, self::$suffixes))
		{
			return;
		}

		self::$suffixes[] = $item;

		$args = [
			'path' => self::$path,
			'tag' => $tag
		];

		eorisis::cms('language')->load(self::$element_full.'_'.$suffix, $args);
	}
}
