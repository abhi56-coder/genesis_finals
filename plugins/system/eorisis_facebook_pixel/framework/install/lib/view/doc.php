<?php
namespace eorisis_facebook_pixel\framework\install\lib\view;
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
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class doc
{
	public static $html;

	// --------------------------------------------------

	public function __construct() {}

	// --------------------------------------------------

	public function display_message()
	{
		if (!self::$html)
		{
			return;
		}

		$type = version_compare(JVERSION, '3.0', '>=') ? 'notice' : 'message';
		eorisis::cms('message')->set(self::$html, $type);
	}

	// --------------------------------------------------

	public function set(string $setup_txt, string $version_txt)
	{
		$text = eorisis::model('text');
		$model_data = eorisis::model('data');
		$convert = eorisis::tool('convert');
		$changelog_uri = $model_data::$ext['author_uri'].$model_data::$ext['app_uri'].'/changelog';

		self::$html  = '<p>';
		self::$html .=	$text->get('THANKS_FOR_CHOOSING_EORISIS');
		self::$html .=	'<br>';
		self::$html .=	$text->get('THE').' '.$setup_txt.' '.$text->get('OF').' ';
		self::$html .=	'<b>';
		self::$html .=		$model_data::$ext['title'].' (';
		self::$html .=		$convert->to_camelcase_first($model_data::$ext['group'], false).' ';
		self::$html .=		$convert->to_camelcase_first($model_data::$ext['type'], false).')';
		self::$html .=	'</b> ';
		self::$html .=	$text->get('IS_COMPLETE').'.';
		self::$html .=	'<br>';
		self::$html .=	$version_txt;
		self::$html .=	'<br>';
		self::$html .=	$text->get('AFTER_INSTALL_UPDATE_UNINSTALL_CLEAR_CACHE');
		self::$html .=	'<br>';
		self::$html .=	$text->get('CHANGELOG').': <b>'.eorisis::view('link')->external($changelog_uri).'</b>';
		self::$html .=	'<br>';
		self::$html .=	$model_data::$ext['copyright'];
		self::$html .= '</p>';
	}
}
