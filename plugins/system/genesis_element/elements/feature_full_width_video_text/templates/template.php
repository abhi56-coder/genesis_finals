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



 <div class="full-width-video-text parbase"><div class=" <?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : 'type-space-pb7'); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>  type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
        
    <!-- component-->
    <div class="cp-video-text">
        <div class="cp-video-text__inner">
                <?php if(!empty($props['video']) or !empty($props['image'])){ ?>
                    <div class="cp-video-text__media">
                        <?php if(!empty($props['image'])){ ?>
                            <div class="cp-video-text__media-img">
                                <div class="js-picture">
                                    <img data-media="(min-width: 768px)" data-srcset="<?php echo URI::root().$props['image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif"/>
                                    <img data-media="(min-width: 0)" data-srcset="<?php echo URI::root().$props['image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif"/>
                                </div>
                            </div>
                        
                        <?php 
                        }
                        if(!empty($props['video'])){
                        ?>
                        <div class="cp-video-text__media-video">
                            <div class="video-container js-video is-play">
                                 <video muted loop playsinline preload="none">
                                    <source src="<?php echo $props['video'] ?>" type="video/mp4"/>
                                </video>
                                <div class="video-button-play">
                                    <button type="button" onclick="compoVideo('play', '\/content\/dam\/genesis\u002Dp2\/worldwide\/assets\/models\/gv80\/safety\/video\/genesis\u002Dww\u002Dsafety\u002Dgv80\u002Dsmart\u002Dcruise\u002Dcontrol\u002D08\u002Ddesktop\u002D1920x800\u002Den.mp4', 'GV80');">
                                        <span class="blind">Play video</span>
                                    </button>
                                </div>
                                <div class="video-button-pause">
                                    <button type="button" onclick="compoVideo('pause', '\/content\/dam\/genesis\u002Dp2\/worldwide\/assets\/models\/gv80\/safety\/video\/genesis\u002Dww\u002Dsafety\u002Dgv80\u002Dsmart\u002Dcruise\u002Dcontrol\u002D08\u002Ddesktop\u002D1920x800\u002Den.mp4', 'GV80');">
                                        <span class="blind">Pause video</span>
                                    </button>
                                </div>
                                
                                
                            </div>
                        </div>
                        <?php 
                        }
                        ?>
                    </div>
                <?php } ?>    
            <div class="cp-video-text__content">
                <div class="cp-video-text__eyebrow">
                    <p class="el-eyebrow"><?php echo $props['title'] ?></p>
                </div>
                <div class="cp-video-text__head">
                    <div class="cp-video-text__head-inner">
                        <h2 class="el-title"><span class="display-pc"><?php echo $props['meta_title'] ?></span><span class="display-mo"><?php echo $props['meta_title'] ?></span></h2>
                    </div>
                </div>
                <div class="cp-video-text__body">
                    <div class="cp-video-text__body-inner">
                        <p class="el-desc"><?php echo $props['content'] ?></p>
                        
                        <?php if(!empty($props['link'])){ ?>
                        
                            <a href="<?php echo $props['link']  ?>" class="cta-button" title="<?php echo $props['link_text']  ?>">
                                <span class="text"><?php echo $props['link_text']  ?></span>
   
                            </a>
                        <?php } ?>    
                                                
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- component-->
    
</div></div>







</div>
