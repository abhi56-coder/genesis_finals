<?php
namespace eorisis_facebook_pixel\framework\lib\cms;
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

use version_compare, array_replace;
use EorisisFactory, EorisisLanguageHelper, JLoader;
use eorisis_facebook_pixel\framework\lib\eorisis;

class language
{
	public function __construct()
	{
		if (version_compare(JVERSION, '3.8', '>='))
		{
			JLoader::registerAlias('EorisisFactory', '\\Joomla\\CMS\\Factory'); // JFactory
			JLoader::registerAlias('EorisisLanguageHelper', '\\Joomla\\CMS\\Language\\LanguageHelper'); // JLanguageHelper
		}
		else
		{
			JLoader::registerAlias('EorisisFactory', 'JFactory');
			JLoader::registerAlias('EorisisLanguageHelper', 'JLanguageHelper');
		}
	}

	// --------------------------------------------------

	public function obj()
	{
		// Never make it static,
		// it changes on language switch and messes things up

		if (version_compare(JVERSION, '4.0', '>='))
		{
			return EorisisFactory::getApplication()->getLanguage();
		}

		return EorisisFactory::getLanguage();
	}

	// --------------------------------------------------

	public function load(string $element, array $args = [])
	{
		$args = array_replace([
			'path' => JPATH_ADMINISTRATOR,
			'tag' => 'en-GB',
			'reload' => true
		], $args);

		$language = $this->obj();
		$language->load($element, $args['path'], $args['tag'], $args['reload']);
		$language->load($element, $args['path'], null, $args['reload']);
	}

	// --------------------------------------------------

	public function default_tag()
	{
		return $this->obj()->getDefault();
	}

	// --------------------------------------------------

	public function current_tag()
	{
		$val = $this->obj()->getTag();
		return $val ? $val : $this->default_tag();
	}

	// --------------------------------------------------

	public function current_sef() : string
	{
		$string = $this->content_language('sef');
		return eorisis::tool('clean')->uri($string, false);
	}

	// --------------------------------------------------

	public function content_language($val) : string
	{
		$languages = $this->languages();
		$current_tag = $this->current_tag();

		// Check for cases where Joomla languages are misconfigured
		// (i.e, language installed, no content language created,
		// and default language set to a non created content language)

		if (isset($languages[$current_tag]))
		{
			$tag = $current_tag;
		}
		else
		{
			$tag = $this->default_tag();
		}

		return (string)$languages[$tag]->{$val};
	}

	// --------------------------------------------------

	public function languages(string $key = 'lang_code')
	{
		return EorisisLanguageHelper::getLanguages($key);
	}
}
