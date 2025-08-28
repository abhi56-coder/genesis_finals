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

use json_decode;
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class extension
{
	public function __construct() {}

	// --------------------------------------------------

	public function installed_version()
	{
		static $result = null;
		if ($result === null)
		{
			$result = $this->manifest_cache('version');
		}

		return $result;
	}

	// --------------------------------------------------

	private function manifest_cache(string $name = '') : array
	{
		static $error = '';
		static $obj = null;

		if ($obj === null)
		{
			$model_data = eorisis::model('data');
			$cms_db = eorisis::cms('db');
			$dbo = $cms_db->dbo();
			$query = $dbo->getQuery(true);
			$query->select($cms_db->quote_name('manifest_cache'));
			$query->from($cms_db->quote_name('#__extensions'));
			$query->where([
				$cms_db->quote_name('type').'='.$dbo->quote($model_data::$ext['type']),
				$cms_db->quote_name('element').'='.$dbo->quote($model_data::$ext['element']),
				$cms_db->quote_name('folder').'='.$dbo->quote($model_data::$ext['group'])
			]);
			$dbo->setQuery($query);
			$result = eorisis::model('db')->get_first_result($dbo);

			$json_str = (string)$result['record'];
			$error = $result['error'];
			$obj = $json_str ? (object)json_decode($json_str) : false;
		}

		if (empty((array)$obj))
		{
			$obj = false;
		}

		if ($name && $obj !== false)
		{
			$value = eorisis::model('params')->xml_attr($name, $obj);
			$value = eorisis::tool('clean')->version($value);
		}
		else
		{
			$value = '';
		}

		return [
			'obj' => $obj,
			'value' => $value,
			'error' => $error
		];
	}
}
