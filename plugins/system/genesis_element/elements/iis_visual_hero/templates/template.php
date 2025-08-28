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
<div class="visual-hero parbase">
   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-visual-hero  " data-page-navi-anchor-con="Overview" aria-labelledby="Overview" tabindex="0">
         <?php if ($props['video']) : ?>
            <div class="cp-visual-hero__vid-wrap">
                <div class="cp-visual-hero__vid ">
                
                <video class="is-pc" muted autoplay loop playsinline preload="none" aria-label="<?php echo $props['video_aria_label'] ?>">
                    <source src="<?php echo URI::root().$props['video'] ?>" type="video/mp4"/>
                </video>
                <video class="is-mo" muted autoplay loop playsinline preload="none" aria-label="<?php echo $props['video_aria_label'] ?>">
                    <source src="<?php echo URI::root().$props['video'] ?>" type="video/mp4"/>
                </video>
                
                </div>
            </div>
        <?php endif ?>
        <?php if ($props['image']) : 
              $imageSmall = str_replace('-large.', '-small.',$props['image']);
            ?>
         <div class="js-picture cp-visual-hero__img ">

            <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$props['image'] ?>"  alt="<?php echo $props['image_alt'] ?>"/>
            <img data-media="(min-width: 0)" data-srcset="<?php echo URI::root().$imageSmall ?>"  alt="<?php echo $props['image_alt'] ?>"/>
        </div>
        <?php endif ?>
         <div class="cp-visual-hero__content">
            <div class="cp-visual-hero__content-box">
               <div class="cp-visual-hero__content-cover">
                  <div class="cp-visual-hero__content-inner ">
                     <h3 class="cp-visual-hero__eyebrow-wrap ">
                        <!-- [D] type-text : genesis-text 폰트 적용됨 -->
                        <span class="cp-visual-hero__eyebrow is-pc"></span>
                        <span class="cp-visual-hero__eyebrow is-mo"></span>
                     </h3>
                     <p class="cp-visual-hero__title-wrap">
                        <span class="cp-visual-hero__title is-pc"><?php echo $props['title'] ?></span>
                        <span class="cp-visual-hero__title is-mo"><?php echo $props['title'] ?></span>
                     </p>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>

<?= $el->end() ?>
