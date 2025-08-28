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

use version_compare;
use eorisis_facebook_pixel\framework\lib\eorisis;

class warning
{
	public function __construct() {}

	// --------------------------------------------------

	public function joomla_version()
	{
		if (version_compare(JVERSION, '4.0', '>=') or !eorisis::app('user')->param('warnings', 1))
		{
			return;
		}

		eorisis::model('language')->jload('warn');
		$text = eorisis::cms('text');

		if (version_compare(JVERSION, '3.10', '<'))
		{
			$txt = $text->get('EO_JVERSION_OLD').' '.JVERSION.'. '.$text->get('EO_JUPGRADE_TO_310_OR_J4');
			eorisis::cms('message')->set($txt, 'warning');

			return;
		}

		$txt = $text->get('EO_JUPGRADE_TO_J4');
		eorisis::cms('message')->set($txt, 'warning');
	}

	// --------------------------------------------------

	public function cache()
	{
		$user = eorisis::app('user');

		// Check System - Page Cache plugin
		if (!$user->param('warnings', 1) or
			!$user->param('dnt', 0) or
			!eorisis::cms('plugin')->enabled('cache', 'system'))
		{
			return;
		}

		eorisis::model('language')->jload('warn');
		$txt = eorisis::cms('text')->get('EO_CACHE_PLG_WARNING');
		eorisis::cms('message')->set($txt, 'warning');
	}

	// --------------------------------------------------

	public function pixel_id()
	{
		if ((int)eorisis::app('user')->param('pixel_id'))
		{
			return;
		}

		eorisis::model('language')->jload('warn');
		$txt = eorisis::cms('text')->get('EO_PIXEL_ID_MISSING_TXT');
		eorisis::cms('message')->set($txt, 'notice');
	}

	// --------------------------------------------------

	public function quick_start_notice()
	{
		if (!eorisis::app('user')->param('quick_start_notice', 1))
		{
			return;
		}

		$text = eorisis::cms('text');
		$txt  = $text->get('EO_QUICK_START_NOTICE_HELP').' ';
		$txt .= $text->get('EO_TO_SUPPRESS_THIS_NOTICE_USE_THE_ADVANCED_TAB');
		eorisis::cms('message')->set($txt, 'message');
	}
}
