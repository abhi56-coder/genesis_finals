<?php
/**
* @Copyright   Copyright (C) 2010 BestAddon . All rights reserved.
* @license     GNU General Public License version 2 or later
* @link        http://www.bestaddon.com
**/
defined('_JEXEC') or die;
use Joomla\String\Normalise;
use Joomla\CMS\Factory;

$helper = Normalise::toCamelCase(basename(dirname(__DIR__))).'Helper'; // Call Helper class
$moduleid = !empty($module->id) ? $module->id : 0;
$modID = 'modID'.$moduleid;
$modData = !empty($module->content) ? json_decode($module->content, true) : $baData;




$jList = $helper::getList($modData, $params);





$helper::getobj($modData, 'data-mode', $dataSelect);
$helper::getobj($modData, $dataSelect, $dataBasic);
$helper::getobj($modData, 'setting-source', $setting);



$doc =Factory::getDocument();
//$doc->addStyleSheet('modules/mod_ba_tabs/assets/css/clientlibs.css');
// RENDER VARIABLES BY ARRAY AND GET DATA OBJECT
$css = '';
$css .= str_replace(['{ID}', '[ID]', 'ID'], $modID, $setting['tagCSS']);

// CHECK AJAX BY PREVIEW($ajaxData) & SITE
$helper::assets('/assets/front/', empty($ajaxData) ? true : false);
$helper::assets($css, empty($ajaxData) ? true : false);
$options = '{'.
                '"width":"'.(string)$helper::is($setting['width']).'"'.
                ',"height":"auto"'.
                ',"orient":"'.((bool)$helper::is($setting['displayMode']) ? 'horizontal' : 'vertical').'"'.
                ',"defaultid":'.((int)$helper::is($setting['defaultId']) - 1).
                ',"speed":"'.(string)$helper::is($setting['speed']).'"'.
                ',"interval":'.((bool)$helper::is($setting['autoPlay']) ? (int)$helper::is($setting['autoplayDelay']) : 0).
                ',"hoverpause":'.(int)$helper::is($setting['pauseOnHover']).
                ',"event":"'.(string)$helper::is($setting['trigger']).'"'.
                ',"nextPrev":'.(int)$helper::is($setting['nextPrev']).
                ',"keyNav":'.(int)$helper::is($setting['keyNav']).
                ',"effect":"'.(string)$helper::is($setting['effect']).'"'.
                ',"breakPoint":"'.(string)$helper::is($setting['breakPoint']).'"'.
                ',"breakPointWidth":'.(int)$helper::is($setting['breakPointWidth']).
                ',"style":"'.(string)$helper::is($setting['style']).'"'.
            '}';
$list = ($dataSelect == "source-article" && $jList) ? $jList : $dataBasic['children'];
$tabNavs = '';


JModelLegacy::addIncludePath(JPATH_ADMINISTRATOR . '/components/com_fields/models', 'FieldsModel');
$fieldModel = JModelLegacy::getInstance('Field', 'FieldsModel', array('ignore_request' => true));



$field_id =  $modData['0']['children']['1']['joomla_fields'];


$value = $fieldModel->getItem($field_id);



$fieldTabs = $value->fieldparams['options'];


  $tabPanels = $tabNavs = '';
foreach ($list ?: [] as $key => $item) {
      if($key=='extraTabLinks'){
         foreach ($item as $link) {
            $tabNavs .= '<li role="presentation">
                            <a href="javascript:void(0);" class="ba--title" 
                               onclick="window.location.href=\'' . htmlspecialchars($link->tab_link, ENT_QUOTES, 'UTF-8') . '\';">
                                <span>' . htmlspecialchars($link->title, ENT_QUOTES, 'UTF-8') . '</span>
                            </a>
                         </li>';
        }
        
      }else{
         
         $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $key)));

         $tabNavs .= '<li role="presentation"><a href="#baTab'.$slug.'" role="tab" class="ba--title"><span>'.(isset($key) ? $key: (!empty($item['icon']) ? '<i class="'.$item['icon'].'"></i>' : '').$item['name']).'</span></a></li>';
         
         $tabPanels .= '<div role="tabpanel" class="ba--description" id="baTab'.$slug.'">';
         foreach ($item ?: [] as $key => $article) {
            $tabPanels .= (isset($article->maintext) ? '<div class="article-content">'.$article->maintext.'</div>' : $helper::isMod($article->main, $moduleid));
         }
      
         $tabPanels .='</div>';
      }
    
    
}
$html = '<div class="baContainer clearfix '.$setting['tagClass'].' '.(empty($ajaxData) ? '' : 'ba-dialog-body').'">'.
            '<div id="ba-'.$modID.'-wrap">'.
                '<div id="'.$modID.'" class="ba--general '.($helper::is($setting['styleMode']) ? 'custom' : '').'" data-ba-tabs="true" data-options=\''.$options.'\'>';
$html .=            '<nav><ul class="ba__nav-tabs" role="tablist">'.$tabNavs.'</ul></nav>'.
                    '<div class="ba__panel-tabs">'.$tabPanels.'</div>';
$html .=        '</div>
            </div>
        </div>';
echo $html;

