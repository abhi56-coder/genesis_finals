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
<div class="overview-contents-v2 parbase">
   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <div class="cp-overview-contents" tabindex="0">
         <div class="cp-overview-contents__cover">
            <div class="cp-overview-contents__inner">
               <div class="cp-overview-contents__bg">
                <?php if ($props['video']) : ?>
                    <div class="cp-overview-contents__video-box is-pc">
                     <div class="cp-overview-contents__video-wrap play">
                        <video class="cp-overview-contents__video" muted autoplay loop playsinline preload="none" aria-label="<?php echo $props['video_aria_label'] ?>">
                           <source src="<?php echo URI::root().$props['video'] ?>" type="video/mp4"/>
                        </video>
                        <div class="cp-overview-contents__toggle-btn-wrap">
                           <button class="cm-replay-btn--toggle cp-overview-contents__toggle-btn">
                              <svg class="cp-circle-progressbar" width="48" height="48" viewBox="0 0 48 48" fill="none">
                                 <circle class="cp-circle-progressbar__bg" cx="24" cy="24" r="22" stroke-width="2" stroke="rgba(255, 255, 255, 0.4)"></circle>
                                 <circle class="cp-circle-progressbar__time" cx="24" cy="24" r="22" stroke-width="2" stroke="#fff"></circle>
                              </svg>
                           </button>
                        </div>
                     </div>
                    </div>
                 
                  <div class="cp-overview-contents__video-box is-mo">
                     <div class="cp-overview-contents__video-wrap play">
                        <video class="cp-overview-contents__video" muted autoplay loop playsinline preload="none" aria-label="<?php echo $props['video_aria_label'] ?>">
                           <source src="<?php echo URI::root().$props['video'] ?>" type="video/mp4"/>
                        </video>
                        <div class="cp-overview-contents__toggle-btn-wrap">
                           <button class="cm-replay-btn--toggle cp-overview-contents__toggle-btn">
                              <svg class="cp-circle-progressbar" width="36" height="36" viewBox="0 0 36 36" fill="none">
                                 <circle class="cp-circle-progressbar__bg" cx="18" cy="18" r="16" stroke-width="2" stroke="rgba(255, 255, 255, 0.4)"></circle>
                                 <circle class="cp-circle-progressbar__time" cx="18" cy="18" r="16" stroke-width="2" stroke="#fff"></circle>
                              </svg>
                           </button>
                        </div>
                     </div>
                  </div>
                  <?php endif; ?> 
               </div>
               <div class="cp-overview-contents__dimmed"></div>
               <div class="cp-overview-contents__content">
                  <div class="cp-overview-contents__content-inner">
                     <div class="cp-overview-contents__content-box cp-overview-contents__content-box--1">
                        <strong class="cp-overview-contents__title" tabindex="0">
                           <span class="is-pc">
                              <p style="font-size: 55.0px;"><?php echo $props['title'] ?></p>
                           </span>
                           <span class="is-mo">
                              <p style="font-size: 30.0px;"><?php echo $props['title'] ?></p>
                           </span>
                        </strong>
                     </div>
                     <div class="cp-overview-contents__content-box cp-overview-contents__content-box--2" tabindex="0">
                        <p class="cp-overview-contents__desc is-pc"><?php echo $props['content'] ?></p>
                        <p class="cp-overview-contents__desc is-mo"><?php echo $props['content'] ?></p>
                        <p class="cp-overview-contents__sub-desc">* All design, colors, features, and specifications in this content are presented for general customer understanding only and may differ from the actual product.</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<?= $el->end() ?>
