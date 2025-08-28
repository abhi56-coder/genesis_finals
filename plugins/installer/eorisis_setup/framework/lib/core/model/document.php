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

use eorisis_setup\framework\lib\core\app\config as app_config;
use eorisis_setup\framework\lib\core\cms\language as cms_language;
use eorisis_setup\framework\lib\core\cms\head as cms_head;

class document
{
	const FONTS_URI = 'https://fonts.googleapis.com/css?family=Open+Sans:300|Roboto+Condensed:300,400,700|Ubuntu+Mono:400';

	// --------------------------------------------------

	public function __construct() {}

	// --------------------------------------------------

	public static function add_css() // void
	{
		app_config::init();
		cms_head::add_css_uri([
			'name' => 'eorisis-backend-fonts',
			'uri' => self::FONTS_URI
		]);

		if (\version_compare(JVERSION, 3, '>='))
		{
			$css = 'width:220px;border-top:1px solid #eee';
		}
		else
		{
			$css = 'display:block;color:#ddd;background:#eee;border:0';
		}

		$css = '.eo-hr{'.$css.'}';
		$media_uri = app_config::media_uri_relative(true).'/assets/css';

		cms_head::add_css_inline($css);
		cms_head::add_css_uri([
			'name' => 'eorisis-backend',
			'uri' => $media_uri.'/backend.css',
			'version' => true
		]);

		if (\version_compare(JVERSION, 5, '>='))
		{
			cms_head::add_css_uri([
				'name' => 'eorisis-backend-dark',
				'uri' => $media_uri.'/backend-dark.css',
				'version' => true
			]);
		}
	}

	// --------------------------------------------------

	public static function add_javascript()
	{
		app_config::init();
		$path = JPATH_PLUGINS.'/installer/'.app_config::INSTALLER_PLUGIN_NAME.'/framework/media/js/';

		if (\version_compare(JVERSION, 3, '<'))
		{
			$script = \file_get_contents($path.'autoload.js');
			cms_head::add_script_inline($script);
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
			app_config::media_destination(),
			app_config::EXTENSION_TYPE,
			'https://updates.eorisis.net',
			cms_language::text('EO_UPDATE_CHECKING'),
			cms_language::text('EO_NEW_VERSION_AVAILABLE'),
			cms_language::text('EO_RELEASE_DATE'),
			cms_language::text('EO_RELEASE_NOTES'),
			cms_language::text('EO_LATEST_VERSION'),
			cms_language::text('EO_LATEST'),
			cms_language::text('EO_CONN_ERROR'),
			cms_language::text('EO_CONN_ERROR_DSC'),
			cms_language::text('EO_VIEW_CHANGELOG_ONLINE'),
			cms_language::text('JBROWSERTARGET_NEW')
		];

		$script = \file_get_contents($path.'script.js');
		$script = \str_replace($replace, $with, $script);
		cms_head::add_script_inline($script);
	}
}