/*

?>
<div class="site-navi-bar__main">
    <div class="depth2-layer type-model" id="main-panel1" role="tabpanel" aria-labelledby="main-tab1">
       <div class="depth2-layer__inner">
          <div class="cm-gnb-model">
             <div class="cm-gnb-model__inner">
                <div class="cm-gnb-model__lnb">
                   <h3>Models</h3>
                   <ul class="model_list">
                   <?php foreach ($list ?: [] as $key => $item) { 
                        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $key)));
                   ?>
                      <li><a href="#n" class="btn-model active" data-cont-name="<?php echo $slug ?>"><?php echo $key; ?></a></li>
                      <?php } ?>
                    
                   </ul>
                </div>
                <div class="cm-gnb-model__conts">
                    <?php foreach ($list ?: [] as $key => $item) { 
                        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $key)));
                    ?>
                   <div class="cm-gnb-model__box on" data-cont="<?php echo $slug ?>">
                      <div class="gnb-model-swiper">
                         <div class="swiper-container">
                            <div class="swiper-wrapper">
                               <div class="swiper-slide">
                                  <div class="slide-inner">
                                     <ul class="depth2-wrap three-aligns">
                                       <?php  foreach ($item ?: [] as $key => $article) { ?>
                                        <li class="depth2">
                                           <?php echo $article->maintextarticle ?>
                                        </li>
                                        <?php } ?>
                                        
                                     </ul>
                                  </div>
                               </div>
                               <div class="swiper-slide">
                                  <div class="slide-inner">
                                     <ul class="depth2-wrap three-aligns">
                                        <li class="depth2">
                                           <div class="depth2-model ">
                                              <div class="depth2-name">
                                                 <span>ELECTRIFIED</span>
                                                 GV70
                                                 <span class="exicon">
                                                 <img src="/content/dam/genesis-p2/worldwide/admin/model-information/GV70/badge/2022-02-23/18-41-30/ev-20x24.png" alt="EV"/>
                                                 <img src="/content/dam/genesis-p2/worldwide/admin/model-information/GV70/badge/2022-02-23/18-41-30/coming-soon-50x24.png" alt="coming soon"/>
                                                 </span>
                                              </div>
                                              <div class="depth2-conent">
                                                 <div class="model-img"><img src="/content/dam/genesis-p2/worldwide/admin/model-information/GV70/list-thumbnail/2022-02-23/18-41-30/genesis-kr-admin-model-list-thumbnail-electrified-gv70-desktop-630x240-ko.png" alt="Electrified GV70"/></div>
                                                 <div class="model-cta">
                                                    <a href="/worldwide/en/models/luxury-suv-genesis/electrified-gv70.html" class="cta-button type2" title="Explore More" data-link-text="GV70_Explore More" data-link-name="Models">
                                                       <span class="text">Explore More</span>
                                                       <!--                                                                                                                                  <span class="masker" aria-hidden="true"><span>Explore More</span></span> -->
                                                    </a>
                                                 </div>
                                              </div>
                                           </div>
                                        </li>
                                        <li class="depth2">
                                           <div class="depth2-model ">
                                              <div class="depth2-name">
                                                 <span></span>
                                                 GV70
                                                 <span class="exicon">
                                                 <img src="/content/dam/genesis-p2/worldwide/admin/model-information/GV70/badge/2022-04-07/14-05-10/new_50x24.png" alt="NEW"/>
                                                 </span>
                                              </div>
                                              <div class="depth2-conent">
                                                 <div class="model-img"><img src="/content/dam/genesis-p2/worldwide/admin/model-information/GV70/list-thumbnail/2022-04-07/14-05-10/JK_GNB_Thumbnail.png" alt="GV70"/></div>
                                                 <div class="model-cta">
                                                    <a href="/worldwide/en/models/luxury-suv-genesis/gv70.html" class="cta-button type2" title="Explore More" data-link-text="GV70_Explore More" data-link-name="Models">
                                                       <span class="text">Explore More</span>
                                                       <!--                                                                                                                                  <span class="masker" aria-hidden="true"><span>Explore More</span></span> -->
                                                    </a>
                                                 </div>
                                              </div>
                                           </div>
                                        </li>
                                        <li class="depth2">
                                           <div class="depth2-model ">
                                              <div class="depth2-name">
                                                 <span></span>
                                                 GV80
                                              </div>
                                              <div class="depth2-conent">
                                                 <div class="model-img"><img src="/content/dam/genesis-p2/worldwide/admin/model-information/GV80/list-thumbnail/2021-12-09/20-44-08/genesis-ww-admin-model-list-thumbnail-gv80-desktop-630x240-en.png" alt="GV80"/></div>
                                                 <div class="model-cta">
                                                    <a href="/worldwide/en/models/luxury-suv-genesis/gv80.html" class="cta-button type2" title="Explore More" data-link-text="GV80_Explore More" data-link-name="Models">
                                                       <span class="text">Explore More</span>
                                                       <!--                                                                                                                                  <span class="masker" aria-hidden="true"><span>Explore More</span></span> -->
                                                    </a>
                                                 </div>
                                              </div>
                                           </div>
                                        </li>
                                     </ul>
                                  </div>
                               </div>
                            </div>
                            <div class="swiper-pagination"></div>
                         </div>
                         <div class="swiper-button-prev"><button type="button"><span class="blind">Previous Slide</span></button></div>
                         <div class="swiper-button-next"><button type="button"><span class="blind">Next Slide</span></button></div>
                      </div>
                   </div>
                    <?php } ?>
                  
                </div>
             </div>
          </div>
       </div>
    </div>
</div>    
*/?>
