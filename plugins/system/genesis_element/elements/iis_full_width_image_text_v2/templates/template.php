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
//     print_r($children);
// echo "</pre>";    

?>

<?= $el($props, $attrs) ?>
<div class="full-width-image-text-v2 parbase">
   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-full-width-image-text-v2" data-component-id="p217522210140263e01e225-2b78-40a9-b4d0-e25b3fc52bb0-1">
         <div class="cp-full-width-image-text-v2__inner">
            <div class="cp-full-width-image-text-v2__cover transition">
               
            <?php foreach ($children as $child) { 
                  $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
                ?>
               <div class="cp-full-width-image-text-v2__content" data-delay-time="0" tabindex="0">
                  <div class="cp-full-width-image-text-v2__media">
                     <div class="cp-full-width-image-text-v2__image js-picture">
                        <img data-media="(max-width: 1023px)" data-srcset="<?php echo   URI::root().$imageSmall ?>"  alt="<?php echo $child->props['image_alt'] ?>"/>
                        <img data-media="(min-width: 1024px)" data-srcset="<?php echo  URI::root().$child->props['image'] ?>" alt="<?php echo $child->props['image_alt'] ?>"/>
                     </div>
                  </div>
                  <div class="cp-full-width-image-text-v2__headline" data-headline-divide-pc="3" data-headline-divide-mo="3">
                     <div class="cp-full-width-image-text-v2__headline-col--0"></div>
                     <div class="cm-section-title">
                        <?php echo $child->props['title']??'' ?>
                     </div>
                     <div class="cp-full-width-image-text-v2__headline-col--1"></div>
                     <div class="cm-section-desc">
                        <div class="cm-section-desc__text is-mo">
                            <?php echo $child->props['content'] ?>
                        </div>
                        <div class="cm-section-desc__text is-pc">
                           <?php echo $child->props['content'] ?>
                        </div>
                     </div>
                     <div class="cp-full-width-image-text-v2__headline-col--2"></div>
                     <div class="cp-full-width-image-text-v2__headline-col--3"></div>
                  </div>
                  <div class="cp-full-width-image-text-v2__dimm"></div>
               </div>
            <?php } ?>
               
            </div>
            <div class="cp-full-width-image-text-v2__indicator">
               <div class="cp-full-width-image-text-v2__indicator-pagination"></div>
               <div class="cp-full-width-image-text-v2__indicator-progress"></div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
