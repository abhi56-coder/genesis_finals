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

use eorisis_setup\framework\lib\core\app\user as app_user;
use eorisis_setup\framework\lib\core\model\document as document_model;
use eorisis_setup\framework\lib\core\model\language as language_model;
use eorisis_setup\framework\lib\core\model\clean;

class form
{
	public function __construct() {}

	// --------------------------------------------------

	public static function set() // void
	{
		static $done = false;
		if ($done)
		{
			return;
		}

		app_user::set_params();
		language_model::jload('ui');
		language_model::jload('info');
		language_model::jload('update');

		if (app_user::param('notices', 1))
		{
			\eorisis_setup\framework\lib\core\model\notices::detect_legacy();
		}

		document_model::add_css();
		document_model::add_javascript();
		
		$toolbar_model = new \eorisis_setup\framework\lib\core\model\toolbar;
		$toolbar_model->add_buttons();
		$done = true;
	}

	// --------------------------------------------------

	public static function param(string $id, $default)
	{
		$val = app_user::param($id, $default);
		if (\is_numeric($val))
		{
			return (int)$val;
		}

		if (\is_array($val))
		{
			return $val;
		}

		return clean::string($val);
	}

	// -----------------------------------------------------

	public static function set_backend_cols() // void
	{
		$script  = 'var eodiv = $("form joomla-tab section fieldset > div");';
		$script .= 'eodiv.removeClass("column-count-md-2 column-count-lg-3");';
		$script .= 'eodiv.addClass("column-count-md-1 column-count-lg-1");';
		\eorisis_setup\framework\lib\core\cms\head::add_jquery_inline($script);
	}
}
