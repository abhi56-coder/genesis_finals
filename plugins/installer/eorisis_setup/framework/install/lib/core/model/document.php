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
namespace eorisis_setup\framework\install\lib\core\model;
\defined('_JEXEC') or die;

use eorisis_setup\framework\install\lib\core\cms\application;
use eorisis_setup\framework\install\lib\core\model\language as language_model;
use eorisis_setup\framework\install\lib\core\model\convert;
use eorisis_setup\framework\install\lib\core\model\data;
use eorisis_setup\framework\install\lib\core\view\link;

class document
{
	public static $html;

	// --------------------------------------------------

	public function __construct() {}

	// --------------------------------------------------

	public static function display_message()
	{
		if (!self::$html)
		{
			return;
		}

		$type = \version_compare(JVERSION, 3, '>=') ? 'notice' : 'message';
		application::set_message(self::$html, $type);
	}

	// --------------------------------------------------

	public static function set(string $setup_txt, string $version_txt)
	{
		$changelog_uri = data::$ext['author_uri'].data::$ext['app_uri'].'/changelog';

		self::$html  = '<p>';
		self::$html .=	language_model::text('THANKS_FOR_CHOOSING_EORISIS');
		self::$html .=	'<br>';
		self::$html .=	language_model::text('THE').' '.$setup_txt.' '.language_model::text('OF').' ';
		self::$html .=	'<b>';
		self::$html .=		data::$ext['title'].' (';
		self::$html .=		convert::to_camelcase_first(data::$ext['group'], false).' ';
		self::$html .=		convert::to_camelcase_first(data::$ext['type'], false).')';
		self::$html .=	'</b> ';
		self::$html .=	language_model::text('IS_COMPLETE').'.';
		self::$html .=	'<br>';
		self::$html .=	$version_txt;
		self::$html .=	'<br>';
		self::$html .=	language_model::text('AFTER_INSTALL_UPDATE_UNINSTALL_CLEAR_CACHE');
		self::$html .=	'<br>';
		self::$html .=	language_model::text('CHANGELOG').': <b>'.link::external($changelog_uri).'</b>';
		self::$html .=	'<br>';
		self::$html .=	data::$ext['copyright'];
		self::$html .= '</p>';
	}
}
