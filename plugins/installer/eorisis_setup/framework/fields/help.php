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
defined('_JEXEC') or die;

if (!class_exists('eorisis_setup\framework\lib\eorisis', false))
{
	// Executing the autoloader
	$namespace_path = JPATH_PLUGINS.'/installer/eorisis_setup/framework/lib';
	require_once $namespace_path.'/eorisis.php';
	$eorisis = new \eorisis_setup\framework\lib\eorisis($namespace_path);
	$eorisis->register();
}

use eorisis_setup\framework\lib\core\cms\language as cms_language;
use eorisis_setup\framework\lib\core\model\form as form_model;
use eorisis_setup\framework\lib\core\model\params;
use eorisis_setup\framework\lib\core\view\help;

if (!class_exists('EorisisFormField', false))
{
	if (version_compare(JVERSION, '3.8', '>='))
	{
		JLoader::registerAlias('EorisisFormField', '\\Joomla\\CMS\\Form\\FormField');
	}
	else
	{
		JLoader::registerAlias('EorisisFormField', 'JFormField');
	}
}

class JFormFieldHelp extends EorisisFormField
{
	protected $type = 'help';

	// --------------------------------------------------

	protected function getLabel() : string
	{
		return help::label($this->element);
	}

	// --------------------------------------------------

	protected function getInput() : string
	{
		form_model::set($this->form);

		if (params::field_value('as_input', $this->element) == 'true')
		{
			$key = params::field_value('help', $this->element);
			return '<div class="help-txt">'.cms_language::text($key).'</div>';
		}

		return '';
	}
}
