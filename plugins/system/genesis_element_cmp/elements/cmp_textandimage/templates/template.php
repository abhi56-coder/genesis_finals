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

  <?php /*  <?php if ($props['link']) : ?>
    <?= $link($props, $image($props)) ?>
    <?php elseif ($props['image_box_decoration']) : ?>
    <?= $decoration($props, $image($props)) ?>
    <?php else : ?>
    <?= $image($props) ?>
    <?php endif ?>

    <?php if ($props['link'] && $props['link_target'] === 'modal') : ?>
    <?php // uk-flex-top is needed to make vertical margin work for IE11 ?>
    <div id="<?= $connect_id ?>" class="uk-flex-top" uk-modal>
        <div class="uk-modal-dialog uk-width-auto uk-margin-auto-vertical">
            <button class="uk-modal-close-outside" type="button" uk-close></button>
            <?= $lightbox ?>
        </div>
    </div>
    <?php endif ?>*/?>
    
    <?php if($props['is_overlay']){ ?>
    <div class="text-image-overlay parbase"><div class=" <?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : 'type-space-pb7'); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>   type-<?php echo $props['box_style'] ?>">
        

    <!-- component -->
    <div class="cp-overlay <?php echo ($props['box_align'] ? 'align-right' : 'align-left'); ?>">
        <div class="cp-overlay__inner">
            <div class="cp-overlay__img-wrap">
                <div class="cp-overlay__bg">
                    <div class="js-picture">
                        <img data-media="(min-width: 1600px)" data-srcset="<?php echo Uri::root().$props['overlay_image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" />
                        <img data-media="(min-width: 768px)" data-srcset="<?php echo Uri::root().$props['overlay_image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" />
                        <img data-media="(min-width: 0)" data-srcset="<?php echo Uri::root().$props['overlay_image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" />
                    </div>
                </div>
                <div class="cp-overlay__img">
                    <div class="js-picture">
                        <img data-media="(min-width: 768px)" data-srcset="<?php echo Uri::root().$props['image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" />
                        <img data-media="(min-width: 0)" data-srcset="<?php echo Uri::root().$props['image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif"  />
                    </div>
                </div>
            </div>
            <div class="cp-overlay__content">
                <div class="cp-overlay__eyebrow">
                    <strong class="el-eyebrow"><?php echo $props['title']  ?></strong>
                </div>
                <div class="cp-overlay__title">
                    <h2 class="el-title"><span class="display-pc"><?php echo $props['meta_title']  ?></span><span class="display-mo"><?php echo $props['meta_title']  ?></span></h2>
                </div>
                <div class="cp-overlay__desc">
                    <p class="el-desc"><?php echo $props['content']  ?></p>
                </div>
                  <?php if(!empty($props['link'])){ ?>
                <div class="cp-overlay__cta">

                    <a href="<?php echo $props['link']  ?>" class="cta-button ">
                        <span class="text"><?php echo $props['link_text']  ?></span>
                        
                    </a>

                </div>
                 <?php } ?>
            </div>
        </div>
    </div>
    <!-- //component -->

</div></div>
<?php }else{ ?>
    

	
	<div class="cmp cmp-textandimage">
	    <section data-component="text-and-image" class="text-and-image <?php echo ($props['box_align'] ? 'is-rtl ' : ''); ?>  is-<?php echo $props['box_style'] ?>" data-scroll-component="" data-initialized="">
	        <div class="content-wrapper">
    	            <div class="image-wrapper js-animation-image-container image-wrap">
    	                <section class="visual-wrapper js-visual-wrapper  " data-component="visual-wrapper">
    	                    <span class="background-image" role="img" aria-label="2023 Genesis Electrified GV70 ADVANCED AWD"> </span>
    					    <span class="visual default" style="background-image: url(<?php echo $props['image'] ?>); background-position: center center;"></span>
    				        <span class="visual full" style="background-image: url(<?php echo $props['image'] ?>); background-position: center center;"></span>
    	                </section>
    	            </div>
    	            <div class="copy-wrapper ">
    	                <h2 class="heading heading-5 title js-animation-item"><?php echo $props['title']  ?></h2>
    	                <div class="copy-inner-wrapper">
    	                    <h3 class="heading heading-4 subtitle  js-animation-item"><?php echo $props['meta_title']  ?></h3>
    	                    <p class="copy copy-2 js-animation-item"> <?php echo $props['content']  ?></p>
    	                     <div class="cta-wrapper-text">
    	                        <div class="cta-wrapper js-animation-ctas">
<?php if($props['link_text']){ ?>
    	                            <a href="<?php echo $props['link']  ?>" class="cta-button is-light  primary" title="" data-component="cta-button" data-initialized="">
    	                                <span class="cta-copy"><?php echo $props['link_text']  ?></span>
    	                            </a>
<?php } ?>
    	                        </div>
    	                     </div>
    	                </div>
    	            </div>
	        </div>
	    </section>
	
	</div>
	
	
    <?php /*
    
    
    
	<div class="text-horizontal-image parbase">
	<div class="<?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : 'type-space-pb7'); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>   type-<?php echo $props['box_style'] ?>">
        

    <!-- component -->
    <div class="direction-tween-container"><section class="cp-text-horizontal-image <?php echo ($props['box_align'] ? 'align-right' : 'align-left'); ?> ">
        <div class="cp-text-horizontal-image__content">
            <div class="cp-text-horizontal-image__visual">
				
                    <div class="js-picture " data-load="true">
                        <div class="js-img-bg is-active" data-media="(min-width: 0)" style="background-image: url(<?php echo $props['image'] ?>);">
                            <p class="ir"></p><!-- ir -->
                        </div>
                    </div>
                
                
            </div>
            <div class="cp-text-horizontal-image__text">
			
                <div class="cp-text-horizontal-image__text-inner">
                    <?php if(!empty($props['title'])){ ?>
                    <div class="cp-text-horizontal-image__eyebrow js-animate" style="opacity: 1;">
                        <p class="el-eyebrow"><?php echo $props['title']  ?> </p>
                    </div>
                    <?php 
                    }
                    ?>
                    <div class="cp-text-horizontal-image__title js-animate" style="opacity: 1;">
                        <h2 class="el-title"><span class="display-pc"><?php echo $props['meta_title']  ?></span><span class="display-mo"><?php echo $props['meta_title']  ?></span></h2>
                    </div>
                    <div class="cp-text-horizontal-image__desc js-animate" style="opacity: 1;">
                        <p class="el-desc"><?php echo $props['content']  ?></p>
                    </div>
                     <?php if(!empty($props['link'])){ ?>
                    <div class="cp-text-horizontal-image__cta js-animate">
                        <a href="<?php echo $props['link']  ?>" class="cta-button">
                            <span class="text"><?php echo $props['link_text']  ?></span>
                            
                        </a>                        
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section></div>
    <!-- //component -->

</div></div>*/?>


<?php } ?>

</div>
