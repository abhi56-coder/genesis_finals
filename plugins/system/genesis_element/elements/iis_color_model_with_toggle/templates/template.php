<?php
use Joomla\CMS\Uri\Uri;
$props['image_hover_box_shadow'] = $props['link'] ? $props['image_hover_box_shadow'] : false;

$el = $this->el('div');

// Image
$image = $this->el('image', [

    'class' => [
        'el-image',
        'uk-border-{image_border}',
        'uk-box-shadow-{image_box_shadow}',
        'uk-box-shadow-hover-{image_hover_box_shadow}',
        'uk-text-{image_svg_color} {@image_svg_inline}' => $this->isImage($props['image']) == 'svg',
    ],

    'src' => $props['image'],
    'alt' => $props['image_alt'],
    'width' => $props['image_width'],
    'height' => $props['image_height'],
    'uk-svg' => $props['image_svg_inline'],
    'thumbnail' => true,
    'target' => $props['position'] === 'absolute' ? '!*' : '',
]);

// Box decoration
$decoration = $this->el('div', [

    'class' => [
        'uk-box-shadow-bottom {@image_box_decoration: shadow}',
        'tm-mask-default {@image_box_decoration: mask}',
        'tm-box-decoration-{image_box_decoration: default|primary|secondary}',
        'tm-box-decoration-inverse {@image_box_decoration_inverse} {@image_box_decoration: default|primary|secondary}',
        'uk-inline {@!image_box_decoration: |shadow}',
    ],

]);

// Link and Lightbox
$link = $this->el('a', [

    'class' => [
        'el-link',

        'uk-box-shadow-bottom {@image_box_decoration: shadow}',
        'tm-mask-default {@image_box_decoration: mask}',
        'tm-box-decoration-{image_box_decoration: default|primary|secondary}',
        'tm-box-decoration-inverse {@image_box_decoration_inverse} {@image_box_decoration: default|primary|secondary}',
        'uk-inline {@!image_box_decoration: |shadow}',
    ],

    'href' => ['{link}'],
    'target' => ['_blank {@link_target: blank}'],
    'uk-scroll' => str_starts_with((string) $props['link'], '#'),

    // Target Modal?
    'uk-toggle' => $props['link_target'] === 'modal',
]);

if ($props['link'] && $props['link_target'] === 'modal') {

    $target = $this->el('image', [
        'src' => $props['link'],
        'width' => $props['lightbox_width'],
        'height' => $props['lightbox_height'],
    ]);

    if ($this->isImage($props['link'])) {

        $lightbox = $target($props, [
            'thumbnail' => true,
        ]);

    } else {

        $video = $this->isVideo($props['link']);
        $iframe = $this->iframeVideo($props['link'], [], false);
        $lightbox = $video && !$iframe ? $target($props, [

            // Video
            'controls' => true,
            'uk-video' => true,

        ], '', 'video') : $target($props, [

            // Iframe
            'src' => $iframe ?: $props['link'],
            'frameborder' => 0,
            'uk-video' => $video || $iframe,
            'allowfullscreen' => true,
            'uk-responsive' => true,

        ], '', 'iframe');

    }

    $connect_id = "js-{$this->uid()}";
    $props['link'] = "#{$connect_id}";

}
 

   //die("sadadsad");
foreach ($children as $item) {

   // Group by glossary if it exists
   if (!empty($item->props['glossary'])) {
       $key = $item->props['glossary'];
       if (!isset($grouped['glossary'][$key])) {
           $grouped['Glossy'][$key] = [];
       }
       $grouped['Glossy'][$key] = $item->props;
       
      
       
   }

   // Group by matte if it exists
   if (!empty($item->props['matte'])) {
       $key = $item->props['matte'];
       if (!isset($grouped['matte'][$key])) {
           $grouped['Matte'][$key] = [];
       }
       $grouped['Matte'][$key] = $item->props;
   }
}
$htmlArr = [];
$colorMap = [];
foreach ($grouped as $type => $group) {
    $htmlColor = '';
    $htmlBtn = '<div class="cp-color-view-with-toggle__color-btn-group">
        <div class="cp-color-view-with-toggle__color-list" role="tablist">';

    foreach ($group as $colorKey => $items) {
     
        // Use the first item to check active state
      //  $first = $items[0];
        $activeColor = $type === 'Glossy' ? $items['is_active_glossary'] : $items['is_active_matte'];
        $activeClass = ($activeColor == 1) ? ' s-active ' : '';

        $htmlColor .= '<button type="button" class=" cp-color-view-with-toggle__color-btn s-inversion   ' . $activeClass . '" role="tab" data-color-view-btn="' . $colorKey . '" aria-selected="false" aria-controls="color-view-panel-' . $type . '-' . $colorKey . '">
            ' . htmlspecialchars($colorKey) . '
        </button>';
        if($items['is_active_glossary']==1){
            
            $initialTabs['active_glossary'] = $colorKey;
            
           
        }
        if($items['is_active_matte']==1){
            $initialTabs['active_matte']    = $colorKey;
        }
        
         // Build colorMap by active types
        if (!empty($items['is_active_standard']) && $items['is_active_standard'] == 1) {
            if (!isset($colorMap['Standard'])) $colorMap['Standard'] = [];
            if (!in_array($colorKey, $colorMap['Standard'])) {
                $colorMap['Standard'][] = $colorKey;
            }
        }

        if (!empty($items['is_active_sport']) && $items['is_active_sport'] == 1) {
            if (!isset($colorMap['Sport'])) $colorMap['Sport'] = [];
            if (!in_array($colorKey, $colorMap['Sport'])) {
                $colorMap['Sport'][] = $colorKey;
            }
        }
     }

    $htmlBtn .= $htmlColor;
    $htmlBtn .= '</div></div>';

    $htmlArr[$type] = $htmlBtn;
}
foreach ($colorMap as $modelType => $colors) {
    $colorMap[$modelType] = implode(',', $colors);
}
//die;

