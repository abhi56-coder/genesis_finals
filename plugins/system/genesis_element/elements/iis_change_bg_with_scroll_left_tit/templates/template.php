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

<div class="change-bg-with-scroll-left-tit parbase">
   <div>
      <div class="cp-change-bg-with-scroll-left-tit">
         <div class="cp-change-bg-with-scroll-left-tit__inner">
         <?php foreach ($children as $i => $child) : 
             $imageSmall = str_replace('-large.', '-small.', $child->props['image']); ?>
            <div class="cp-change-bg-with-scroll-left-tit__box" tabindex="0">
               <div class="js-picture cp-change-bg-with-scroll-left-tit__img-box  is-dim">
                  <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo Uri::root().$child->props['image'] ?>"  /> 
                  <img data-media="(min-width: 0px)" data-lazy-srcset="<?php echo Uri::root().$imageSmall ?>" />
               </div>
               <div class="cp-change-bg-with-scroll-left-tit__txt-wrap">
                  <div class="cp-change-bg-with-scroll-left-tit__txt-box">
                     <strong class="cp-change-bg-with-scroll-left-tit__tit is-pc"><?php echo $child->props['title'] ?></strong>
                     <strong class="cp-change-bg-with-scroll-left-tit__tit is-mo"><?php echo $child->props['title'] ?></strong>
                     <p class="cp-change-bg-with-scroll-left-tit__desc"><?php echo $child->props['content'] ?>
                     </p>
                  </div>
               </div>
            </div>
            <?php endforeach ?>  
         </div>
      </div>
   </div>
</div>
<?= $el->end() ?>
