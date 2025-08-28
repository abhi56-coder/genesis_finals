(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpFullLayerPopupImgV2 = global.g2.cpFullLayerPopupImgV2 || {};
    global.g2.cpFullLayerPopupImgV2.Component = factory();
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
                inner: '.cp-full-layer-popup-img-v2__inner',
                visual: '.cp-full-layer-popup-img-v2__visual-wrap',
                visualInner: '.cp-full-layer-popup-img-v2__visual-inner',
                visualImgMo: '.cp-full-layer-popup-img-v2__visual-img--mo',
                cards: '.cp-full-layer-popup-img-v2__cards',
                cardsContainer: '.cp-full-layer-popup-img-v2__cards-container',
                items: '.cp-full-layer-popup-img-v2__cards-item',
                headline: '.cp-full-layer-popup-img-v2__headline-wrap',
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
                this.inner = this.obj.find(this.opts.inner)
                this.visual = this.obj.find(this.opts.visual)
                this.visualInner = this.obj.find(this.opts.visualInner)
                this.visualImgMo = this.obj.find(this.opts.visualImgMo)
                this.cards = this.obj.find(this.opts.cards)
                this.headline = this.obj.find(this.opts.headline)
                this.cardsContainer = this.obj.find(this.opts.cardsContainer)
                this.items = this.obj.find(this.opts.items);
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
            getSubNaviHeight: function () {
                const subNaviHeight = (document.querySelector('.site-navi-bar__page-navi') || {}).offsetHeight || 0

                if (Util.winSize().w <= RESPONSIVE.TABLET3.WIDTH) {
                    this.opts.subNaviHeight = subNaviHeight
                } else {
                    this.opts.subNaviHeight = subNaviHeight
                }
            },
            build : function () {
                // [웹접근성] button 팝업인 경우 aria-label 추가
                const cardBtn = this.items.find('.cm-section-btn');

                cardBtn.each((i, btn) => {
                    const btnPop = $(btn).hasClass('js-layer-opener');
                    const btnText = $(btn).find('.cm-section-btn-text.is-pc').text();
                    const textUpdate = btnText.replace(/\n/g, ' ').trim()
                    if(btnPop) {
                        $(btn).attr('aria-label', textUpdate + ' 자세히 보기 : 팝업 열기');
                    }
                });

                const matchMedia = gsGsap.matchMedia()

                matchMedia.add('(min-width: 1024px)', () => {
                    ScrollTrigger.create({
                        trigger: this.visual,
                        // pin: true,
                        anticipatePin: 1,
                        scrub: true,
                        start: () => `top top`,
                        end: () => `bottom bottom`,
                        endTrigger: this.cards,
                    })
                    ScrollTrigger.create({
                        trigger: this.headline,
                        start: "top center",
                        end: "bottom top",
                        scrub: true,
                        animation: gsGsap.to(this.headline, {opacity: 0})
                    })

                    ScrollTrigger.create({
                        trigger: this.cardsContainer,
                        start: "center bottom",
                        end: "center center",
                        anticipatePin: 1,
                        scrub: true,
                        animation: gsGsap.from(this.items[1], {yPercent:50})
                    })
                })

                matchMedia.add(`(max-width:1023px)`, () => {
                    const moTl = gsGsap.timeline()
                    ScrollTrigger.create({
                        trigger: this.visual,
                        pin: true,
                        anticipatePin: 1,
                        scrub: true,
                        pinSpacing: false,
                        start: () => `top top+=${52}`,
                        end: () => `top center`,
                        // markers: true,
                        endTrigger: this.cards,
                        animation: moTl
                    })
                    moTl.to(this.visualImgMo, {objectPosition: '100% 50%', duration: 0.5, ease: 'none'})
                      .to(this.visualImgMo, {opacity: 0, ease: 'none'}, "<+=0.2")
                })



                // ScrollTrigger.create({
                //     trigger: this.visual.find("img"),
                //     scrub: true,
                //     start: () => `top top`,
                //     end: () => `+=${Util.winSize().h * 0.5} end`,
                //     animation: gsGsap.to(this.visual, { scale: 1.5 })
                // })
            },
            reInit : function (e) {
            },
            resizeFunc: function () {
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
                obj : '.cp-full-layer-popup-img-v2'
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
                    new win.g2.cpFullLayerPopupImgV2.Component(this.obj.eq(i));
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
    global.g2.cpModalCarouselCenter = global.g2.cpModalCarouselCenter || {};
    global.g2.cpModalCarouselCenter.Component = factory();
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
                visual: '.cp-modal-carousel-center__visual',
                container: '.cp-modal-carousel-center__container',
                content: '.cp-modal-carousel-center__content',
                customEvent: '.Component' + (new Date()).getTime() + Math.random(),
                baseOpts : {
                    layerOpts : {
                        IgnoreUtilFocusChanges : true
                    }
                },
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init: function () {
                new LayerMixRev(this.obj,this.opts.baseOpts)
                this.setElements();
                this.build();
            },
            setElements: function () {
                this.visual = this.obj.find(this.opts.visual)
                this.container = this.obj.find(this.opts.container)
                this.content = this.obj.find(this.opts.content)
            },
            build: function () {

                gsGsap.matchMedia()
                    .add("(max-width: 1023px)", () => {

                        // ScrollTrigger.create({
                        //     scroller: this.container,
                        //     trigger: this.content,
                        //     start: "top top",
                        //     end: "bottom top",
                        //     scrub: true,
                        // })

                    })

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
}(this, function () {
    'use strict';

    var Component = (function (isUndefined) {
        var win = window,
            $ = win.jQuery,
            Util = win.G2.util;
        function Component(args) {
            var defParams = {
                obj: '.cp-modal-carousel-center'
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
                    new win.g2.cpModalCarouselCenter.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));

