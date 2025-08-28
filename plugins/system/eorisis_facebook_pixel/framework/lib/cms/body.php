<?php
namespace eorisis_facebook_pixel\framework\lib\cms;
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

use version_compare;
use JResponse;
use eorisis_facebook_pixel\framework\lib\eorisis;

class body
{
	public function __construct() {}

	// --------------------------------------------------

	public function get()
	{
		if (version_compare(JVERSION, '3.2', '>='))
		{
			return eorisis::cms('core')->app()->getBody();
		}

		return JResponse::getBody();
	}

	// --------------------------------------------------

	public function set($html)
	{
		if (version_compare(JVERSION, '3.2', '>='))
		{
			eorisis::cms('core')->app()->setBody($html);

			return;
		}

		JResponse::setBody($html);
	}
}
