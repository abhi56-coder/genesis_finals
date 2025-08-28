<?php

// Config
$config->addAlias('~mobile', '~theme.mobile');
$config->addAlias('~header', '~theme.header');
$config->addAlias('~navbar', '~theme.navbar');



// Menu ID
$attrs['id'] = $config('~menu.tag_id');

$hasHeaderParent = function ($items) {
    return array_filter($items, function ($item) {
        return $item->type == 'header' && !empty($item->children) && isset($item->url) && ($item->url === '#' || $item->url === '');
    });
};

// Menu type

// Temporary force menu_style to default if set to 'nav' on 'head' positions
if ($config('~menu.menu_style') == 'nav' && in_array($config('~menu.position'), ['header', 'navbar', 'navbar-split', 'toolbar-left', 'toolbar-right', 'logo', 'logo-mobile'])) {
    $config->set('~menu.menu_style', '');
}


$type = 'jpnav';
$attrs['class'][] = 'uk-nav uk-nav-default';
$attrs['uk-nav'] = 'targets: > .js-accordion';

$config->set('~menu.accordion', true);
if ($columns > 1) {
$attrs['class'][] = 'jp_mainmenu uk-nav-parent-icon  uk-nav-accordion uk-column-1-1@s uk-column-1-'.$columns."@m";
echo "<ul".$this->attrs($attrs)." >";
} else {
    $attrs['class'][] = 'uk-nav-parent-icon uk-nav-accordion jp_mainmenu';
    echo "<ul".$this->attrs($attrs)." >";
}
echo $view("~theme/templates/menu/{$type}", ['items' => $items, 'level' => 1]) ?>
</ul>

<style>
.jp_mainmenu .uk-grid-margin {
margin-top:5px;
}
.jp_mainmenu.uk-navbar-dropdown-grid > * {
padding-left:5px;
}
</style>