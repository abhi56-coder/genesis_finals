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
<div class="performance-engine-v2 parbase">
   <div>
      <section class="cp-performance-engine-v2" tabindex="0">
         <div class="cp-performance-engine-v2__wrap">
            <div class="cp-performance-engine-v2__inner">
               <div class="cp-performance-engine-v2__img-wrap">
                  <div class="cp-performance-engine-v2__img-box">
                     <?php foreach ($children as $i => $child) : ?>
                     <div class="js-picture cp-performance-engine-v2__img cp-performance-engine-v2__img--0<?php echo $i ?>" tabindex="0">
                        <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt="AWD model."/>
                        <img data-media="(min-width: 0)" data-lazy-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt="AWD model."/>
                     </div>
                     <?php endforeach; ?>

                  </div>
               </div>
               <div class="cp-performance-engine-v2__text-wrap">
                   <?php foreach ($children as $i => $child) : ?>
                  <div class="cp-performance-engine-v2__text" tabindex="0">
                     <span class="cp-performance-engine-v2__title">
                     <span class="is-mo"><?php echo $child->props['title'] ?></span>
                     <span class="is-pc"><?php echo $child->props['title'] ?></span>
                     </span>
                     <span class="cp-performance-engine-v2__desc"><?php echo $child->props['content'] ?></span>
                  </div>
                  <?php endforeach; ?>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>

<?= $el->end() ?>
