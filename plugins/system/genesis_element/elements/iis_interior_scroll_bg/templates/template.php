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
<div class="interior-contents-bg-change parbase">
   <div>
      <section id="interior01" class="cp-interior-contents-bg-change" data-page-navi-anchor-con="Interior" aria-labelledby="Interior" tabindex="0">
         <div class="cp-interior-contents-bg-change__inner">
            <div class="cp-interior-contents-bg-change__intro">
               <div class="cp-interior-contents-bg-change__headline-wrap">
                  <div class="cp-interior-contents-bg-change__headline-dim is-mo"></div>
                  <div class="cp-interior-contents-bg-change__headline cm-section-title cm-section-title--white">
                     <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
                     <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?></h2>
                     <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
                  </div>
               </div>
               <div class="cp-interior-contents-bg-change__container">
                  <?php $imageSmall = str_replace('-large.', '-small.', $props['intro_image1']); ?>
                  <div class="js-picture cp-interior-contents-bg-change__intro-img cp-interior-contents-bg-change__intro-img--0">
                     <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$props['intro_image1'] ?>"  /> 
                     <img class="cp-interior-contents-bg-change__intro-img--mo" data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$imageSmall ?>" src="" alt="The full front row is shown from the driver&#39;s seat."/>
                  </div>
                  <div class="js-picture cp-interior-contents-bg-change__intro-img cp-interior-contents-bg-change__intro-img--1">
                        <?php $imageSmall2 = str_replace('-large.', '-small.', $props['intro_image2']); ?>
                     <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$props['intro_image2'] ?>" />
                     <img data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$imageSmall2 ?>" />
                  </div>
               </div>
            </div>
            <div class="cp-interior-contents-bg-change__swiper-container is-mo">
               <div class="cm-swiper-cards cp-interior-contents-bg-change__swiper swiper is-mo">
                  <div class="cp-interior-contents-bg-change__swiper__dimmed"></div>
                  
                  <div class="swiper-wrapper cm-swiper-cards__items">
                     <?php foreach ($children as $i => $child) : 
                      $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
                     ?>
                     <div class="is-standard swiper-slide cm-swiper-cards__item" tabindex="0">
                        <div class="js-picture cm-swiper-cards__card">
                           <img data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$imageSmall ?>" src="" alt="The 27-inch OLED integrated display seen inside G80."/>
                        </div>
                        <div class="cm-swiper-cards__desc-wrap">
                           <div class="cm-swiper-cards__desc-inr">
                              <span class="cm-swiper-cards__title"><?php echo $child->props['title'] ?></span>
                              <span class="cm-swiper-cards__desc"><?php echo $child->props['content'] ?></span>
                           </div>
                        </div>
                     </div>
                         <?php endforeach; ?>
                  </div>
                 
               </div>
            </div>
            <div class="cp-interior-contents-bg-change__overlap-cards cm-overlap-cards is-pc">
               <div class="cm-overlap-cards__inr">
                  <div class="cm-overlap-cards__info-wrap">
                     <?php 
                        // echo "<pre>";
                        //    print_r($children );
                        //   echo "</pre>";
                     ?>
                     <?php foreach ($children as $i => $child) : ?>
                        <div class="cm-overlap-cards__info">
                           <div class="cm-overlap-cards__info-inr cm-overlap-cards__tab" tabindex="0">
                              <span class="cm-overlap-cards__title"><?php echo $child->props['title'] ?> </span>
                              <span class="cm-overlap-cards__desc"><?php echo $child->props['content'] ?>
                              </span>
                              <span class="cm-overlap-cards__img-desc">image <?php echo $i+1 ?></span>
                           </div>
                        </div>
                     <?php endforeach ?> 
                     
                     
                   
                     
                    
                     
                  </div>
                  <div class="cm-overlap-cards__img-wrap">
                    
                    
                    
                  <?php foreach ($children as $i => $child) :  
                      // $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
                     ?>
                     <div class="is-sport cm-overlap-cards__img">
                        <div class="js-picture cm-overlap-cards__img-inr cm-overlap-cards__img-inr--<?php echo $i+1 ?>">
                           <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image']  ?>" />
                        </div>
                     </div>
                  <?php endforeach; ?>   
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
