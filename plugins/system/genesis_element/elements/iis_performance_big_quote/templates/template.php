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
<div class="performance-big-quote-img-btn parbase">
<div>
<section class="cp-performance-big-quote-img-btn " data-page-navi-anchor-con="Performance" aria-labelledby="Performance" tabindex="0">
   <div class="cp-performance-big-quote-img-btn__inner">
      <div class="cp-performance-big-quote-img-btn__intro">
         <div class="cp-performance-big-quote-img-btn__headline-wrap">
            <div class="cp-performance-big-quote-img-btn__headline cm-section-title cm-section-title--white">
               <div class="cp-performance-big-quote-img-btn__headline-inner" tabindex="0">
                  <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
                  <h2 class="cm-section-title__title is-mo">
                  <?php echo $props['title'] ?>
                  </h2>
                  <h2 class="cm-section-title__title is-pc">
                  <?php echo $props['title'] ?>
                  </h2>
                  <p class="cp-performance-big-quote-img-btn__desc">
                  <?php echo $props['description'] ?>
                  </p>
               </div>
               <button type="button" class="js-layer-opener cm-section-btn cm-section-btn--white" aria-haspopup="dialog" data-layer-target="#modal-performance-overview-p21751870144788379366f7-8a24-41cc-a4c1-af43a9b84667-1">
               Learn more
               </button>
            </div>
         </div>
         <div class="cp-performance-big-quote-img-btn__dim"></div>
         <div class="cp-performance-big-quote-img-btn__shadow"></div>
         <div class="cp-performance-big-quote-img-btn__container">
            <!-- 이미지 영역 --> 
             <?php if ($props['video']) : ?>
                <div class="js-picture cp-performance-big-quote-img-btn__intro-img type-video is-pc">
                    <div class="js-picture cp-performance-big-quote-img-btn__video-area">
                        <div class="js-picture cp-performance-big-quote-img-btn__video-wrap play">
                            <video class="cp-performance-big-quote-img-btn__video " muted loop autoplay playsinline preload="none" aira-label="<?php echo $props['video_aria_label'] ?>">
                                <source src="<?php echo URI::root().$props['video'] ?>" type="video/mp4"/>
                            </video>
                            <div class="cp-performance-big-quote-img-btn__video-btn">
                                <button class="cm-replay-btn--toggle cp-performance-big-quote-img-btn__toggle-btn">
                                    <svg class="cp-circle-progressbar" width="48" height="48" viewBox="0 0 48 48" fill="none">
                                        <circle class="cp-circle-progressbar__bg" cx="24" cy="24" r="22" stroke-width="2" stroke="rgba(255, 255, 255, 0.4)"></circle>
                                        <circle class="cp-circle-progressbar__time" cx="24" cy="24" r="22" stroke-width="2" stroke="#fff"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="js-picture cp-performance-big-quote-img-btn__intro-img type-video is-mo">
                    <div class="js-picture cp-performance-big-quote-img-btn__video-area">
                        <div class="js-picture cp-performance-big-quote-img-btn__video-wrap play">
                            <video class="cp-performance-big-quote-img-btn__video " muted loop autoplay playsinline preload="none" aira-label="<?php echo $props['video_aria_label'] ?>">
                            <source src="<?php echo $props['video'] ?>" type="video/mp4"/>
                            </video>
                            <div class="cp-performance-big-quote-img-btn__video-btn">
                                <button class="cm-replay-btn--toggle cp-performance-big-quote-img-btn__toggle-btn">
                                    <svg class="cp-circle-progressbar" width="36" height="36" viewBox="0 0 36 36" fill="none">
                                        <circle class="cp-circle-progressbar__bg" cx="18" cy="18" r="16" stroke-width="2" stroke="rgba(255, 255, 255, 0.4)"></circle>
                                        <circle class="cp-circle-progressbar__time" cx="18" cy="18" r="16" stroke-width="2" stroke="#fff"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
             <?php endif ?>
             <?php if ($props['image']) : 
                 $imageSmall = str_replace('-large.', '-small.', $props['image']); ?>
            <div class="js-picture cp-performance-big-quote-img-btn__intro-img">
               <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['image'] ?>" />
               <img class="cp-performance-big-quote-img-btn__intro-img--mo" data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo URI::root().$imageSmall ?>" />
            </div>
            <?php endif ?>
         </div>
      </div>
   </div>
</section>
<?= $el->end() ?>
