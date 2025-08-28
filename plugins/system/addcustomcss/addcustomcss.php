<?php
/*------------------------------------------------------------------------
# plg_addcustomcss - Add Custom CSS
# ------------------------------------------------------------------------
# version 1.3.0
# author Impression eStudio
# copyright Copyright (C) 2017 Impression eStudio. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://joomla.impression-estudio.gr
# Technical Support: info@impression-estudio.gr
-------------------------------------------------------------------------*/

// Check to ensure this file is included in Joomla!
defined( '_JEXEC' ) or die( 'Restricted access' );

jimport( 'joomla.plugin.plugin' );

class plgSystemAddCustomCSS extends JPlugin
{	
	function __construct( $subject, $params )
	{
		parent::__construct($subject, $params);

	}
	
	function onBeforeCompileHead()
	{
		$app = JFactory::getApplication();
		$document = JFactory::getDocument();
		
		// **********************************************************************
		// Custom CSS 1.
		// **********************************************************************
		
			$custom_css_file_mode_1 = $this->params->get('custom_css_file_mode_1');
			if ($app->isClient('site')){
				$custom_css_file_path_1 = '/plugins/system/addcustomcss/custom.css';
				
				$document->addStyleSheet($custom_css_file_path_1);
			}
		
		
		
	}
}
