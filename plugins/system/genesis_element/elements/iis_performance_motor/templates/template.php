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
<div class="performance-motor parbase">
   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-performance-motor">
         <div class="cp-performance-motor__inner">
            <div class="cp-performance-motor__headline cm-section-title">
               <h3 class="cm-section-title__title">
                  <div class="is-mo"><?php echo $props['title'] ?></div>
                  <div class="is-pc"><?php echo $props['title'] ?></div>
               </h3>
            </div>
            <div class="cp-performance-motor__img-wrap">
               <?php foreach ($children as $i => $child) :  
                         $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
                ?> 
               <div class="js-picture">
                   <img class="cp-performance-motor__img cp-performance-motor__img--<?php echo $i; ?> cp-performance-motor__tab--mo" tabindex="0" data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$imageSmall  ?>" src="" alt="<?php echo $child->props['image_alt'] ?>"/>
                  <?php if($i==0){ ?>
                        <img class="cp-performance-motor__img cp-performance-motor__img--<?php echo $i; ?> cp-performance-motor__tab--pc" tabindex="0" data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt="<?php echo $child->props['image_alt'] ?>"/>
                   <?php }else{ ?> 
                   <div class="cp-performance-motor__img cp-performance-motor__img--<?php echo $i; ?> cp-performance-motor__tab--pc" tabindex="0">
                     <img class="cp-performance-motor__img-img" data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt="<?php echo $child->props['image_alt'] ?>"/>
                  </div>
                  <?php } ?>
               </div>
               <?php endforeach; ?>
            </div>
            <div class="cp-performance-motor__text-wrap cp-performance-motor__tab" tabindex="0">
                  <div class="cp-performance-motor__title">
                     <span class="display-pc"><?php echo $props['sub_title'] ?></span>
                     <span class="display-mo"><?php echo $props['sub_title'] ?></span>
                  </div>
               <div class="cp-performance-motor__text-inr">
                    <?php for($i=1; $i<=5; $i++): ?>
                        <div class="cp-performance-motor__sub-wrap">
                           <div class="cp-performance-motor__sub"><?php echo $props['spec_details_' . $i . '_name'] ?></div>
                           <div class="cp-performance-motor__text"><?php echo $props['spec_details_' . $i . '_value'] ?></div>
                           <div class="cp-performance-motor__rpm"><?php echo $props['spec_details_' . $i . '_unit'] ?></div>
                        </div>
                  <?php endfor; ?>
               </div>
               <p class="cp-performance-motor__desc"><span class="display-pc"><?php echo $props['description'] ?></span><span class="display-mo"><?php echo $props['description'] ?></span></p>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
