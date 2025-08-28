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

use eorisis_setup\framework\lib\core\cms\language as cms_language;
use eorisis_setup\framework\lib\core\cms\application;
use eorisis_setup\framework\lib\core\model\language as language_model;
use eorisis_setup\framework\lib\core\model\params;
use eorisis_setup\framework\lib\core\model\xml;

class notices
{
	public function __construct() {}

	// --------------------------------------------------

	public static function detect_legacy() // void
	{
		$discontinued['google_analytics'] = [
			'xml_path' => JPATH_PLUGINS.'/system/eorisis_google_analytics/eorisis_google_analytics.xml',
			'txt_key' => 'EO_GOOGLE_ANALYTICS_DISCONTINUED_TXT'
		];

		$discontinued['jquery'] = [
			'xml_path' => JPATH_PLUGINS.'/system/eorisis_jquery/eorisis_jquery.xml',
			'txt_key' => 'EO_JQUERY_DISCONTINUED_TXT'
		];

		$discontinued['cookiebar'] = [
			'xml_path' => JPATH_PLUGINS.'/system/eorisis_cookiebar/eorisis_cookiebar.xml',
			'txt_key' => 'EO_COOKIEBAR_DISCONTINUED_TXT'
		];

		$discontinued['facebook_pixel'] = [
			'xml_path' => JPATH_PLUGINS.'/system/eorisis_facebook_pixel/eorisis_facebook_pixel.xml',
			'txt_key' => 'EO_FACEBOOK_PIXEL_DISCONTINUED_TXT'
		];

		$discontinued['google_maps'] = [
			'xml_path' => JPATH_PLUGINS.'/content/eorisis_google_maps/eorisis_google_maps.xml',
			'txt_key' => 'EO_GOOGLE_MAPS_DISCONTINUED_TXT'
		];

		$extensions['verification'] = [
			'new_version' => '2.0.0',
			'xml_path' => JPATH_PLUGINS.'/system/eorisis_verification/eorisis_verification.xml',
			'txt_key' => 'EO_VERIFICATION_VERSION_LEGACY'
		];

		$extensions['billboard'] = [
			'new_version' => '2.0.0',
			'xml_path' => JPATH_SITE.'/modules/mod_eorisis_billboard/mod_eorisis_billboard.xml',
			'txt_key' => 'EO_BILLBOARD_VERSION_LEGACY'
		];

		$txt = [];

		foreach ($discontinued as $element => $attr)
		{
			if (!\is_file($attr['xml_path']))
			{
				continue;
			}

			language_model::jload('notices');
			$txt[] = cms_language::text($attr['txt_key']);
		}

		foreach ($extensions as $element => $attr)
		{
			$extension_params = xml::element_from_file($attr['xml_path']);
			if (!$extension_params)
			{
				continue;
			}

			$version = (string)params::get('version', $extension_params);

			if (!$version or \version_compare($version, $attr['new_version'], '>='))
			{
				continue;
			}

			language_model::jload('notices');
			$txt[] = cms_language::text($attr['txt_key']);
		}

		if (!$txt)
		{
			return;
		}

		$txt = \implode('<br><br>', $txt).'<br><br>';
		application::set_message($txt, 'notice');
	}
}
