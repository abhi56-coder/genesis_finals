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
// echo "<pre>";
//    print_r($children);
//    echo "</pre>";
foreach ($children as $item) {

   // Group by glossary if it exists
   if (!empty($item->props['glossary'])) {
       $key = $item->props['glossary'];
       if (!isset($grouped['glossary'][$key])) {
           $grouped['glossary'][$key] = [];
       }
       $grouped['glossary'][$key] = $item->props;
   }

   // Group by matte if it exists
   if (!empty($item->props['matte'])) {
       $key = $item->props['matte'];
       if (!isset($grouped['matte'][$key])) {
           $grouped['matte'][$key] = [];
       }
       $grouped['matte'][$key] = $item->props;
   }
}
// echo "<pre>";
// print_r($grouped);
// echo "</pre>";

?>

<?= $el($props, $attrs) ?>

<div class="big-quote-image-video-v3 parbase">
   <div>
      <section class="cp-big-quote-image-video-v3 " data-page-navi-anchor-con="Exterior" aria-labelledby="Exterior" tabindex="0">
         <div class="cp-big-quote-image-video-v3__inner">
            <div class="cp-big-quote-image-video-v3__intro">
               <div class="cp-big-quote-image-video-v3__headline-wrap align-top">
                  <div class="cp-big-quote-image-video-v3__headline cm-section-title cm-section-title--white">
                     <div class="cp-big-quote-image-video-v3__headline-inner" tabindex="0">
                        <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
                        <h2 class="cm-section-title__title is-mo">
                           <?php echo $props['title'] ?>
                        </h2>
                        <h2 class="cm-section-title__title is-pc">
                           <?php echo $props['title'] ?>
                        </h2>
                        <p class="cp-big-quote-image-video-v3__desc is-mo">
                           <?php echo $props['content'] ?>
                        </p>
                        <p class="cp-big-quote-image-video-v3__desc is-pc">
                           <?php echo $props['content'] ?>
                        </p>
                     </div>
                  </div>
               </div>
               <div class="cp-big-quote-image-video-v3__dim"></div>
               <div class="cp-big-quote-image-video-v3__shadow"></div>
               <div class="cp-big-quote-image-video-v3__container ">
                   <?php if($props['video']): ?>
                        <div class="js-picture cp-big-quote-image-video-v3__intro-img type-video is-pc">
                            <div class="js-picture cp-big-quote-image-video-v3__video-area">
                                <div class="js-picture cp-big-quote-image-video-v3__video-wrap play">
                                    <video class="cp-big-quote-image-video-v3__video " muted loop autoplay playsinline preload="none" aria-label="The Electrified GV70 speeds along a straight road flanked by fields of reeds.">
                                        <source src="<?php echo URI::root().$props['video'] ?>" type="video/mp4"/>
                                    </video>
                                    <div class="cp-big-quote-image-video-v3__video-btn">
                                        <button class="cm-replay-btn--toggle cp-big-quote-image-video-v3__toggle-btn">
                                            <svg class="cp-circle-progressbar" width="48" height="48" viewBox="0 0 48 48" fill="none">
                                                <circle class="cp-circle-progressbar__bg" cx="24" cy="24" r="22" stroke-width="2" stroke="rgba(255, 255, 255, 0.4)"></circle>
                                                <circle class="cp-circle-progressbar__time" cx="24" cy="24" r="22" stroke-width="2" stroke="#fff"></circle>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="js-picture cp-big-quote-image-video-v3__intro-img type-video is-mo">
                            <div class="js-picture cp-big-quote-image-video-v3__video-area">
                                <div class="js-picture cp-big-quote-image-video-v3__video-wrap play">
                                    <video class="cp-big-quote-image-video-v3__video " muted loop autoplay playsinline preload="none">
                                    <source src="<?php echo URI::root().$props['video'] ?>" type="video/mp4"/>
                                    </video>
                                    <div class="cp-big-quote-image-video-v3__video-btn">
                                        <button class="cm-replay-btn--toggle cp-big-quote-image-video-v3__toggle-btn">
                                            <svg class="cp-circle-progressbar" width="36" height="36" viewBox="0 0 36 36" fill="none">
                                                <circle class="cp-circle-progressbar__bg" cx="18" cy="18" r="16" stroke-width="2" stroke="rgba(255, 255, 255, 0.4)"></circle>
                                                <circle class="cp-circle-progressbar__time" cx="18" cy="18" r="16" stroke-width="2" stroke="#fff"></circle>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                   <?php endif; ?>
                  
                  <?php if ($props['image']) :  ?>
                    <?php   $imageSmall = str_replace('-large.', '-small.',$props['image']);
                 
                    ?>
                      
                  <div class="js-picture cp-big-quote-image-video-v3__intro-img">
                     <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['image'] ?>"  alt="<?php echo $props['image_alt'] ?>"/>

                     <img class="cp-big-quote-image-video-v3__intro-img--mo" data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo URI::root().$imageSmall ?>"  alt="<?php echo $props['image_alt'] ?>"/>
                  </div>
                  <?php endif ?>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
