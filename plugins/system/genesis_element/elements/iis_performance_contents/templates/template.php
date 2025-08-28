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
<div class="performance-contents parbase">
   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-performance-contents">
         <div class="cp-performance-contents__inner">
            <div class="cp-performance-contents__even is-mo">
               <div class="cp-performance-contents__even-text-wrap">
                  
                  <?php foreach ($children as $i => $child) : 
                                    if (!$child->props['is_terrain']) :
                                ?>
                  <div class="cp-performance-contents__even-text cp-performance-contents__even-tab" tabindex="<?php echo $i; ?>">
                     <span><?php echo $child->props['title']; ?></span>
                     <span class="cp-performance-contents__even-img-desc"><?php echo $child->props['description']; ?></span>
                  </div>
                  <?php endif; ?>
                  <?php endforeach; ?>
               </div>
               <div class="cp-performance-contents__dim"></div>
               <div class="cp-performance-contents__even-img-wrap">
                  
                  <?php foreach ($children as $i => $child) : 
                            $imageSmall = str_replace('-large.', '-small.', $child->props['image']);

                     ?>
                  <div class="js-picture cp-performance-contents__even-img-inr cp-performance-contents__even-img-inr--2">
                     <img class="cp-performance-contents__even-img cp-performance-contents__even-img--2" data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$imageSmall; ?>" src="" alt="<?php echo $child->props['alt']; ?>"/>
                  </div>
                 <?php endforeach; ?>   
               </div>
            </div>
            <div class="cm-swiper-cards cp-performance-contents__swiper swiper cm-swiper-cards--white is-mo">
               <div class="swiper-wrapper cm-swiper-cards__items">
                  <div class="swiper-slide cm-swiper-cards__item" tabindex="0">
                     <div class="js-picture cm-swiper-cards__card">
                      
                        <img data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$props['image'];
; ?>" src="" alt="The Electrified GV70 is shown driving on snowy, muddy, and sandy roads."/>
                     </div>
                      <?php foreach ($children as $i => $child) : 
                                    if ($child->props['is_terrain']) :
                                ?>
                     <div class="cm-swiper-cards__desc-wrap">
                        <div class="cm-swiper-cards__desc-inr">
                           <span class="cm-swiper-cards__title"><?php echo $child->props['title']; ?></span>
                           <span class="cm-swiper-cards__desc"><?php echo $child->props['content']; ?></span>
                        </div>
                     </div>
                      <?php endif; ?>
                      <?php endforeach; ?>
                  </div>
               </div>
            </div>
            <div class="cp-performance-contents__overlap-cards cm-overlap-cards cm-overlap-cards--white is-pc">
               <div class="cm-overlap-cards__inr">
                  <div class="cm-overlap-cards__info-wrap">
                     <div class="cm-overlap-cards__info">
                        <div class="cm-overlap-cards__info-inr">
                           <div class="cm-overlap-cards__text">
                             <?php foreach ($children as $i => $child) : 
                                    if (!$child->props['is_terrain']) :
                                ?>
                                <span class="cp-performance-contents__overlap-text cm-overlap-cards__tab" tabindex="<?php echo $i; ?>"><?php echo $child->props['title']; ?></span>
                                <span class="cm-overlap-cards__img-desc"><?php echo $child->props['content']; ?></span>
                              <?php endif; ?>
                             <?php endforeach; ?>

                           </div>
                        </div>
                     </div>
                     <?php foreach ($children as $i => $child) : 
                          if($child->props['is_terrain']) : ?>
                     <div class="cm-overlap-cards__info">
                        <div class="cm-overlap-cards__info-inr cm-overlap-cards__tab" tabindex="<?php echo $i; ?>">
                           <span class="cm-overlap-cards__title"><?php echo $child->props['title']; ?></span>
                           <span class="cm-overlap-cards__desc"><?php echo $child->props['content']; ?></span>
                        </div>
                     </div>
                      <?php 
                        endif; 
                    endforeach; ?>
                  </div>
                  <div class="cm-overlap-cards__img-wrap">
                    <?php foreach ($children as $i => $child) : 
                            if($child->props['image']):
                    ?>
                     <div class="cm-overlap-cards__img">
                        <div class="js-picture cm-overlap-cards__img-inr cm-overlap-cards__img-inr--<?php echo $i+1; ?>">
                           <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image']; ?>" src="" alt="<?php echo $child->props['image_alt']; ?>"/>
                        </div>
                     </div>
                     <?php endif; ?>
                   <?php endforeach; ?>  
                     
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
