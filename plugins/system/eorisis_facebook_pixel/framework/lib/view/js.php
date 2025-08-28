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

use eorisis_facebook_pixel\framework\lib\eorisis;

class js
{
	public function __construct() {}

	// --------------------------------------------------

	public function script_inline(string $code, bool $jquery_enclose = false) : string
	{
		if (eorisis::cms('doc')->is_html5())
		{
			$html = '<script>';
		}
		else
		{
			$html = '<script type="text/javascript">';
		}

		if ($jquery_enclose)
		{
			$code = $this->jquery($code);
		}

		$html .=	$code;
		$html .= '</script>';
		$html .= "\n";

		return $html;
	}

	// --------------------------------------------------

	public function jquery(string $code) : string
	{
		// jQuery(document).ready(function($)
		return 'jQuery(function($,undefined){'.$code.'});';
	}

	// --------------------------------------------------

	public function noscript(string $code) : string
	{
		return '<noscript>'.$code."</noscript>\n";
	}
}
