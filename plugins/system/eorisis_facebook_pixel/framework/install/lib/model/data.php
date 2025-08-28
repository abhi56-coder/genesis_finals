<?php
namespace eorisis_facebook_pixel\framework\install\lib\model;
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

use version_compare, str_replace, preg_replace, strlen;
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class data
{
	public static $ext = [];
	public static $ext_version_old = '';

	// --------------------------------------------------

	public function __construct() {}

	// --------------------------------------------------

	public function get_plugin($parent)
	{
		$params = eorisis::model('params');
		$xml = $this->get_manifest($parent);
		$element = (string)$params->xml_attr('element', $xml);

		if (!$element)
		{
			return;
		}

		$attr = $xml->attributes();

		self::$ext['type']				= $params->xml_attr('type', $attr, 'plugin');
		self::$ext['group']				= $params->xml_attr('group', $attr);
		self::$ext['min_jversion']		= $params->xml_attr('version', $attr);
		self::$ext['element']			= $element;
		self::$ext['media_dir']			= $this->media_dir($xml);
		self::$ext['path']				= JPATH_PLUGINS.'/'.self::$ext['group'].'/'.$element.'/';
		self::$ext['title']				= $params->xml_attr('title', $xml);
		self::$ext['min_php_version']	= $params->xml_attr('min_php_version', $xml);
		self::$ext['version']			= $params->xml_attr('version', $xml);
		self::$ext['release_date']		= $params->xml_attr('creationDate', $xml);
		self::$ext['app_uri']			= $params->xml_attr('app_uri', $xml);
		self::$ext['short_uri']			= $params->xml_attr('short_uri', $xml);
		self::$ext['author_uri']		= $params->xml_attr('authorUrl', $xml);
		self::$ext['copyright']			= str_replace('(C)', '&copy;', $params->xml_attr('copyright', $xml));

		return true;
	}

	// --------------------------------------------------

	private function media_dir($xml)
	{
		$dir = (string)$xml->media['destination'];
		if (!$dir)
		{
			return;
		}

		$dir = preg_replace('/[^a-z_-]+/', '', $dir);
		return strlen((string)$dir) ? JPATH_SITE.'/media/'.$dir.'/' : '';
	}

	// ----------------------------------------------------------

	private function get_manifest($parent)
	{
		if (version_compare(JVERSION, '3.6', '>='))
		{
			return $parent->manifest;
		}

		return $parent->get('manifest');
	}
}
