<?php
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

if (!class_exists('eorisis_facebook_pixel\framework\lib\eorisis', false))
{
	$lib = strstr(str_replace('\\', '/', dirname(__FILE__)), 'fields', true).'lib/';
	require_once $lib.'eorisis.php';
	new eorisis_facebook_pixel\framework\lib\eorisis();
}

use eorisis_facebook_pixel\framework\lib\eorisis;
jimport('joomla.form.formfield');

if (!class_exists('EorisisFormField', false))
{
	if (version_compare(JVERSION, '3.8', '>='))
	{
		JLoader::registerAlias('EorisisFormField', '\\Joomla\\CMS\\Form\\FormField'); // JFormField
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

	protected function getLabel()
	{
		return eorisis::view('help')->label($this->element);
	}

	// --------------------------------------------------

	protected function getInput()
	{
		if (eorisis::model('params')->field_value('as_input', $this->element) == 'true')
		{
			$key = eorisis::model('params')->field_value('help', $this->element);
			return '<div class="help-txt">'.eorisis::cms('text')->get($key).'</div>';
		}

		return '';
	}
}
