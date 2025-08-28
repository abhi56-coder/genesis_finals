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


<?php if($props['hero_section']){ ?>
 <div class="pip-hero parbase"><div class="  <?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>  type-<?php echo $props['box_style'] ?>">
    
    <!-- component -->
    <div class="cp-pip-hero">
        <div class="cp-pip-hero__inner">
            <div class="cp-pip-hero__bg">
            
                <?php if($props['video']){ ?>
                <div class="cp-pip-hero__bg-video">
                    <div class="js-picture-video">
                        <div class="video-container" data-media="(min-width: 768px)">
                            <video muted playsinline loop preload="none" width="1" height="1">
                                <source src="<?php echo URI::root().$props['video']; ?>" type="video/mp4"/>
                            </video>
                        </div>
                        <div class="video-container" data-media="(min-width: 0px)">
                            <video muted playsinline loop preload="none" width="1" height="1">
                                <source src="<?php echo URI::root().$props['video']; ?>" type="video/mp4"/>
                            </video>
                        </div>
                    </div>
                    <div class="el-dimmed"></div>
                </div>
                
                
                <?php }if($props['image']){ ?>
                    <div class="cp-overview-hero__bg-img">
                        <div class="js-picture">
                            <div class="js-img-bg" data-media="(min-width: 768px)" data-srcset="<?php echo URI::root().$props['image']; ?>">
                                <p class="ir"></p><!-- ir -->
                            </div>
                            <div class="js-img-bg" data-media="(min-width: 0)" data-srcset="<?php echo URI::root().$props['image']; ?>">
                                <p class="ir"></p><!-- ir -->
                            </div>
                            
                        </div>                   
                        <div class="el-dimmed"></div>
                    </div>
                
                <?php } ?>
                
                
            </div>
            <div class="cp-pip-hero__content">
                <div class="cp-pip-hero__content-inner">
                
                    <div class="cp-pip-hero__content-top">
                        <div class="cp-pip-hero__eyebrow js-animate">
                            <p class="el-eyebrow"><span class="display-pc"><?php echo $props['title'] ?></span><span class="display-mo"><?php echo $props['title'] ?></span></p>
                        </div>
                        <div class="cp-pip-hero__title js-animate">
                            <h1 class="el-title"><span class="display-pc"><?php echo $props['meta_title'] ?></span><span class="display-mo"><?php echo $props['meta_title'] ?></span></h1>
                        </div>
                        <?php if($props['content']){ ?>
                        <div class="cp-pip-hero__headcopy js-animate">
                            <p class="el-headcopy"><span class="display-pc"><?php echo $props['content'] ?></span><span class="display-mo"><?php echo $props['content'] ?></span></p>
                        </div>
                        <?php 
                        }
                        ?>
                        
                    </div>
                    
                    <div class="cp-pip-hero__content-bottom">
                        <?php if($props['content_bottom']){ ?>
                        <div class="cp-pip-hero__subcopy js-animate">
                            <p class="el-subcopy"><span class="display-pc"><?php echo $props['content_bottom'] ?> </span><span class="display-mo"><?php echo $props['content_bottom'] ?> </span></p>
                        </div>
                        <?php 
                        }
                        ?>
                        <div class="cp-pip-hero__cta">
                            
                        </div>
                        <div class="cp-pip-hero__scroll-btn">
                            <button type="button" class="el-btn-arrow"><span class="blind">Scroll down</span></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- //component -->

</div></div>
<?php 

}else{
?>



<div class="usp-video-text parbase"><div class="   <?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?> type-<?php echo $props['box_style'] ?>">
    

    <!-- component -->
    <div class="cp-usp-video align-<?php echo ($props['box_align'] ? 'right' : 'left'); ?> align-top">
        <div class="cp-usp-video__inner">
            <div class="cp-usp-video__video">
                <div class="video-container js-video">
                    <video muted playsinline preload="none" aria-label="<?php echo basename($props['video']); ?>">
                        <source src="<?php echo URI::root().$props['video']; ?>" type="video/mp4"/>
                    </video>
                    <div class="video-button-play">
                        <button type="button" onclick="compoVideo('play', '\/content\/dam\/genesis\u002Dp2\/worldwide\/assets\/models\/the\u002Dnew\u002Dg70\/performance\/Performance_AWD_MSLD.mp4', 'G70');">
                            <span class="blind">Play video</span>
                        </button>
                    </div>
                    <div class="video-button-pause">
                        <button type="button" onclick="compoVideo('pause', '\/content\/dam\/genesis\u002Dp2\/worldwide\/assets\/models\/the\u002Dnew\u002Dg70\/performance\/Performance_AWD_MSLD.mp4', 'G70');">
                            <span class="blind">Pause video</span>
                        </button>
                    </div>
                    
                    
                </div>
            </div>
            <div class="cp-usp-video__dimmed"></div>
            <div class="cp-usp-video__content">
                <div class="cp-usp-video__content-inner">
                    <div class="cp-usp-video__eyebrow js-animate">
                        <p class="el-eyebrow"><?php echo $props['title'] ?></p>
                    </div>
                    <div class="cp-usp-video__title js-animate">
                        <h2 class="el-title"> <?php echo $props['meta_title'] ?></h2>
                    </div>
                    <div class="cp-usp-video__desc js-animate">
                        <p class="el-desc"><?php echo $props['content'] ?></p>
                    </div>
                    <?php if(!empty($props['link'])){ ?>
                        
                            <div class="cp-usp-video__cta js-animate">
                                <a href="<?php echo $props['link']  ?>" class="cta-button type-white">
                                    <span class="text"><?php echo $props['link_text']  ?></span>
                                  
                                </a>                        
                            </div>
                            
                         <?php } ?>    
                   
                </div>
            </div>
        </div>
    </div>
    <!-- //component -->

</div></div>
<?php 
}
?>

</div>
