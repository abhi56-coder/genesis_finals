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
<div class="text-to-image-overlay parbase">
   <div id="experience" class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-text-to-image-overlay " data-component-id="p2175212724295653f7e185-cd2a-4ef7-bfcb-7af68b05c6c2-1" data-page-navi-anchor-con="Experience" aria-labelledby="Experience" tabindex="0">
         <div class="cp-text-to-image-overlay__inner">
            <div class="cp-text-to-image-overlay__dimm"></div>
            <div class="cp-text-to-image-overlay__media ">
               <div class="cp-text-to-image-overlay__image js-picture">
                <?php $imageSmall = str_replace('-large.', '-small.', $props['image']); ?>
                  <img data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$imageSmall ?>"  alt="<?php echo $props['image_alt'] ?>"/>
                  <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$props['image'] ?>"  alt="<?php echo $props['image_alt'] ?>"/>
               </div>
            </div>
            <div class="cp-text-to-image-overlay__headline cm-section-title" data-headline-position="0">
               <div class="cm-section-title__subtitle">
                  <div class="is-mo"><?php echo $props['sub_title'] ?></div>
                  <div class="is-pc"><?php echo $props['sub_title'] ?></div>
               </div>
               <h3 class="cm-section-title__title">
                  <div class="is-mo"><?php echo $props['title'] ?></div>
                  <div class="is-pc"><?php echo $props['title'] ?></div>
               </h3>
               <div class="cm-section-desc">
                  <div class="cm-section-desc__text is-mo">
                  <?php echo $props['content'] ?>
                  </div>
                  <div class="cm-section-desc__text is-pc">
                  <?php echo $props['content'] ?>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
