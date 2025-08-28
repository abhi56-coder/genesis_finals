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

    <?php  //echo "<pre>";
     //print_r($children);
?>
     <div class="compare-table"><link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>


<section data-component="compare-table" class="compare-table is-dark" data-scroll-component>
<div class="mobileheightdiv"></div>
<ul class="outer-compare-table" id="outerComparediv">
    <li class="js-left-column js-width-check"> 
      <section class="first-span"> 
        <span class="js-left-span span-global">
        	<h1 class="heading content-title heading-4 heading-4-bspacing">&nbsp;</h1>
            <h2 class="title heading content-title heading-4 heading-5-bspacing">&nbsp;</h2>
            <p class="first-left-span pright-column  ">
            	<img src="/pr/en/images/Electrified_gv70_spec/Check-Icon.svg" class="first-img" align="middle"/>Standard 
            </p>
        </span>
      </section>

        <?php foreach ($children as $key=>$child) : ?>
        <section> 
        	<span class="js-left-span">
        	  <h2 class="heading heading-3"><span data-popup-copy="<?= $child->props['content'] ?>"><?= $child->props['title'] ?></span></h2>
        	</span>
        </section>
      <?php endforeach; ?>
      
      
    </li>
    <li class="js-right-column" id="js-slick-outer">
        <ul class="right-slick-ul p-0" id="js-slick-inner">
          
            <li class="js-right-span js-width-check">
              <section>
                  <span class="spanHeight">
                      <h1 class="heading content-title heading-4 heading-4-bspacing"><?php echo $props['accordion_title']?></h1>
                      <h2 class="title heading content-title heading-5 heading-5-bspacing"><?php echo $props['accordion_meta']?></h2>
                      <img src="<?php echo URI::root().$props['image'] ?>" class="car-img"/>
                  </span>
              </section>
               <?php foreach ($children as $key=>$child) : ?>
              		<section>
              		  <span class="spanHeight">
              		    
                             
                           <p class="pright-column"><?= $child->props['meta_title'] ?></p>
                         
              		  </span>
              		</section>
               <?php endforeach; ?>		
              
              	
            </li>
                         
        </ul>
    </li>
</ul>
</section>


    
</div>

    


</div>
