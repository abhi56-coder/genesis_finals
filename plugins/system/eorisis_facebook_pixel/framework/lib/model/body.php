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

use eorisis_facebook_pixel\framework\lib\eorisis;

class body
{
	public function __construct() {}

	// --------------------------------------------------

	public function add_to_end(string $string)
	{
		$cms_body = eorisis::cms('body');
		$html = $cms_body->get();
		$pos = eorisis::tool('find')->strrpos('</body>', $html);

		if ($pos <= 0)
		{
			return;
		}

		$strip = eorisis::tool('strip');
		$html = $strip->substr($html, 0, $pos)."\n".$string."\n".$strip->substr($html, $pos, null);
		$cms_body->set($html);
	}
}
