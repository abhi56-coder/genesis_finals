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

use version_compare, in_array;
use EorisisFactory, EorisisHTMLHelper, JLoader;
use eorisis_facebook_pixel\framework\lib\eorisis;

class doc
{
	public function __construct()
	{
		if (version_compare(JVERSION, '3.8', '>='))
		{
			JLoader::registerAlias('EorisisFactory', '\\Joomla\\CMS\\Factory'); // JFactory
			JLoader::registerAlias('EorisisHTMLHelper', '\\Joomla\\CMS\\HTML\\HTMLHelper'); // JHtml
		}
		else
		{
			JLoader::registerAlias('EorisisFactory', 'JFactory');
			JLoader::registerAlias('EorisisHTMLHelper', 'JHtml');
		}
	}

	// --------------------------------------------------

	public function get()
	{
//		if (version_compare(JVERSION, '4.0', '>='))
//		{
//			return EorisisFactory::getApplication()->getDocument();
//		}

		return EorisisFactory::getDocument();
	}

	// --------------------------------------------------

	public function type()
	{
		static $val = null;
		if ($val === null)
		{
			$val = $this->get()->getType();
		}

		return $val;
	}

	// --------------------------------------------------

	public function is_backend()
	{
		static $val = null;
		if ($val === null)
		{
			if (version_compare(JVERSION, '3.7', '>='))
			{
				$val = (int)eorisis::cms('core')->app()->isClient('administrator');
			}
			else
			{
				$val = (int)eorisis::cms('core')->app()->isAdmin();
			}
		}

		return $val;
	}

	// --------------------------------------------------

	public function is_html()
	{
		return $this->type() == 'html';
	}

	// --------------------------------------------------

	public function is_html5()
	{
		static $val = null;
		if ($val === null)
		{
			if (version_compare(JVERSION, '3.0', '>=') and $this->is_html())
			{
				$current_template = eorisis::cms('template')->current();

				if ($this->is_backend() and in_array($current_template, ['isis','hathor']))
				{
					$this->get()->setHtml5(true);
					$val = true;
				}
				else
				{
					$val = (bool)$this->get()->isHtml5();
				}
			}
			else
			{
				$val = false;
			}
		}

		return $val;
	}

	// --------------------------------------------------

	public function media_version()
	{
		if (version_compare(JVERSION, '3.2', '<'))
		{
			return '';
		}

		return $this->get()->getMediaVersion();
	}

	// --------------------------------------------------

	public function html_display(string $option)
	{
		return EorisisHTMLHelper::_($option);
	}
}
