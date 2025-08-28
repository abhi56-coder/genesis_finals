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
    
     <div class="vertical-tabs parbase is-light"><div class="<?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>   type-<?php echo $props['box_style'] ?>">
        

    <!-- component -->
    
    <div class="cp-vertical-tabs <?php echo ($props['box_align'] ? 'align-text-right' : ''); ?>" >
        <div class="cp-vertical-tabs__inner">
            <div class="cp-vertical-tabs__content">
                <div class="cp-vertical-tabs__content-main">
                    <div class="cp-vertical-tabs__title">
                        <h2 class="el-title"><span class="display-pc"><?= $props['accordion_title'] ?></span><span class="display-mo"><?= $props['accordion_title'] ?></span></h2>
                    </div>
                    <div class="cp-vertical-tabs__list">
                        <div class="cm-accordion">
                            <div class="cp-vertical-tabs__list-line"><span class="el-line-active" style="top:0;bottom:auto;height:60px"></span></div>
                            <div class="cm-accordion-list">
                                 <?php foreach ($children as $child) : ?>
                                <div class="cm-accordion-item is-active">
                                    <a href="#" class="cm-accordion-btn">
                                        <span class="display-pc"><?= $child->props['title'] ?></span><span class="display-mo"><?= $child->props['title'] ?></span><span class="blind"></span><span class="ico-accordion"></span>
                                    </a>
                                    <div class="cm-accordion-panel">
                                        <div class="cm-accordion-panel-inner">
                                            <!-- [F] 모바일 구간 이미지 영역 -->
                                            <div class="cp-vertical-tabs__list-img"></div>
                                            <div class="cp-vertical-tabs__list-text">
                                                <p><?= $child->props['content'] ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach ?>
                             
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
           
            <div class="cp-vertical-tabs__media">
                <div class="cp-vertical-tabs__media-list">
                     <?php foreach ($children as $child) : ?>
                    <div class="cp-vertical-tabs__media-item is-active">
                        <?php if(!empty($child->props['image'])){ ?>
                        <div class="js-picture ">
                            <img data-media="(min-width: 768px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif"/>
                            <img data-media="(min-width: 0px)" data-srcset="<?php echo  URI::root().$child->props['image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif"/>
                        </div>
                        <?php 
                        }
                        ?>
                        <?php if(!empty($child->props['video'])){ ?>
                        <div class="video-container is-pause is-ended" data-video-loaded="true">
                            <video muted="" playsinline="" preload="none" aria-label="airvent " disablepictureinpicture="true">
                                <source src="<?php echo $child->props['video'] ?>" type="video/mp4">
                            </video>
                            <div class="video-button-play" style="display: block; opacity: 1;">
                                <button type="button" onclick="compoVideo('play', '\/content\/dam\/genesis\u002Dp2\/worldwide\/assets\/models\/gv70\/22my\/design\/video\/genesis\u002Dww\u002Ddesign\u002Dgv70\u002Dairvent\u002Ddesktop\u002D1220x686\u002Den.mp4', 'GV70');">
                                    <span class="blind">Play video</span>
                                </button>
                            </div>
                            <div class="video-button-pause" style="display: none; opacity: 0;">
                                <button type="button" onclick="compoVideo('pause', '\/content\/dam\/genesis\u002Dp2\/worldwide\/assets\/models\/gv70\/22my\/design\/video\/genesis\u002Dww\u002Ddesign\u002Dgv70\u002Dairvent\u002Ddesktop\u002D1220x686\u002Den.mp4', 'GV70');">
                                    <span class="blind">Pause video</span>
                                </button>
                            </div>
                            
                            
                        </div>
                        <?php } ?>
                    </div>
                    
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>
    <!-- //component -->

</div></div>



</div>
