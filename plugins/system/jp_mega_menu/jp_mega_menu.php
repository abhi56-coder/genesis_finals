<?php
/**
 * @version      1.0
 * @package     JP Menu for Yootheme
 * @author      JoomlaPro.com / Claes Norin
 * @copyright   Copyright (C) 2020. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */
// No direct access

defined('_JEXEC') or die ;
jimport('joomla.plugin.plugin');

use YOOtheme\Application;
use YOOtheme\Path;

class plgSystemJp_mega_menu extends JPlugin
{
    function __construct(&$subject, $config)
    {
        if ( JFactory::getApplication()->isClient('administrator')) {
            return;
        }
            
        if ( !class_exists("View", false)) {
           require_once dirname(__FILE__)."/megamenu/view.php";
        }
    }
}

?>
