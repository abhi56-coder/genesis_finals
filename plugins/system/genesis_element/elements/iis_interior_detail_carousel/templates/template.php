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
<div class="interior-detail-carousel parbase">
   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <div class="cp-interior-detail-carousel  type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
         <div class="cp-interior-detail-carousel__inner">
            <div class="cm-swiper-cards cp-interior-detail-carousel__swiper swiper is-mo">
               <div class="swiper-wrapper cm-swiper-cards__items">
               <?php foreach ($children as $i => $child) : 
                   $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
                ?>
                  
                  <div class="swiper-slide cm-swiper-cards__item" tabindex="0">
                     <div class="js-picture cm-swiper-cards__card">
                        <img class="cp-interior-detail-carousel__img cp-interior-detail-carousel__img-mo" data-media="(max-width: 1023px)" 
                            data-lazy-srcset="<?php echo URI::root().$imageSmall ?>"  alt="Parts of the real wood trim."/>
                     </div>
                     <div class="cm-swiper-cards__desc-wrap">
                        <div class="cm-swiper-cards__desc-inr">
                           <span class="cm-swiper-cards__title"><?php echo $child->props['title'] ?> </span>
                           <span class="cm-swiper-cards__desc"><?php echo $child->props['content'] ?></span>
                        </div>
                     </div>
                  </div>
                  <?php endforeach ?>
                  
               </div>
            </div>
            <div class="cp-interior-detail-carousel__container is-pc">
            <?php foreach ($children as $i => $child) : ?>
               <div class="cp-interior-detail-carousel__item" tabindex="0">
                  <div class="js-picture cp-interior-detail-carousel__img-box" data-load="true">
                     <img class="cp-interior-detail-carousel__img cp-interior-detail-carousel__img-pc" data-media="(min-width: 1024px)" 
                        data-lazy-srcset="<?php echo URI::root().$child->props['image'] ?>"  alt="A view of the crash pad and garnishes."/>
                  </div>
                  <div class="cp-interior-detail-carousel__text-wrap">
                     <span class="cp-interior-detail-carousel__title"><?php echo $child->props['title'] ?> </span>
                     <span class="cp-interior-detail-carousel__desc"><?php echo $child->props['content'] ?></span>
                  </div>
               </div>
               <?php endforeach ?>  
               
               
            </div>
         </div>
      </div>
   </div>
</div>
<?= $el->end() ?>
