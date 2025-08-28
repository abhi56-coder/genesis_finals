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

use set_error_handler, file_put_contents;
use eorisis_facebook_pixel\framework\install\lib\eorisis;

class exceptions
{
	public function __construct() {}

	// --------------------------------------------------

	public function set_handler(int $error_levels = E_ALL)
	{
		set_error_handler([$this, 'error_handler'], $error_levels);
	}

	// --------------------------------------------------

	public function error_handler($code = '', $string = '', $file = '', $line = 0, $context = [])
	{
		if ($code or $string)
		{
			$error  = 'Error Code: '.$code.' ';
			$error .= 'Error: '.$string.' ';
			$error .= 'in file: '.$file.' ';
			$error .= 'on line '.$line;
			$this->log($error);
		}
	}

	// --------------------------------------------------

	public function log(string $string)
	{
		$path = JPATH_SITE.'/error_log';
		$date_string = eorisis::tool('time')->date_by_timezone()->format('Y/m/d h:i:s');
		$data = '['.$date_string.'] '.$string."\n";
		file_put_contents($path, $data, FILE_APPEND);
	}

	// --------------------------------------------------

	public function log_exception($exception)
	{
		$error  = 'Error Code: '.$exception->getCode().' ';
		$error .= 'Error: '.$exception->getMessage().' ';
		$error .= 'in file: '.$exception->getFile().' ';
		$error .= 'on line '.$exception->getLine();
		$this->log($error);
	}
}