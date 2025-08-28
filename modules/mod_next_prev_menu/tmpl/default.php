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


foreach($childs->getChildren() as  $child){
    $menuIds[]  =   $child->id;
    $childArr[$child->id] = $child;   
}



function next_and_prev($current, $a) {
    while (true) {
           $prenxt = array();
        if ($current == $a[1]) {
            $prenxt[0] = $a[0];
            $prenxt[1] = $a[2];
            return $prenxt;
        }
        array_push($a, array_shift($a));
    }
}


$prendxtmenu = next_and_prev($Itemid, $menuIds);



?>

 <div class="image-links parbase"><div class="type-dark">
        
        <!-- component -->
        <div class="cp-image-links">
            <div class="cp-image-links__inner">
                <ul class="cp-image-links__item-list uk-padding-remove-left">
                    <?php foreach ($prendxtmenu as $key=>$value) {
                       $menudetail   = $childArr[$value]; // or get item by IDmenu_image
                       $paramsmenu = $menudetail->getparams(); // get the params
                       ?>
                        <li class="cp-image-links__item">
                            <a href="<?php echo $menudetail->link; ?>" class="cp-image-links__item-link" title="Design">
                                <div class="cp-image-links__img">
                                    <div class="js-picture" data-load="true">
                                        <img data-media="(min-width: 0)" src="<?php echo $paramsmenu->get('menu_image'); ?>" alt="<?php echo $paramsmenu->get('menu_image'); ?>" class="is-active" style="">
                                    </div>
                                </div>
                                <div class="cp-image-links__content">
                                    <div class="cp-image-links__content-inner">
                                        <p class="el-eyebrow"><?php if($key == 0){echo 'Previous'; }else{ echo 'Next'; } ?></p>
                                        <strong class="el-title"><?php echo $menudetail->title; ?></strong>
                                    </div>
                                </div>
                            </a>
                        </li>
                    <?php
                        }
                    ?>                    
                </ul>
            </div>
        </div>
        <!-- // component -->
 
    </div>
</div>
<script>
jQuery(document).ready(function($){
    $("#module-<?php echo $module->id ?>").closest('div.uk-container').removeClass('uk-container');
});
</script>