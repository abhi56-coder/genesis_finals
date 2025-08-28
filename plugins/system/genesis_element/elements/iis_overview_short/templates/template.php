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
<div class="overview-short parbase">
<div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
   <div class="cp-overview-short">
      <div class="cp-overview-short__cover">
         <div class="cp-overview-short__inner">
            <div class="js-picture cp-overview-short__bg">
                <?php $imageSmall = str_replace('-large.', '-small.', $props['image']); ?>
               <img class="cp-overview-short__bg-img cp-overview-short__bg-img--pc center" data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$props['image'] ?>"  alt="<?php echo $props['image_alt'] ?>"/>
               <img class="cp-overview-short__bg-img cp-overview-short__bg-img--mo center" data-media="(min-width: 0)" data-srcset="<?php echo URI::root(). $imageSmall ?>"  alt="<?php echo $props['image_alt'] ?>"/>
            </div>
            <div class="cp-overview-short__dimmed"></div>
            <div class="cp-overview-short__content">
               <div class="cp-overview-short__content-inner">
                  <div class="cp-overview-short__content-box cp-overview-short__content-box--1">
                     <strong class="cp-overview-short__title " tabindex="0">
                     <span class="is-pc"><?php echo $props['title'] ?></span>
                     <span class="is-mo"><?php echo $props['title'] ?></span>
                     </strong>
                  </div>
                  <div class="cp-overview-short__content-box cp-overview-short__content-box--2" tabindex="0">
                     <p class="cp-overview-short__desc">
                        <span class="is-pc"><?php echo $props['content'] ?></span>
                        <span class="is-mo"><?php echo $props['content'] ?></span>
                     </p>
                     <p class="cp-overview-short__sub-desc">
                        <span class="is-pc"><?php echo $props['sub_content'] ?></span>
                        <span class="is-mo"><?php echo $props['sub_content'] ?></span>
                     </p>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
<?= $el->end() ?>
