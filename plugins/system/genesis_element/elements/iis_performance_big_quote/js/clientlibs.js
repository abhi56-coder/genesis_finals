(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpPerformanceBigQuoteImgBtn = global.g2.cpPerformanceBigQuoteImgBtn || {};
    global.g2.cpPerformanceBigQuoteImgBtn.Component = factory();
}(this, function () { 'use strict';

    var Component = (function (isUndefined) {
        var win = window,
          $ = win.jQuery,
          Util = win.G2.util,
          RESPONSIVE = win.G2.RESPONSIVE;
        function Component (container, args) {
            if (!(this instanceof Component)) {
                return new Component(container, args);
            }
            var defParams = {
                obj : container,
                inner: '.cp-performance-big-quote-img-btn__inner',
                intro: '.cp-performance-big-quote-img-btn__intro',
                headlineWrap: '.cp-performance-big-quote-img-btn__headline-wrap',
                headline: '.cp-performance-big-quote-img-btn__headline',
                headlineInner: '.cp-performance-big-quote-img-btn__headline-inner',
                dimmed: '.cp-performance-big-quote-img-btn__dim',
                shadow: '.cp-performance-big-quote-img-btn__shadow',
                imgContainer: '.cp-performance-big-quote-img-btn__container',
                introImg: '.cp-performance-big-quote-img-btn__intro-img',
                boostButton : '.cm-replay-btn--toggle',
                boostVideoWrap : '.cp-performance-big-quote-img-btn__video-wrap',
                boostVideo : '.cp-performance-big-quote-img-btn__video',
                progressbar: '.cp-circle-progressbar',
                progressbarTime: '.cp-circle-progressbar__time',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                Util.bindLazyLoad(this.obj);
                this.setElements();
                this.bindEvents(true);
                this.resizeFunc();
                this.buildPc();
                this.buildMo();
                this.buildBoost(true);
                this.controlVideoProgressbar();
            },
            setElements : function () {
                this.inner = this.obj.find(this.opts.inner)
                this.intro = this.obj.find(this.opts.intro)
                this.headlineWrap = this.obj.find(this.opts.headlineWrap)
                this.headline = this.obj.find(this.opts.headline)
                this.headlineInner = this.obj.find(this.opts.headlineInner)
                this.dimmed = this.obj.find(this.opts.dimmed)
                this.shadow = this.obj.find(this.opts.shadow)
                this.imgContainer = this.obj.find(this.opts.imgContainer)
                this.introImg = this.obj.find(this.opts.introImg)
                this.boostButton = this.obj.find(this.opts.boostButton)
                this.boostVideoWrap = this.obj.find(this.opts.boostVideoWrap)
                this.boostVideo = this.obj.find(this.opts.boostVideo)
                this.progressbar = this.obj.find(this.opts.progressbar)
                this.progressbarTime = this.obj.find(this.opts.progressbarTime)

                //동영상 재생 버튼에 aria-label 설정
                Util.addVideoBtnLabel(this.obj);

                this.boostVideoWrap.each(function() {
                    const isPlay = (this.classList.contains('play')) ? '동영상 일시정지' : '동영상 재생';
                    this.querySelector('.cm-replay-btn--toggle')?.setAttribute('aria-label', isPlay);
                });
            },
            changeEvents : function (event) {
                var events = [],
                  eventNames = event.split(' ');
                for (var key in eventNames) {
                    events.push(eventNames[key] + this.opts.customEvent);
                }
                return events.join(' ');
            },
            bindEvents : function (type) { // 이벤트 리스너 등록/해제
                if (type) {
                    $(win).on(this.changeEvents('resize orientationchange load'), $.proxy(this.resizeFunc, this));
                } else {
                    $(win).off(this.changeEvents('resize orientationchange load'));
                }
            },
            buildPc : function () {
                const _this = this;
                const matchMedia = gsGsap.matchMedia()
                const tl = gsGsap.timeline()
                const basicHeight = 1080;
                matchMedia.add('(min-width: 1024px)', () => {
                    const st = ScrollTrigger.create({
                        trigger: this.intro,
                        pin: true,
                        scrub: true,
                        start: () => `top top+=${60}`,
                        end: () => `+=${basicHeight * 2}`,
                        // markers: true,
                        animation: tl
                    })
                   
                    tl.set(this.introImg, { scale: 1 })
                      .to(this.introImg, { scale: 1.2, duration: 0.3 }, '<+=0.3')
                      .fromTo(this.headline, { opacity: 0, yPercent: 30}, { opacity: 1, yPercent: 0, duration: 0.3}, "<")
                      .fromTo(this.btnWrap, { opacity: 0, yPercent: 30}, { opacity: 1, yPercent: 0},"<")
                      .to(this.shadow, { opacity: 1, duration: 0.2 }, '-=0.3')
                      .to(this.dimmed, { opacity: 1, duration: 0.2 }, '-=0.1')
                      

                    ScrollTrigger.create({
                        trigger: this.obj,
                        start: "bottom bottom",
                        end: "bottom top",
                        scrub: true,
                        animation: gsGsap.to(this.headlineWrap, {opacity: 0})
                    })

                    // 접근성 제어 
                    this.headlineInner[0].addEventListener('focus', () => {
                        st.scroll(st.start + basicHeight * 2 );
                    })
                })
            },
            buildMo: function () {
              const _this = this;
              const matchMedia  = gsGsap.matchMedia()
              const tl = gsGsap.timeline()
              const basicHeight = 812;
              matchMedia.add('(max-width: 1023px)', () => {
                  const st = ScrollTrigger.create({
                      trigger: this.intro,
                      pin: true,
                      scrub: true,
                      start: () => `top top+=${52}`,
                      end: () => `+=${basicHeight * 2}`,
                      // markers: true,
                      animation: tl
                  })

                  tl.to(this.introImg, { scale: 1.3, duration: 0.3}, '<+=0.5')
                    .fromTo(this.headline, { opacity: 0, yPercent: 30}, { opacity: 1, yPercent: 0, duration: 0.3}, "<+=0.2")
                    .to(this.shadow, { opacity: 1, duration: 0.2 }, '-=0.3')
                    .to(this.dimmed, { opacity: 1, duration: 0.3 }, '-=0.2')

                  ScrollTrigger.create({
                      trigger: this.obj,
                      start: "bottom bottom",
                      end: "bottom top",
                      scrub: true,
                      animation: gsGsap.to(this.headlineWrap, {opacity: 0})
                  })

                  // 접근성 제어 
                  this.headlineInner[0].addEventListener('focus', () => {
                    st.scroll(st.start + basicHeight * 2); 
                  })
              })
            },
            buildBoost : function (type) {
                if (type) {
                  $(this.boostButton).on(this.changeEvents('click'), $.proxy(this.controlBoostVideo, this));
                } else {
                  $(this.boostButton).on(this.changeEvents('click'));
                }
            },
            controlBoostVideo : function (e) {
                const currentVideoWrap = e.currentTarget.parentNode.parentNode
                const currentVideo = currentVideoWrap.querySelector('.cp-performance-big-quote-img-btn__video')
                const isPlay = currentVideoWrap.classList.contains("play")
                
                if (isPlay) {
                    currentVideoWrap.classList.remove('play');
                    e.currentTarget.setAttribute('aria-label', "동영상 재생");
                    currentVideo.pause();
                } else {
                    currentVideoWrap.classList.add('play');
                    e.currentTarget.setAttribute('aria-label', "동영상 일시정지");
                    currentVideo.play();
                }
            },
            controlVideoProgressbar : function (video) {
                let strokeDashArray
                Util.winSize().w > 1023 ? strokeDashArray = 137 : strokeDashArray = 113
                Array.from(this.boostVideo).map((video, index) => {
                    const progressbar = video.parentNode.querySelector('.cp-circle-progressbar__time')
                    function progress() {
                        if(ScrollTrigger.isInViewport(video)) {
                        progressbar.setAttribute('stroke-dasharray', strokeDashArray)
                        progressbar.setAttribute('stroke-dashoffset', ((video.currentTime / video.duration) * -strokeDashArray) + strokeDashArray)
                        }
                    window.requestAnimationFrame(progress)
                  }
                  progress()
                })
              },
            reInit : function (e) {
            },
            resizeFunc: function () {
                this.controlVideoProgressbar()
            }
        };

        return Component;
    })();
    return Component;

}));

