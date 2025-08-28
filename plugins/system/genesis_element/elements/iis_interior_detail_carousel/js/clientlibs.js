(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpInteriorDetailCarousel = global.g2.cpInteriorDetailCarousel || {};
    global.g2.cpInteriorDetailCarousel.Component = factory();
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
                inner: '.cp-interior-detail-carousel__inner',
                container: '.cp-interior-detail-carousel__container',
                item: '.cp-interior-detail-carousel__item',
                swiperRoot: '.cp-interior-detail-carousel__swiper',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                // Util.loadToRefresh(this.obj);
                Util.bindLazyLoad(this.obj);
                this.setElements();
                this.buildPc();
                this.buildMo();
                this.bindEvents(true);
                this.resizeFunc();
                // 컴파일 오류로 인한 주석추가
            },
            setElements : function () {
                this.inner = this.obj.find(this.opts.inner)[0];
                this.container = this.obj.find(this.opts.container)[0];
                this.item = this.obj.find(this.opts.item);
                this.swiperRoot = this.obj.find(this.opts.swiperRoot);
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
                // const matchMedia = gsGsap.matchMedia()
                // matchMedia.add('(min-width:1024px)', () => {
                const pcContainer = this.obj[0].querySelector(`${this.opts.container}.is-pc`);
                if (pcContainer.offsetWidth > 0) {
                    const tl = gsGsap.timeline();
                    ScrollTrigger.create({
                        trigger: this.inner,
                        pin: true,
                        scrub: 1,
                        start: () => `top top`,
                        invalidateOnRefresh: true,
                        anticipatePin: 1,
                        animation: tl,
                    })



                    // const tl = gsGsap.timeline({
                    //     scrollTrigger: {
                    //         trigger: this.inner,
                    //         pin: true,
                    //         scrub: 1,
                    //         start: () => `top top`,
                    //         invalidateOnRefresh: true,
                    //         anticipatePin: 1
                    //     }
                    // })
                    tl.to(this.inner, {
                        x: () => -(this.container.scrollWidth - this.inner.clientWidth + parseFloat(window.getComputedStyle(this.inner, null).paddingLeft) * 2),
                        duration: 3,
                        ease: "none",
                        delay: 0.5,
                    })
                }
                // })
            },
            buildMo: function () {
                Util.swiperCards(this.swiperRoot);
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
                obj : '.cp-interior-detail-carousel'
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
                    new win.g2.cpInteriorDetailCarousel.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));