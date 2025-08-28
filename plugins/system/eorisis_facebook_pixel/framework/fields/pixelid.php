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

class JFormFieldPixelid extends EorisisFormField
{
	protected $type = 'pixelid';
	protected $form;

	// --------------------------------------------------

	protected function getLabel()
	{
		return parent::getLabel().eorisis::view('help')->icon($this->element);
	}

	// --------------------------------------------------

	protected function getInput()
	{
		eorisis::model('form')->set();
		$id = (string)$this->element['name'];
		$value = (int)eorisis::app('user')->param($id);

		return eorisis::cms('form')->text($id, $value);
	}
}
