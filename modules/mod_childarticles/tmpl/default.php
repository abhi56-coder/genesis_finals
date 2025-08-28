<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_custom
 *
 * @copyright   (C) 2009 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Uri\Uri;

$modId = 'mod-custom' . $module->id;

if ($params->get('backgroundimage'))
{
	/** @var Joomla\CMS\WebAsset\WebAssetManager $wa */
	$wa = Factory::getApplication()->getDocument()->getWebAssetManager();
	$wa->addInlineStyle('
#' . $modId . '{background-image: url("' . Uri::root(true) . '/' . HTMLHelper::_('cleanImageURL', $params->get('backgroundimage'))->url . '");}
', ['name' => $modId]);
}

$app = JFactory::getApplication();
$option   = $app->input->getCmd('option', '');
$view     = $app->input->getCmd('view', '');
$Itemid     = $app->input->getCmd('Itemid', '');
$id =  $app->input->get('id');

 $article = $app->bootComponent('com_content')->getMVCFactory()->createModel('Article', 'Site', ['ignore_request' => true]);
  $appParams = method_exists($app, 'getParams') ? $app->getParams() : '';
            $article->setState('params', $appParams);
 $article->setState('article.id',$id);
$item = $article->getItem();


$menu = Factory::getApplication()->getMenu();
if($menu->getActive()->parent_id==1){
     $childs = $menu->getItem( $menu->getActive()->id );
}else{
    $childs = $menu->getItem( $menu->getActive()->parent_id );
}

?>

<div id="<?php echo $modId; ?>" class="mod-custom custom">
    <div class="nav-header-bottom uk-section-default uk-section" uk-sticky>
   <div class="uk-container">
      <div class="tm-grid-expand uk-grid-margin uk-grid" uk-grid="">
         <div class="uk-width-1-5@m uk-width-small@l uk-first-column">
            <h6><?php echo $childs->title ?></h6>
         </div>
         <div class="uk-width-4-5@m uk-width-expand@l">
            <div class="uk-margin uk-margin-remove-bottom">
               <ul class="el-nav uk-margin uk-tab">
               <?php 
                if($childs->getChildren()){
                    foreach($childs->getChildren() as  $child){
                       
               ?>
                  <li class="<?php echo ($child->id==$Itemid ? 'active' :'') ?>">
                     <a href="<?php echo Uri::root().$child->route; ?>" aria-expanded="true"><?php echo $child->title ?></a>
                  </li>
                <?php 
                    }
                }
                ?>  
                
               </ul>
              
            </div>
         </div>
      </div>
   </div>
</div>
</div>
