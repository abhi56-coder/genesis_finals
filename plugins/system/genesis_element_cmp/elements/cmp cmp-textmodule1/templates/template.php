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


<div class="cmp cmp-textmodule">
    <section data-component="full-width-image-text" class="full-width-image-text is-left " data-scroll-component="" data-initialized="">

        <section class="visual-wrapper  js-visual-wrapper" data-component="visual-wrapper" style="visibility: inherit; opacity: 1; transform: matrix(1, 0, 0, 1, 0, 0);">
            	
         		<span class="background-image" role="img" aria-label="2023 Genesis Electrified GV70 shown"> </span>
         	
            <span class="visual default" style="background-image: url(<?php echo $props['image']?>); background-position: center center;"></span>
            <span class="visual large" style="background-image: url(<?php echo $props['image']?>); background-position: center center;"></span>
            <span class="visual full" style="background-image: url(<?php echo $props['image']?>); background-position: center center;"></span>
        </section> 
        

        <div class="content-wrapper">

            <div class="copy-wrapper">

               <h1 class="heading heading-3 title js-animation-item" style="visibility: inherit; opacity: 1; transform: matrix(1, 0, 0, 1, 0, 0);color:white;"><?php echo $props['title']?></h1>

                <h4 class="heading heading-5 subtitle js-animation-item" style="visibility: inherit; opacity: 1; transform: matrix(1, 0, 0, 1, 0, 0);">
                   <?php echo $props['meta_title']?>
                </h4>
                <div class="paragraph-wrapper js-animation-item" style="visibility: inherit; opacity: 1; transform: matrix(1, 0, 0, 1, 0, 0);">
                    <p class="copy copy-2">
                    <?php echo $props['content']?>
                       </p>
                    
                </div>
                <div class="cta-wrapper js-cta-wrapper" style="visibility: inherit; opacity: 1; transform: matrix(1, 0, 0, 1, 0, 0);">
                    
                    
                </div>
            </div>
        </div>
    <div class="block-debug-label">full-width-image-text</div></section>


    

</div>

    <?php ?>

</div>
