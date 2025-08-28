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
// echo "<pre>";
//    print_r($children);
//    echo "</pre>";
foreach ($children as $item) {

   // Group by glossary if it exists
   if (!empty($item->props['glossary'])) {
       $key = $item->props['glossary'];
       if (!isset($grouped['glossary'][$key])) {
           $grouped['glossary'][$key] = [];
       }
       $grouped['glossary'][$key] = $item->props;
       
       if($item->props['is_active_glossary']==1){
            
            $initialTabs['active_glossary'] = $key;
        }
        
   }

   // Group by matte if it exists
   if (!empty($item->props['matte'])) {
       $key = $item->props['matte'];
       if (!isset($grouped['matte'][$key])) {
           $grouped['matte'][$key] = [];
       }
       $grouped['matte'][$key] = $item->props;
       if($item->props['is_active_matte']==1){
            $initialTabs['active_matte']    = $key;
        }
   }
}
// echo "<pre>";
// print_r($grouped);
// echo "</pre>";

?>

<?= $el($props, $attrs) ?>

<div class="color-view parbase">
   <div class="type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <div class="cp-color-view s-first" data-color-view-types="Glossy,Matte" data-color-view-active-type-index="0" data-color-view-initial-tabs="<?php echo !empty($initialTabs) ? implode(',',$initialTabs) : '' ?>" data-page-navi-anchor-con="Color" aria-labelledby="Color" tabindex="0">
         
         <!-- Color Tabs Wrap -->
         <div class="cp-color-view__tab-panel-wrap">

            <!-- Glossy Tab Group -->
            <div id="color-view-Glossy" class="cp-color-view__tab-panel-group s-current" data-color-view-tab-panel-group="Glossy" aria-hidden="true">
               <div class="cp-color-view__tab-panel-box">

                  <!-- Static Glossy Controls -->
                  <div id="color-view-panel-glossy-Glossy" class="cp-color-view__tab-panel s-inversion" role="tabpanel" aria-hidden="true">
                     <div class="cp-color-view__color-btn-group">
                        <div class="cp-color-view__color-list" role="tablist">
                           <?php foreach ($grouped['glossary'] as $key => $glossaryItem): 
                              $isActive = $glossaryItem['is_active_glossary'];
                           ?>
                              <button type="button" class="cp-color-view__color-btn <?php echo $isActive ? 's-active s-inversion' : '' ?>" role="tab" data-color-view-btn="<?php echo $glossaryItem['glossary'] ?>" aria-selected="false" aria-controls="color-view-panel-glossy" data-link-text="<?php echo $glossaryItem['glossary'] ?>" data-content-info="glossy">
                                 <?php echo $glossaryItem['glossary'] ?>
                              </button>
                           <?php endforeach; ?>
                        </div>
                     </div>
                     <div class="cp-color-view__desc">
                        <div class="cp-color-view__desc-inr">* Images are for illustrative purposes only, and colors may appear differently due to the display and resolution.</div>
                     </div>
                     <div class="cp-color-view__type-btn-wrap" role="tablist">
                        <button type="button" class="cp-color-view__type-btn s-active" role="tab" aria-controls="color-view-Glossy" data-color-view-type="Glossy" aria-selected="true">Glossy</button>
                        <button type="button" class="cp-color-view__type-btn" role="tab" aria-controls="color-view-Matte" data-color-view-type="Matte" aria-selected="true">Matte</button>
                     </div>
                  </div>

                  <!-- Glossy Panels -->
                  <?php 
                  
              
                  foreach ($grouped['glossary'] as $key => $glossaryItem): 
                            
                     $id = htmlspecialchars($glossaryItem['glossary']);
                     $color = htmlspecialchars($glossaryItem['color']);
                     $color_gradient_second = htmlspecialchars($glossaryItem['color_gradient_second']);
                     $image = htmlspecialchars(URI::root().$glossaryItem['image']);
                     $imageAlt = htmlspecialchars($glossaryItem['image_alt']);
                     $isActiveGlossy = $glossaryItem['is_active_glossary'];
                    
                     $is_inversion_glossary = $glossaryItem['is_inversion_glossary'];
                     $bg_image = $glossaryItem['bg_image'];

                      $imageSmall = str_replace('-large.', '-small.',  $bg_image);
                  ?>
                     <div id="color-view-panel-Glossy-<?php echo $id; ?>"
                          class="cp-color-view__tab-panel  <?php echo $is_inversion_glossary ? 's-inversion' : '' ?> <?php echo $isActiveGlossy==1 ? 's-prev s-current ' : ''; ?>"
                          role="tabpanel"
                          aria-label="<?php echo $id; ?>"
                          data-color-view-tab-panel="<?php echo $id; ?>"
                          aria-hidden="<?php echo $isActive ? 'false' : 'true'; ?>"
                          style="--color-view-color: <?php echo $color; ?> linear-gradient(299.92deg, <?php echo $color_gradient_second ?? ''; ?> -5.24%, rgba(185, 63, 70, 0) 105.19%);
                                 --color-view-color-mo: <?php echo $color; ?> linear-gradient(299.92deg, <?php echo $color_gradient_second ?? ''; ?> -5.24%, rgba(185, 63, 70, 0) 105.19%);
                                 --background-image: url('<?php echo $bg_image ? URI::root().$bg_image :  '' ?>');
                                 --background-image-mo: url('<?php echo $bg_image ? URI::root().$imageSmall :  '' ?>');">
                        <div class="js-picture cp-color-view__img-box">

                           <?php   $imageSmall = str_replace('-large.', '-small.',$image); ?>
                           <img data-media="(min-width: 1024px)" data-srcset="<?php echo $image; ?>" alt="<?php echo $imageAlt; ?>"/>
                           <img data-media="(min-width: 0px)" data-srcset="<?php echo  $imageSmall; ?>" alt="<?php echo $imageAlt; ?>"/>
                        </div>
                     </div>
                  <?php endforeach; 
                    
                  ?>

               </div> <!-- ✅ CLOSE: cp-color-view__tab-panel-box for Glossy -->
            </div> <!-- ✅ CLOSE: color-view-Glossy -->

            <!-- Matte Tab Group -->
            <div id="color-view-Matte" class="cp-color-view__tab-panel-group" data-color-view-tab-panel-group="Matte" aria-hidden="false">
               <div class="cp-color-view__tab-panel-box">

                  <!-- Static Matte Controls -->
                  <div id="color-view-panel-glossy-Matte" class="cp-color-view__tab-panel s-inversion" role="tabpanel" aria-hidden="true">
                     <div class="cp-color-view__color-btn-group">
                        <div class="cp-color-view__color-list" role="tablist">
                           <?php foreach ($grouped['matte'] as $key => $glossaryItem): 
                              $isActive = $glossaryItem['is_active_matte'];
                           ?>
                              <button type="button" class="cp-color-view__color-btn <?php echo $isActive ? 's-active' : '' ?>" role="tab" data-color-view-btn="<?php echo $glossaryItem['matte'] ?>" aria-selected="false" aria-controls="color-view-panel-Matte" data-link-text="Matterhorn White" data-content-info="Matte">
                                 <?php echo $glossaryItem['matte'] ?>
                              </button>
                           <?php endforeach; ?>
                        </div>
                     </div>
                     <div class="cp-color-view__desc">
                        <div class="cp-color-view__desc-inr">* Images are for illustrative purposes only, and colors may appear differently due to the display and resolution.</div>
                     </div>
                     <div class="cp-color-view__type-btn-wrap" role="tablist">
                        <button type="button" class="cp-color-view__type-btn s-active" role="tab" aria-controls="color-view-Glossy" data-color-view-type="Glossy" aria-selected="true">Glossy</button>
                        <button type="button" class="cp-color-view__type-btn" role="tab" aria-controls="color-view-Matte" data-color-view-type="Matte" aria-selected="true">Matte</button>
                     </div>
                  </div>

                  <!-- Matte Panels -->
                  <?php foreach ($grouped['matte'] as $key => $matteItem): 
                     $id = htmlspecialchars($matteItem['matte']);
                     $color = htmlspecialchars($matteItem['color']);
                     $image = htmlspecialchars(URI::root().$matteItem['image']);
                     $imageAlt = htmlspecialchars($matteItem['image_alt']);
                     $isActive = $matteItem['is_active_matte'];
                     $is_inversion_matte = $matteItem['is_inversion_matte'];
                     $bg_imagematte = $matteItem['bg_image'];
                       $imageSmall = str_replace('-large.', '-small.',  $bg_imagematte);
                  ?>
                     <div id="color-view-panel-Matte-<?php echo $id; ?>"
                          class="cp-color-view__tab-panel <?php echo $is_inversion_matte ? 's-inversion' : '' ?> <?php echo $isActive ? 's-prev s-current' : ''; ?>"
                          role="tabpanel"
                          aria-label="<?php echo $id; ?>"
                          data-color-view-tab-panel="<?php echo $id; ?>"
                          aria-hidden="true"
                          style="--color-view-color: <?php echo $color; ?> linear-gradient(299.92deg, #EBEDF3 -5.24%, rgba(185, 63, 70, 0) 105.19%);
                                 --color-view-color-mo: <?php echo $color; ?> linear-gradient(299.92deg, <?php echo $color; ?> -5.24%, rgba(185, 63, 70, 0) 105.19%);
                                 --background-image: url('<?php echo $bg_imagematte ? URI::root().$bg_imagematte : '' ?>');
                                 --background-image-mo: url('<?php echo $bg_imagematte ? URI::root().$imageSmall :  '' ?>');">
                        <div class="js-picture cp-color-view__img-box">
                                <?php   $imageSmall = str_replace('-large.', '-small.',$image); ?>
                           <img data-media="(min-width: 1024px)" data-srcset="<?php echo $image; ?>" alt="<?php echo $imageAlt; ?>"/>
                           <img data-media="(min-width: 0px)" data-srcset="<?php echo $imageSmall; ?>" alt="<?php echo $imageAlt; ?>"/>
                        </div>
                     </div>
                  <?php endforeach; ?>

               </div> <!-- ✅ CLOSE: cp-color-view__tab-panel-box for Matte -->
            </div> <!-- ✅ CLOSE: color-view-Matte -->

         </div> <!-- ✅ CLOSE: cp-color-view__tab-panel-wrap -->
      </div> <!-- ✅ CLOSE: cp-color-view s-first -->
   </div> <!-- ✅ CLOSE: type-[...] -->
</div> <!-- ✅ CLOSE: color-view parbase -->


<?= $el->end() ?>
