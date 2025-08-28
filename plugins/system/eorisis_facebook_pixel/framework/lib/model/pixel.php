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

use class_exists, method_exists;
use eorisis_cookiebar\framework\lib\eorisis as cookiebar;
use eorisis_facebook_pixel\framework\lib\eorisis;

class pixel
{
	private static $pixel_id = '';

	// --------------------------------------------------

	public function __construct()
	{
		static $done = false;
		if ($done)
		{
			return;
		}

		self::$pixel_id = (int)eorisis::app('user')->param('pixel_id');
		eorisis::app('config')::$abort = self::$pixel_id ? false : true;
		$done = true;
	}

	// --------------------------------------------------

	public function set_head()
	{
		if (eorisis::app('config')::$abort)
		{
			return;
		}

		// DNT / Opt-Out
		$optout = $this->optout();
		$dnt = eorisis::tool('request')->dnt();

		if ($optout or $dnt)
		{
			$option = $optout ? 'optout' : 'dnt';

			$tags = $this->tags($option);
			$html = "\n".$tags['start']."\n";
			eorisis::cms('head')->add_custom_element($html);

			eorisis::app('config')::$abort = true;

			return;
		}

		$js  = "\t\t!function(f,b,e,v,n,t,s)\n";
		$js .= "\t\t{if(f.fbq)return;n=f.fbq=function(){n.callMethod?\n";
		$js .= "\t\tn.callMethod.apply(n,arguments):n.queue.push(arguments)};\n";
		$js .= "\t\tif(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';\n";
		$js .= "\t\tn.queue=[];t=b.createElement(e);t.async=!0;\n";
		$js .= "\t\tt.src=v;s=b.getElementsByTagName(e)[0];\n";
		$js .= "\t\ts.parentNode.insertBefore(t,s)}(window,document,'script',\n";
		$js .= "\t\t'https://connect.facebook.net/en_US/fbevents.js');\n";
		$js .= "\t\tfbq('init', '".self::$pixel_id."', {}, {agent: 'eorisis'});\n";
		$js .= "\t\tfbq('track', 'PageView');";

		$script = eorisis::view('js')->script_inline("\n".$js."\n\t");

		$tags = $this->tags();
		$data = "\n".$tags['start']."\t".$script."\t".$tags['end']."\n";

		eorisis::cms('head')->add_custom_element($data);
	}

	// --------------------------------------------------

	public function set_body()
	{
		if (eorisis::app('config')::$abort)
		{
			return;
		}

		$img  = '<img src="https://www.facebook.com/tr?id='.self::$pixel_id.'&ev=PageView&noscript=1" ';
		$img .=		'alt="fbpx" ';
		$img .=		'height="1" ';
		$img .=		'width="1" ';
		$img .=		'style="display:none"/>';

		$tags = $this->tags();
		$html = "\n".$tags['start'].eorisis::view('js')->noscript($img).$tags['end']."\n";

		eorisis::model('body')->add_to_end($html);
	}

	// --------------------------------------------------

	private function tags(string $option = '')
	{
		static $arr = null;
		if ($arr !== null)
		{
			return $arr;
		}

		eorisis::model('language')->jload('pub');
		$text = eorisis::cms('text');

		$txt = $text->get('EO_PIXEL_TAG');
		$key = $option && $option == 'optout' ? 'EO_OPTOUT_TAG' : 'EO_DNT_OPTOUT_TAG';

		$arr = [];
		$arr['start']  = "<!-- ".$txt." -->\n";
		$arr['start'] .= $option ? "\t<!-- ".$text->get($key)." -->\n" : '';
		$arr['end'] = "<!-- /".$txt." -->";

		return $arr;
	}

	// --------------------------------------------------

	private function optout()
	{
		$class = 'eorisis_cookiebar\framework\lib\eorisis';

		if (class_exists($class, false))
		{
			$model_exists = method_exists($class, 'model');
		}
		else
		{
			$model_exists = false;
		}

		return $model_exists && cookiebar::model('facebook_pixel')->optout();
	}
}
