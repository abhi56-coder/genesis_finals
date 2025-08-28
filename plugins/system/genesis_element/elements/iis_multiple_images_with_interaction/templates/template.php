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
<div class="multiple-interaction-images parbase">
   <div>
      <section class="cp-multiple-interaction-images" tabindex="0">
         <div class="cp-multiple-interaction-images__inner">
            <div class="cp-multiple-interaction-images__img-wrap">
               <div class="js-picture cp-multiple-interaction-images__img cp-multiple-interaction-images__img-car" tabindex="0">
                  <img data-media="(min-width: 1024px)" src="<?php echo URI::root().$props['terrain_image_car_large']; ?>" alt="<?php echo $props['terrain_description']; ?>" />
                  <img data-media="(max-width: 1023px)" src="<?php echo URI::root().$props['terrain_image_car_small']; ?>" alt="<?php echo $props['terrain_description']; ?>" />
               </div>
               <div class="js-picture cp-multiple-interaction-images__img cp-multiple-interaction-images__img-car-bg" tabindex="0">
                  <img data-media="(min-width: 1024px)" src="<?php echo URI::root().$props['terrain_image_bg_large']; ?>" alt="<?php echo $props['terrain_description']; ?>" />
                  <img data-media="(max-width: 1023px)" src="<?php echo URI::root().$props['terrain_image_bg_small']; ?>" alt="<?php echo $props['terrain_description']; ?>" />
               </div>
            </div>
            <div class="cp-multiple-interaction-images__text-wrap">
               <div class="cp-multiple-interaction-images__text-inner">
                  <div class="cp-multiple-interaction-images__text cp-multiple-interaction-images__text--bottom" tabindex="0">
                     <span class="cp-multiple-interaction-images__title">
                        <span class="is-mo"><?php echo $props['terrain_title']; ?></span>
                        <span class="is-pc"><?php echo $props['terrain_title']; ?></span>
                     </span>
                     <span class="cp-multiple-interaction-images__desc">
                        <?php echo $props['terrain_description']; ?>
                     </span>
                  </div>
               </div>
            </div>
         </div>

         <div class="cp-multiple-interaction-images__preview-wrap">
            <div class="cp-multiple-interaction-images__preview-img-wrap">
               <div class="js-picture cp-multiple-interaction-images__preview-img cp-multiple-interaction-images__preview-img--car" tabindex="0">
                  <img data-media="(min-width: 1024px)" src="<?php echo URI::root().$props['preview_image_car_large']; ?>" alt="<?php echo $props['preview_description']; ?>" />
                  <img data-media="(min-width: 0)" src="<?php echo URI::root().$props['preview_image_car_small']; ?>" alt="<?php echo $props['preview_description']; ?>" />
               </div>
               <div class="js-picture cp-multiple-interaction-images__preview-img cp-multiple-interaction-images__preview-img--bg" tabindex="0">
                  <img data-media="(min-width: 1024px)" src="<?php echo URI::root().$props['preview_image_bg_large']; ?>" alt="<?php echo $props['preview_description']; ?>" />
                  <img data-media="(min-width: 0)" src="<?php echo URI::root().$props['preview_image_bg_small']; ?>" alt="<?php echo $props['preview_description']; ?>" />
               </div>
            </div>
            <div class="cp-multiple-interaction-images__preview-text-wrap">
               <div class="cp-multiple-interaction-images__preview-text-inner">
                  <div class="cp-multiple-interaction-images__text" tabindex="0">
                     <span class="cp-multiple-interaction-images__title">
                        <span class="is-mo"><?php echo $props['preview_title']; ?></span>
                        <span class="is-pc"><?php echo $props['preview_title']; ?></span>
                     </span>
                     <span class="cp-multiple-interaction-images__desc">
                        <?php echo $props['preview_description']; ?>
                     </span>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>

<?= $el->end() ?>
