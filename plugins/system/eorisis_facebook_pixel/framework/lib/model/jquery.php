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

use Throwable;
use eorisis_facebook_pixel\framework\lib\eorisis;

class jquery
{
	public function __construct() {}

	// --------------------------------------------------

	public function load()
	{
		if (defined('EORISIS_JQUERY_LIBRARY'))
		{
			return;
		}

		// Use try/catch just in case it is locked
		try
		{
			eorisis::cms('doc')->html_display('jquery.framework');
		}
		catch(Throwable $exception)
		{
			eorisis::model('exceptions')->log_exception($exception);
		}
	}
}
