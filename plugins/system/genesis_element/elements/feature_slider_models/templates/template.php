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
   
<div class=" <?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : 'type-space-pb7'); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>  type-<?php echo $props['box_style'] ?>">
    
<?php /*
    <!-- component -->
    <div class="cp-accordion align-img-<?php echo ($props['box_align'] ? 'right' : 'left'); ?> type-layout1" data-global-text="{
            &#34;Expand&#34; : &#34;Click to expand&#34;,
            &#34;Collapse&#34; : &#34;Click to collapse&#34;
        }">
        <div class="cp-accordion__inner">
            <div class="cp-accordion__media js-animate">
                <div class="cp-accordion__media-swiper">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                             <?php foreach ($children as $child) : ?>
                            <div class="swiper-slide">
                                    <?php if($child->props['video']){ ?>
                                        <div class="video-container">
                                            <video muted playsinline preload="none">
                                                <source src="<?php echo URI::root().$child->props['video'] ?>" type="video/mp4"/>
                                            </video>
                                            <div class="video-button-play">
                                                <button type="button" onclick="compoVideo('play', '\/content\/dam\/genesis\u002Dp2\/worldwide\/assets\/models\/gv80\/overview\/video\/genesis\u002Dww\u002Doverview\u002Dgv80\u002Dactive\u002Droad\u002Dnoise\u002Dcontrol\u002D19\u002Ddesktop\u002D940x900\u002Den.mp4', 'GV80');">
                                                    <span class="blind">Play video</span>
                                                </button>
                                            </div>
                                            <div class="video-button-pause">
                                                <button type="button" onclick="compoVideo('pause', '\/content\/dam\/genesis\u002Dp2\/worldwide\/assets\/models\/gv80\/overview\/video\/genesis\u002Dww\u002Doverview\u002Dgv80\u002Dactive\u002Droad\u002Dnoise\u002Dcontrol\u002D19\u002Ddesktop\u002D940x900\u002Den.mp4', 'GV80');">
                                                    <span class="blind">Pause video</span>
                                                </button>
                                            </div>
                                            
                                            
                                        </div>
                                    <?php }else{ ?>
                                    <div class="slide-inner">
                                    
                                        <div class="js-picture">
                                            <img data-media="(min-width: 768px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="GV80 14.5-inch Touch screen Panel"/>
                                            <img data-media="(min-width: 0px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="GV80 14.5-inch Touch screen Panel"/>
                                        </div>
                                    </div>
                                    <?php } ?>
                            </div>
                            <?php endforeach ?>
                          
                        </div>
                    </div>
                </div>
            </div>
            <div class="cp-accordion__content">
                <div class="cp-accordion__eyebrow js-animate">
                    <strong class="el-eyebrow"><?php echo $props['accordion_title'] ?></strong>
                </div>
                <div class="cp-accordion__accordion">
                    <div class="cm-accordion type-notoggle">
                        <div class="cm-accordion-list">
                           
                             <?php foreach ($children as $key=>$child) : ?>
                            <div class="cm-accordion-item js-animate <?php echo ($key==0 ? 'is-active' : '') ?> ">
                                <a href="#" class="cm-accordion-btn">
                                    <span class="display-pc"><?= $child->props['title'] ?></span><span class="display-mo"><?= $child->props['title'] ?></span><span class="blind"></span><span class="ico-accordion"></span>
                                    </a>
                                <div class="cm-accordion-panel">
                                    <div class="cm-accordion-panel-inner">
                                        <p><?= $child->props['content'] ?></p>
                                    </div>
                                </div>
                            </div>
                         <?php endforeach ?>
                          
                        
                           
                        </div>
                    </div>
                </div>
                
                
            </div>
        </div>
    </div>
    <!-- //component -->
    */?>
    <!-- Swiper -->
                    <h2 class="servTitle text-center text-white"><?php echo $props['accordion_title'] ?></h2>
                    <div class="swiper-container servicesModels">
                        <div class="swiper-wrapper">
                             <?php foreach ($children as $key=>$child) : ?>
                                <div class="swiper-slide">
                                  <div class="modelTitle">
                                    <p class="brand-title"><?= $child->props['title'] ?></p>
                                    <strong class="vehicle-name"><?= $child->props['meta_title'] ?></strong>
                                  </div>
                                  <img src="<?php echo URI::root().$child->props['image'] ?>" alt="Genesis GV80" />
                                  
                                  
                                   <?php if(!empty($child->props['link'])){ ?>
                                   
                                        <a  href="<?php echo $child->props['link']  ?>" class="cta-button discover">
                                            <span class="text"><?php echo $child->props['link_text']  ?></span>
                                            
                                        </a>
                                   
                                     <?php } ?>
                                  
                                   <?php if(!empty($child->props['alternate_link'])){ ?>
                                 
                                  <div class="testdrive">
                                  
                                    <a href="<?php echo $child->props['alternate_link']  ?>"><?php echo $child->props['alternate_link_text']  ?></a>
                                  </div>
                                   <?php } ?>
                                </div>
                             <?php endforeach ?>    
                        </div>
                    </div>
                    <div class="swiper-button-next">&nbsp;</div>
                    <div class="swiper-button-prev">&nbsp;</div>
    
    

</div>




</div>

<script type="text/javascript">var dwidth = jQuery(window).width();
if (dwidth > 992) {
       var swiper = new Swiper(".servicesModels", {
  slidesPerView: 4,
  spaceBetween: 30,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  }
});
}


jQuery(window).on('resize',function(){
    var width = jQuery(window).width();
    if (width < 768){
        var swiper = new Swiper(".servicesModels", {
  slidesPerView: 1,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  }
});
    } else if (width < 992){
    var swiper = new Swiper(".servicesModels", {
  slidesPerView: 2,
  spaceBetween: 30,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  }
});
} else {
	var swiper = new Swiper(".servicesModels", {
slidesPerView: 4,
spaceBetween: 30,
navigation: {
nextEl: ".swiper-button-next",
prevEl: ".swiper-button-prev",
}
});
} 
});</script>
