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

use str_replace;
use eorisis_facebook_pixel\framework\lib\eorisis;

class basic
{
	private $link; // class

	// --------------------------------------------------

	public function __construct()
	{
		$this->link = eorisis::view('link');
	}

	// --------------------------------------------------

	public function html() : string
	{
		$config = eorisis::app('config');
		$text = eorisis::cms('text');

		$html  = '<div class="eo-info">';
		$html .=	'<div class="ext-img">'.$this->extension_img($config, $text).'</div>';
		$html .=	'<span class="group">';
		$html .=		'<h4>'.$this->link('https://eorisis.com'.$this->language_uri().$config->get('app_uri'), $text->get('EO_APP_PAGE')).'</h4>';
		$html .=		'<h5>';
		$html .=			'Eorisis '.$text->get('EO_APPS_FOR_JOOMLA_WORDPRESS').': ';
		$html .=			$this->link('https://eorisis.com'.$this->language_uri().'/applications');
		$html .=		'</h5>';
		$html .=		'<h5>';
		$html .=			$text->get('EO_SUPPORT_JED').': '.$this->link('https://eorisis.com/'.$config->get('short_uri').'/jed');
		$html .=		'</h5>';
		$html .=		'<h5>';
		$html .=			$text->get('EO_SUPPORT_DEV').': '.$this->link('https://eorisis.com'.$this->language_uri().'/donate', $text->get('EO_MAKE_DONATION'));
		$html .=		'</h5>';
		$html .=		'<h5>'.str_replace('(C)', '&copy;', $config->get('copyright')).'</h5>';
		$html .=		'<div class="social">'.$this->network_links($config, $text).'</div>';
		$html .=	'</span>';
		$html .= '</div>';

		return $html;
	}

	// --------------------------------------------------

	private function network_links($config, $text) : string
	{
		$img_dir = $config->media_uri_relative(true).'/img';
		$html = '';

		// --------------------------------------------------

		// Contact Support
		$arguments = [
			'content' => $this->link->img($img_dir.'/help-circle-solid.svg', ['alt' => 'support', 'class' => 'help']),
			'target' => '_blank',
			'title' => $text->get('EO_CONTACT_SUPPORT')
		];
		$html .= $this->link->a('https://eorisis.com'.$this->language_uri().'/contact/support', $arguments);

		// --------------------------------------------------

		// Receive Newsletters
		$arguments = [
			'content' => $this->link->img($img_dir.'/mail-in.svg', ['alt' => 'newsletter']),
			'target' => '_blank',
			'title' => $text->get('EO_RECEIVE_NEWSLETTERS')
		];
		$html .= $this->link->a('https://eorisis.com'.$this->language_uri().'/mailing-list', $arguments);

		// --------------------------------------------------

		// Visit the website
		$arguments = [
			'content' => $this->link->img($img_dir.'/internet.svg', ['alt' => 'website']),
			'target' => '_blank',
			'title' => $text->get('EO_VISIT_THE_WEBSITE')
		];
		$html .= $this->link->a('https://eorisis.com/'.$this->language_uri(), $arguments);

		// --------------------------------------------------

		// Linkedin
		$arguments = [
			'content' => $this->link->img($img_dir.'/linkedin.svg', ['alt' => 'linkedin']),
			'target' => '_blank',
			'title' => $text->get('EO_FOLLOW_ON_LINKEDIN')
		];
		$html .= $this->link->a('https://www.linkedin.com/company/eorisis', $arguments);

		// --------------------------------------------------

		// Facebook
		$arguments = [
			'content' => $this->link->img($img_dir.'/facebook.svg', ['alt' => 'facebook']),
			'target' => '_blank',
			'title' => $text->get('EO_FOLLOW_ON_FACEBOOK')
		];
		$html .= $this->link->a('https://www.facebook.com/eorisis', $arguments);

		// --------------------------------------------------

		// Youtube
		$arguments = [
			'content' => $this->link->img($img_dir.'/youtube.svg', ['alt' => 'youtube']),
			'target' => '_blank',
			'title' => $text->get('EO_SUBSCRIBE_ON_YOUTUBE')
		];
		$html .= $this->link->a('https://www.youtube.com/@eorisis', $arguments);

		// --------------------------------------------------

		// X (Twitter)
		$arguments = [
			'content' => $this->link->img($img_dir.'/x.svg', ['alt' => 'x']),
			'target' => '_blank',
			'title' => $text->get('EO_FOLLOW_ON_X')
		];
		$html .= $this->link->a('https://twitter.com/eorisis', $arguments);

		return $html;
	}

	// --------------------------------------------------

	private function extension_img($config, $text) : string
	{
		$src = $config->media_uri_relative(true).'/img/extension-logo.jpg';
		$content = $this->link->img($src, [
			'alt' => 'Extension Logo',
			'version' => true
		]);
		$arguments = [
			'content' => $content,
			'target' => '_blank',
			'title' => $text->get('EO_VISIT_MAIN_PAGE')
		];
		return $this->link->a('https://eorisis.com'.$config->get('app_uri'), $arguments);
	}

	// --------------------------------------------------

	private function language_uri() : string
	{
		static $val = null;
		if ($val === null)
		{
			$val = eorisis::cms('language')->current_tag() == 'el-GR' ? '/el' : '';
		}

		return $val;
	}

	// --------------------------------------------------

	private function link(string $uri, string $content = '') : string
	{
		$arguments = [
			'title' => eorisis::cms('text')->get('JBROWSERTARGET_NEW'),
			'content' => $content,
			'target' => '_blank'
		];
		return $this->link->a($uri, $arguments);
	}
}
