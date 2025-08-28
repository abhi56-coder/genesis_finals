<?php
use Joomla\CMS\Uri\Uri;
$props['image_hover_box_shadow'] = $props['link'] ? $props['image_hover_box_shadow'] : false;

$el = $this->el('div');

// Image
$image = $this->el('image', [

    'class' => [
        'el-image',
        'uk-border-{image_border}',
        'uk-box-shadow-{image_box_shadow}',
        'uk-box-shadow-hover-{image_hover_box_shadow}',
        'uk-text-{image_svg_color} {@image_svg_inline}' => $this->isImage($props['image']) == 'svg',
    ],

    'src' => $props['image'],
    'alt' => $props['image_alt'],
    'width' => $props['image_width'],
    'height' => $props['image_height'],
    'uk-svg' => $props['image_svg_inline'],
    'thumbnail' => true,
    'target' => $props['position'] === 'absolute' ? '!*' : '',
]);

// Box decoration
$decoration = $this->el('div', [

    'class' => [
        'uk-box-shadow-bottom {@image_box_decoration: shadow}',
        'tm-mask-default {@image_box_decoration: mask}',
        'tm-box-decoration-{image_box_decoration: default|primary|secondary}',
        'tm-box-decoration-inverse {@image_box_decoration_inverse} {@image_box_decoration: default|primary|secondary}',
        'uk-inline {@!image_box_decoration: |shadow}',
    ],

]);

// Link and Lightbox
$link = $this->el('a', [

    'class' => [
        'el-link',

        'uk-box-shadow-bottom {@image_box_decoration: shadow}',
        'tm-mask-default {@image_box_decoration: mask}',
        'tm-box-decoration-{image_box_decoration: default|primary|secondary}',
        'tm-box-decoration-inverse {@image_box_decoration_inverse} {@image_box_decoration: default|primary|secondary}',
        'uk-inline {@!image_box_decoration: |shadow}',
    ],

    'href' => ['{link}'],
    'target' => ['_blank {@link_target: blank}'],
    'uk-scroll' => str_starts_with((string) $props['link'], '#'),

    // Target Modal?
    'uk-toggle' => $props['link_target'] === 'modal',
]);

if ($props['link'] && $props['link_target'] === 'modal') {

    $target = $this->el('image', [
        'src' => $props['link'],
        'width' => $props['lightbox_width'],
        'height' => $props['lightbox_height'],
    ]);

    if ($this->isImage($props['link'])) {

        $lightbox = $target($props, [
            'thumbnail' => true,
        ]);

    } else {

        $video = $this->isVideo($props['link']);
        $iframe = $this->iframeVideo($props['link'], [], false);
        $lightbox = $video && !$iframe ? $target($props, [

            // Video
            'controls' => true,
            'uk-video' => true,

        ], '', 'video') : $target($props, [

            // Iframe
            'src' => $iframe ?: $props['link'],
            'frameborder' => 0,
            'uk-video' => $video || $iframe,
            'allowfullscreen' => true,
            'uk-responsive' => true,

        ], '', 'iframe');

    }

    $connect_id = "js-{$this->uid()}";
    $props['link'] = "#{$connect_id}";

}


?>

