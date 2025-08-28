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
<div class="exterior-design-v5 parbase">
   <div id="Exterior" class="    type-light">
      <section class="cp-exterior-design-360-v5" data-component-id="p21752839276142aa08a800-9565-4f93-ba66-25f00c234d49-1" data-page-navi-anchor-con="Exterior" aria-labelledby="Exterior" tabindex="0">
         <div class="cp-exterior-design-360-v5__inner section-mobile scroll-snap expand-duration" data-exterior-type="B">
            <div class="cp-exterior-design-360-v5__headline" tabindex="0">
               <div class="cm-section-title" data-start-frame="-1" data-end-frame="3">
                  <div class="cm-section-title__subtitle">
                     Exterior Design
                  </div>
                  <h1 class="cm-section-title__title">
                     An Elegant Yet <br />Dynamic Silhouette
                  </h1>
               </div>
               <div class="cp-exterior-design-360-v5__description-list cm-section-desc">
                  <div data-position-index="0" data-appear-index="1" data-disappear-index="1" class="cp-exterior-design-360-v5__description cm-section-desc__text" data-frame-alt="The front view of the Electrified GV70 in Ceres blue exterior color is visible." data-frame-index="1">
                     <span style="color: rgb(0,0,0);">EV-Exclusive G-MATRIX Pattern Crest Grille </span>The more refined headlamps with Micro Lens Array (MLA) technology, along with the crest grille and intake grille featuring G-Matrix cell structure found only on electric vehicles, complete the elegance of the Electrified GV70's front design.
                  </div>
                  <div data-position-index="0" data-appear-index="2" data-disappear-index="2" class="cp-exterior-design-360-v5__description cm-section-desc__text" data-frame-alt="The side view and wheel of the Electrified GV70 in Ceres blue exterior color is visible." data-frame-index="2">
                     <span style="color: rgb(0,0,0);">20-inch EV-Specific wheels </span>Designed exclusively for electric vehicles, these newly developed 20-inch wheels are optimized for superior driving performance. They perfectly complement the vehicle's side profile, striking a balance between style and functionality.
                  </div>
                  <div data-position-index="0" data-appear-index="3" data-disappear-index="3" class="cp-exterior-design-360-v5__description cm-section-desc__text" data-frame-alt="The rear view of the Electrified GV70 in Ceres blue exterior color is visible." data-frame-index="3">
                     <span style="color: rgb(0,0,0);">Rear Bumper </span>The rear bumper sports a double row of chrome garnish at the bottom, mirroring the design language from the front. The minimalist, ornamentation-free bumper reinforces the modern, eco-friendly character of the Electrified GV70, further accentuating its distinctive image.
                  </div>
               </div>
            </div>
            <div class="cp-exterior-design-360-v5__canvas-wrap">
               <div class="cp-exterior-design-360-v5__request" data-dir-path-mobile="<?php echo $props['360_images_path_mobile'] ?>" data-file-name-mobile="genesis-ww-electrified-gv70" data-extension-mobile="jpg" data-file-max-mobile="4">
                  <canvas class="cp-exterior-design-360-v5__canvas canvas-mobile" width="1920" height="3840" aria-hidden="true">
                     EV GV70 rotates 360 degrees.
                  </canvas>
                  <div class="sr-only">The Ceres blue exterior of the Electrified GV70 shown from the front, side, and rear.</div>
               </div>
            </div>
         </div>
         <div class="cp-exterior-design-360-v5__inner section-pc  expand-duration" data-exterior-type="A">
            <div class="cp-exterior-design-360-v5__headline" tabindex="0">
               <div class="cm-section-title" data-start-frame="-10" data-end-frame="3">
                  <div class="cm-section-title__subtitle"><?php echo $props['sub_title']; ?></div>
                  <h1 class="cm-section-title__title">
                     <?php echo $props['title']; ?>
                  </h1>
               </div>
               <div class="cp-exterior-design-360-v5__description-list cm-section-desc">
               <?php foreach ($children as $child) { ?>   
                  <div data-position-index="0" data-appear-index="<?php echo $child->props['data_appear_index']; ?>" data-disappear-index="<?php echo $child->props['data_disappear_index']; ?>" class="cp-exterior-design-360-v5__description cm-section-desc__text" data-end-frame="<?php echo $child->props['data_end_frame']; ?>" data-start-frame="<?php echo $child->props['data_start_frame']; ?>">
                     <?php echo $child->props['content']; ?>
                  </div>
               <?php } ?>   
               </div>
            </div>
            <div class="cp-exterior-design-360-v5__canvas-wrap">
               <div class="cp-exterior-design-360-v5__request" data-dir-path="<?php echo $props['360_images_path'] ?>" data-file-name="<?php echo $props['360_images_file_name'] ?>" data-extension="jpg" data-file-max="211">
                  <canvas class="cp-exterior-design-360-v5__canvas canvas-pc" width="3840" height="1920" aria-hidden="true">
                     EV GV70 rotates 360 degrees.
                  </canvas>
                  <div class="sr-only">The Ceres blue exterior of the Electrified GV70 shown from the front, side, and rear.</div>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
