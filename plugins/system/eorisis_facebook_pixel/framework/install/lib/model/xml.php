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

use file_get_contents;
use SimpleXMLElement;
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class xml
{
	public function __construct() {}

	// --------------------------------------------------

	public function element(string $contents)
	{
		if ($contents)
		{
			return new SimpleXMLElement($contents);
		}
	}

	// --------------------------------------------------

	public function element_from_file(string $path, bool $check = true)
	{
		if ($check)
		{
			$contents = eorisis::tool('filesystem')->read_file($path);
		}
		else
		{
			$contents = file_get_contents($path);
		}

		return $this->element($contents);
	}
}
