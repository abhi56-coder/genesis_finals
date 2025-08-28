<?php
namespace eorisis_facebook_pixel\framework\lib\model;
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

use version_compare, array_reverse;
use eorisis_facebook_pixel\framework\lib\eorisis;

class toolbar
{
	public function __construct() {}

	// --------------------------------------------------

	public function add_buttons()
	{
		$buttons = [
			'documentation' => 'EO_DOCUMENTATION',
			'changelog' => 'EO_CHANGELOG',
//			'support' => 'EO_SUPPORT'
		];

		if (version_compare(JVERSION, '4.0', '<'))
		{
			$buttons = array_reverse($buttons);
		}

		foreach ($buttons as $name => $language_key)
		{
			$this->add_modal_button($name, $language_key);
		}
	}

	// --------------------------------------------------

	public function add_modal_button(string $str, string $txt_constant)
	{
		$config = eorisis::app('config');
		$uri = 'https://eorisis.com';

		if ($str == 'support')
		{
			$uri .= '/contact/support';
		}
		else
		{
			$uri .= $config->get('app_uri').'/'.$str;
		}

		// Joomla 4
		if (version_compare(JVERSION, '4.0', '>='))
		{
			if ($str == 'support')
			{
				$title = 'Eorisis '.eorisis::cms('text')->get('EO_SUPPORT');
			}
			else
			{
				$text = eorisis::cms('text');
				$title = $text->get('EO_EXT_TITLE').' - '.$text->get($txt_constant);
			}

			$this->add_modal_native_button($txt_constant, $title, $uri);

			return;
		}

		// Joomla <= 3

		switch ($str)
		{
			case 'support':
				$icon = 'support';
				break;

			case 'documentation':
				$icon = 'help';
				break;

			default:
				$icon = 'info';
		}

		eorisis::cms('toolbar')->add_button($icon, $txt_constant, $uri);
	}

	// --------------------------------------------------

	// Joomla 4
	private function add_modal_native_button(string $button_text_constant, string $title, string $uri, bool $show_footer = false)
	{
		static $count = 1;

		$modal = eorisis::cms('toolbar')->instance()->popupButton('Modal'.$count);
		$modal->text($button_text_constant);
		$modal->url($uri);
		$modal->icon('icon-info');
		$modal->modalWidth(80);
		$modal->bodyHeight(80);
		$modal->buttonClass('btn btn-secondary');

		if ($title)
		{
			$modal->title($title);
		}

		if ($show_footer)
		{
			$text = eorisis::cms('text');

			$close_button  = '<button ';
			$close_button .=	'type="button" class="btn btn-secondary" ';
			$close_button .=	'data-bs-dismiss="modal">';
			$close_button .=	$text->get('JTOOLBAR_CLOSE');
			$close_button .= '</button>';

			$modal->footer($close_button);
		}

		$count++;
	}
}
