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

<div class="contents-slide parbase">
   <div>
      <div class="cp-contents-slide <?php echo ($props['reverse_type'] ? 'reverse-type' : ''); ?> type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?> ">
         <div class="cp-contents-slide__inner">
            <div class="cm-swiper-cards cp-contents-slide__swiper swiper is-mo">
               <div class="swiper-wrapper cm-swiper-cards__items">
                  <?php foreach ($children as $i => $child) : 
                       $imageSmall = str_replace('-large.', '-small.', $child->props['image']); 
                     ?>
                  <div class="swiper-slide cm-swiper-cards__item" tabindex="0">
                     <div class="js-picture cm-swiper-cards__card">
                        <img data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo URI::root().$imageSmall?>" src="" alt="<?php echo $child->props['image_alt'] ?>"/>
                     </div>
                     <div class="cm-swiper-cards__desc-wrap">
                        <div class="cm-swiper-cards__desc-inr">
                           <span class="cm-swiper-cards__title"><?php echo $child->props['title'] ?></span><span class="cm-swiper-cards__desc"><?php echo $child->props['content'] ?></span>
                        </div>
                     </div>
                     <button type="button" class="js-layer-opener cm-section-btn" aria-haspopup="dialog" data-layer-target="#target-contents_slide-<?php  echo $i + 1; ?>" >
                        <span class="blind">Open popup</span>
                     </button>
                  </div>
                  <?php endforeach; ?>
               </div>
            </div>
            <div class="cp-contents-slide__overlap-cards cm-overlap-cards cp-contents-slide__container is-pc">
               <div class="cm-overlap-cards__inr">
                  <div class="cm-overlap-cards__info-wrap">
                  <?php foreach ($children as $i => $child) : ?>
                     <div class="cm-overlap-cards__info">
                        <div class="cm-overlap-cards__info-inr cm-overlap-cards__tab" tabindex="0">
                           <span class="cm-overlap-cards__title"><?php echo $child->props['title'] ?> </span>
                           <span class="cm-overlap-cards__desc">
                              <?php echo $child->props['content'] ?>
                           </span>
                           <!-- <span class="cm-overlap-cards__img-desc">The red Brembo brake calipers on the wheels of the Sports model.</span> -->
                        </div>
                     </div>
                     <?php endforeach; ?>
                     
                  </div>
                  <div class="cm-overlap-cards__img-wrap">
                     <?php foreach ($children as $i => $child) : ?>
                        <div class="cm-overlap-cards__img">
                           <div class="js-picture cm-overlap-cards__img-inr cm-overlap-cards__img-inr--1">
                              <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$child->props['image'] ?>"  alt="<?php echo $child->props['image_alt'] ?>"/>
                           </div>
                        </div>
                     <?php endforeach; ?>
                    
                     
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Popup Page -->
      <div class="cm-layer cm-layer-mix cm-layer-mix--swiper cp-modal-with-mobile-swiper" id="target-contents_slide-1" tabindex="0">
         <span class="cm-layer__dimmed"></span>
         <div class="cm-layer__body">
            <div class="cm-layer__wrapper" role="dialog">
               <div class="cm-layer__content">
                  <div class="cm-layer-mix__count">
                     <span class="cm-layer-mix__count-txt cm-layer-mix__count-txt--current">1</span>
                     <span class="cm-layer-mix__count-txt">/</span>
                     <span class="cm-layer-mix__count-txt cm-layer-mix__count-txt--total">5</span>
                  </div>
                  <div class="cm-layer-mix__wrap">
                     <div class="cm-layer-mix__box">
                     </div>
                  </div>
                  <div class="cm-layer-mix__close-wrap">
                     <button type="button" class="js-layer-closer">
                     <span class="blind">Close popup</span>
                     </button>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="cm-layer cm-layer-mix cm-layer-mix--swiper cp-modal-with-mobile-swiper" id="target-contents_slide-2" tabindex="0">
         <span class="cm-layer__dimmed"></span>
         <div class="cm-layer__body">
            <div class="cm-layer__wrapper" role="dialog">
               <div class="cm-layer__content">
                  <div class="cm-layer-mix__count">
                     <span class="cm-layer-mix__count-txt cm-layer-mix__count-txt--current">1</span>
                     <span class="cm-layer-mix__count-txt">/</span>
                     <span class="cm-layer-mix__count-txt cm-layer-mix__count-txt--total">5</span>
                  </div>
                  <div class="cm-layer-mix__wrap">
                     <div class="cm-layer-mix__box">
                     </div>
                  </div>
                  <div class="cm-layer-mix__close-wrap">
                     <button type="button" class="js-layer-closer">
                     <span class="blind">Close popup</span>
                     </button>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="cm-layer cm-layer-mix cm-layer-mix--swiper cp-modal-with-mobile-swiper" id="target-contents_slide-3" tabindex="0">
         <span class="cm-layer__dimmed"></span>
         <div class="cm-layer__body">
            <div class="cm-layer__wrapper" role="dialog">
               <div class="cm-layer__content">
                  <div class="cm-layer-mix__count">
                     <span class="cm-layer-mix__count-txt cm-layer-mix__count-txt--current">1</span>
                     <span class="cm-layer-mix__count-txt">/</span>
                     <span class="cm-layer-mix__count-txt cm-layer-mix__count-txt--total">5</span>
                  </div>
                  <div class="cm-layer-mix__wrap">
                     <div class="cm-layer-mix__box">
                     </div>
                  </div>
                  <div class="cm-layer-mix__close-wrap">
                     <button type="button" class="js-layer-closer">
                     <span class="blind">Close popup</span>
                     </button>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<?= $el->end() ?>
