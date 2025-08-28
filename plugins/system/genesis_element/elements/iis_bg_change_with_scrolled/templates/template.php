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

<div class="bg-change-with-scrolled parbase">
   <div>
      <section class="cp-bg-change-with-scrolled" data-page-navi-anchor-con="Performance" aria-labelledby="Performance" tabindex="0">
         <div class="cp-bg-change-with-scrolled__inner">
            <div class="cp-bg-change-with-scrolled__text-wrap">
               <div class="cp-bg-change-with-scrolled__headline cm-section-title cm-section-title--white" tabindex="0">
                  <span class="cm-section-title__subtitle"><?php echo $props['inner_sub_title'] ?></span>
                  <h2 class="cm-section-title__title is-mo"><?php echo $props['inner_title'] ?></h2>
                  <h2 class="cm-section-title__title is-pc"><?php echo $props['inner_title'] ?></h2>
                  <div class="cm-section-desc">
                     <p class="cm-section-desc__text"><?php echo $props['inner_description'] ?></p>
                  </div>
               </div>
            </div>
            <div class="cp-bg-change-with-scrolled__img-wrap">
               <div class="js-picture cp-bg-change-with-scrolled__img cp-bg-change-with-scrolled__img--bg" tabindex="0">
                  <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['inner_image1'] ?>" src="" alt=""/>
                  <img data-media="(min-width: 0)" data-lazy-srcset="<?php echo URI::root().$props['inner_image1'] ?>" src="" alt=""/>
               </div>
               <div class="js-picture cp-bg-change-with-scrolled__img cp-bg-change-with-scrolled__img--object" tabindex="0">
                  <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['inner_image2'] ?>" src="" alt=""/>
                  <img data-media="(min-width: 0)" data-lazy-srcset="<?php echo URI::root().$props['inner_image2'] ?>" src="" alt=""/>
               </div>
            </div>
         </div>
         <div class="cp-bg-change-with-scrolled__bottom-inner">
            <div class="cp-bg-change-with-scrolled__img-wrap">
               <div class="js-picture cp-bg-change-with-scrolled__img cp-bg-change-with-scrolled__img-car-bg" tabindex="0">
                  <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['bottom_image1'] ?>" src="" alt=""/>
                  <img data-media="(min-width: 0)" data-lazy-srcset="<?php echo URI::root().$props['bottom_image1'] ?>" src="" alt=""/>
               </div>
            </div>
            <div class="cp-bg-change-with-scrolled__bottom-text-wrap">
               <div class="cp-bg-change-with-scrolled__bottom-text-inner">
                  <div class="cp-bg-change-with-scrolled__bottom-text" tabindex="0">
                     <span class="cp-bg-change-with-scrolled__bottom-title">
                     <span class="is-mo"><?php echo $props['bottom_title'] ?></span>
                     <span class="is-pc"><?php echo $props['bottom_title'] ?></span>
                     </span>
                     <span class="cp-bg-change-with-scrolled__bottom-desc"><?php echo $props['bottom_description'] ?></span>
                  </div>
               </div>
            </div>
         </div>
         <div class="cp-bg-change-with-scrolled__preview-wrap">
            <div class="cp-bg-change-with-scrolled__preview-img-wrap">
               <div class="js-picture cp-bg-change-with-scrolled__preview-img cp-bg-change-with-scrolled__preview-img--car" tabindex="0">
                  <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['preview_image1'] ?>" src="" alt="GV80 in Vik Black driving."/>
                  <img data-media="(min-width: 0)" data-lazy-srcset="<?php echo URI::root().$props['preview_image1'] ?>" src="" alt="GV80 in Vik Black driving."/>
               </div>
               <div class="js-picture cp-bg-change-with-scrolled__preview-img cp-bg-change-with-scrolled__preview-img--bg" tabindex="0">
                  <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['preview_image2'] ?>" src="" alt="GV80 in Vik Black driving."/>
                  <img data-media="(min-width: 0)" data-lazy-srcset="<?php echo URI::root().$props['preview_image2'] ?>" src="" alt="GV80 in Vik Black driving."/>
               </div>
            </div>
            <div class="cp-bg-change-with-scrolled__preview-text-wrap">
               <div class="cp-bg-change-with-scrolled__preview-text-inner">
                  <div class="cp-bg-change-with-scrolled__text" tabindex="0">
                     <span class="cp-bg-change-with-scrolled__title">
                     <span class="is-mo"><?php echo $props['preview_title'] ?></span>
                     <span class="is-pc"><?php echo $props['preview_title'] ?></span>
                     </span><span class="cp-bg-change-with-scrolled__desc"><?php echo $props['preview_description'] ?></span>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