?>

<?= $el($props, $attrs) ?>
<div class="color-view-with-toggle parbase">
   <div>
      <div class="cp-color-view-with-toggle s-first" data-color-view-types="Glossy,Matte" 
                    data-color-view-excluded='{&#34;Standard&#34;: {&#34;Glossy&#34;: &#34;&#34;,&#34;Matte&#34;: &#34;&#34;},&#34;Sport&#34;: {&#34;Glossy&#34;: &#34;&#34;,&#34;Matte&#34;: &#34;&#34;}}' 
                    data-color-view-active-type-index="0" 
                    data-color-view-initial-tabs-default='<?php echo json_encode($colorMap) ?>' 
                    data-color-view-initial-tabs="<?php echo !empty($initialTabs) ? implode(',',$initialTabs) : '' ?>" data-page-navi-anchor-con="Colors" aria-labelledby="Colors" tabindex="0">
         <div class="cp-color-view-with-toggle__tab-panel-wrap cp-tab-panel-standard">
            <?php 
           
            foreach($grouped as $key=>$group){ 
                $keyI = 0;
            ?>
                <div id="color-view-standard-<?php echo $key ?>" class="cp-color-view-with-toggle__tab-panel-group <?php echo $key=='Glossy' ? 's-current s-gradient' : '' ?> " role="tabpanel" aria-label="<?php echo $key ?>" 
                    data-color-view-tab-panel-group="<?php echo ucfirst($key) ?>" 
                aria-hidden="false">
                
                <div class="cp-color-view-with-toggle__tab-panel-box">
                  <?php foreach($group as $colorKey=>$color){  
                    
                    $activeColor = $key=='Glossy' ? $color['is_active_glossary'] : '';
                    $activeClass = $activeColor==1 ? ' s-inversion s-prev s-current ' : '';
                    
                  
                  ?>
                  <div id="color-view-panel-standard-<?php echo ucfirst($key) ?>-<?php echo $colorKey ?>-stglf" class="cp-color-view-with-toggle__tab-panel <?php echo $activeClass ?>" role="tabpanel" data-btn-color="#E0E0E0" aria-label="<?php echo $colorKey ?>" data-color-view-tab-panel="<?php echo $colorKey ?>" aria-hidden="true" style="
                     --color-view-color: <?php echo $color['color'] ?>
                     linear-gradient(
                     300deg, 
                     <?php echo $color['color_gradient_second'] ?> 0%,
                     <?php echo $color['color'] ?> 100%
                     );
                     --color-view-color-mo: <?php echo $color['color'] ?>
                     linear-gradient(
                     300deg, 
                     #EAEAE9 0%,
                     <?php echo $color['color'] ?> 100%
                     );
                     ">
                      <?php 
                      
                      if($color['is_active_glossary']==1){ ?>
                     <div class="cp-color-view-with-toggle__type-btn-wrap" role="tablist">
                        <button type="button" class="cp-color-view-with-toggle__type-btn s-active " role="tab" aria-controls="color-view-Glossy" data-color-view-type="Glossy" aria-selected="true">
                        Glossy
                        </button>
                        <button type="button" class="cp-color-view-with-toggle__type-btn  " role="tab" aria-controls="color-view-Matte" data-color-view-type="Matte" aria-selected="false">
                        Matte
                        </button>
                     </div>
                     <?php } ?>
                     
                     <?php 
                        if($keyI==0)
                            echo $htmlArr[$key];
                      
                     
                
                     ?>
                     <div class="cp-color-view-with-toggle__desc">
                        <div class="cp-color-view-with-toggle__desc-inr">
                           * Images are for illustrative purposes only, and colors may appear differently due to the display and resolution.
                        </div>
                     </div>
                     <div class="cp-color-view-with-toggle__img-wrap">
                        <div class="js-picture cp-color-view-with-toggle__img-box standard-img">
                           <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$color['image'] ?>" src="" alt="G70 Standard Model in glossy Vatna Gray " class="<?php echo $activeColor==1 ? ' is-active ' : '' ?>" />
                           <img data-media="(min-width: 0px)" data-lazy-srcset="<?php echo URI::root().$color['image'] ?>" src="" alt="G70 Standard Model in glossy Vatna Gray "/>
                        </div>
                        <div class="js-picture cp-color-view-with-toggle__img-box sport-img ">
                           <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$color['image_sport'] ?>" src="" alt="G70 Sport Package in glossy Vatna Gray"/>
                           <img data-media="(min-width: 0px)" data-lazy-srcset="<?php echo URI::root().$color['image_sport'] ?>" src="" alt="G70 Sport Package in glossy Vatna Gray"/>
                        </div>
                     </div>
                  </div>
                  <?php 
                    $keyI++;
                  } 
                  ?>
                  
                </div>
               </div>
            
            <?php 
               
            } 
            ?>
            <div class="cp-color-view-with-toggle__tabs_wrap cm-toggle-btn ">
            <button type="button" role="tab" aria-selected="true" aria-controls="cp-tab-panel-standard" class="cp-color-view-with-toggle__tabs_wrap-btn cm-toggle-btn__tabs_wrap-btn cp-first-tab s-active" tabindex="0">
            Standard
            </button>
            <button type="button" role="tab" aria-selected="false" aria-controls="cp-tab-panel-sport" class="cp-color-view-with-toggle__tabs_wrap-btn cm-toggle-btn__tabs_wrap-btn cp-second-tab" tabindex="0">
            Sport
            </button>
         </div>
         </div>
         
      </div>
   </div>
</div>



<?= $el->end() ?>
<?php 

?>