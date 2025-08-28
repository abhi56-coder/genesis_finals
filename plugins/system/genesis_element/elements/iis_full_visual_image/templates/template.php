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
$imageSmall = str_replace('-large.', '-small.', $props['image']);

?>

<div class="full-visual-image parbase">
   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-trunk-full-visual-image" tabindex="0">
         <div class="cp-trunk-full-visual-image__inner">
            <div class="cp-trunk-full-visual-image__intro ">
               <div class="cp-trunk-full-visual-image__headline-wrap is-pc  headline-left-top">
                  <div class="cp-trunk-full-visual-image__headline-text cp-trunk-full-visual-image__headline-text--1 cm-section-title">
                     <p class="cp-trunk-full-visual-image__headline-desc cm-section-desc__text"><span class="cp-section-desc__title"> </span><?php echo $props['content'] ?>.</p>
                  </div>
               </div>
               <div class="cp-trunk-full-visual-image__headline-wrap is-mo  ">
                  <div class="cp-trunk-full-visual-image__headline-text cp-trunk-full-visual-image__headline-text--1 cm-section-title">
                     <p class="cp-trunk-full-visual-image__headline-desc cm-section-desc__text"><span class="cp-section-desc__title"> </span><?php echo $props['content'] ?></p>
                  </div>
               </div>
               <div class="cp-trunk-full-visual-image__intro-img">
                  <img data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo URI::root().$imageSmall ?>" src=""  alt="<?php echo $props['image_alt'] ?>"/>
                  <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['image'] ?>"  src=""  alt="<?php echo $props['image_alt'] ?>"/>
               </div>
               <div class="cp-trunk-full-visual-image__headline-dim "></div>
            </div>
         </div>
      </section>
   </div>
</div>

<?= $el->end() ?>
