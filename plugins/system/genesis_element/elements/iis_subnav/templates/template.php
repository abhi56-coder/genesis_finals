<?php

$el = $this->el($props['html_element'] ?: 'div');

// Subnav
$subnav = $this->el('div', [

    'class' => [
        'uk-margin-remove-bottom',
        'uk-subnav {@subnav_style: |divider|pill} [uk-subnav-{subnav_style: divider|pill}]',
        'uk-tab {@subnav_style: tab}',
        'uk-flex-{text_align}[@{text_align_breakpoint} [uk-flex-{text_align_fallback}]]',
    ],

    'uk-margin' => count($children) > 1,
]);

?>

<?= $el($props, $attrs) ?>
<?php /*
    <?= $subnav($props) ?>
    <?php foreach ($children as $child) : ?>
    <li class="el-item <?= $child->props['active'] ? 'uk-active' : '' ?>"><?= $builder->render($child, ['element' => $props]) ?></li>
    <?php endforeach ?>
    <?= $subnav->end() ?>
*/?>

<div class="site-navi-bar">
    
    <!--Desktop-->
    <div class="site-navi-bar__sub desktop-menu">
       <div class="site-navi-bar__page-navi is-color" style="--colorProperty:#C36F51">
          <!-- [D] is-color : --colorProperty add -->
          <div class="site-navi-bar__page-navi-box">
             <div class="site-navi-bar__page-navi-cover">
                <div class="site-navi-bar__page-navi-prod-name"><?php echo $props['page_title'] ?></div>
                <button type="button" class="site-navi-bar__page-navi-select-btn">
                    <span class="site-navi-bar__page-navi-select-btn-tit"><?php echo $props['page_title'] ?></span>
                    <span class="blind site-navi-bar__page-navi-select-status" data-menu-open-text="Sub Menu Open" data-menu-close-text="Sub Menu Close">Sub Menu Open</span>
                </button>
                <div class="site-navi-bar__page-navi-menu-wrap">
                   <div class="swiper-container site-navi-bar__page-navi-menu">
                      <div class="swiper-wrapper site-navi-bar__page-navi-list" role="menubar">
                         <?php foreach ($children as $child) : ?>  
                             <div class="swiper-slide site-navi-bar__page-navi-item page-navi <?php echo $child->props['active'] ? 's-active' : '' ?>" id="swiper-slide_<?php echo $child->props['section_id'] ?>">
                                <button type="button" data-page-navi-anchor-btn="<?php echo $child->props['section_id'] ?>" role="menuitem" class="site-navi-bar__page-navi-btn " data-link-text="<?php echo $child->props['section_id'] ?>" data-model="<?php echo $props['page_title'] ?>"><?php echo $child->props['content'] ?></button>
                             </div>
                         <?php endforeach ?>
                      </div>
                      <button type="button" class="swiper-button-prev site-navi-bar__page-navi-arr-btn site-navi-bar__page-navi-arr-btn--prev"><span class="blind">Previous Slide</span></button>
                      <button type="button" class="swiper-button-next site-navi-bar__page-navi-arr-btn site-navi-bar__page-navi-arr-btn--next"><span class="blind">Next Slide</span></button>
                   </div>
                </div>
                <div class="site-navi-bar__page-navi-menu-dimmed"></div>
             </div>
          </div>
       </div>
    </div>
    <!--Desktop-->


<!--Mobile-->
    
    <div class="site-navi-bar mobile-menu">
        <div class="site-navi-bar__sub">
            <div class="site-navi-bar__page-navi is-color" style="--colorProperty:#C36F51">
                <button class="site-navi-bar__page-navi-select-btn" type="button">
                    <?php echo $props['page_title'] ?>
                    <span uk-icon="icon: chevron-down" style="margin-left: 5px;"></span>
                </button>
                <div class="uk-dropdown submenu-mobile" uk-dropdown="mode: click; pos: bottom-justify; animation: uk-animation-slide-top-small" style="width: 100vw; left: 0 !important; max-width:100% !important;">
                    <div class="swiper-wrapper site-navi-bar__page-navi-list" role="menubar">
                        <?php foreach ($children as $child) : ?>
                            <div class="swiper-slide site-navi-bar__page-navi-item page-navi <?php echo $child->props['active'] ? 's-active' : '' ?>" id="swiper-slide_<?php echo $child->props['section_id'] ?>">
                                <button type="button" data-page-navi-anchor-btn="<?php echo $child->props['section_id'] ?>" role="menuitem" class="site-navi-bar__page-navi-btn " data-link-text="<?php echo $child->props['section_id'] ?>" data-model="<?php echo $props['page_title'] ?>">
                                    <?php echo $child->props['content'] ?>
                                </button>
                            </div>
                            <?php endforeach ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!--Mobile-->

</div>



<?= $el->end() ?>
