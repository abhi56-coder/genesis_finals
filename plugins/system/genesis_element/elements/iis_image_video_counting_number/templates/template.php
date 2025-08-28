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
<div class="counting-number parbase">
   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-counting-number" data-component-id="p2175283927612840c7dfbd-42fc-471a-8d2d-8a6cf7618a6c-1" tabindex="0">
         <div class="cp-counting-number__inner">
            <div class="cp-counting-number__video">
               <div class="cp-counting-number__video-box is-mo">
                  <video muted playsinline loop preload="none" aria-label="">
                     <source src="<?php echo URI::root().$props['video'] ?>" type="video/mp4"/>
                  </video>
               </div>
               <div class="cp-counting-number__video-box is-pc">
                  <video muted playsinline loop preload="none" aria-label="">
                     <source src="<?php echo URI::root().$props['video'] ?>" type="video/mp4"/>
                  </video>
               </div>
               <div class="cp-counting-number__controller">
                  <button class="cm-replay-btn--toggle cp-counting-number__toggle-btn">
                     <svg class="cp-circle-progressbar" viewBox="0 0 42 42" fill="none">
                        <circle class="cp-circle-progressbar__bg" cx="21" cy="21" r="19" stroke-width="2" stroke="rgba(255, 255, 255, 0.4)"></circle>
                        <circle class="cp-circle-progressbar__time" cx="21" cy="21" r="19" stroke-width="2" stroke="#fff"></circle>
                     </svg>
                  </button>
               </div>
            </div>
            <div class="cp-counting-number__txt">
               <div class="cp-counting-number__txt-inner">
                  <h3 class="cp-counting-number__txt-title">
                     <span class="is-mo"><?php echo $props['title'] ?></span>
                     <span class="is-pc"><?php echo $props['title'] ?></span>
                  </h3>
                  <div class="cp-counting-number__txt-desc">
                     <span class="is-mo"><?php echo $props['content'] ?></span>
                     <span class="is-pc"><?php echo $props['content'] ?></span>
                  </div>
                  <div class="cp-counting-number__txt-value">
                     <div class="cp-counting-number__txt-value-title">
                        <span class="is-mo"><?php echo $props['spec_details_1_name'] ?></span>
                        <span class="is-pc"><?php echo $props['spec_details_1_name'] ?></span>
                     </div>
                     <div class="cp-counting-number__txt-value-content">
                        <div class="cp-counting-number__txt-value-number" data-number-type="none" data-number="<?php echo $props['spec_details_1_value'] ?>" data-number-time="3"></div>
                        <div class="cp-counting-number__txt-value-unit">
                           <span class="is-mo"><?php echo $props['spec_details_1_unit'] ?></span>
                           <span class="is-pc"><?php echo $props['spec_details_1_unit'] ?></span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>

<?= $el->end() ?>
