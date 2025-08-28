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
    



  <div class="text-tabs-image parbase"><div class="<?php echo ($props['box_padding_top'] ? 'type-space-pt'.$props['box_padding_top'] : ''); ?> <?php echo ($props['box_padding_bottom'] ? 'type-space-pb'.$props['box_padding_bottom'] : ''); ?> <?php echo ($props['box_margin_bottom'] ? 'type-space-mb'.$props['box_margin_bottom'] : ''); ?> <?php echo ($props['box_margin_top'] ? 'type-space-mt'.$props['box_margin_top'] : ''); ?>   type-<?php echo $props['box_style'] ?>">
        

    <!-- component -->
    <div class="cp-text-image">
        <div class="cp-text-image__inner">
            <div class="cp-text-image__title">
                
                <h2 class="el-title"><?= $props['accordion_title'] ?></h2>
            </div>
            <div class="cp-text-image__tab cm-tab js-tab">
                <div class="cp-text-image__tab-img cm-tab-content">
                  
                    <?php foreach ($children as $key=>$child) : ?>
                    <div class="cm-tab-item <?php echo ($key==0??'is-active') ?>" role="tabpanel" data-tabtarget="<?php echo $key; ?>">
                        <div class="js-picture">
                            <img data-media="(min-width: 768px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="G80 Touch-Type A/C control panel"/>
                            <img data-media="(min-width: 0px)" data-srcset="<?php echo URI::root().$child->props['image'] ?>" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="G80 Touch-Type A/C control panel"/>
                        </div>
                    </div>
                
                  <?php endforeach ?>
                </div>
                <div class="cp-swiper-tab-area cp-text-image__tab-btn cm-tab-btn">
                    <div class="swiper-container cp-text-image__tab-btn-inner">
                        <ul class="swiper-wrapper" role="tablist">
                            <?php foreach ($children as $key=>$child) : ?>
                             <li class="swiper-slide <?php echo ($key==0??'is-active') ?>">
                                 <div class="btn-wrap">
                                     <a href="#" class="tab-btn" data-tabtarget-name="<?php echo $key; ?>">
                                         <span class="display-pc"><?= $child->props['title'] ?></span><span class="display-mo"><?= $child->props['title'] ?></span>
                                         <span class="line"><span class="line-inner"></span></span>
                                     </a>
                                 </div>
                             </li>
                         <?php endforeach ?>
                            
                           
                        </ul>
                    </div>
                </div>
               
                <div class="cp-text-image__tab-content cm-tab-content ">
                    <?php foreach ($children as $key=>$child) : ?>
                    <div class="cm-tab-item <?php echo ($key==0??'is-active') ?>" role="tabpanel" data-tabtarget="<?php echo $key; ?>">
                        <div class="tab-desc">
                            <p><?= $child->props['content'] ?></p>
                        </div>
                        
                    </div>
                 <?php endforeach ?>
                  
                </div>
            </div>
        </div>
    </div>
    <!-- //component -->


</div></div>




</div>
