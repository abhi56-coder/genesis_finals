<?php
/**
 * @package   genesis_element 
 * @author   genesis_element
 * @copyright Copyright (C) 2022 genesis_element
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 *
 */

// no direct access
defined('_JEXEC') or die('Restricted access');


use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Version;
use Joomla\CMS\HTML\HTMLHelper;

use YOOtheme\Application;
use YOOtheme\Path;



class plgSystemgenesis_element_cmp extends CMSPlugin
{

	public function onAfterInitialise()
	{

		

		//import VUE on the frontend
		$app = Factory::getApplication();
		$doc = Factory::getDocument();
		 // Check if YOOtheme Pro is loaded
        if (!class_exists(Application::class, false)) {
            return;
        }
         $articleIds = [151,152,153,154,155,156];
           $articleId = (int) $app->input->get('id');
           $option = $app->input->get('option');
       
       
		if ($app->isClient('site') && $option === 'com_content' && !in_array($articleId, $articleIds))
		{
			$doc->addStyleSheet(Uri::root().'plugins/system/genesis_element_cmp/css/bundle.css');
			$doc->addStyleSheet(Uri::root().'plugins/system/genesis_element_cmp/css/common.css');

		}
		

		
		

		  
		
        // Load a single module from the same directory
        $app = Application::getInstance();
        $app->load(__DIR__ . '/bootstrap.php');
	}
	public function onAfterRender()
  {
      $app = JFactory::getApplication();

      // only insert the script in the frontend
      if ($app->isClient('site')) {

          // retrieve all the response as an html string
          $html = $app->getBody();
          
          $articleIds = [151,152,153,154,155,156];
           $articleId = (int) $app->input->get('id');
           $option = $app->input->get('option');
       
          

          // replace the closing body tag with your scripts appending to the closing body tag
            //	$tags= '<script src="'.Uri::root().'plugins/system/genesis_element_cmp/js/genesis_element_cmp.js"></script>';
            $tags= PHP_EOL.'<div id="app">
                        <div data-component="app-root">';
         if ($option === 'com_content' && !in_array($articleId, $articleIds)) {                
                $tags.= PHP_EOL.'<script src="'.Uri::root().'plugins/system/genesis_element_cmp/js/common.js"></script>';
		        $tags.= PHP_EOL.'<script src="'.Uri::root().'plugins/system/genesis_element_cmp/js/bundle.js"></script>';
         }
			
	//		$tags.= '<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/16327/gsap-latest-beta.min.js"></script>';
	
           $html = preg_replace('/<body[^>]+>\K/i', $tags, $html);
           
        //  $tagsClose = '</div></div>';
        // $html = preg_replace('/<body[^>]+>\K/i', $tagsClose, $html);
            
            
            $html = str_replace('</body>','</div></div></body>', $html);
            
            
            // Use the replaced HTML body.
             $app->setBody($html);
        }
    }
	
}
