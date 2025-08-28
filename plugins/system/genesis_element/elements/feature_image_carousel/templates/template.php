<?php
use Joomla\CMS\Uri\Uri;
$el = $this->el('div', [

    'uk-slideshow' => $this->expr([
        'ratio: {0};' => $props['slideshow_height'] ? 'false' : $props['slideshow_ratio'],
        'minHeight: {slideshow_min_height}; {@!slideshow_height}',
        'maxHeight: {slideshow_max_height}; {@!slideshow_height}',
        'animation: {slideshow_animation};',
        'velocity: {slideshow_velocity};',
        'autoplay: {slideshow_autoplay}; [pauseOnHover: false; {!slideshow_autoplay_pause}; ] [autoplayInterval: {slideshow_autoplay_interval}000;]',
    ], $props) ?: true,

]);

// Container
$container = $this->el('div', [

    'class' => [
        'uk-position-relative',
        'uk-visible-toggle {@slidenav} {@slidenav_hover}',
    ],

    'tabindex' => ['-1 {@slidenav} {@slidenav_hover}'],

]);

// Box decoration
$decoration = $this->el('div', [

    'class' => [
        'uk-box-shadow-bottom uk-display-block {@slideshow_box_decoration: shadow}',
        'tm-mask-default {@slideshow_box_decoration: mask}',
        'tm-box-decoration-{slideshow_box_decoration: default|primary|secondary}',
        'tm-box-decoration-inverse {@slideshow_box_decoration_inverse} {@slideshow_box_decoration: default|primary|secondary}',
    ],

]);

// Items
$items = $this->el('ul', [

    'class' => [
        'uk-slideshow-items',
        'uk-box-shadow-{slideshow_box_shadow}',
    ],

    'uk-height-viewport' => $props['slideshow_height'] ? [
        'offset-top: true;',
        'minHeight: {slideshow_min_height};',
        'offset-bottom: 20; {@slideshow_height: percent}',
        'offset-bottom: !.uk-section +; {@slideshow_height: section}',
    ] : false,

]);

?>

<?= $el($props, $attrs) ?>

<?php if($props['is_home']){ ?>

     <div class="main-hero parbase"><div class="  <?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>   type-dark">
    
    <div class="cp-main-hero" data-global-text='{
        "Play" : "Play",
        "Pause" : "Pause"
    }'>
        <div class="cp-main-hero__inner">
            <div class="cp-main-hero__wrap">
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                    <?php foreach ($children as $i => $child) : ?>
                    
                        <div class="swiper-slide" data-swiper-autoplay="7000">
                            <div class="swiper-slide-inner">
                                <div class="swiper-slide-media"> 
                                    <!-- [D] case 1 : image -->
                                    <div class="swiper-slide-media__img js-picture">
                                        <div class="js-img-bg" data-media="(min-width: 768px)" data-srcset="<?php echo Uri::root().$child->props['image'] ?>">
                                            <p class="ir"></p>
                                        </div>
                                        <div class="js-img-bg" data-media="(min-width: 0px)" data-srcset="<?php echo Uri::root().$child->props['image'] ?>">
                                            <p class="ir"></p>
                                        </div>
                                    </div>
                                    <!-- [D] case 2 : video -->
                                    
                                    
                                    <!-- CTA -->
                                    <div class="swiper-slide-text">
                                        <h3 class="swiper-slide-text__eyebrow"><span class="display-pc"><?php echo $child->props['title'] ?></span><span class="display-mo"><?php echo $child->props['title'] ?></span></h3>
                                        <h2 class="swiper-slide-text__title"><?php echo $child->props['meta'] ?></h2>
                                        <p class="swiper-slide-text__desc"><span class="display-pc"><?php echo $child->props['content'] ?></span><span class="display-mo"><?php echo $child->props['content'] ?></span></p>
                                    </div>
                                    <?php if($child->props['link']){ ?>
                                    <div class="swiper-slide-cta">
                                        <div class="cp-general-cta__cta-wrap">
                                            <a href="<?php echo $child->props['link']?>" class="cm-btn-more cp-general-cta__cta-item type-white is-default" title="<?php echo $child->props['link_text']  ?>" data-load="true">
                                                <span><?php echo $child->props['link_text']  ?></span>
                                            </a>
                                        </div>
                                    </div>
                                    <?php } ?>
                                    
                                </div><!-- // .swiper-slide-media -->
                            </div><!-- // .swiper-slide-inner -->
                        </div><!-- // .swiper-slide -->
                        
                        <?php endforeach ?>
                    </div>
                    
                    <!-- swiper controller -->
                    <div class="swiper-interface">
                        <div class="swiper-pagination"></div>
                        <div class="swiper-control">
                            <button type="button" class="btn-controls is-play">
                                <span class="blind">Play</span>
                            </button>
                        </div>
                    </div>  
                    <div class="swiper-timer" style="display: none"><div class="slick-timer-inner"></div></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>            
                                        
            </div>            
        </div>
    </div>           
        
        
            
                            
                            
                            
                            
                            
                            
                            
               
</div></div>

<?php }else{ ?>
    

    <div class="image-carousel parbase"><div class="  <?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>  type-dark">
    
    <!-- component -->
 
    <div class="cp-feature-carousel" data-global-text="{
        &#34;Play&#34; : &#34;Play&#34;,
        &#34;Pause&#34; : &#34;Pause&#34;
    }">
        <div class="cp-feature-carousel__inner image_carousel_copy" data-component-id="image_carousel_copy" data-check="share-CI1A">
            <div class="cp-feature-carousel__wrap">
                <div class="swiper-container">
                    <div class="slide-bg"></div>
                    <div class="swiper-wrapper">
                         <?php foreach ($children as $i => $child) : ?>
                            <div class="swiper-slide">
                                <div class="slide-inner">
                                    <input type="hidden" name="carousel-title" value="The new Genesis G70 Exterior"/>
                                    
                                    <div class="js-picture">
    	                                <div class="js-img-bg slide-image" data-media="(min-width: 768px)" data-srcset="<?php echo Uri::root().$child->props['image'] ?>" data-download-url="<?php echo $child->props['image'] ?>">
    	                                   <p class="ir"></p><!-- ir -->
    	                                </div>
    	                                <div class="js-img-bg slide-image" data-media="(min-width: 0px)" data-srcset="<?php echo Uri::root().$child->props['image'] ?>" data-download-url="/content/dam/genesis-p2/worldwide/assets/models/the-new-g70/highlight/genesis-kr-highlight-g70-image-carousel-1-mobile-750x420-ko.jpg">
    	                                   <p class="ir"></p><!-- ir -->
    	                                </div>
                                    </div>
                                    <div class="fold-text-wrap">
                                       
                                        <div class="fold-text-inner">
                                            
                                            <strong class="fold-text-title"><?php echo $child->props['title'] ?></strong>
                                            
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <?php endforeach ?>
                     
                    
                    </div>
                </div>
                <div class="swiper-interface">
                    <div class="swiper-pagination"></div>
           
                    <div class="swiper-control">
                     
                        <button type="button" class="btn-controls is-play"><span class="blind">Play</span></button>
                    </div>
                </div>
                <!-- [D] autoplay 가 아닐경우 swiper-timer 태그 삭제  -->
                <div class="swiper-timer" style="display:none"><div class="slick-timer-inner"></div></div>
                <div class="swiper-button-prev"><button type="button"><span class="blind">Previous Slide</span></button></div>
                <div class="swiper-button-next"><button type="button"><span class="blind">Next Slide</span></button></div>
            </div>
        
           
        </div>
    </div>
    <!-- //component -->


    

</div></div>

<?php } ?>

</div>
