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
<div class="bar-tab-image-video parbase">
   <div>
      <section class="cp-bar-tabs-img-video" data-page-navi-anchor-con="Space" aria-labelledby="Space" tabindex="0">
         <div class="cp-bar-tabs-img-video__inner">
            <div class="cp-bar-tabs-img-video__headline-wrap">
               <div class="cp-bar-tabs-img-video__headline cm-section-title">
                  <div class="cp-bar-tabs-img-video__headline-inr" tabindex="0">
                     <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
                     <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?></h2>
                     <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
                     <p class="cp-bar-tabs-img-video__desc"><?php echo $props['description'] ?></p>
                  </div>
               </div>
            </div>
            <div class="cp-bar-tabs-img-video__text-wrap is-pc">
                <?php foreach ($children as $child) { ?>
               <div class="cp-bar-tabs-img-video__info is-pc">
                  <div class="cp-bar-tabs-img-video__info-inr" tabindex="0">
                     <span class="cp-bar-tabs-img-video__title"><?php echo $child->props['title'] ?></span>
                     <span class="cp-bar-tabs-img-video__desc"><?php echo $child->props['content'] ?></span>
                  </div>
               </div>
              <?php } ?> 
            </div>
            <div class="cp-bar-tabs-img-video__intro">
               <div class="cp-bar-tabs-img-video__intro-img-wrap">
                 <?php foreach ($children as $child) { 
                   $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
                  ?>
                  <div class="js-picture cp-bar-tabs-img-video__intro-img cp-bar-tabs-img-video__intro-img--0">
                     <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt=""/>
                     <img data-media="(max-width: 102 3px)" data-lazy-srcset="<?php echo URI::root().$imageSmall ?>" src="" alt=""/>
                  </div>
                   <?php } ?> 
                 
               </div>
               <div class="cp-bar-tabs-img-video__text-wrap is-mo">
                <?php foreach ($children as $child) { ?>
                  <div class="cp-bar-tabs-img-video__info is-mo">

                     <div class="cp-bar-tabs-img-video__info-inr" tabindex="0">
                        <span class="cp-bar-tabs-img-video__title"><?php echo $child->props['title'] ?></span>
                        <span class="cp-bar-tabs-img-video__desc"><?php echo $child->props['content'] ?></span>
                     </div>
                  </div>
                  <?php } ?> 
               </div>
            </div>
         </div>
      </section>
      <div class="cm-layer cm-layer-mix cm-layer-mix--default cp-modal-storage-tab" id="modal-storage-var-tab-p2175283929266360a986d0-7f0f-460a-a2b5-876ebc065acc-1" tabindex="0">
         <span class="cm-layer__dimmed"></span>
         <div class="cm-layer__body">
            <div class="cm-layer__wrapper" role="dialog">
               <div class="cm-layer__content">
                  <div class="cp-modal-storage-tab__wrap">
                     <div class="cp-modal-storage-tab__box is-first-active">
                        <div class="cp-modal-storage-tab__tab-wrap" data-underbar-mo="57" data-underbar-pc="71" style="--tabUnderbarWidth: 0; --offsetLeft: 0;">
                        </div>
                     </div>
                     <div class="cp-modal-storage-tab__desc-box">
                        <p class="cp-modal-storage-tab__desc"></p>
                     </div>
                  </div>
               </div>
               <div class="cm-layer-mix__close-wrap">
                  <button type="button" class="js-layer-closer">
                  <span class="blind">Close popup</span>
                  </button>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<?= $el->end() ?>
