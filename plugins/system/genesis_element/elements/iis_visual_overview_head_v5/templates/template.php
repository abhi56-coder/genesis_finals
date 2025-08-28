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
<div class="visual-overview-head-v5 parbase">
   <div>
      <section class="cp-visual-overview-head-v5" data-component-id="p217530844873329dd5ee49-00cb-43c3-a374-6d741e8be891-1" tabindex="0">
         <div class="cp-visual-overview-head-v5__inner">
            <div class="cp-visual-overview-head-v5__media">
               <div class="cp-visual-overview-head-v5__video">
                  <video muted playsinline preload="none" aria-label="" class="is-mo" poster="" loop>
                     <source src="<?php echo URI::root().$props['video'] ?>" type="video/mp4"/>
                  </video>
                  <video muted playsinline loop preload="none" aria-label="" class="is-pc" poster="">
                     <source src="<?php echo URI::root().$props['video'] ?>" type="video/mp4"/>
                  </video>
                  <button class="cp-visual-overview-head-v5__toggle-btn cm-replay-btn--toggle">
                     <svg class="cp-circle-progressbar" viewBox="0 0 42 42" fill="none">
                        <circle class="cp-circle-progressbar__bg" cx="20" cy="20" r="19" stroke-width="2" stroke="rgba(255, 255, 255, 0.4)"></circle>
                        <circle class="cp-circle-progressbar__time" cx="20" cy="20" r="19" stroke-width="2" stroke="#fff"></circle>
                     </svg>
                  </button>
               </div>
            </div>
            <div class="cp-visual-overview-head-v5__headline" data-headline-divide-pc="0" data-headline-divide-mo="0">
               <div class="cm-section-title">
                  <div class="cm-section-title__subtitle">
                     <div class="is-mo"><?php echo $props['sub_title'] ?></div>
                     <div class="is-pc"><?php echo $props['sub_title'] ?></div>
                  </div>
                  <h3 class="cm-section-title__title">
                     <div class="is-mo"><?php echo $props['title'] ?></div>
                     <div class="is-pc"><?php echo $props['title'] ?></div>
                  </h3>
               </div>
               <div class="cp-visual-overview-head-v5__headline-col--1"></div>
               <div class="cm-section-desc">
                  <div class="cm-section-desc__text is-mo">
                     <?php echo $props['content'] ?>
                  </div>
                  <div class="cm-section-desc__text is-pc">
                     <?php echo $props['content'] ?>
                  </div>
               </div>
               <div class="cp-visual-overview-head-v5__headline-col--2"></div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