(function (global, factory) {
    $(function () {
        factory();
    });
}(this, function () { 'use strict';

    var Component = (function (isUndefined) {
        var win = window,
          $ = win.jQuery,
          Util = win.G2.util;
        function Component (args) {
            var defParams = {
                // 컴포넌트 최상단 selector 명
                obj : '.cp-performance-big-quote-img-btn'
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                this.callComponent();
            },
            callComponent : function () {
                for (var i = 0, max = this.obj.length; i < max; i++) {
                    // new win.g2.cp${컴포넌트명}.Component(this.obj.eq(i));
                    new win.g2.cpPerformanceBigQuoteImgBtn.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));
(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpModalWithMobileSwiper = global.g2.cpModalWithMobileSwiper || {};
    global.g2.cpModalWithMobileSwiper.Component = factory();
}(this, function () {
    'use strict';

    var Component = (function (isUndefined) {
        var win = window,
            $ = win.jQuery,
            Util = win.G2.util;
        function Component(container, args) {
            if (!(this instanceof Component)) {
                return new Component(container, args);
            }
            var defParams = {
                // layer
                obj: container,
                customEvent: '.Component' + (new Date()).getTime() + Math.random(),
                baseOpts : {
                    mode: 'swiper',
                    layerOpts : {
                        IgnoreUtilFocusChanges : true
                    }
                }
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init: function () {
                new LayerMix(this.obj, this.opts.baseOpts)
            },
            
        };

        return Component;
    })();
    return Component;

}));

(function (global, factory) {
    $(function () {
        factory();
    });
}(this, function () {
    'use strict';

    var Component = (function (isUndefined) {
        var win = window,
            $ = win.jQuery,
            Util = win.G2.util;
        function Component(args) {
            var defParams = {
                obj: '.cp-modal-with-mobile-swiper'
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init: function () {
                this.callComponent();
            },
            callComponent: function () {
                for (var i = 0, max = this.obj.length; i < max; i++) {
                    new win.g2.cpModalWithMobileSwiper.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));

