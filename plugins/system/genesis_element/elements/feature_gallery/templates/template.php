<?php
use Joomla\CMS\Uri\Uri;
$el = $this->el('div', [

    'uk-accordion' => [
        'multiple: {multiple};',
        'collapsible: {0};' => $props['collapsible'] ? 'true' : 'false',
    ],

]);
$num_str = sprintf("%06d", mt_rand(1, 999999));
?>

<?= $el($props, $attrs) ?>
<?php /*
    <?php foreach ($children as $child) :

        $content = $this->el('div', [

            'class' => [
                'uk-accordion-content',
                'uk-margin-remove-first-child' => !$child->props['image'] || !in_array($props['image_align'], ['left', 'right']),
            ],

        ]);

    ?>
    <div class="el-item">

        <a class="el-title uk-accordion-title" href="#"><?= $child->props['title'] ?></a>

        <?= $content($props) ?>
            <?= $builder->render($child, ['element' => $props]) ?>
        <?= $content->end() ?>

    </div>
    <?php endforeach ?>*/?>
     <div class="gallery parbase"><div class="<?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>   type-<?php echo $props['box_style'] ?>">
    
    <!-- component -->
    <div class="cp-gallery gallery" data-component-id="gallery" data-check="share-GA1A">
        <div class="cp-gallery__inner">
            <div class="cp-gallery__grid">
            <?php
                foreach($children as $key=>$child):
            ?>        
                                            
                <div class="cp-gallery__item">
                    <a href="#" class="item-link js-layer-opener" data-layer-target="#gallery<?php echo $num_str ?>" data-swiper-index="<?php echo $key; ?>">
                        <span class="blind">Mint Concept</span>
                        <div class="gallery-img" style="background-image:url('<?php echo URI::root().$child->props['image'] ?>')">
                            <p class="ir">genesis-ww-concept-car-mint-concept-21-desktop-mobile-1600x1200-en</p><!-- ir -->
                        </div>
                    </a>
                </div>
                <?php 
                 endforeach;
            ?>
            
            
         
            
            </div>
        </div>

        <!-- layer -->
        <div class="cm-layer js-close-focus" id="gallery<?php echo $num_str ?>">
            <span class="cm-layer__dimmed"></span>
            <div class="cm-layer__body">
                <div class="cm-layer__wrapper" role="dialog">
                    <div class="cm-layer__content">
                        <div class="cp-gallery__slider">
                            <div class="swiper-container hiveSwiper-container">
                                <div class="swiper-wrapper">
                                     <?php  foreach($children as $key=>$child): ?>
                                    <div class="swiper-slide">
                                        <div class="slide-inner">
                                            <!-- [D] 슬라이드 이미지 & 다운로드 url 적용 -->
                                            <div class="slide-image" style="background-image:url('<?php echo URI::root().$child->props['light_image'] ?>')" data-download-url="<?php echo URI::root().$child->props['light_image'] ?>"></div>
                                            <div class="fold-text-wrap">
                                               
                                                <div class="fold-text-inner">

                                                    
                                                    <strong class="fold-text-title"><?php echo $child->props['title'] ?></strong>

                                                    
                                                </div>
                                            </div>
                                           
                                            
                                        </div>
                                    </div>
                                    
                                   
                                   <?php endforeach; ?>
                                   
                                
                                    
                                
                                   
                                <!-- [F] active : .is-active 추가 
                                Mobile용 share UI -->
                                <div class="cm-share js-share">
                                    <div class="cm-share__dimmed"></div>
                                    <div class="cm-share__link">
                                        <button type="button" class="btn-share">
                                            <span class="js-svg-icon" data-icon="svg-share"></span>
                                            <span class="blind">Expand share menu</span>
                                        </button>
                                        <button type="button" class="btn-close">
                                            <span class="js-svg-icon" data-icon="svg-cross"></span>
                                            <span class="blind">Collapse share menu</span>
                                        </button>
                                        <div class="cm-share__layer">
                                            <ul>
                                                <li class="share-item">
                                                    <a href="#" class="share-item-link" data-link-text="_Facebook">
                                                        <span class="js-svg-icon" data-icon="svg-facebook"></span>
                                                        <span class="blind">Facebook</span>
                                                    </a>
                                                </li>
                                                <li class="share-item">
                                                    <a href="#" class="share-item-link" data-link-text="_Twitter">
                                                        <span class="js-svg-icon" data-icon="svg-twitter"></span>
                                                        <span class="blind">Twitter</span>
                                                    </a>
                                                </li>
                                                <li class="share-item">
                                                    <a href="#" class="share-item-link">
                                                        <span class="js-svg-icon" data-icon="svg-download" download></span>
                                                        <span class="blind">Download</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-pagination"></div>
                                <div class="swiper-button-prev"><button type="button"><span class="blind">Previous Slide</span></button></div>
                                <div class="swiper-button-next"><button type="button"><span class="blind">Next Slide</span></button></div>
                            </div>
                        </div>
                    </div>
                    <div class="cm-layer__close-wrap">
                        <button type="button" class="js-layer-closer">
                            <span class="js-svg-icon" data-icon="svg-cross"></span>
                            <span class="blind">Close popup</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- //layer -->
    </div>
    <!-- //component -->


    

</div></div>

    


</div>
