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

<div class="silhouette-img-text-transition parbase">
   <div>
      <section class="cp-silhouette-img-text-transition">
         <div class="cp-silhouette-img-text-transition__inner">
            <div class="cp-silhouette-img-text-transition__intro">
               <div class="cp-silhouette-img-text-transition__intro--dimmed"></div>
               <div class="cp-silhouette-img-text-transition__headline-wrap">
                  <div class="cp-silhouette-img-text-transition__headline-dim"></div>
                  <div class="cp-silhouette-img-text-transition__headline cm-section-title cm-section-title--white" tabindex="0">
                     <span class="cm-section-title__subtitle"></span>  
                     <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?></h2>
                     <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
                     <p class="cm-section-desc__text"></p>
                  </div>
               </div>
               <div class="cp-silhouette-img-text-transition__intro-img-wrap">
                  <div class="js-picture cp-silhouette-img-text-transition__intro-img">
                    
                     <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['intro_image1'] ?>" src="" />
                     <img data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo URI::root().$props['intro_image1'] ?>" src="" alt=""/>
                  </div>
                  <div class="js-picture cp-silhouette-img-text-transition__intro-img">
                     <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['intro_image2'] ?>" src="" />
                     <img data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo URI::root().$props['intro_image2'] ?>" src="" />
                  </div>
                  <div class="cp-silhouette-img-text-transition__text-wrap text-left-bottom">
                     <div class="cp-silhouette-img-text-transition__text-inner">
                        <div class="cp-silhouette-img-text-transition__text" tabindex="0">
                           <span class="cp-silhouette-img-text-transition__title">
                           <span class="is-mo"><?php echo $props['subtitle'] ?> </span>
                           <span class="is-pc"><?php echo $props['subtitle'] ?> </span>
                           </span>
                           <span class="cp-silhouette-img-text-transition__desc">
                                <?php echo $props['description'] ?>
                           </span>
                        </div>
                     </div>
                  </div>
                  <div class="cp-silhouette-img-text-transition__text-dimmed"></div>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
