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

use is_numeric, is_array;
use eorisis_facebook_pixel\framework\lib\eorisis;

class form
{
	public function __construct() {}

	// --------------------------------------------------

	public function set()
	{
		static $done = false;
		if ($done)
		{
			return;
		}

		eorisis::app('user')->set_params();

		$language = eorisis::model('language');
		$language->jload('ui');
		$language->jload('info');
		$language->jload('update');

		$warning = eorisis::model('warning');
		$warning->quick_start_notice();
		$warning->cache();
		$warning->joomla_version();

		if (eorisis::app('config')->is_plugin_enabled())
		{
			$warning->pixel_id();
		}

		$doc = eorisis::model('doc');
		$doc->add_css();
		$doc->add_js();
		eorisis::model('toolbar')->add_buttons();
		$done = true;
	}

	// --------------------------------------------------

	public function param(string $id, $default)
	{
		$val = eorisis::app('user')->param($id, $default);

		if (is_numeric($val))
		{
			return (int)$val;
		}

		if (is_array($val))
		{
			return $val;
		}

		return eorisis::tool('clean')->string($val);
	}

	// -----------------------------------------------------

	public function set_backend_cols()
	{
		$js  = 'var eodiv = $("form joomla-tab section fieldset > div");';
		$js .= 'eodiv.removeClass("column-count-md-2 column-count-lg-3");';
		$js .= 'eodiv.addClass("column-count-md-1 column-count-lg-1");';

		$js = eorisis::view('js')->jquery($js);
		eorisis::cms('head')->add_js_inline($js);
	}
}
