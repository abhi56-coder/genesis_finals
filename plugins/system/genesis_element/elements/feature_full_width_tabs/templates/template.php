<?php
use Joomla\CMS\Uri\Uri;
$el = $this->el('div', [

    'uk-accordion' => [
        'multiple: {multiple};',
        'collapsible: {0};' => $props['collapsible'] ? 'true' : 'false',
    ],

]);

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
    
    
     <div class="full-width-tabs parbase"><div class="<?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>  type-dark">
        

    <!-- component -->
    <div class="cp-full-tabs dafault" data-global-text='{
        "Play" : "Play",
        "Pause" : "Pause"
    }'>
    
        <div class="cp-full-tabs__inner">
            <div class="cp-full-tabs__title">
                <strong class="el-title"> <?= $props['accordion_title'] ?></strong>
            </div>

            <div class="cp-full-tabs__carousel-wrapper">
                <div class="cp-full-tabs__carousel">
	                <div class="cp-full-tabs__carousel-wrap">
	                
                       <?php foreach ($children as $key=>$child) : ?>
	                    <div class="cp-full-tabs__carousel-item" data-tabtarget="<?php echo $key; ?>">
	                        
	                        <?php if($child->props['video']){ ?>
	                             <div class="video-container js-video" data-use-scrollmagic="false">
    	                            <video muted playsinline preload="none" aria-label="Forward Collison Warning">
    	                                <source src="<?php echo URI::root().$child->props['video'] ?>" type="video/mp4"/>
    	                            </video>
    	                            <!-- [F] 비디오 재생버튼 : 모바일 해상도 노출 -->
    	                            <div class="video-button-play">
    	                                <button type="button" onclick="compoVideo('play', '\/content\/dam\/genesis\u002Dp2\/worldwide\/assets\/models\/gv80\/safety\/video\/genesis\u002Dww\u002Dsafety\u002Dgv80\u002Dforward\u002Dcollision\u002Davoidance\u002Dassist\u002D04\u002Ddesktop\u002D1920x960\u002Den.mp4', 'GV80');">
    	                                    <span class="blind">Play video</span>
    	                                </button>
    	                            </div>
    	                            <div class="video-button-pause">
    	                                <button type="button" onclick="compoVideo('pause', '\/content\/dam\/genesis\u002Dp2\/worldwide\/assets\/models\/gv80\/safety\/video\/genesis\u002Dww\u002Dsafety\u002Dgv80\u002Dforward\u002Dcollision\u002Davoidance\u002Dassist\u002D04\u002Ddesktop\u002D1920x960\u002Den.mp4', 'GV80');">
    	                                    <span class="blind">Pause video</span>
    	                                </button>
    	                            </div>
    	                        </div>
	                        <?php }else{ ?>
	                        <div class="js-picture js-animate-picture">
	                            <img data-media="(min-width: 768px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="G80 Front image"/>
	                            <img data-media="(min-width: 0)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="G80 Front image"/>
	                        </div>
	                        <?php } ?>
	                        
	                    </div>
	                    
	                    <?php endforeach ?>


	                    
	                </div>
                </div>
                <div class="cp-full-tabs__contnav">
                    <div class="cp-full-tabs__content">
                    
                       <?php foreach ($children as $key=>$child) : ?>
                    
                            <div class="cp-full-tabs__item align-left" data-tabtarget="<?php echo $key; ?>">
                                <div class="el-content-wrap">
                                    <div class="el-content-inner">
                                        <div class="el-content-info">
                                            <strong class="el-title"><?= $child->props['meta_title'] ?></strong>
                                            <p class="el-description"><?= $child->props['content'] ?></p>
                                            
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                        <?php endforeach ?>
                        
                    </div>
		            <div class="cp-full-tabs__nav cp-swiper-tab-area">
		             
		                <div class="carousel-nav swiper-container">
		                    <ul class="carousel-nav-list swiper-wrapper">
		                      
		                        <?php foreach ($children as $key=>$child) : ?>
			                    <li class="carousel-nav__item swiper-slide is-active">
			                        <a href="#" class="tab-btn" data-tabtarget-name="<?php echo $key; ?>">
			                            <span class="text"><span class="display-pc"><?= $child->props['title'] ?></span><span class="display-mo"><?= $child->props['title'] ?></span></span> <span class="line"><span class="line-inner"></span></span>
			                        </a>
			                    </li>
			                    <?php endforeach ?>
		                    
		                       
			                    
		                    </ul>
		                </div>
		               
		                <div class="carousel-nav-controls">
		                    
		                    <button type="button" class="btn-controls is-play"><span class="blind">Play video</span></button>
		                </div>
		            </div>
                </div>
                
            </div>
        </div>
    </div>
    <!-- //component -->

</div></div>

    


</div>
