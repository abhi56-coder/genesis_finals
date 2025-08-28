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
use eorisis_setup\framework\lib\core\cms\application;
use eorisis_setup\framework\lib\core\model\database;

class extension
{
	public function __construct() {}

	// --------------------------------------------------

	public static function get_info($update_uri) : array
	{
		if (!self::is_eorisis_uri($update_uri))
		{
			return [];
		}

		$filename = \eorisis_setup\framework\lib\core\model\strip::filename_from_uri($update_uri);
		if (!$filename)
		{
			return [];
		}

		// --------------------------------------------------

		$extensions = self::installed_eorisis_extensions();
		if (!$extensions)
		{
			return [];
		}

		$eorisis_extensions = [];
		foreach ($extensions as $extension)
		{
			$arr['type']	= (string)$extension['type'];
			$arr['element']	= (string)$extension['element'];
			$arr['folder']	= (string)$extension['folder'];
			$arr['client']	= (string)$extension['client_id']; // 0 = client="site", 1 = client="administrator" (Only Templates, Modules)

			$eorisis_extensions[] = $arr;
		}

		$name = \str_replace('.zip', '', $filename);
		$name = \preg_replace('/[^a-zA-Z_]+/', '', $name);
		$name = \rtrim($name, '_');

		// --------------------------------------------------
		// Extract the type and element part

		$type = '';
		$type_extra = '';
		$element_part = '';

		$types = [
			'package',
			'component',
			'system_plugin',
			'content_plugin',
			'installer_plugin',
			'user_plugin',
			'captcha_plugin',
			'authentication_plugin',
			'site_module',
			'admin_module',
			'site_template'
		];
		foreach ($types as $tp)
		{
			$pos = \strpos((string)$name, $tp);
			if (!$pos)
			{
				continue;
			}

			$parts = \explode('_', $tp);

			if (\count($parts) > 1)
			{
				$type = $parts[1];
				$type_extra = $parts[0];
			}
			else
			{
				$type = $tp;
			}

			$element_part = \substr((string)$name, 0, $pos - 1);
			break;
		}

		if (!$element_part)
		{
			return [];
		}

		// --------------------------------------------------

		$folder = '';
		$client = '';
		$prefix = '';

		switch ($type)
		{
			case 'package':
				$client = '0';
				$prefix = 'pkg_';
				break;

			case 'component':
				$client = '1';
				$prefix = 'com_';
				break;

			case 'template':
			case 'module':
			{
				// Client
				if ($type_extra == 'admin')
				{
					$client = '1'; // admin
				}
				else
				{
					$client = '0'; // site
				}

				// Prefix
				if ($type == 'module')
				{
					$prefix = 'mod_'; // module
				}
				else
				{
					$prefix = ''; // template
				}
			} break;

			case 'plugin':
				$folder = $type_extra;
				$client = '0';
				break;
		}

		$element = $prefix.$element_part;

		// --------------------------------------------------

		foreach ($eorisis_extensions as $ext)
		{
			if ($type != $ext['type'])
			{
				continue;
			}

			if ($element != $ext['element'])
			{
				continue;
			}

			if ($client != $ext['client'])
			{
				continue;
			}

			if ($type == 'plugin' && $folder != $ext['folder'])
			{
				continue;
			}

			// return the current extension
			return $ext;
		}

		return [];
	}

	// --------------------------------------------------

	public static function get_items(string $type, string $element, array $columns)
	{
		switch ($type)
		{
			case 'template':
				$table = 'template_styles';
				break;

			case 'module':
				$table = 'modules';
				break;
		}

		$dbo = application::dbo();
		$query = $dbo->getQuery(true);

		$select = [];
		foreach ($columns as $column)
		{
			$select[] = $dbo->quoteName($column);
		}

		$query->select($select);
		$query->from($dbo->quoteName('#__'.$table));
		$query->where($dbo->quoteName($type).'='.$dbo->quote($element));
		$dbo->setQuery($query);
		$result = database::get_array_list($dbo);
		if ($result['error'])
		{
			application::add_backend_message($result['error']);
			return false;
		}

		return $result['records'];
	}

	// --------------------------------------------------

	private static function is_eorisis_uri($update_uri) : bool
	{
		$update_uri = \str_replace(['https://','http://'], '', (string)$update_uri);
		return \strpos((string)$update_uri, app_config::SERVER_URI) === 0 || \strpos((string)$update_uri, app_config::SERVER_URI_OLD) === 0;
	}

	// --------------------------------------------------

	private static function installed_eorisis_extensions() : array
	{
		static $records = null;
		if ($records !== null)
		{
			return $records;
		}

		$dbo = application::dbo();
		$query = $dbo->getQuery(true);
		$query->select('*');
		$query->from($dbo->quoteName('#__extensions'));
		$query->where($dbo->quoteName('element').' LIKE '.$dbo->quote('%eorisis%'));
		$dbo->setQuery($query);
		$result = database::get_array_list($dbo);
		$records = $result['records'];
		if ($result['error'])
		{
			application::add_backend_message($result['error']);
			return [];
		}

		return $records;
	}
}
