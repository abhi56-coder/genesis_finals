(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpBgChangeWithScrolledV2 = global.g2.cpBgChangeWithScrolledV2 || {};
    global.g2.cpBgChangeWithScrolledV2.Component = factory();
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
                inner: '.cp-bg-change-with-scrolled-v2__inner',
                imgWrap: '.cp-bg-change-with-scrolled-v2__img-wrap',
                imgBg: '.cp-bg-change-with-scrolled-v2__img--bg',
                imgObject: '.cp-bg-change-with-scrolled-v2__img--object',
                textWrap: '.cp-bg-change-with-scrolled-v2__text-wrap',
                textInner: '.cp-bg-change-with-scrolled-v2__text-inner',
                dimmed: '.cp-bg-change-with-scrolled-v2__dimmed',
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
                this.buildMo();
                this.buildPc();
                this.bindEvents(true);
                this.resizeFunc();
            },
            setElements : function () {
                this.inner = this.obj.find(this.opts.inner)
                this.imgWrap = this.obj.find(this.opts.imgWrap)
                this.imgBg = this.obj.find(this.opts.imgBg)
                this.imgObject = this.obj.find(this.opts.imgObject)
                this.textWrap = this.obj.find(this.opts.textWrap)
                this.textInner = this.obj.find(this.opts.textInner)
                this.dimmed = this.obj.find(this.opts.dimmed)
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
            buildMo : function () {
                const matchMedia = gsGsap.matchMedia()
                const bgCoverTl = gsGsap.timeline()
                const header = $(".site-navi-bar")

                matchMedia.add("(max-width: 1023px)", () => {
                    const bgCoverStMo = ScrollTrigger.create({
                        trigger: this.inner,
                        pin: true,
                        pinSpacing: false,
                        scrub: true,
                        animation: bgCoverTl,
                        // start: () => `45% center+=${header.height()}`,
                        start: () => `top+=${Util.winSize().h * 0.1} top+=52`,
                        end: "bottom+=90% bottom",
                        onEnter: () => {
                            console.log(1)
                        }
                        // endTrigger: this.imgWrap,
                    })
                    //
                    bgCoverTl
                        .set(this.dimmed, {opacity: 0})
                        .set([this.imgBg, this.imgObject], {yPercent: 10, scale: 3})
                        .to([this.imgBg, this.imgObject], {yPercent: 0, duration: 1})
                        .fromTo(this.imgBg, {opacity: 0}, {opacity: 1, duration: 1.5}, "-=0.2")
                        .to([this.imgBg, this.imgObject], {
                            scale: 2,
                            yPercent: -5,
                            duration: 1.5
                        }, "-=1")
                    // .to([this.imgBg, this.imgObject], {yPercent: -100, duration: 1.5}, "<+=1")

                    gsGsap.to(this.textWrap, {
                        opacity: 0,
                        duration: 1,
                        scrollTrigger: {
                            trigger: this.textWrap,
                            scrub: true,
                            start: `top top+=${header.height()}`,
                            end: 'bottom top',
                        }
                    })
                })

            },
            buildPc: function () {
                const matchMedia = gsGsap.matchMedia()
                const bgCoverTl = gsGsap.timeline()
                const header = $(".site-navi-bar")

                matchMedia.add("(min-width: 1024px)", () => {
                    const bgCoverStPc = ScrollTrigger.create({
                        trigger: this.inner,
                        scrub: true,
                        animation: bgCoverTl,
                        // start: () => `45% center+=${header.height()}`,
                        start: () => `top top`,
                        pin: true,
                        pinSpacing: false,
                        end: "bottom+=100% bottom",
                    })
                    //
                    bgCoverTl
                      .set([this.imgBg, this.imgObject], {yPercent: 25, scale: 1.2,})
                      .to([this.imgBg, this.imgObject], {yPercent: 0, duration: 0.5})
                      .fromTo(this.imgBg, {opacity: 0}, {opacity: 1, duration: 1})
                      .to([this.imgBg, this.imgObject], {scale: 1.0, duration: 1}, "-=1")
                      // .to([this.imgBg, this.imgObject], {yPercent: -50, duration: 1}, "-=0.5")
                      .fromTo(this.dimmed, {opacity: 0}, {opacity: 1, duration: 2}, ">-=0.2")

                    gsGsap.to(this.textWrap, {
                        opacity: 0,
                        duration: 0.5,
                        scrollTrigger: {
                            trigger: this.textWrap,
                            scrub: true,
                            start: `top top+=${header.height()}`,
                            end: 'bottom top'
                        }
                    })
                    this.obj[0].addEventListener('focus', () => {
                        bgCoverStPc.scroll(bgCoverStPc.start + 1) 
                    })
                })
            },
            reInit : function (e) {
            },
            resizeFunc: function () {
                Util.renderRefresh()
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
                obj : '.cp-bg-change-with-scrolled-v2'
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
                    new win.g2.cpBgChangeWithScrolledV2.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;
}));