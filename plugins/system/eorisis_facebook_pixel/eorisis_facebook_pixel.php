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

if (!defined('EORISIS_IS_JINSTALLER'))
{
	$arr = ['com_installer','com_joomlaupdate'];
	$val = (int)(isset($_GET['option']) && in_array($_GET['option'], $arr));
	define('EORISIS_IS_JINSTALLER', $val);
}

if (EORISIS_IS_JINSTALLER)
{
	return;
}

require_once str_replace('\\', '/', dirname(__FILE__)).'/framework/lib/eorisis.php';
new eorisis_facebook_pixel\framework\lib\eorisis();
use eorisis_facebook_pixel\framework\lib\eorisis;

if (version_compare(JVERSION, 3, '<'))
{
	jimport('joomla.plugin.plugin');
}

if (!class_exists('EorisisPlugin', false))
{
	if (version_compare(JVERSION, '3.8', '>='))
	{
		JLoader::registerAlias('EorisisPlugin', '\\Joomla\\CMS\\Plugin\\CMSPlugin'); // JPlugin
	}
	else
	{
		JLoader::registerAlias('EorisisPlugin', 'JPlugin');
	}
}

class PlgSystemEorisis_facebook_pixel extends EorisisPlugin
{
	public function __construct(& $subject, $config)
	{
		parent::__construct($subject, $config);
	}

	// --------------------------------------------------

	public function onAfterDispatch()
	{
		if (EORISIS_IS_JINSTALLER)
		{
			return;
		}

		$cms_doc = eorisis::cms('doc');

		if (!$cms_doc->is_html() or $cms_doc->is_backend())
		{
			eorisis::app('config')::$abort = true;
		}
	}

	// --------------------------------------------------

	public function onBeforeCompileHead()
	{
		// Executes before onAfterRender() on HTML and after onAfterRender() on feeds

		if (EORISIS_IS_JINSTALLER or eorisis::app('config')::$abort)
		{
			return;
		}

		eorisis::app('user')->set_params();
		eorisis::model('pixel')->set_head();
	}

	// --------------------------------------------------

	public function onAfterRender()
	{
		// Executes before onBeforeCompileHead() on feeds and after onBeforeCompileHead() on HTML

		if (EORISIS_IS_JINSTALLER or eorisis::app('config')::$abort)
		{
			return;
		}

		eorisis::model('pixel')->set_body();
	}

	// --------------------------------------------------

	public function onExtensionAfterSave($context, $table, $is_new)
	{
		if (EORISIS_IS_JINSTALLER or defined('EORISIS_FRONTEND_CACHE_CLEARED'))
		{
			return;
		}

		if ($context != 'com_plugins.plugin')
		{
			return;
		}

		$doc = eorisis::cms('doc');

		if (!$doc->is_html() and !$doc->is_backend())
		{
			return;
		}

		if ($table->get('element') != 'eorisis_facebook_pixel')
		{
			return;
		}

		// Clear the cache
		if (eorisis::app('user')->param('clear_frontend_cache', 1))
		{
			eorisis::cms('core')->cache()->clean();
			define('EORISIS_FRONTEND_CACHE_CLEARED', 1);
		}
	}
}
