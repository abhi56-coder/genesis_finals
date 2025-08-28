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
<div class="interior-overview parbase">
   <div>
      <section class="cp-interior-overview" data-page-navi-anchor-con="Interior" aria-labelledby="Interior" tabindex="0">
         <input type="hidden" class="cp-interior-overview__input" name="scrollHeightPC"/>
         <input type="hidden" class="cp-interior-overview__input" name="scrollHeightMobile"/>
         <input type="hidden" class="cp-interior-overview__input" name="delay"/>
         <input type="hidden" class="cp-interior-overview__input" name="duration"/>
         <div class="cp-interior-overview__inner">
            <div class="cp-interior-overview__intro">
               <div class="cp-interior-overview__headline-wrap">
                  <div class="cp-interior-overview__headline-dim is-mo"></div>
                  <div class="cp-interior-overview__headline cm-section-title cm-section-title--white" tabindex="0">
                     <span class="cm-section-title__subtitle">Interior</span>
                     <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?>E</h2>
                     <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
                  </div>
               </div>
               <div class="cp-interior-overview__intro-img-wrap">
             
                  <div class="js-picture cp-interior-overview__intro-img cp-interior-overview__intro-img--0">
                     <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$props['intro_image1'] ?>"  alt="A view of GV80&#39;s Smoky Green/Earth Brown Two-tone interior."/>
                     <img data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$props['intro_image1'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="A view of GV80&#39;s Smoky Green/Earth Brown Two-tone interior."/>
                  </div>
                  <div class="js-picture cp-interior-overview__intro-img cp-interior-overview__intro-img--1">
                     <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$props['intro_image2'] ?>"  alt="Interior"/>
                     <img data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$props['intro_image2'] ?>"  alt="A view of GV80&#39;s Smoky Green/Earth Brown Two-tone interior."/>
                  </div>
               
               </div>
               <div class="cp-interior-overview__text-wrap">
               <?php foreach ($children as $i => $child) : ?>
                  <div class="cp-interior-overview__text cp-interior-overview__text--<?php echo $i+1 ?>" tabindex="0">
                     <span class="cp-interior-overview__title">
                     <span class="is-mo"><?php echo $child->props['title'] ?></span>
                     <span class="is-pc"><?php echo $child->props['title'] ?></span>
                     </span>
                     <span class="cp-interior-overview__desc"><?php echo $child->props['content'] ?>
                     </span>
                  </div>
               <?php endforeach ?>
                  
               </div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
