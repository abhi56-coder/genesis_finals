<?php
namespace eorisis_facebook_pixel\framework\lib\view;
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

use version_compare;
use eorisis_facebook_pixel\framework\lib\eorisis;

class updates
{
	public function __construct()
	{
		eorisis::model('language')->jload('update');
	}

	// --------------------------------------------------

	public function html() : string
	{
		// jQuery in J4
		if (version_compare(JVERSION, '4.0', '>='))
		{
			eorisis::model('jquery')->load();
		}

		$config = eorisis::app('config');
		$text = eorisis::cms('text');
		$arguments = [
			'title' => $text->get('EO_UPDATE_CHECK_TITLE'),
			'content' => $text->get('EO_UPDATE_CHECK')
		];

		$html  = eorisis::view('js')->script_inline('var installed_ver="'.$config->get('version').'"');
		$html .= '<div class="eo-info">';
		$html .=	'<div id="eo-upd-chk">';
		$html .=		'<h3>'.eorisis::view('link')->a('#', $arguments).'</h3>';
		$html .=	'</div>';
		$html .=	'<div id="srv-ver" class="ver">';
		$html .=		'<h3><span id="eo-ver-no"></span></h3>';
		$html .=		'<span id="eo-latest"></span>';
		$html .=		'<span id="eo-dl-upd"></span>';
		$html .=	'</div>';
		$html .=	'<div id="eo-release">';
		$html .=		'<span id="eo-rel-date"></span>';
		$html .=		'<span id="eo-rel-notes"></span>';
		$html .=		'<span id="eo-infourl"></span>';
		$html .=	'</div>';
		$html .=	'<br>';
		$html .=	'<span class="group">';
		$html .=		'<h4>';
		$html .=			$text->get('EO_VERSION_INSTALLED').': '.$config->get('version').' - ';
		$html .=			eorisis::tool('time')->to_local_date($config->get('creationDate'));
		$html .=			'<br>';
		$html .=			$text->get('EO_COMPATIBLE_J5_4_3_2_1').' ('.$config->get('compatibility').')';
		$html .=		'</h4>';
		$html .=	'</span>';
		$html .= '</div>';

		return $html;
	}
}
