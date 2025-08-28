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

use define, extension_loaded, version_compare, in_array, time, json_decode;
use http_build_query, str_replace;
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class setup
{
	public static $extension = '';
	public static $continue = false;
	public static $setup_type = '';
	public static $update_multi = false;
	public static $current_path = '';

	private static $version_upgrade = false;
	private static $install_type = '';
	private static $install_type_txt = '';

	// --------------------------------------------------

	public function __construct() {}

	// --------------------------------------------------

	public function is_discover_install($type)
	{
		// Discover Install:
		// Discover Install is incomplete in the Joomla core

		if ($type != 'discover_install')
		{
			return false;
		}

		$text = eorisis::model('text');

		$txt  = $text->get('DISCOVER_INSTALL_WARNING').' ';
		$txt .= $text->get('IF_TROUBLE_WITH_INSTALL_REPORT_AT').' ';
		$txt .= eorisis::view('link')->support();

		eorisis::cms('message')->set($txt, 'warning');

		return true;
	}

	// --------------------------------------------------

	public function remove_extensions()
	{
		$path = eorisis::model('data')::$ext['path'].'framework/install/extensions/';
		eorisis::tool('filesystem')->delete_dir_contents($path);
	}

	// --------------------------------------------------

	public function setup_plugin_custom_install()
	{
		if (defined('EORISIS_SETUP_CUSTOM_INSTALL') or version_compare(JVERSION, '2.5.19', '<'))
		{
			return;
		}

		define('EORISIS_SETUP_CUSTOM_INSTALL', true);

		// Make sure that zlib is loaded so that the package can be unpacked
		if (!extension_loaded('zlib'))
		{
			$text = eorisis::model('text');

			$txt  = $text->get('COULD_NOT_INSTALL_THE').' ';
			$txt .= $text->get('SETUP_INSTALLER_PLUGIN').' ';
			$txt .= $text->get('WITH_THE_PKG').' ';
			$txt .= $text->get('ZLIB_NOT_INSTALLED_ON_SERVER').' ';
			$txt .= $text->get('IF_TROUBLE_WITH_INSTALL_REPORT_AT').' ';
			$txt .= eorisis::view('link')->support();

			eorisis::cms('message')->set($txt, 'notice');

			return false;
		}

		$cms_package = eorisis::cms('package');

		// Unpack
		$path = self::$current_path.'/extensions/eorisis_setup_installer_plugin.zip';
		$package = $cms_package->unpack($path, true);

		// Check that unpacking was successful
		if (empty($package['type']))
		{
			$text = eorisis::model('text');

			$txt  = $text->get('COULD_NOT_INSTALL_THE').' ';
			$txt .= $text->get('SETUP_INSTALLER_PLUGIN').' ';
			$txt .= $text->get('WITH_THE_PKG').' ';
			$txt .= $text->get('IF_TROUBLE_WITH_INSTALL_REPORT_AT').' ';
			$txt .= eorisis::view('link')->support();

			eorisis::cms('message')->set($txt, 'notice');

			return false;
		}

		// --------------------------------------------------
		// Install this version, only if the plugin is either not installed,
		// or has an older version

		$model_xml = eorisis::model('xml');
		$path = $package['dir'].'/eorisis_setup.xml';
		$xml = $model_xml->element_from_file($path);

		if (!$xml)
		{
			$text = eorisis::model('text');

			$txt  = $text->get('COULD_NOT_INSTALL_THE').' ';
			$txt .= $text->get('SETUP_INSTALLER_PLUGIN').' ';
			$txt .= $text->get('WITH_THE_PKG').' ';
			$txt .= $text->get('IF_TROUBLE_WITH_INSTALL_REPORT_AT').' ';
			$txt .= eorisis::view('link')->support();

			eorisis::cms('message')->set($txt, 'notice');

			return false;
		}

		$this_version = eorisis::model('params')->xml_attr('version', $xml);
		$installed_version = $this->plg_installed_version($model_xml);

		if ($installed_version and version_compare($installed_version, $this_version, '>='))
		{
			return true;
		}

		// Install the package
		return $cms_package->install($package['dir']);
	}

	// --------------------------------------------------

	public function checks($type, $parent)
	{
		if (!in_array($type, ['install','update']))
		{
			$txt = eorisis::model('text')->get('YOU_CANNOT_USE_THIS_INSTALL_TYPE');
			eorisis::cms('message')->set($txt, 'warning');

			return false;
		}

		$data_model = eorisis::model('data');

		if (!$data_model->get_plugin($parent))
		{
			$text = eorisis::model('text');

			if (extension_loaded('zip'))
			{
				$txt = $text->get('INSTALL_ABORT_DUE_TO_SERVER_JOOMLA_OR_PKG');
			}
			else
			{
				$txt  = $text->get('INSTALL_ABORT_DUE_TO_SERVER_SETUP');
				$txt .= $text->get('PHP_ZIP_MOD_NOT_LOADED');
			}

			$txt .= $text->get('DOWNLOAD_PKG_AGAIN_RETRY_INSTAL_IF_PERSISTS_REPORT_IT').' ';
			$txt .= eorisis::view('link')->support();

			eorisis::cms('message')->set($txt, 'warning');

			return false;
		}

		// Server Version Check
		$this->server_version_check($type);

		// Minimum PHP Version Check
		if (version_compare(PHP_VERSION, $data_model::$ext['min_php_version'], '<'))
		{
			$text = eorisis::model('text');

			$txt  = $text->get('YOUR_PHP_VERSION_IS').' ';
			$txt .= PHP_VERSION.' - ';
			$txt .= $text->get('THE_EXT').' ';
			$txt .= '<b>';
			$txt .=		$data_model::$ext['title'].' ';
			$txt .=		eorisis::tool('convert')->to_camelcase_first($data_model::$ext['type'], false);
			$txt .= '</b> ';
			$txt .= $text->get('REQUIRES_PHP_VERSION').' ';
			$txt .= '<b>'.$data_model::$ext['min_php_version'].'</b> ';
			$txt .= $text->get('OR_HIGHER_TO_WORK_PROPERLY').'. ';
			$txt .= $text->get('UPGRADE_PHP_FIRST').'.';

			eorisis::cms('message')->set($txt, 'warning');

			return false;
		}

		// Minimum Joomla Version Check
		if (version_compare(JVERSION, $data_model::$ext['min_jversion'], '<'))
		{
			$text = eorisis::model('text');

			$txt  = $text->get('THE_EXT').' ';
			$txt .= '<b>';
			$txt .=		$data_model::$ext['title'].' ';
			$txt .=		eorisis::tool('convert')->to_camelcase_first($data_model::$ext['type'], false).' ';
			$txt .=		$text->get('VERSION').' ';
			$txt .=		$data_model::$ext['version'];
			$txt .= '</b> ';
			$txt .= $type.' ';
			$txt .= $text->get('CANNOT_CONTINUE_YOU_RUN_JOOMLA').' ';
			$txt .= '<b>'.JVERSION.'</b>.';
			$txt .= '<br>';
			$txt .= $text->get('MINIMUM_JVERSION_FOR_EXTENSION_IS').' ';
			$txt .= '<b>'.$data_model::$ext['min_jversion'].'</b>.';
			$txt .= '<br>';
			$txt .= $text->get('MUST_UPGRADE_JOOMLA_BEFORE_INSTALL_EXT');

			eorisis::cms('message')->set($txt, 'warning');

			return false;
		}

		// Install, Update
		return $this->preflight($type);
	}

	// --------------------------------------------------

	private function server_version_check($type)
	{
		// Bypass if the installation is from remote server via the Joomla update system,
		// or if curl is not available
		if (defined('EORISIS_IS_SETUP_INSTALLER') or !extension_loaded('curl'))
		{
			return;
		}

		$result = eorisis::model('extension')->installed_version();
		$current_version = $result['value'];
		$data_model = eorisis::model('data');

		$post_data = http_build_query([
			'request'         => 'server_version',
			'element'         => $data_model::$ext['element'],
			'ext_version'     => $data_model::$ext['version'],
			'ext_version_old' => $current_version,
			'auth_code'       => '',
			'joomla_version'  => JVERSION,
			'php_version'     => PHP_VERSION,
			'host'            => eorisis::tool('request')->hostname(),
			'time'            => time()
		]);
		$headers = [
			'X-App-Installer: 1',
			'Cache-Control: no-cache, no-store, no-transform, private, must-revalidate, proxy-revalidate, max-age=0, s-maxage=0'
		];

		$curl = eorisis::tool('curl');
		$curl->set('uri', 'https://eorisis.com/updates/api');
		$curl->set('post', true);
		$curl->set('post_data', $post_data);
		$curl->set('http_headers', $headers);
		$curl->set('useragent', 'eorisis joomla installer');
		$curl->set('return_transfer', true);
		$curl->set('ip_resolve_version', 4);
		$response = $curl->request();

		if (!$response['result'] || $response['status'] != 200)
		{
			return;
		}

		$clean = eorisis::tool('clean');
		$params = eorisis::model('params');

		$result = (array)json_decode((string)$response['result'], true);
		$server_version = $clean->version($params->get('server_version', $result));

		if (!$server_version or version_compare($server_version, $data_model::$ext['version'], '<='))
		{
			return;
		}

		$download_uri = $clean->uri($params->get('download_url', $result), false);

		$release_date = $clean->string($params->get('release_date', $result));
		$release_date = str_replace(', ', ' ', $release_date); // Avoid possible strange date format

		$text = eorisis::model('text');

		$txt  = $text->get('A_NEW_VERSION_OF').' ';
		$txt .= '<b>'.$data_model::$ext['title'].'</b> ';
		$txt .= $text->get('IS_AVAILABLE');

		if ($download_uri)
		{
			$txt .= ': '.eorisis::view('link')->external($download_uri);
			$txt .= '<br>';
		}

		$txt .= $text->get('LATEST_VERSION').': <b>'.$server_version.'</b>';

		if ($release_date)
		{
			$txt .= '<br>';
			$txt .= $text->get('RELEASE_DATE').': '.eorisis::tool('time')->to_local_date($release_date);
			$txt .= '<br>';
		}

		eorisis::cms('message')->set($txt, 'warning');
	}

	// --------------------------------------------------

	private function cleanup()
	{
		$filesystem = eorisis::tool('filesystem');
		$data_model = eorisis::model('data');

		$filesystem->delete_dir_contents($data_model::$ext['path'].'framework');
		$filesystem->delete_dir_contents($data_model::$ext['media_dir']);
	}

	// --------------------------------------------------

	private function preflight($type)
	{
		$this->set_install_type($type);
		$text = eorisis::model('text');

		switch ($type)
		{
			case 'install':
				$setup_txt = $text->get('INSTALLATION');
				$version_txt  = $text->get('VERSION_INSTALLED').': <b>'.eorisis::model('data')::$ext['version'].'</b> - ';
				$version_txt .= $text->get('RELEASE_DATE').': '.$this->release_date().'.';
				break;

			case 'update':
			{
				$data_model = eorisis::model('data');
				$setup_txt = $text->get('UPDATE');
				$result = eorisis::model('extension')->installed_version();
				$current_version = $result['value'];

				if ($current_version)
				{
					$data_model::$ext_version_old = $current_version;
				}
				else
				{
					$txt  = $text->get('THE_UPDATE_OF').' ';
					$txt .= '<b>'.$data_model::$ext['title'].' '.eorisis::tool('convert')->to_camelcase_first($data_model::$ext['type'], false).'</b> ';
					$txt .= $text->get('CANNOT_CONTINUE').'.';
					$txt .= '<br>';
					$txt .= $text->get('YOUR_JOOMLA_DB_HAS_ISSUES_MUST_FIX');
					$txt .= '<br>';
					$txt .= $text->get('PLEASE_REPORT_THIS_AT').' '.eorisis::view('link')->support();
					$txt .= '<br>';
					$txt .= '<br>';
					$txt .= '<b>'.$text->get('DB_ERROR_MSG').':</b>';
					$txt .= '<br>';
					$txt .= $result['error'];

					eorisis::cms('message')->set($txt, 'warning');

					return false;
				}

				// Upgrade to a newer version
				if (version_compare($data_model::$ext['version'], $data_model::$ext_version_old, '>'))
				{
					self::$version_upgrade = true;

					$version_txt  = $text->get('UPGRADED_VERSION').' <b>'.$data_model::$ext_version_old.'</b> ';
					$version_txt .= $text->get('TO_VERSION').' <b>'.$data_model::$ext['version'].'</b> - ';
					$version_txt .= $text->get('RELEASE_DATE').': '.$this->release_date().'.';
				}
				// Downgrade
				elseif (version_compare($data_model::$ext['version'], $data_model::$ext_version_old, '<'))
				{
					$version_txt  = $text->get('DOWNGRADED_VERSION').' <b>'.$data_model::$ext_version_old.'</b> ';
					$version_txt .= $text->get('TO_VERSION').' <b>'.$data_model::$ext['version'].'</b> - ';
					$version_txt .= $text->get('RELEASE_DATE').': '.$this->release_date().'.';
					$version_txt .= '<br>';
					$version_txt .= $text->get('NOT_RECOMMENDED_YOU_MAY_HAVE_LOST_EXT_SETTINGS').'.';
				}
				// Reinstalled the same version
				else
				{
					$version_txt  = $text->get('REINSTALLED_VERSION').' <b>'.$data_model::$ext_version_old.'</b> - ';
					$version_txt .= $text->get('RELEASE_DATE').': '.$this->release_date().'.';
				}
			} break;
		}

		// --------------------------------------------------

		eorisis::view('doc')->set($setup_txt, $version_txt);
		$this->cleanup();
		$this->admin_cache_check();
		self::$continue = true;

		return true;
	}

	// --------------------------------------------------

	private function set_install_type($type)
	{
		self::$setup_type = $type;
		$task = '';

		if ($type == 'discover_install')
		{
			self::$install_type = $type;
		}
		else
		{
			$cms_request = eorisis::cms('request');
			$task = $cms_request->get('task');

			if ($task)
			{
				// J3.7.x includes task: ajax_upload
				// J3.x task: install.install
				// J2.x task: install
				if (in_array($task, ['ajax_upload','install.install','install']))
				{
					$type = $cms_request->get('installtype');

					if ($type)
					{
						self::$install_type = $type; // upload, folder, url
					}
				}
				// J3.x task: update.update
				// J2.x task: update
				elseif (in_array($task, ['update.update','update']))
				{
					$boxchecked = (int)$cms_request->get('boxchecked'); // seen as 01

					if ($boxchecked > 0)
					{
						if ($boxchecked == 1)
						{
							self::$install_type = 'update';
						}
						else
						{
							self::$install_type = 'update_multi';
							self::$update_multi = true;
						}
					}
				}
			}
		}

		// --------------------------------------------------

		switch (self::$install_type)
		{
			case 'upload':
				$text = eorisis::model('text');
				$txt  = $text->get('UPLOAD_PACKAGE_FILE').' ';
				$txt .= '(';
				$txt .= $task == 'ajax_upload' ? $text->get('DRAG_DROP').' ' : '';
				$txt .= $text->get('FILE_UPLOAD');
				$txt .= ')';
				self::$install_type_txt = $txt;
				break;

			case 'update'			: self::$install_type_txt = eorisis::model('text')->get('JUPDATE'); break;
			case 'update_multi'		: self::$install_type_txt = eorisis::model('text')->get('JUPDATE_MULTI'); break;
			case 'folder'			: self::$install_type_txt = eorisis::model('text')->get('INSTALL_FROM_FOLDER'); break;
			case 'url'				: self::$install_type_txt = eorisis::model('text')->get('INSTALL_FROM_URL'); break;
			case 'discover_install'	: self::$install_type_txt = eorisis::model('text')->get('DISCOVER_INSTALL'); break;

			default:
				self::$install_type_txt = eorisis::model('text')->get('UNKNOWN');
		}
	}

	// --------------------------------------------------

	private function admin_cache_check()
	{
		if (defined('EORISIS_ADMIN_CACHE_REFRESHED'))
		{
			return;
		}

		define('EORISIS_ADMIN_CACHE_REFRESHED', 1);

		if ($this->refresh_admin_cache())
		{
			$txt = eorisis::model('text')->get('ADMIN_CACHE_REFRESH_SUCCESS');
			eorisis::cms('message')->set($txt, 'message');
		}
	}

	// --------------------------------------------------

	private function refresh_admin_cache()
	{
		// Due to a Joomla bug on versions 3.7.1 or older,
		// the administrator cache must be cleared manually
		// https://github.com/joomla/joomla-cms/issues/15588

		if (version_compare(JVERSION, '3.7.2', '>='))
		{
			if (eorisis::cms('core')->cache()->clean())
			{
				return true;
			}

			return false;
		}

		$path = JPATH_ADMINISTRATOR.'/cache/';
		return eorisis::tool('filesystem')->delete_dir_contents($path, ['index.html']);
	}

	// --------------------------------------------------

	private function plg_installed_version($model_xml)
	{
		$path = JPATH_PLUGINS.'/installer/eorisis_setup/eorisis_setup.xml';
		$xml = $model_xml->element_from_file($path);
		return eorisis::model('params')->xml_attr('version', $xml);
	}

	// --------------------------------------------------

	private function release_date()
	{
		$string = eorisis::model('data')::$ext['release_date'];
		return eorisis::tool('time')->to_local_date($string);
	}
}
