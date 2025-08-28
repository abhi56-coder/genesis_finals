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

<div class="silhouette-img-text-v2 parbase">
   <div>
      <section class="cp-silhouette-img-text-v2" tabindex="0">
         <div class="cp-silhouette-img-text-v2__inner">
            <div class="cp-silhouette-img-text-v2__canvas-wrap">
               <div class="cp-silhouette-img-text-v2__request">
                  <div class="cp-silhouette-img-text-v2__frames js-picture">
                  <?php foreach ($children as $i => $child) : ?>
                     <div class="cp-silhouette-img-text-v2__frames-img" data-media="(min-width: 1024px)" data-srcset="/<?php echo ltrim($child->props['image'], '/') ?>" alt="<?php echo $child->props['image_alt'] ?>"></div>
                  <?php endforeach ?>
                  </div>
                  <div class="cp-silhouette-img-text-v2__frames js-picture">
                  <?php foreach ($children as $i => $child) : 
                        $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
                        $imagePath = JPATH_ROOT . '/' . ltrim($imageSmall, '/');

                        if (file_exists($imagePath)) :
                     ?>
                     <div class="cp-silhouette-img-text-v2__frames-img-mo" data-media="(max-width: 1023px)" data-srcset="/<?php echo ltrim($imageSmall, '/') ?>" alt="<?php echo $child->props['image_alt'] ?>"></div>
                  <?php 
                        endif;
                     endforeach ?>
                  </div>
                  <canvas class="cp-silhouette-img-text-v2__canvas">
                     The front silhouette of Storr Green GV80 is shown against a dark background, then the background becomes brighter and zooms out to reveal the entire front.
                  </canvas>
               </div>
            </div>
            <div class="cp-silhouette-img-text-v2__dimmed"></div>
         </div>
         <div class="cp-silhouette-img-text-v2__headline">
            <div class="cp-silhouette-img-text-v2__headline-inner">
               <h2 class="cm-section-title__title cp-silhouette-img-text-v2__headline-title is-mo" tabindex="0">
                  <?php echo $props['headline_title'] ?>
               </h2>
               <h2 class="cm-section-title__title cp-silhouette-img-text-v2__headline-title is-pc" tabindex="0">
                  <?php echo $props['headline_title'] ?>
               </h2>
            </div>
         </div>
         <div class="cp-silhouette-img-text-v2__info">
            <div class="cp-silhouette-img-text-v2__info-wrap">
               <div class="cp-silhouette-img-text-v2__info-inr is-mo" tabindex="0">
                  <span class="cp-silhouette-img-text-v2__title"><?php echo $props['title'] ?></span>
                  <span class="cp-silhouette-img-text-v2__desc">* <?php echo $props['title'] ?></span>
               </div>
               <div class="cp-silhouette-img-text-v2__info-inr is-pc" tabindex="0">
                  <span class="cp-silhouette-img-text-v2__title"><?php echo $props['title'] ?></span>
                  <span class="cp-silhouette-img-text-v2__desc"><?php echo $props['description'] ?></span>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
