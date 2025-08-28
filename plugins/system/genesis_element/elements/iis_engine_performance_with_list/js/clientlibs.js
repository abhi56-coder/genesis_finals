(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpEnginePerformanceWithList = global.g2.cpEnginePerformanceWithList || {};
    global.g2.cpEnginePerformanceWithList.Component = factory();
}(this, function () { 'use strict';

    function debounce(func, wait) {
        let timeout;

        return function() {
            const context = this;
            const args = arguments;

            clearTimeout(timeout);
            timeout = setTimeout(() => {
                func.apply(context, args);
            }, wait);
        };
    }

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
                typo: '.cp-engine-performance-with-list__typo',
                imgWrap: '.cp-engine-performance-with-list__image-wrap',
                img: '.cp-engine-performance-with-list__image',
                txtWrap: '.cp-engine-performance-with-list__text-wrap',
                cover: '.cp-engine-performance-with-list__cover',
                dimmed: '.cp-engine-performance-with-list__dimmed',
                inner: '.cp-engine-performance-with-list__inner',
                desc: '.cp-engine-performance-with-list__desc',
                infoWrap: '.cp-engine-performance-with-list__info-wrap',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                Util.loadToRefresh(this.obj);
                Util.bindLazyLoad(this.obj);
                this.setElements();
                this.build();
                this.bindEvents(true);
                this.resizeFunc();
            },
            setElements : function () {
                this.typo = this.obj.find(this.opts.typo)
                this.imgWrap = this.obj.find(this.opts.imgWrap)
                this.img = this.obj.find(this.opts.img)
                this.txtWrap = this.obj.find(this.opts.txtWrap)
                this.cover = this.obj.find(this.opts.cover)
                this.dimmed = this.obj.find(this.opts.dimmed)
                this.inner = this.obj.find(this.opts.inner)
                this.desc = this.obj.find(this.opts.desc)
                this.infoWrap = this.obj.find(this.opts.infoWrap)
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
                    $(win).on(this.changeEvents('resize orientationchange'), $.proxy(this.resizeFunc, this));
                } else {
                    $(win).off(this.changeEvents('resize orientationchange'));
                }
            },
            build : function () {
                this.infoWrap[0]?.setAttribute('tabindex', 0);

               gsGsap.matchMedia()
                  .add("(min-width: 1024px)", () => {

                      const {typoUrl} = (this.typo[0].dataset)
                      this.typo[0].style.backgroundImage = `url(${typoUrl})`
                      const {zoominPos} = (this.typo[0].dataset)
                      const [originX, originY] = zoominPos.split(",")
                      const sceneTL = gsGsap.timeline()

                      const stPc = ScrollTrigger.create({
                          trigger: this.inner,
                          start: "top top+=60px",
                          end: "bottom bottom",
                          endTrigger: this.desc,
                          // anticipatePin: 1,
                          pin: true,
                          pinSpacing: false,
                          scrub: true,
                          animation: sceneTL,
                          toggleActions: "play none reverse none"
                      })

                      sceneTL
                          .to(this.typo, {
                              scale: 370,
                              transformOrigin: `${originX * 100}% ${originY * 100}%`,
                              ease: "Power4.easeInOut",
                              duration: 0.5,
                              force3D: false,
                          }, "<")
                          .to(this.cover, {autoAlpha: 0, duration: 0.35}, "-=0.5")
                          // .to(this.infoWrap, {autoAlpha: 0, duration: 0.15}, "-=0.15")
                          .delay(0.15)

                      const stPC = gsGsap.to(this.dimmed, { autoAlpha: 1 })
                      const st = ScrollTrigger.create ({
                              trigger: this.infoWrap,
                              start: "top bottom",
                              end: "bottom top",
                              scrub: true,
                              animation: stPC
                       })

                      this.buildGalleryTab();

                      // 접근성 제어
                      this.infoWrap[0].addEventListener('focus', () => {
                        st.scroll(st.start + (st.end - st.start) * 0.5)
                      })
                      this.txtWrap[0].addEventListener('focus', () => {
                        st.scroll(st.start + (st.end - st.start) * 0.9)
                      })

                      // [웹접근성] 탭 키로 각 항목에 포커스가 가도록 설정
                      this.img.each(function() {
                        this.addEventListener('focus', function() {
                            window.scrollTo(0, stPc.start);
                        });
                      });
                  })
                  .add("(max-width: 1023px)", () => {
                      const {typoUrlMo} = (this.typo[0].dataset)
                      this.typo[0].style.backgroundImage = `url(${typoUrlMo})`
                      const {zoominPosMo} = (this.typo[0].dataset)
                      const [originX, originY] = zoominPosMo.split(",")
                      const sceneTL = gsGsap.timeline()

                      if (Util.isIOS) {
                          this.desc.addClass('is-ios')
                          sceneTL
                              .to(this.typo, {
                                  autoAlpha: 0,
                                  ease: "Power4.easeIn",
                                  duration: 0.2,
                                  force3D: false
                              })
                              .to(this.cover, {autoAlpha: 0, duration: 0.3}, ">-=0.2")
                      } else {
                          sceneTL
                              .to(this.typo, {
                                  scale: 200,
                                  transformOrigin: `${originX * 100}% ${originY * 100}%`,
                                  ease: "Power4.easeIn",
                                  duration: 0.25,
                                  force3D: false
                              })
                              .to(this.cover, {autoAlpha: 0, duration: 0.2}, ">-=0.3")
                      }
                      sceneTL.to(null, {duration: 0.25})

                      const stMo = ScrollTrigger.create({
                          trigger: this.inner,
                          start: () => `top top+=${52}`,
                          end: () => `bottom bottom`,
                          endTrigger: this.desc,
                          // anticipatePin: 1,
                          pin: true,
                          pinSpacing: false,
                          scrub: true,
                          animation: sceneTL,
                      })

                      const st = gsGsap.to(this.dimmed, {
                          autoAlpha: 1, scrollTrigger: {
                              trigger: this.infoWrap,
                              start: "top center",
                              end: "top center",
                              endTrigger: this.txtWrap,
                              scrub: true,
                          }
                      })

                      this.buildGalleryTab();

                      // [웹접근성] 탭 키로 각 항목에 포커스가 가도록 설정
                      this.img.each(function() {
                        this.addEventListener('focus', function() {
                            window.scrollTo(0, stMo.start);
                        });
                      });
                  })

            },
            buildGalleryTab : function () {
                new galleryTab(this.obj, null);
            },
            reInit : function (e) {
            },
            resizeFunc: function () {
                this.winWidth = Util.winSize().w;
                // setTimeout(Util.renderRefresh, 1000)
                // Util.renderRefresh()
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
                obj : '.cp-engine-performance-with-list'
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
                    new win.g2.cpEnginePerformanceWithList.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));