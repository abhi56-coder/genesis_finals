(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpOverviewShort = global.g2.cpOverviewShort || {};
    global.g2.cpOverviewShort.Component = factory();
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
                overviewCover : '.cp-overview-short__cover',
                overviewConInr: '.cp-overview-short__content-inner',
                overviewBgImgPc:'.cp-overview-short__bg-img--pc',
                overviewBgImgMo:'.cp-overview-short__bg-img--mo',
                overviewDimmed: '.cp-overview-short__dimmed',
                overviewContent: '.cp-overview-short__content',
                overviewTitle: '.cp-overview-short__title',
                overviewDesc: '.cp-overview-short__desc',
                overviewDescBox: '.cp-overview-short__content-box--2',
                subNaviHeight: null,
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                this.setElements();
                this.bindEvents();
                this.resizeFunc();
                this.build();
            },
            setElements : function () {
                this.overviewCover = this.obj[0].querySelector(this.opts.overviewCover);
                this.overviewConInr = this.obj[0].querySelector(this.opts.overviewConInr);
                this.overviewBgImgPc = this.obj[0].querySelector(this.opts.overviewBgImgPc);
                this.overviewBgImgMo = this.obj[0].querySelector(this.opts.overviewBgImgMo);
                this.overviewDimmed = this.obj[0].querySelector(this.opts.overviewDimmed);
                this.overviewContent = this.obj[0].querySelector(this.opts.overviewContent);
                this.overviewTitle = this.obj[0].querySelector(this.opts.overviewTitle);
                this.overviewDescBox = this.obj[0].querySelector(this.opts.overviewDescBox);
                this.overviewDesc = this.obj[0].querySelector(this.opts.overviewDesc);
            },
            changeEvents : function (event) {
                var events = [],
                    eventNames = event.split(' ');
                for (var key in eventNames) {
                    events.push(eventNames[key] + this.opts.customEvent);
                }
                return events.join(' ');
            },
            bindEvents : function () {
                $(win).on(this.changeEvents('resize orientationchange'), $.proxy(this.resizeFunc, this));
            },
            resizeFunc : function () {
                // this.getSubNaviHeight();
            },
            build : function () {
                const matchMedia = gsGsap.matchMedia();
                const tl = gsGsap.timeline({paused: true})
                
                const overviewSt = ScrollTrigger.create({
                    trigger: this.overviewCover,
                    start: () => `top top`,
                    end: () => `bottom top`,
                    pin: true,
                    scrub: true,
                    animation: tl,
                    anticipatePin: 1,
                    markers: false,
                })

                const aniTl = img => {
                    tl.addLabel('delay', 0)
                    .to(this.overviewTitle, {opacity: 0, duration: 0.4}, 'delay-=0.4')
                    .fromTo(this.overviewDescBox, {opacity: 0}, {opacity: 1, duration: 0.4}, 'delay+=0.35')
                    .fromTo(img, {scale: 1.2},{scale: 1, duration: 1, ease: 'none'}, 'delay')
                    .fromTo(this.overviewDimmed, {opacity: 0}, {opacity: 1, duration: 1, ease: 'none'}, 'delay')
                    .to(this.overviewContent, {yPercent: -50, duration: 1, ease: 'none'}, 'delay')



                    // .to(this.overviewTitle, {opacity: 0, duration: 0.4}, 'delay-=0.4')
                    // .fromTo(this.overviewDescBox, {opacity: 0}, {opacity: 1, duration: 0.4}, 'delay+=0.35')
                    // .fromTo(img, {scale: 1.2},{scale: 1, duration: 1, ease: 'none'}, '<')
                    // .fromTo(this.overviewDimmed, {opacity: 0}, {opacity: 1, duration: 1, ease: 'none'}, '<')
                    // .to(this.overviewContent, {yPercent: -50, duration: 1, ease: 'none'}, '<')
                }

                gsGsap.fromTo(this.overviewDescBox, {opacity: 1}, {
                    opacity: 0, 
                    duration: 1, 
                    ease: 'none',
                    scrollTrigger: {
                        trigger: this.obj[0].nextElementSibling,
                        start: () => 'top bottom',
                        end: () => 'top center',
                        scrub: true,
                    }
                })

                matchMedia.add('(min-width: 1024px)', () => {
                    aniTl(this.overviewBgImgPc);
                })

                matchMedia.add("(max-width: 1023px)", () => {
                    aniTl(this.overviewBgImgMo);
                })

                // focus
                this.overviewTitle.addEventListener('focus', (e) => overviewSt.scroll(overviewSt.start))
                this.overviewDescBox.addEventListener('focus', (e) => overviewSt.scroll(overviewSt.end))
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
    }(this, function () { 'use strict';

    var Component = (function (isUndefined) {
        var win = window,
            $ = win.jQuery,
            Util = win.G2.util;
        function Component (args) {
            var defParams = {
                obj : '.cp-overview-short'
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
                    new win.g2.cpOverviewShort.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

    }));