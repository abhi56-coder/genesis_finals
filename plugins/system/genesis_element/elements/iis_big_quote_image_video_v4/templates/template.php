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

<div class="big-quote-image-video-v4 parbase">
   <div class="    type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
      <section class="cp-big-quote-image-video-v4" tabindex="0">
         <div class="cp-big-quote-image-video-v4__inner" data-scroll-snap="true">
            <div class="cp-big-quote-image-video-v4__wrap">
               
               <?php foreach ($children as $i => $child) : ?>
                        <div class="cp-big-quote-image-video-v4__media">
                            <?php if($child->props['image']) : ?>
                                <div class="cp-big-quote-image-video-v4__image js-picture">
                                    <img data-media="(max-width: 1023px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>"  alt="The GV80 Coupe Black is seen from an upper front angle, standing against a backdrop of brown tiles. "/>
                                    <img data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>"  alt="The GV80 Coupe Black is seen from an upper front angle, standing against a backdrop of brown tiles. "/>
                                </div>
                            <?php endif; ?>
                            <?php if($child->props['video']) : ?>
                                <div class="cp-big-quote-image-video-v4__video js-video">
                                    <video class="is-mo" muted autoplay loop playsinline preload="none" aria-label="As you scroll down, the screen turns black, and a scene unfolds with light descending from the upper right. ">
                                        <source src="<?php echo URI::root().$child->props['video'] ?>" type="video/mp4"/>
                                    </video>
                                    <video class="is-pc" muted autoplay loop playsinline preload="none" aria-label="As you scroll down, the screen turns black, and a scene unfolds with light descending from the upper right. ">
                                        <source src="<?php echo URI::root().$child->props['video'] ?>" type="video/mp4"/>
                                    </video>
                                </div>
                            <?php endif; ?>
                        </div>
                <?php endforeach; ?>
               
            </div>
            <div class="cp-big-quote-image-video-v4__headline headline-type-a">
               <div class="cp-big-quote-image-video-v4__eyebrow">
                  <div class="is-mo"></div>
                  <div class="is-pc"></div>
               </div>
               <h1 class="cp-big-quote-image-video-v4__title">
                  <div class="is-mo"><?php echo $props['title'] ?></div>
                  <div class="is-pc"><?php echo $props['title'] ?></div>
               </h1>
               <div class="cp-big-quote-image-video-v4__description">
                  <div class="is-mo"><?php echo $props['description'] ?></div>
                  <div class="is-pc"><?php echo $props['description'] ?></div>
               </div>
               <div class="cp-big-quote-image-video-v4__disclaimer">
               </div>
            </div>
         </div>
      </section>
   </div>
</div>
<?= $el->end() ?>
