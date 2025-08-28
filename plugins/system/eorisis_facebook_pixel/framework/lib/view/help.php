<?php
namespace eorisis_facebook_pixel\framework\lib\view;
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

use str_replace;
use eorisis_facebook_pixel\framework\lib\eorisis;

class help
{
	private static $help_circle_uri = '';

	// --------------------------------------------------

	public function __construct()
	{
		static $done = false;
		if ($done)
		{
			return;
		}

		self::$help_circle_uri = eorisis::app('config')->media_uri_relative(true).'/img/help-circle-solid.svg';
		$done = true;
	}

	// --------------------------------------------------

	public function label($element) : string
	{
		$key = eorisis::model('params')->field_value('label', $element);
		if (!$key)
		{
			$key = 'EO_HELP';
		}

		return '<label>'.eorisis::cms('text')->get($key).'</label>'.$this->icon($element);
	}

	// --------------------------------------------------

	public function icon($element) : string
	{
		$key = eorisis::model('params')->field_value('help', $element);
		if (!$key)
		{
			return '';
		}

		$txt = eorisis::cms('text')->get($key);
		$txt = str_replace(["'",'"'], ['&#39;','&quot;'], $txt);

		$html  = '<div class="help-tip">';
		$html .=	'<img src="'.self::$help_circle_uri.'" alt="help">';
		$html .=	'<span>'.$txt.'</span>';
		$html .= '</div>';

		return $html;
	}
}