<?= $el($props, $attrs) ?>
<div class="full-width-overview-list parbase">
   <div>
      <section class="cp-full-width-overview-list  " data-page-navi-anchor-con="Safety" aria-labelledby="Safety" tabindex="0">
         <div class="cp-full-width-overview-list__inner">
            <div class="cp-full-width-overview-list__headline-wrap">
               <div class="cp-full-width-overview-list__headline-inner">
                  <div class="cp-full-width-overview-list__headline m-section-title--white" tabindex="0">
                     <span class="cm-section-title__subtitle"><?php echo $props['sub_title'] ?></span>
                     <h2 class="cm-section-title__title is-mo"><?php echo $props['title'] ?></h2>
                     <h2 class="cm-section-title__title is-pc"><?php echo $props['title'] ?></h2>
                     <div class="cm-section-desc">
                        <p class="cm-section-desc__text"><?php echo $props['description'] ?></p>
                     </div>
                  </div>
               </div>
            </div>
            <div class="cp-full-width-overview-list__dim is-mo" aria-hidden="true"></div>
            <div class="cp-full-width-overview-list__img-full is-mo">
               <?php  $imageSmall = str_replace('-large.', '-small.', $props['image']); ?>
               <div class="js-picture cp-full-width-overview-list__img cp-full-width-overview-list__img--0">
                  <img data-media="(max-width: 1023px)" data-lazy-srcset="<?php echo URI::root().$imageSmall ?>" src="" alt=""/>
               </div>
            </div>
            <div class="cp-full-width-overview-list__full-wrap">
               <div class="cp-full-width-overview-list__dim is-pc" aria-hidden="true"></div>
               <div class="cm-overlap-cards__img cp-full-width-overview-list__full-img">
                  <div class="js-picture cm-overlap-cards__img-inr cm-overlap-cards__img-inr--1">
                     <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$props['image'] ?>" src="" alt=""/>
                  </div>
               </div>
            </div>
            <div class="cp-full-width-overview-list__overlap-cards cm-overlap-cards is-pc">
               <div class="cp-full-width-overview-list__intro">
                  <div class="cm-overlap-cards__inr">
                     <div class="cm-overlap-cards__info-wrap">
                        <?php foreach($children as $key=>$child):  ?>
                        <div class="cm-overlap-cards__info <?php echo $key==0 ? 'cp-full-width-overview-list__full-text' : '' ?>">
                           <div class="cm-overlap-cards__info-inr cm-overlap-cards__tab" tabindex="0">
                              <span class="cm-overlap-cards__title"><?php echo $child->props['title'] ?> </span> 
                              <span class="cm-overlap-cards__desc"><?php echo $child->props['content'] ?>
                              </span>
                              <span class="cm-overlap-cards__img-desc">image <?php echo $key==0 ? '1' : $key ?></span>
                           </div>
                           <button type="button" class="js-layer-opener cm-section-btn" aria-haspopup="dialog" data-layer-target="#modal-first-p2175282964663490233e36-b4d6-4ce9-b3f1-ac6c3ded8ca1-1" data-link-text="Learn more">
                           Learn more
                           </button>
                        </div>
                        <?php endforeach; ?>
                     </div>
                     <div class="cm-overlap-cards__img-wrap">
                        <?php foreach($children as $key=>$child): ?>
                        <div class="cm-overlap-cards__img">
                           <div class="js-picture cm-overlap-cards__img-inr cm-overlap-cards__img-inr--<?php echo $key==0 ? 'first' : $key ?>">
                              <img data-media="(min-width: 1024px)" data-lazy-srcset="<?php echo URI::root().$child->props['image'] ?>" src="" alt=""/>
                           </div>
                        </div>
                         <?php endforeach; ?>
                     </div>
                  </div>
               </div>
            </div>
            <div class="cp-full-width-overview-list__overlap-cards-mo is-mo">
               <div class="cp-full-width-overview-list__cards-container">
                 <?php foreach($children as $key=>$child): 
                     $imageSmall = str_replace('-large.', '-small.', $child->props['image']); 
                  ?>
                  <div class="cp-full-width-overview-list__card">
                     <div class="cp-full-width-overview-list__img-box">
                        <div class="js-picture cp-full-width-overview-list__img cp-full-width-overview-list__img--<?php echo $key==0 ? 'first' : $key ?>">
                           <img data-media="(max-width: 1023px)" src="<?php echo URI::root().$imageSmall ?>" alt=""/>
                        </div>
                     </div>
                     <div class="cp-full-width-overview-list__text-wrap">
                        <span class="cm-overlap-cards__title"><?php echo $child->props['title'] ?></span>
                        <span class="cm-overlap-cards__desc"><?php echo $child->props['content'] ?></span>
                        <button type="button" class="js-layer-opener cm-section-btn" aria-haspopup="dialog" data-layer-target="#modal-first-p2175282964663490233e36-b4d6-4ce9-b3f1-ac6c3ded8ca1-1">Learn more</button>
                     </div>
                  </div>
                  <?php endforeach; ?>
                  
                 
              
               </div>
            </div>
         </div>
      </section>
      <div class="cm-layer cm-layer-mix cm-layer-mix--swiper cp-modal-with-mobile-swiper" id="modal-first-p2175282964663490233e36-b4d6-4ce9-b3f1-ac6c3ded8ca1-1" tabindex="0">
         <span class="cm-layer__dimmed"></span>
         <div class="cm-layer__body">
            <div class="cm-layer__wrapper" role="dialog">
               <div class="cm-layer__content">
                  <div class="cm-layer-mix__count">
                     <span class="cm-layer-mix__count-txt cm-layer-mix__count-txt--current">1</span>
                     <span class="cm-layer-mix__count-txt">/</span>
                     <span class="cm-layer-mix__count-txt cm-layer-mix__count-txt--total">0</span>
                  </div>
                  <div class="cm-layer-mix__wrap">
                     <div class="cm-layer-mix__box">
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit is-pc">PARKING COLLISION-AVOIDANCE ASSIST</strong>
                                 <strong class="cm-layer-mix__item-tit is-mo">PARKING COLLISION-AVOIDANCE ASSIST</strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">When leaving a parking spot at low speed, the car detects pedestrians and obstacles around the vehicle using a wide-angle camera and ultrasonic sensors. If a potential collision is detected, an alert sounds, and will apply the brakes to prevent contact.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm">* Available with Driving Assistance Package I.<br />* Safety features are for the driver's convenience only and are designed to assist the driver in operating the vehicle; drivers must always stay alert when driving. <br /> * Some features may not function smoothly under certain environmental/driving/operating conditions. Please refer to the driver’s manual for details.</p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-safe-driving-modal-5-lane-following-assist-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="A person is passing behind the GV70 vehicle as it reverses out of the garage."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-safe-driving-modal-5-lane-following-assist-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="A person is passing behind the GV70 vehicle as it reverses out of the garage."/>
                              </div>
                           </div>
                        </div>
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit is-pc">FORWARD COLLISION-AVOIDANCE ASSIST 2</strong>
                                 <strong class="cm-layer-mix__item-tit is-mo">FORWARD COLLISION-AVOIDANCE ASSIST 2</strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">The system detects various collision risks, including vehicles or pedestrians approaching from straight ahead, vehicles coming from the left or right, and rapidly decelerating vehicles in front. It sends warning alerts to the driver and automatically engages the brakes if the risk increases.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm">* Safety features are for the driver's convenience only and are designed to assist the driver in operating the vehicle; drivers must always stay alert when driving. <br /> * Some features may not function smoothly under certain environmental/driving/operating conditions. Please refer to the driver’s manual for details.</p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-safe-driving-modal-1-forward-avoid-assist-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="A Uyuni White GV70 is temporarily stopped in front of the pedestrian crossing."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-safe-driving-modal-1-forward-avoid-assist-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="A Uyuni White GV70 is temporarily stopped in front of the pedestrian crossing."/>
                              </div>
                           </div>
                        </div>
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit is-pc">REAR CROSS-TRAFFIC COLLISION PREVENTION ASSIST </strong>
                                 <strong class="cm-layer-mix__item-tit is-mo">REAR CROSS-TRAFFIC COLLISION PREVENTION ASSIST </strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">While reversing, the system detects collision risks from vehicles approaching from either the left or the right. It issues warning alerts to the driver and automatically engages the brakes if the risk escalates.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm">* Safety features are for the driver's convenience only and are designed to assist the driver in operating the vehicle; drivers must always stay alert when driving.<br />  * Some features may not function smoothly under certain environmental/driving/operating conditions. Please refer to the driver’s manual for details.</p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-safe-driving-modal-6-forward-side-avoid-assist-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="A Uyuni White GV70 parked in reverse is attempting to exit its parking spot, while another vehicle is attempting to pass behind it."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-safe-driving-modal-6-forward-side-avoid-assist-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="A Uyuni White GV70 parked in reverse is attempting to exit its parking spot, while another vehicle is attempting to pass behind it."/>
                              </div>
                           </div>
                        </div>
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit is-pc">Blind-Spot Collision-Avoidance Assist (BCA)</strong>
                                 <strong class="cm-layer-mix__item-tit is-mo">Blind-Spot Collision-Avoidance Assist (BCA)</strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">Detects vehicles behind the car in adjacent lanes while driving above a certain speed. It alerts the driver with an alarm and a flashing warning light and assists with steering if there is a risk of a collision. In addition, it helps to brake the car automatically if there is an increasing risk of collision while starting off.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm">* Available with Driving Assistant Package II. <br /> * Safety features are for the driver's convenience only and are designed to assist the driver in operating the vehicle; drivers must always stay alert when driving. <br /> * Some features may not function smoothly under certain environmental/driving/operating conditions. Please refer to the driver’s manual for details.</p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-safe-driving-modal-2-blind-collision-avoidance-assist-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="On the road, a Uyuni White GV70 is driving ahead of another vehicle."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-safe-driving-modal-2-blind-collision-avoidance-assist-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="On the road, a Uyuni White GV70 is driving ahead of another vehicle."/>
                              </div>
                           </div>
                        </div>
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit is-pc">DIGITAL CENTER MIRROR</strong>
                                 <strong class="cm-layer-mix__item-tit is-mo">DIGITAL CENTER MIRROR</strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">You can drive safely even in low visibility conditions such as nighttime or inclement weather when the rear windshield is obscured. You can choose between optical mirrors or displays to clearly view the rear situation.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm">* Available with Driving Convenience Package.</p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-safe-driving-modal-7-digital-center-mirror-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The front view of the car behind is reflected in the vehicle&#39;s rearview mirror."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-safe-driving-modal-7-digital-center-mirror-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The front view of the car behind is reflected in the vehicle&#39;s rearview mirror."/>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="cm-layer-mix__close-wrap">
                  <button type="button" class="js-layer-closer">
                  <span class="blind">Close popup</span>
                  </button>
               </div>
            </div>
         </div>
      </div>
      <div class="cm-layer cm-layer-mix cm-layer-mix--swiper cp-modal-with-mobile-swiper" id="modal-0-p2175282964663490233e36-b4d6-4ce9-b3f1-ac6c3ded8ca1-1" tabindex="0">
         <span class="cm-layer__dimmed"></span>
         <div class="cm-layer__body">
            <div class="cm-layer__wrapper" role="dialog">
               <div class="cm-layer__content">
                  <div class="cm-layer-mix__count">
                     <span class="cm-layer-mix__count-txt cm-layer-mix__count-txt--current">1</span>
                     <span class="cm-layer-mix__count-txt">/</span>
                     <span class="cm-layer-mix__count-txt cm-layer-mix__count-txt--total"></span>
                  </div>
                  <div class="cm-layer-mix__wrap">
                     <div class="cm-layer-mix__box">
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit">HIGHWAY DRIVING ASSIST 2 (LANE CHANGING ASSIST INCLUDED)</strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">This automated system activates when you're driving on the highway and monitors the distance between you and the car ahead, controlling your speed to help maintain a safe distance. It also helps keep you in the correct lane.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm">* Available with Driving Assistance Package II.</p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-highway-driving-modal-1-highway-driving-assist-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The GV70 is driving on the highway, adhering to its lane."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-highway-driving-modal-1-highway-driving-assist-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The GV70 is driving on the highway, adhering to its lane."/>
                              </div>
                           </div>
                        </div>
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit">Lane Keeping Assist 2 (LKA)</strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">It assists in maintaining the center of the lane during driving. If the lane is not recognized, it employs an advanced system that detects front vehicles to assist with steering, reducing fatigue and enhancing safety.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm">* Safety features are for the driver's convenience only and are designed to assist the driver in operating the vehicle; drivers must always stay alert when driving.<br />  * Some features may not function smoothly under certain environmental/driving/operating conditions. Please refer to the driver’s manual for details.</p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-safe-driving-modal-4-lane-keeping-assist-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The GV70 is driving on the road, staying in its lane."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-safe-driving-modal-4-lane-keeping-assist-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The GV70 is driving on the road, staying in its lane."/>
                              </div>
                           </div>
                        </div>
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit">Navigation-based Smart Cruise Control (NSCC)</strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">GV70 analyzes navigation data to track upcoming ramps, curves, and speed zones on highways or freeways, automatically slowing down then getting you back up to speed.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm">* Available with Driving Assistance Package II.</p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-highway-driving-modal-2-navigation-cruise-control-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="You can see the rear view of the GV70 driving while staying in its lane."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-highway-driving-modal-2-navigation-cruise-control-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="You can see the rear view of the GV70 driving while staying in its lane."/>
                              </div>
                           </div>
                        </div>
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit">Smart Cruise Control </strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">It assists in maintaining a distance from the car in front while continuing to drive at the set speed. If the driver does not respond for a certain period, it gradually slows down while maintaining the distance between vehicles, ensuring greater safety for the driver and passengers in emergency situations.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm"></p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-highway-driving-modal-3-smart-cruise-control-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The driver is driving with both hands on the steering wheel."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-highway-driving-modal-3-smart-cruise-control-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The driver is driving with both hands on the steering wheel."/>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="cm-layer-mix__close-wrap">
                  <button type="button" class="js-layer-closer">
                  <span class="blind">Close popup</span>
                  </button>
               </div>
            </div>
         </div>
      </div>
      <div class="cm-layer cm-layer-mix cm-layer-mix--swiper cp-modal-with-mobile-swiper" id="modal-1-p2175282964663490233e36-b4d6-4ce9-b3f1-ac6c3ded8ca1-1" tabindex="0">
         <span class="cm-layer__dimmed"></span>
         <div class="cm-layer__body">
            <div class="cm-layer__wrapper" role="dialog">
               <div class="cm-layer__content">
                  <div class="cm-layer-mix__count">
                     <span class="cm-layer-mix__count-txt cm-layer-mix__count-txt--current">1</span>
                     <span class="cm-layer-mix__count-txt">/</span>
                     <span class="cm-layer-mix__count-txt cm-layer-mix__count-txt--total"></span>
                  </div>
                  <div class="cm-layer-mix__wrap">
                     <div class="cm-layer-mix__box">
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit">Surround View Monitor (SVM)</strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">Car-mounted cameras give you a 360º view to help you keep eyes on your surroundings as you drive and park. When you're out of the car, you can check the cameras on your phone through the Genesis app.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm">* Available with Driving Assistant Package I.<br /> * Images are for illustrative purposes only.</p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-parking-modal-1-surround-view-monitor-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="Screens showing the parked GV70 from various angles are split on the wide display."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-parking-modal-1-surround-view-monitor-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="Screens showing the parked GV70 from various angles are split on the wide display."/>
                              </div>
                           </div>
                        </div>
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit">Remote Smart Parking Assist 2 (RSPA 2) </strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">RSPA helps you find a parking space, automatically controlling the steering wheel, speed, and transmission to make your parking experience effortless. For even more convenience, it can be controlled remotely with the smart key.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm">* Available with Driving Assistance Package I.</p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-parking-modal-2-remote-smart-parking-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="Outside the vehicle, the driver is using the smart key to park the GV70 in the garage."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-parking-modal-2-remote-smart-parking-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="Outside the vehicle, the driver is using the smart key to park the GV70 in the garage."/>
                              </div>
                           </div>
                        </div>
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit">Safe Exit Assist</strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">When your passenger opens a door to get out, the car sounds an alert if it detects other vehicles approaching from behind. For additional safety, the electronic Child Safety Lock stays on to prevent the doors from opening. And if there is a risk of a rear side collision, that door stays shut, even if the door open button is pressed.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm"></p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-parking-modal-5-safe-exit-assist-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="You can see the driver sitting in the driver&#39;s seat."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-parking-modal-5-safe-exit-assist-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="You can see the driver sitting in the driver&#39;s seat."/>
                              </div>
                           </div>
                        </div>
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit">Rear Guide Lamp</strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">When you're in reverse, the rear LED guide lamps project light onto the road to alert surrounding vehicles and pedestrians, and help prevent accidents.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm"></p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-parking-modal-5-rear-guide-lamp-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The reversing GV70 is illuminating the road behind it with its lights."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-parking-modal-5-rear-guide-lamp-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The reversing GV70 is illuminating the road behind it with its lights."/>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="cm-layer-mix__close-wrap">
                  <button type="button" class="js-layer-closer">
                  <span class="blind">Close popup</span>
                  </button>
               </div>
            </div>
         </div>
      </div>
      <div class="cm-layer cm-layer-mix cm-layer-mix--swiper cp-modal-with-mobile-swiper" id="modal-2-p2175282964663490233e36-b4d6-4ce9-b3f1-ac6c3ded8ca1-1" tabindex="0">
         <span class="cm-layer__dimmed"></span>
         <div class="cm-layer__body">
            <div class="cm-layer__wrapper" role="dialog">
               <div class="cm-layer__content">
                  <div class="cm-layer-mix__count">
                     <span class="cm-layer-mix__count-txt cm-layer-mix__count-txt--current">1</span>
                     <span class="cm-layer-mix__count-txt">/</span>
                     <span class="cm-layer-mix__count-txt cm-layer-mix__count-txt--total"></span>
                  </div>
                  <div class="cm-layer-mix__wrap">
                     <div class="cm-layer-mix__box">
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit">Advanced Rear Occupant Alert</strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">If the movement of passengers in the rear seat is detected, the car warns the driver to prevent any possible accidents.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm"></p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-surroundong-modal-1-rear-occupant-alert-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="A warning message to check the rear seats is displayed on the wide display."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-surroundong-modal-1-rear-occupant-alert-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="A warning message to check the rear seats is displayed on the wide display."/>
                              </div>
                           </div>
                        </div>
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit">Forward Attention Warning (FAW)</strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">If you're not looking ahead or your attention drifts, the system can detect it and sends an alert to warn you.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm">* Available with Driving Assistance Package II.</p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-surroundong-modal-2-forward-attention-warning-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="A warning message to watch the front is displayed on the wide display."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-surroundong-modal-2-forward-attention-warning-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="A warning message to watch the front is displayed on the wide display."/>
                              </div>
                           </div>
                        </div>
                        <div class="cm-layer-mix__item" tabindex="0">
                           <div class="cm-layer-mix__item-inr">
                              <div class="cm-layer-mix__item-txt-box">
                                 <strong class="cm-layer-mix__item-tit">Intelligent Front Lighting System (IFS)</strong>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--md">Turn on your high beams without the risk of blinding oncoming traffic or the car ahead of you. GV70's headlights are made with LEDs that can be individually controlled to brighten or dim as needed.</p>
                                 <p class="cm-layer-mix__item-desc cm-layer-mix__item-desc--sm">* Available with Driving Assistance Package II.<br />※ When driving over 100km/h, high-speed driving mode is initiated and the high beam on the driver's side is turned off to prevent dazzling oncoming vehicles, and the intelligent front lighting system (IFS) is implemented only with the high beam on the passenger's side.</p>
                              </div>
                              <div class="js-picture cm-layer-mix__item-img-box">
                                 <img data-media="(min-width: 1024px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-surroundong-modal-3-intelligent-front-lighting-large.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The GV70 is parked with the headlights on. The light section is enlarged."/>
                                 <img data-media="(min-width: 0px)" data-srcset="/content/dam/genesis-p2/worldwide/assets/models/gv70/24fl/safety/popup/genesis-ww-gv70-facelift-safety-surroundong-modal-3-intelligent-front-lighting-small.jpg" src="/etc.clientlibs/genesis-p2/global/clientlibs/clientlib-basepage/resources/images/blank.gif" alt="The GV70 is parked with the headlights on. The light section is enlarged."/>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="cm-layer-mix__close-wrap">
                  <button type="button" class="js-layer-closer">
                  <span class="blind">Close popup</span>
                  </button>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<?= $el->end() ?>
