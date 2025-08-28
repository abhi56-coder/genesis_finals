<?php

use Joomla\CMS\Uri\Uri;
$el = $this->el('div', [

    'uk-accordion' => [
        'multiple: {multiple};',
        'collapsible: {0};' => $props['collapsible'] ? 'true' : 'false',
    ],

]);
// echo "<pre>";
//    print_r($children);
//    echo "</pre>";
?>

<?= $el($props, $attrs) ?>
<div class="spec-content-indicator parbase">
   <div>
      <section class="cp-spec-content-indicator" data-page-navi-anchor-con="Specs" aria-labelledby="Specs" tabindex="0">
         <div class="cp-spec-content-indicator__inr">
            <div class="cm-section-title cm-section-title cp-spec-content-indicator__headline">
               <span class="cm-section-title__subtitle">Specs</span>
               <h2 class="cm-section-title__title is-mo">
                  <?php echo $props['title']; ?>
               </h2>
               <h2 class="cm-section-title__title is-pc">
               <?php echo $props['title']; ?>
               </h2>
            </div>
            <div class="cp-spec-content-indicator__con-wrap">
               <div class="cp-spec-content-indicator__visual-slide is-mo">
                  <div class="cm-section-slide js-swiper">
                     <div class="swiper-container cp-spec-contents-indicator__swiper">
                        <div class="swiper-wrapper">
                           <div class="swiper-slide">
                              <div class="slide-inner">
                                 <div class="js-picture cp-spec-content-indicator__img-box">
                                    <img data-media="(min-width: 0px)" data-lazy-srcset="<?php echo URI::root().$props['image']; ?>"  alt="<?php echo $props['image_alt']; ?>"/>
                                 </div>
                              </div>
                           </div>
                           <div class="swiper-slide">
                              <div class="slide-inner">
                                 <div class="js-picture cp-spec-content-indicator__img-box">
                                    <img data-media="(min-width: 0px)" data-lazy-srcset="<?php echo URI::root().$props['image2']; ?>"  alt="<?php echo $props['image2_alt']; ?>"/>
                                 </div>
                              </div>
                           </div>
                           <div class="swiper-slide">
                              <div class="slide-inner">
                                 <div class="js-picture cp-spec-content-indicator__img-box">
                                    <img data-media="(min-width: 0px)" data-lazy-srcset="<?php echo URI::root().$props['image3']; ?>"  alt="<?php echo $props['image3_alt']; ?>"/>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <p class="cp-spec-content-indicator__explanation"><?php echo $props['description'] ?>
                        </p>
                        <div class="swiper-pagination cp-swiper-pagination"></div>
                     </div>
                  </div>
               </div>
               <div class="cp-spec-content-indicator__visual-img-wrap is-pc">
                  <ul class="cp-spec-content-indicator__img-wrap">
                     <li>
                        <div class="js-picture cp-spec-content-indicator__img-box">
                           <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['image']; ?>"  alt="<?php echo $props['image_alt']; ?>"/>
                        </div>
                     </li>
                     <li>
                        <div class="js-picture cp-spec-content-indicator__img-box">
                           <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['image2']; ?>"  alt="<?php echo $props['image2_alt']; ?>"/>
                        </div>
                     </li>
                     <li>
                        <div class="js-picture cp-spec-content-indicator__img-box">
                           <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['image3']; ?>" alt="<?php echo $props['image3_alt']; ?>"/>
                        </div>
                     </li>
                  </ul>
                  <p class="cp-spec-content-indicator__explanation"><?php echo $props['description'] ?>
                  </p>
               </div>
               <div></div>
            </div>
         </div>
         <div class="spec-content__con-wrap">
            <div class="cp-spec-content-indicator__infobox-wrap">
               <div class="cp-table type-layout1">
                  <div class="cp-table__inner">
                     <div class="cp-table__item">
                        <div class="cm-table type-column left-align-1">
                           <div class="wrapper_tg-scroll scroll">
                              <?php 
                                  

                                 $groupedData = [];
                                $columns = [];
                                $valuesPerColumn = [];
                                
                                // Step 1: Collect all values under each column
                                foreach ($children as $item) {
                                    $column = $item->props['columns'];
                                    $row_value = trim($item->props['row_value']); // preserve line breaks
                                
                                    if (!isset($valuesPerColumn[$column])) {
                                        $columns[] = $column; // store column order
                                        $valuesPerColumn[$column] = [];
                                    }
                                
                                    $valuesPerColumn[$column][] = $row_value;
                                }
                                
                                // Step 2: Rebuild grouped data row-wise
                                $maxRows = max(array_map('count', $valuesPerColumn));
                                for ($i = 0; $i < $maxRows; $i++) {
                                    $row = [];
                                    foreach ($columns as $col) {
                                        $row[$col] = $valuesPerColumn[$col][$i] ?? '';
                                    }
                                    $groupedData[] = $row;
                                }
                                
                        
                                  
                                  echo '<table class="tg tg-scroll">';
                                  echo '<thead><tr>';
                                  foreach ($columns as $colName) {
                                      echo "<th scope=\"col\">$colName</th>";
                                  }
                                  echo '</tr></thead>';
                                  echo '<tbody>';
                                  
                                  // Step 3: Render rows with <em> labels
                                  foreach ($groupedData as $label => $columns) {
                                      echo '<tr>';
                                      foreach ($columns as $colName) {
                                          $value = isset($columns[$colName]) ? $columns[$colName] : '-';
                                          echo "<td>$colName</td>";
                                      }
                                      echo '</tr>';
                                  }
                                  
                                  echo '</tbody></table>';
                              ?>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <p class="cp-spec-content-indicator__explanation explanation-summary">* The specifications and descriptions presented on the page may vary from the actual specifications and descriptions of the vehicle. While we strive to provide accurate information, the details outlined in this document, such as functionalities, pricing, and visuals, are subject to change. The visual content displayed on the AVN screen are simulated and intended solely for demonstration purposes.</p>
         </div>
      </section>
   </div>
</div> 
<?php ?>

