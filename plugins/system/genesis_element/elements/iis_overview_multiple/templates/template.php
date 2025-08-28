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
<?php $imageSmall = str_replace('-large.', '-small.', $props['image']); ?>
<div class="overview-multiple parbase">
   <div>
      <div class="cp-overview-multiple">
         <div class="cp-overview-multiple__cover">
            <div class="cp-overview-multiple__inner">
               <div class="js-picture cp-overview-multiple__bg">
                  <img class="cp-overview-multiple__bg-img cp-overview-multiple__bg-img--pc" data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$props['image']; ?>"  alt="<?php echo $props['image_alt'] ?>"/>
                  <img class="cp-overview-multiple__bg-img cp-overview-multiple__bg-img--mo" data-media="(min-width: 0)" data-srcset="<?php echo URI::root().$imageSmall; ?>"  alt="<?php echo $props['image_alt'] ?>"/>
               </div>
               <div class="cp-overview-multiple__dimmed"></div>
               <div class="cp-overview-multiple__content">
                  <div class="cp-overview-multiple__content-inner">
                     <div class="cp-overview-multiple__content-box cp-overview-multiple__content-box--1">
                        <strong class="cp-overview-multiple__title" tabindex="0">
                        <span class="is-pc"><?php echo $props['title'] ?></span>
                        <span class="is-mo"><?php echo $props['title'] ?></span>
                        </strong>
                     </div>
                     <div class="cp-overview-multiple__content-box cp-overview-multiple__content-box--2" tabindex="0">
                        <p class="cp-overview-multiple__desc is-pc"><?php echo $props['description'] ?></p>
                        <p class="cp-overview-multiple__desc is-mo"><?php echo $props['description'] ?></p>
                        <p class="cp-overview-multiple__sub-desc"><?php echo $props['sub_description'] ?></p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="cp-overview-multiple__wrap">
         <?php foreach ($children as $i => $child) : 
                $imageSmall = str_replace('-large.', '-small.', $child->props['image']);
            ?>

            <div class="js-picture cp-overview-multiple__content cp-overview-multiple__content--image">
               <div class="js-picture cp-overview-multiple__image">
                  <img class="cp-overview-multiple__bg-img cp-overview-multiple__bg-img--pc" data-media="(min-width: 1024px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>"  alt="<?php echo $child->props['image_alt'] ?>"/>
                  <img class="cp-overview-multiple__bg-img cp-overview-multiple__bg-img--mo" data-media="(min-width: 0)" data-srcset="<?php echo URI::root().$imageSmall ?>"  alt="<?php echo $child->props['image_alt'] ?>"/>
               </div>
               <div class="cp-overview-multiple__content-inner">
                  <div class="cp-overview-multiple__content-box">
                     <div class="cp-overview-multiple__title cp-overview-multiple__title-small" tabindex="0"><?php echo $child->props['title'] ?></div>
                  </div>
               </div>
            </div>
            <?php endforeach ?>  
         </div>
      </div>
   </div>
</div>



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


<?php /*
    <?php if($props['is_quote']){ ?>
            <div class="full-width-image-quote parbase"><div class=" <?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>  type-<?php echo ($props['box_style'] ? $props['box_style'] : 'dark') ?>">
    
                <!-- component -->
                <div class="cp-text-quote">
                    <div class="cp-text-quote__inner">
                        <div class="cp-text-quote__img">
                            <div class="js-picture js-animate-picture">
                                <div class="js-img-bg" data-media="(min-width: 768px)" data-srcset="<?php echo URI::root().$props['image']; ?>"></div>
                                <div class="js-img-bg" data-media="(min-width: 0px)" data-srcset="<?php echo URI::root().$props['image']; ?>"></div>
                            </div>
                        </div>
                        <div class="cp-text-quote__content">
                            <div class="cp-text-quote__content-inner">
                                <div class="cp-text-quote__eyebrow js-animate">
                                    <p class="el-eyebrow"><?php echo $props['title'] ?></p>
                                </div>
                                <div class="cp-text-quote__title js-animate">
                                    <h2 class="el-title"><span class="display-pc"><?php echo $props['meta_title'] ?></span><span class="display-mo"><?php echo $props['meta_title'] ?></span></h2>
                                </div>
                                <div class="cp-text-quote__cta js-animate">
                                    <a href="<?php echo $props['link']  ?>" class="cta-button">
                                        <span class="text"><?php echo $props['link_text']  ?></span>
            
                                    </a>                        
                                </div>
                                
                            </div>
                            
                        </div>
                    </div>
                </div>
                <!-- //component -->
            
            
            </div></div>
            
    <?php }else{ ?>



  <div class="full-width-image-text parbase"><div class=" <?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>  type-dark">
        

    <!-- component -->
    
    <div class="cp-text-module align-<?php echo ($props['box_align'] ? 'right' : 'left'); ?> align-top" data-parallax-type>
        
        <div class="cp-text-module__parallax">
            <div class="cp-text-module__parallax-wrap">
                <div class="cp-text-module__parallax-space">
                    <div class="cp-text-module__inner">
                        <div class="cp-text-module__img">
                            <div class="js-picture">
                                <div class="js-img-bg" data-media="(min-width: 768px)" data-srcset="<?php echo URI::root().$props['image']; ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif">
                                    <p class="ir">genesis-ww-design-g80-crest-grille-04-desktop-1920x960-en.jpg</p><!-- ir -->
                                </div>
                                <div class="js-img-bg" data-media="(min-width: 0px)" data-srcset="<?php echo URI::root().$props['image']; ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif">
                                    <p class="ir">genesis-ww-design-g80-crest-grille-04-desktop-1920x960-en.jpg</p><!-- ir -->
                                </div>
                            </div>
                        </div>
                        <div class="cp-text-module__content">
                            <div class="cp-text-module__content-inner">
                                <div class="cp-text-module__eyebrow js-animate">
                                    <p class="el-eyebrow"><span class="display-pc"><?php echo $props['title'] ?></span><span class="display-mo"><?php echo $props['title'] ?></span></p>
                                </div>
                                <div class="cp-text-module__title js-animate ">
                                    <h2 class="el-title"><span class="display-pc"><?php echo $props['meta_title'] ?></span><span class="display-mo"><?php echo $props['meta_title'] ?></span></h2>
                                </div>
                                
                                <div class="cp-text-module__desc js-animate">
                                    <p class="el-desc"><span class="display-pc"><?php echo $props['content'] ?></span><span class="display-mo"><?php echo $props['content'] ?></span></p>
                                </div>
                                <?php if(!empty($props['link'])){ ?>
                                         <div class="cp-text-module__cta js-animate">
                                            <a href="<?php echo $props['link']  ?>" class="cta-button ">
                                                <span class="text"><?php echo $props['link_text']  ?></span>
        
                                            </a>                                    
                                        </div>
                                <?php } ?>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
    </div>
    <!-- //component -->


    

</div></div>



<?php } ?>



</div>*/?>
