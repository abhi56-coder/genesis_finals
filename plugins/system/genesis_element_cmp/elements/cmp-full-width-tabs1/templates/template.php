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
 
<div class="fsdfdsfsadfsadsad cmp cmp-full-width-tabs"><link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">

 
    <section data-component="full-width-tabs" class="full-width-tabs is-dark " data-scroll-component="" data-initialized="">
        <div class="component-wrapper">
            
            <div class="shared-visual-wrapper">
                <img src="/content/dam/genesis/us/com/image/2023/electrified-gv70/gv70ev-design/c35-tabs-interior-features/c35-design-high-def-lcd-display-my23-gv70ev-vlp-u01-854x480.jpg" class="shared-visual" alt="2023 Genesis Electrified GV70">
            </div>

            <section class="wrapper">
                   
                <section class="visual-wrapper js-visual-wrapper" style="">
                    <ul class="visual-list">
                    <?php  foreach($children as $key=>$child) :?>
                        <li class="tab-visuals js-tab-visuals <?php echo ($key==0 ? 'is-active' : '') ?>">
                            <ul class="visual-set">
                            		
         							<span class="background-image" role="img" aria-label="2023 Genesis Electrified GV70"> </span>
         						
                                <li class="visual medium" style="background-image: url(<?php echo $child->props['image']?>); background-position: center center"></li>
                                <li class="visual large" style="background-image: url(<?php echo $child->props['image']?>); background-position: center center"></li>
                        
                            </ul>
                        </li>
                        <?php endforeach ?>
                    </ul>
               <?php //endforeach ?>
                </section>
                 
                <section class="content-wrapper js-content-wrapper">
                    <div class="content-container js-content-container">
                   <?php //foreach($children as $child) :?>
                        <header class="overlay-header">
                            <button class="close-button js-close-overlay" aria-label="Close Modal">

                                <span data-component="icon" class="icon " data-icon="cross"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path transform="rotate(-45 12 12)" d="M0.43 10.84H23.57V13.15H0.43z"></path><path transform="rotate(-45 12 12)" d="M10.84 0.43H13.15V23.57H10.84z"></path><g><path fill="none" d="M0 0H24V24H0z"></path></g></svg></span>
                            </button>
                        </header>
                         
                        <section class="tab-content-wrapper js-tab-content-wrapper" style="">
                            <div class="js-slider" style="visibility: visible; opacity: 1; width: 1262.95px; transform: matrix(1, 0, 0, 1, 0, 0);">
                             
                            <?php foreach($children as $child) :?>
                            <div class="carousel-list list-item js-list-carousel" style="opacity: 1; width: 420.983px; visibility: inherit; transform: matrix(1, 0, 0, 1, 0, 0);">
                            
                                    <img src="<?php echo $child->props['image']?>" class="visual" alt="2023 Genesis Electrified GV70">

                                    <h4 class="heading heading-4 heading-4-new title <?php echo ($key==0 ? 'is-active' : '') ?>">
                                      
                                    <?php echo $child->props['title']?> 
                                      
                                    </h4>
                                    <p class="copy copy-new copy-2 copy-2-new">
                                      <?php echo $child->props['content']?>
                                    </p>

                                    <a data-component="cta-link" class="" target="_self">
                                        <span class="cta-link-copy"></span>
                                        <span class="cta-link-line"></span>
                                    </a>

                                </div>
                                 <?php endforeach ?> 
                            </div>
                        </section>
                    </div>
                </section>
                               <?php //endforeach ?>                     

                    
                <nav class="navigation-wrapper nav-wrap">
                    <div class="navigation-content-wrapper">
                    <?php //foreach($children as $child) : ?>
                        <div class="line-active-indicator js-line-active-indicator" style="">
                            <span class="line js-line-indicator" style="width: 231px; transform: matrix(1, 0, 0, 1, 0, 0);"></span>
                        </div>
                        <ul class="navigation-list">
                             <?php foreach($children as $child) : ?>
                            <li class="navigation-item js-tab-button is-active" style="">
                                <div class="label">
                                <?php echo $child->props['meta']?>    
                                </div>
                           </li>
                            <?php endforeach ?>          
                        </ul>
                          
                    </div>
                    
                </nav>
                  

            </section>
        </div>
    <div class="block-debug-label">full-width-tabs</div>
</section>
        

</div>
