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

use version_compare, str_replace, file_get_contents;
use eorisis_facebook_pixel\framework\lib\eorisis;

class doc
{
	const FONTS_URI = 'https://fonts.googleapis.com/css?family=Open+Sans:300|Roboto+Condensed:300,400,700|Ubuntu+Mono:400';

	// --------------------------------------------------

	public function __construct() {}

	// --------------------------------------------------

	public function add_css()
	{
		$head = eorisis::cms('head');
		$head->add_css_uri([
			'name' => 'eorisis-styles-backend-fonts',
			'uri' => self::FONTS_URI
		]);

		if (version_compare(JVERSION, '3.0', '>='))
		{
			$css = 'width:220px;border-top:1px solid #eee';
		}
		else
		{
			$css = 'display:block;color:#ddd;background:#eee;border:0';
		}

		$css = '.eo-hr{'.$css.'}';
		$media_uri = eorisis::app('config')->media_uri_relative(true).'/css';

		$head->add_css_inline($css);
		$head->add_css_uri([
			'name' => 'eorisis-styles-backend',
			'uri' => $media_uri.'/styles-backend.css',
			'version' => true
		]);

		if (version_compare(JVERSION, 5, '>='))
		{
			$head->add_css_uri([
				'name' => 'eorisis-styles-backend-dark',
				'uri' => $media_uri.'/styles-backend-dark.css',
				'version' => true
			]);
		}
	}

	// --------------------------------------------------

	public function add_js()
	{
		$config = eorisis::app('config');
		$text = eorisis::cms('text');
		$path = $config::$base_path.'framework/media/js/';

		if (version_compare(JVERSION, '3.0', '>='))
		{
			$js = file_get_contents($path.'autoload.js');
			eorisis::cms('head')->add_js_inline($js);
		}

		$replace = [
			'|APP_URI|',
			'|APP_TYPE|',
			'|UPDATE_SITE_URI|',
			'|EO_UPDATE_CHECKING|',
			'|EO_NEW_VERSION_AVAILABLE|',
			'|EO_RELEASE_DATE|',
			'|EO_RELEASE_NOTES|',
			'|EO_LATEST_VERSION|',
			'|EO_LATEST|',
			'|EO_CONN_ERROR|',
			'|EO_CONN_ERROR_DSC|',
			'|EO_VIEW_CHANGELOG_ONLINE|',
			'|JBROWSERTARGET_NEW|'
		];

		$with = [
			$config->media_destination(),
			$config::EXTENSION_TYPE,
			'https://eorisis.com/updates',
			$text->get('EO_UPDATE_CHECKING'),
			$text->get('EO_NEW_VERSION_AVAILABLE'),
			$text->get('EO_RELEASE_DATE'),
			$text->get('EO_RELEASE_NOTES'),
			$text->get('EO_LATEST_VERSION'),
			$text->get('EO_LATEST'),
			$text->get('EO_CONN_ERROR'),
			$text->get('EO_CONN_ERROR_DSC'),
			$text->get('EO_VIEW_CHANGELOG_ONLINE'),
			$text->get('JBROWSERTARGET_NEW')
		];

		$js = file_get_contents($path.'script.js');
		$js = str_replace($replace, $with, $js);

		eorisis::cms('head')->add_js_inline($js);
	}
}
