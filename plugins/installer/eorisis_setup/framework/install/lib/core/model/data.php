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

use eorisis_setup\framework\install\lib\core\model\params;

class data
{
	public static $ext = [];
	public static $ext_version_old = '';

	// --------------------------------------------------

	public function __construct() {}

	// --------------------------------------------------

	public function get_plugin($parent)
	{
		$xml = $this->get_manifest($parent);
		$element = (string)params::xml_attr('element', $xml);
		if (!$element)
		{
			return;
		}

		$attr = $xml->attributes();

		self::$ext['type']            = params::xml_attr('type', $attr, 'plugin');
		self::$ext['group']           = params::xml_attr('group', $attr);
		self::$ext['min_jversion']    = params::xml_attr('version', $attr);
		self::$ext['element']         = $element;
		self::$ext['media_dir']       = $this->get_media_dir($xml);
		self::$ext['path']            = JPATH_PLUGINS.'/'.self::$ext['group'].'/'.$element.'/';
		self::$ext['title']           = params::xml_attr('title', $xml);
		self::$ext['min_php_version'] = params::xml_attr('min_php_version', $xml);
		self::$ext['version']         = params::xml_attr('version', $xml);
		self::$ext['release_date']    = params::xml_attr('creationDate', $xml);
		self::$ext['app_uri']         = params::xml_attr('app_uri', $xml);
		self::$ext['author_uri']      = params::xml_attr('authorUrl', $xml);
		self::$ext['copyright']       = \str_replace('(C)', '&copy;', params::xml_attr('copyright', $xml));
		return true;
	}

	// --------------------------------------------------

	private function get_media_dir($xml) : string
	{
		$dir = (string)$xml->media['destination'];
		if (!$dir)
		{
			return '';
		}

		$dir = \preg_replace('/[^a-z_-]+/', '', $dir);
		return \strlen((string)$dir) ? JPATH_SITE.'/media/'.$dir.'/' : '';
	}

	// ----------------------------------------------------------

	private function get_manifest($parent)
	{
		if (\version_compare(JVERSION, '3.6', '>='))
		{
			return $parent->manifest;
		}

		return $parent->get('manifest');
	}
}
