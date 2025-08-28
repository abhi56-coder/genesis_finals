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


?>

<?= $el($props, $attrs) ?>
<div class="exterior-contents-with-bg-change-v2 parbase">
   <div>
      <section class="cp-exterior-contents-with-bg-change-v2" data-page-navi-anchor-con="Exterior" aria-labelledby="Exterior" tabindex="0">
         <input type="hidden" id="basePath-pc" value=""/> 
         <input type="hidden" id="subPath-pc" value="genesis-ww-g70-exterior-standard-genesis-frame"/> 
         <input type="hidden" id="extention-pc" value="png"/> 
         <input type="hidden" id="basePath-mo" value=""/> 
         <input type="hidden" id="subPath-mo" value="genesis-ww-g70-exterior-standard-genesis-frame"/>
         <input type="hidden" id="extention-mo" value="png"/>
         <div class="cp-exterior-contents-with-bg-change-v2__inner">
            <div class="cp-exterior-contents-with-bg-change-v2__intro">
               <div class="cp-exterior-contents-with-bg-change-v2__headline cm-section-title">
                  <span class="cm-section-title__subtitle">Exterior</span>
                  <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?></h2>
                  <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
               </div>
            </div>
            <div class="cp-exterior-contents-with-bg-change-v2__canvas-wrap is-mo">
               <div class="cp-exterior-contents-with-bg-change-v2__request is-standard">
                  <div class="cp-exterior-contents-with-bg-change-v2__frames">
                     <?php 
                        $images = glob(JPATH_ROOT.$props['360_images_path_mobile']."/*.{jpg,png,gif}", GLOB_BRACE); 
                        $rootPath = str_replace('\\', '/', JPATH_ROOT);
                     ?> 

                     <?php foreach($images as $image): 
                              $relativePath = str_replace($rootPath, '', str_replace('\\', '/', $image)); 
                     ?>
                     <div class="cp-exterior-contents-with-bg-change-v2__frames-img-mo" data-media="(max-width: 1023px)" data-srcset="<?php echo $relativePath ?>" alt="<?php echo $props['description'] ?>"></div>
                    <?php endforeach; ?>
                  </div>
                  <canvas class="cp-exterior-contents-with-bg-change-v2__canvas is-standard">
                     <div class="sr-only"><?php echo $props['description'] ?></div>
                  </canvas>
               </div>
            </div>
           
            <div class="cp-exterior-contents-with-bg-change-v2__swiper-container is-mo">
               <div class="cm-swiper-cards cp-exterior-contents-with-bg-change-v2__swiper swiper is-mo">
                  <div class="cp-exterior-contents-with-bg-change-v2__swiper__dimmed"></div>
                  <div class="swiper-wrapper cm-swiper-cards__items">
                     <?php foreach ($children as $i => $child) : 
                           
                        ?>
                     <div class="is-<?php echo $child->props['model_type'] ?> swiper-slide cm-swiper-cards__item" tabindex="0">
                        <div class="">
                           <div class="js-picture cm-swiper-cards__card">
                              <img data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo URI::root().$child->props['small_image'] ?>"  alt="<?php echo $child->props['alt'] ?>"/>
                           </div>
                           <div class="cm-swiper-cards__desc-wrap">
                              <div class="cm-swiper-cards__desc-inr">
                                 <span class="cm-swiper-cards__title"><?php echo $child->props['title'] ?></span>
                                 <span class="cm-swiper-cards__desc"><?php echo $child->props['content'] ?></span>
                              </div>
                           </div>
                        </div>
                     </div>
                  <?php endforeach; ?>
                   
                   
                    
                     
                  </div>
               </div>
            </div>
   
            <div class="cp-exterior-contents-with-bg-change-v2__sequence is-pc">
               <div class="cp-exterior-contents-with-bg-change-v2__dimmed"></div>
               <div class="cp-exterior-contents-with-bg-change-v2__info-wrap">
                  <div class="cp-exterior-contents-with-bg-change-v2__info-wrap-inr">
                  <?php foreach ($children as $i => $child) : ?>
                     <div class="cp-exterior-contents-with-bg-change-v2__info">
                        <div class="cp-exterior-contents-with-bg-change-v2__info-inr cp-exterior-contents-with-bg-change-v2__tab" tabindex="0">
                           <span class="cp-exterior-contents-with-bg-change-v2__title is-<?php echo $child->props['model_type'] ?>"><?php echo $child->props['title'] ?> </span>
                           <span class="cp-exterior-contents-with-bg-change-v2__desc is-<?php echo $child->props['model_type'] ?>"><?php echo $child->props['content'] ?></span>
                           <span class="cp-exterior-contents-with-bg-change-v2__img-desc">image <?php echo $i + 1; ?></span>
                        </div>
                     </div>
                   <?php endforeach; ?>


                     
                  </div>
               </div>
              
               <div class="cp-exterior-contents-with-bg-change-v2__item-wrap">
                  <div class="cp-exterior-contents-with-bg-change-v2__item">
                     <div class="cp-exterior-contents-with-bg-change-v2__img-wrap">
                        <div class="cp-exterior-contents-with-bg-change-v2__img-inr">
                           <div class="cp-exterior-contents-with-bg-change-v2__request cp-exterior-contents-with-bg-change-v2__img cp-exterior-contents-with-bg-change-v2__img--0">
                              <div class="cp-exterior-contents-with-bg-change-v2__request-inr">
                                 <div class="cp-exterior-contents-with-bg-change-v2__frames js-picture">
                                    <?php //use Php DIR to read images ?>
                                    <?php 
                                       $images = glob(JPATH_ROOT.$props['360_images_path']."/*.{jpg,png,gif}", GLOB_BRACE); 
                                 
                                      $rootPath = str_replace('\\', '/', JPATH_ROOT);
                                    ?> 

                                    <?php foreach($images as $image): 
                                           $relativePath = str_replace($rootPath, '', str_replace('\\', '/', $image)); 
                                    ?>
                                       <div class="cp-exterior-contents-with-bg-change-v2__frames-img" data-media="(min-width: 1024px)" data-srcset="<?php echo $relativePath; ?>" alt="The exterior design of the Vik Black G70, from front to rear."></div>
                                    <?php endforeach; ?>
                                 </div>
                                 <canvas class="cp-exterior-contents-with-bg-change-v2__canvas is-standard">
                                    <div class="sr-only">The exterior design of the Vik Black G70, from front to rear.</div>
                                 </canvas>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <?php foreach ($children as $i => $child) : 
                    if($child->props['image']){
                  ?>
                     <div class="cp-exterior-contents-with-bg-change-v2__item">
                        <div class="cp-exterior-contents-with-bg-change-v2__img-wrap">
                           <div class="js-picture cp-exterior-contents-with-bg-change-v2__img-inr">
                              <img class="js-picture cp-exterior-contents-with-bg-change-v2__img cp-exterior-contents-with-bg-change-v2__img--<?php echo $i + 1; ?> is-<?php echo $child->props['model_type'] ?>" data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo $child->props['image'] ?>"  alt="<?php echo $child->props['image_alt'] ?>"/>
                           </div>
                        </div>
                     </div>
                 <?php 
                    }
                 endforeach; ?>


               </div>
            </div>
         
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
