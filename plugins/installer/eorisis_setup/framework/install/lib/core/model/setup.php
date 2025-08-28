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

use eorisis_setup\framework\install\lib\core\controller\request;
use eorisis_setup\framework\install\lib\core\cms\application;
use eorisis_setup\framework\install\lib\core\cms\input as cms_input;
use eorisis_setup\framework\install\lib\core\model\filesystem;
use eorisis_setup\framework\install\lib\core\model\extension;
use eorisis_setup\framework\install\lib\core\model\language as language_model;
use eorisis_setup\framework\install\lib\core\model\convert;
use eorisis_setup\framework\install\lib\core\model\geotime;
use eorisis_setup\framework\install\lib\core\model\params;
use eorisis_setup\framework\install\lib\core\model\clean;
use eorisis_setup\framework\install\lib\core\model\data;
use eorisis_setup\framework\install\lib\core\view\link;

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

	public function is_discover_install($type) : bool
	{
		// Discover Install:
		// Discover Install is incomplete in the Joomla core

		if ($type != 'discover_install')
		{
			return false;
		}

		$txt  = language_model::text('DISCOVER_INSTALL_WARNING').' ';
		$txt .= language_model::text('IF_TROUBLE_WITH_INSTALL_REPORT_AT').' ';
		$txt .= link::support();
		application::set_message($txt, 'warning');
		return true;
	}

	// --------------------------------------------------

	public function checks($type, $parent)
	{
		if (!\in_array($type, ['install','update']))
		{
			$txt = language_model::text('YOU_CANNOT_USE_THIS_INSTALL_TYPE');
			application::set_message($txt, 'warning');
			return false;
		}

		$data_model = new data;

		if (!$data_model->get_plugin($parent))
		{
			if (\extension_loaded('zip'))
			{
				$txt = language_model::text('INSTALL_ABORT_DUE_TO_SERVER_JOOMLA_OR_PKG');
			}
			else
			{
				$txt  = language_model::text('INSTALL_ABORT_DUE_TO_SERVER_SETUP');
				$txt .= language_model::text('PHP_ZIP_MOD_NOT_LOADED');
			}

			$txt .= language_model::text('DOWNLOAD_PKG_AGAIN_RETRY_INSTAL_IF_PERSISTS_REPORT_IT').' ';
			$txt .= link::support();

			application::set_message($txt, 'warning');
			return false;
		}

		// Server Version Check
		$this->server_version_check($type);

		// Minimum PHP Version Check
		if (\version_compare(PHP_VERSION, data::$ext['min_php_version'], '<'))
		{
			$txt  = language_model::text('YOUR_PHP_VERSION_IS').' ';
			$txt .= PHP_VERSION.' - ';
			$txt .= language_model::text('THE_EXT').' ';
			$txt .= '<b>';
			$txt .=		data::$ext['title'].' ';
			$txt .=		convert::to_camelcase_first(data::$ext['type'], false);
			$txt .= '</b> ';
			$txt .= language_model::text('REQUIRES_PHP_VERSION').' ';
			$txt .= '<b>'.data::$ext['min_php_version'].'</b> ';
			$txt .= language_model::text('OR_HIGHER_TO_WORK_PROPERLY').'. ';
			$txt .= language_model::text('UPGRADE_PHP_FIRST').'.';
			application::set_message($txt, 'warning');
			return false;
		}

		// Minimum Joomla Version Check
		if (\version_compare(JVERSION, data::$ext['min_jversion'], '<'))
		{
			$txt  = language_model::text('THE_EXT').' ';
			$txt .= '<b>';
			$txt .=		data::$ext['title'].' ';
			$txt .=		convert::to_camelcase_first(data::$ext['type'], false).' ';
			$txt .=		language_model::text('VERSION').' ';
			$txt .=		data::$ext['version'];
			$txt .=	'</b> ';
			$txt .= $type.' ';
			$txt .= language_model::text('CANNOT_CONTINUE_YOU_RUN_JOOMLA').' ';
			$txt .= '<b>'.JVERSION.'</b>.';
			$txt .= '<br>';
			$txt .= language_model::text('MINIMUM_JVERSION_FOR_EXTENSION_IS').' ';
			$txt .= '<b>'.data::$ext['min_jversion'].'</b>.';
			$txt .= '<br>';
			$txt .= language_model::text('MUST_UPGRADE_JOOMLA_BEFORE_INSTALL_EXT');
			application::set_message($txt, 'warning');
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
		if (\defined('EORISIS_IS_SETUP_INSTALLER') or !\extension_loaded('curl'))
		{
			return;
		}

		$result = extension::installed_version();
		$current_version = $result['value'];

		$curl = new \eorisis_setup\framework\install\lib\core\model\curl;
		$curl->set('uri', 'https://updates.eorisis.net/api');
		$curl->set('post', true);
		$curl->set('post_data', \http_build_query([
			'request'         => 'server_version',
			'element'         => data::$ext['element'],
			'edition'         => 'free',
			'ext_version'     => data::$ext['version'],
			'ext_version_old' => $current_version,
			'auth_code'       => '',
			'joomla_version'  => JVERSION,
			'php_version'     => PHP_VERSION,
			'host'            => request::server_hostname(),
			'time'            => \time()
		]));
		$curl->set('http_headers', [
			'X-App-Installer: 1',
			'Cache-Control: no-cache, no-store, no-transform, private, must-revalidate, proxy-revalidate, max-age=0, s-maxage=0'
		]);
		$curl->set('useragent', 'eorisis joomla installer');
		$curl->set('return_transfer', true);
		$curl->set('ip_resolve_version', 4);
		$curl->set('follow_location', true);
		$curl->set('max_redirects', 5);
		$response = $curl->request();
		if (!$response['result'] || $response['status'] != 200)
		{
			return;
		}

		$result = (array)\json_decode((string)$response['result'], true);
		$server_version = clean::version(params::get('server_version', $result));

		if (!$server_version or \version_compare($server_version, data::$ext['version'], '<='))
		{
			return;
		}

		$download_uri = clean::uri(params::get('download_url', $result));

		$release_date = clean::string(params::get('release_date', $result));
		$release_date = \str_replace(', ', ' ', $release_date); // Avoid possible strange date format

		$txt  = language_model::text('A_NEW_VERSION_OF').' ';
		$txt .= '<b>'.data::$ext['title'].'</b> ';
		$txt .= language_model::text('IS_AVAILABLE');

		if ($download_uri)
		{
			$txt .= ': '.link::external($download_uri);
			$txt .= '<br>';
		}

		$txt .= language_model::text('LATEST_VERSION').': <b>'.$server_version.'</b>';

		if ($release_date)
		{
			$txt .= '<br>';
			$txt .= language_model::text('RELEASE_DATE').': '.geotime::to_local_date($release_date);
			$txt .= '<br>';
		}

		application::set_message($txt, 'warning');
	}

	// --------------------------------------------------

	private function cleanup() // void
	{
		filesystem::delete_dir_contents(data::$ext['path'].'framework');
		filesystem::delete_dir_contents(data::$ext['media_dir']);
	}

	// --------------------------------------------------

	private function preflight($type)
	{
		$this->set_install_type($type);

		switch ($type)
		{
			case 'install':
				$setup_txt = language_model::text('INSTALLATION');
				$version_txt  = language_model::text('VERSION_INSTALLED').': <b>'.data::$ext['version'].'</b> - ';
				$version_txt .= language_model::text('RELEASE_DATE').': '.$this->release_date().'.';
				break;

			case 'update':
			{
				$setup_txt = language_model::text('UPDATE');
				$result = extension::installed_version();

				$current_version = $result['value'];
				if ($current_version)
				{
					data::$ext_version_old = $current_version;
				}
				else
				{
					$txt  = language_model::text('THE_UPDATE_OF').' ';
					$txt .= '<b>'.data::$ext['title'].' '.convert::to_camelcase_first(data::$ext['type'], false).'</b> ';
					$txt .= language_model::text('CANNOT_CONTINUE').'.';
					$txt .= '<br>';
					$txt .= language_model::text('YOUR_JOOMLA_DB_HAS_ISSUES_MUST_FIX');
					$txt .= '<br>';
					$txt .= language_model::text('PLEASE_REPORT_THIS_AT').' '.link::support();
					$txt .= '<br>';
					$txt .= '<br>';
					$txt .= '<b>'.language_model::text('DB_ERROR_MESSAGE').':</b>';
					$txt .= '<br>';
					$txt .= $result['error'];
					application::set_message($txt, 'warning');
					return false;
				}

				// Upgrade to a newer version
				if (\version_compare(data::$ext['version'], data::$ext_version_old, '>'))
				{
					self::$version_upgrade = true;

					$version_txt  = language_model::text('UPGRADED_VERSION').' <b>'.data::$ext_version_old.'</b> ';
					$version_txt .= language_model::text('TO_VERSION').' <b>'.data::$ext['version'].'</b> - ';
					$version_txt .= language_model::text('RELEASE_DATE').': '.$this->release_date().'.';
				}
				// Downgrade
				elseif (\version_compare(data::$ext['version'], data::$ext_version_old, '<'))
				{
					$version_txt  = language_model::text('DOWNGRADED_VERSION').' <b>'.data::$ext_version_old.'</b> ';
					$version_txt .= language_model::text('TO_VERSION').' <b>'.data::$ext['version'].'</b> - ';
					$version_txt .= language_model::text('RELEASE_DATE').': '.$this->release_date().'.';
					$version_txt .= '<br>';
					$version_txt .= language_model::text('NOT_RECOMMENDED_YOU_MAY_HAVE_LOST_EXT_SETTINGS').'.';
				}
				// Reinstalled the same version
				else
				{
					$version_txt  = language_model::text('REINSTALLED_VERSION').' <b>'.data::$ext_version_old.'</b> - ';
					$version_txt .= language_model::text('RELEASE_DATE').': '.$this->release_date().'.';
				}
			} break;
		}

		// --------------------------------------------------

		if (!\defined('EORISIS_SETUP_CUSTOM_INSTALL'))
		{
			\eorisis_setup\framework\install\lib\core\model\document::set($setup_txt, $version_txt);
		}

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
			$task = cms_input::get('task');
			if ($task)
			{
				// J3.7.x includes task: ajax_upload
				// J3.x task: install.install
				// J2.x task: install
				if (\in_array($task, ['ajax_upload','install.install','install']))
				{
					$type = cms_input::get('installtype');
					if ($type)
					{
						self::$install_type = $type; // upload, folder, url
					}
				}
				// J3.x task: update.update
				// J2.x task: update
				elseif (\in_array($task, ['update.update','update']))
				{
					$boxchecked = (int)cms_input::get('boxchecked'); // seen as 01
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
				$txt  = language_model::text('UPLOAD_PACKAGE_FILE').' ';
				$txt .= '(';
				$txt .= $task == 'ajax_upload' ? language_model::text('DRAG_DROP').' ' : '';
				$txt .= language_model::text('FILE_UPLOAD');
				$txt .= ')';
				self::$install_type_txt = $txt;
				break;

			case 'update'           : self::$install_type_txt = language_model::text('JUPDATE'); break;
			case 'update_multi'     : self::$install_type_txt = language_model::text('JUPDATE_MULTI'); break;
			case 'folder'           : self::$install_type_txt = language_model::text('INSTALL_FROM_FOLDER'); break;
			case 'url'              : self::$install_type_txt = language_model::text('INSTALL_FROM_URL'); break;
			case 'discover_install' : self::$install_type_txt = language_model::text('DISCOVER_INSTALL'); break;

			default:
				self::$install_type_txt = language_model::text('UNKNOWN');
		}
	}

	// --------------------------------------------------

	private function admin_cache_check()
	{
		if (\defined('EORISIS_ADMIN_CACHE_REFRESHED'))
		{
			return;
		}

		\define('EORISIS_ADMIN_CACHE_REFRESHED', 1);

		if ($this->refresh_admin_cache())
		{
			$txt = language_model::text('ADMIN_CACHE_REFRESH_SUCCESS');
			application::set_message($txt, 'message');
		}
	}

	// --------------------------------------------------

	private function refresh_admin_cache() : bool
	{
		// Due to a Joomla bug on versions 3.7.1 or older,
		// the administrator cache must be cleared manually
		// https://github.com/joomla/joomla-cms/issues/15588

		if (\version_compare(JVERSION, '3.7.2', '>='))
		{
			if (application::cache()->clean())
			{
				return true;
			}

			return false;
		}

		return filesystem::delete_dir_contents(JPATH_ADMINISTRATOR.'/cache/', ['index.html']);
	}

	// --------------------------------------------------

	private function release_date()
	{
		return geotime::to_local_date(data::$ext['release_date']);
	}
}
