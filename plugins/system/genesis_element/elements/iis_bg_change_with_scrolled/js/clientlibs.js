(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpBgChangeWithScrolled = global.g2.cpBgChangeWithScrolled || {};
    global.g2.cpBgChangeWithScrolled.Component = factory();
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
                inner: '.cp-bg-change-with-scrolled__inner',
                imgWrap: '.cp-bg-change-with-scrolled__img-wrap',
                imgBg: '.cp-bg-change-with-scrolled__img--bg',
                imgObject: '.cp-bg-change-with-scrolled__img--object',
                textWrap: '.cp-bg-change-with-scrolled__text-wrap',
                textInner: '.cp-bg-change-with-scrolled__text-inner',
                previewWrap: '.cp-bg-change-with-scrolled__preview-wrap',
                previewImgWrap: '.cp-bg-change-with-scrolled__preview-img-wrap',
                previewImg: '.cp-bg-change-with-scrolled__preview-img',
                previewTextWrap: '.cp-bg-change-with-scrolled__preview-text-wrap',
                previewTextInner: '.cp-bg-change-with-scrolled__preview-text-inner',
                dimmed: '.cp-bg-change-with-scrolled__dimmed',
                bottomInner: '.cp-bg-change-with-scrolled__bottom-inner',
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
                this.previewWrap = this.obj.find(this.opts.previewWrap)
                this.previewImgWrap = this.obj.find(this.opts.previewImgWrap)
                this.previewImg = this.obj.find(this.opts.previewImg)
                this.previewTextWrap = this.obj.find(this.opts.previewTextWrap)
                this.previewTextInner = this.obj.find(this.opts.previewTextInner)
                this.dimmed = this.obj.find(this.opts.dimmed)
                this.bottomInner = this.obj.find(this.opts.bottomInner)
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
                const bgCoverTl = gsGsap.timeline({paused: true})
                const header = $(".site-navi-bar")

                matchMedia.add("(max-width: 1023px)", () => {
                    const bgCoverStMo = ScrollTrigger.create({
                        trigger: this.inner,
                        // pin: true,
                        scrub: true,
                        animation: bgCoverTl,
                        // start: () => `45% center+=${header.height()}`,
                        start: () => `top top`,
                        pin: true,
                        pinSpacing: false,
                        end: "bottom+=100%",
                        // markers: true
                    })
                    //
                    bgCoverTl
                        .set([this.imgBg, this.imgObject], {yPercent: 21.1302, scale: 2})
                        .to([this.imgBg, this.imgObject], {yPercent: 0, duration: 0.5})
                        .fromTo(this.imgBg, {opacity: 0}, {opacity: 1, duration: 1}, "-=0.3")
                        .to([this.imgBg, this.imgObject], {scale: 1, duration: 1}, "-=1")
                        .fromTo(this.dimmed, {opacity: 0}, {opacity: 1, duration: 0.5}, "<+=0.5")
                        .to(this.inner, {opacity: 0, duration: 2}, '<+=1.5')

                    gsGsap.to(this.textWrap, {
                        opacity: 0,
                        duration: 1.5,
                        yPercent: -100,
                        scrollTrigger: {
                            trigger: this.textWrap,
                            scrub: true,
                            // start: () => `center bottom-=${header.height()}`,
                            start: `top top+=52`,
                            // end: 'bottom bottom',
                            // markers: true
                        }
                    })

                    const previewTl = gsGsap.timeline({
                        paused: true, scrollTrigger: {
                            trigger: this.previewWrap,
                            pin: true,
                            scrub: true,
                            start: () => `top top`,
                            end: () => `${Util.winSize().h * 1.5}`,
                            // markers: true
                        }
                    })
                    previewTl.fromTo(this.previewImg[1], {opacity: 0}, {opacity: 1})
                        .fromTo(this.previewTextWrap, {opacity: 0}, {opacity: 1}, "<")

                    //[웹접근성] tab focus로 스크롤 이동
                    this.obj.on('focus', function() {
                        let tabScroll = bgCoverStMo.start - header.height();
                        window.scrollTo(0, tabScroll)
                    });
                    this.previewWrap.find('.cp-bg-change-with-scrolled__text').on('focus', function(){
                        let tabScroll = previewTl.scrollTrigger.end;
                        window.scrollTo(0, tabScroll);
                    });
                })

            },
            buildPc: function () {
                const matchMedia = gsGsap.matchMedia()
                const bgCoverTl = gsGsap.timeline({paused: true})
                const header = $(".site-navi-bar")

                matchMedia.add("(min-width: 1024px)", () => {
                    const bgCoverStPc = ScrollTrigger.create({
                        trigger: this.inner,
                        // pin: true,
                        scrub: true,
                        animation: bgCoverTl,
                        // start: () => `45% center+=${header.height()}`,
                        start: () => `top top`,
                        pin: true,
                        pinSpacing: false,
                        end: `${Util.winSize().h * 4}`,
                        // markers: true,
                    })

                    bgCoverTl
                        .set([this.imgBg, this.imgObject], {xPercent: 40, scale:  1.4289693593})
                        .to([this.imgBg, this.imgObject], {xPercent: 0, duration: 0.5, delay: 0.3})
                        .to(this.textWrap, {xPercent: -100, opacity: 0, duration: 1, ease:'none'}, "-=0.5")
                        .fromTo(this.imgBg, {opacity: 0}, {opacity: 1, duration: 1}, "-=0.2")
                        .to([this.imgBg, this.imgObject], {scale: 1, duration: 1}, "-=1")
                        .fromTo(this.dimmed, {opacity: 0}, {opacity: 1, duration: 0.5}, "<")
                        .to(this.inner, {opacity: 0, duration: 2}, '<+=1.5')

                    gsGsap.to(this.textWrap[0], {
                        opacity: 0,
                        duration: 0.5,
                        scrollTrigger: {
                            trigger: this.textWrap[0],
                            scrub: true,
                            start: `top top+=${header.height()}`,
                            end: 'bottom bottom'
                        }
                    })

                    const bottomTl = ScrollTrigger.create({
                        trigger: this.bottomInner,
                        // pin: true,
                        scrub: true,
                        start: `top top`,
                        end: `${Util.winSize().h * 1}`,
                        // markers: true
                    })

                    const previewTl = gsGsap.timeline({
                        paused: true, scrollTrigger: {
                            trigger: this.previewWrap,
                            pin: true,
                            scrub: true,
                            start: () => `top top`,
                            end: () => `${Util.winSize().h * 2}`,
                            // markers: true
                        }
                    })
                    previewTl.fromTo(this.previewImg[1], {opacity: 0}, {opacity: 1})
                        .fromTo(this.previewTextWrap, {opacity: 0}, {opacity: 1}, "<")

                    //[웹접근성] tab focus로 스크롤 이동
                    this.obj.on('focus', function() {
                        let tabScroll = bgCoverStPc.start
                        window.scrollTo(0, tabScroll)
                    });
                    this.previewWrap.find('.cp-bg-change-with-scrolled__text').on('focus', function(){
                        let tabScroll = previewTl.scrollTrigger.end;
                        window.scrollTo(0, tabScroll);
                    });
                })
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
                obj : '.cp-bg-change-with-scrolled'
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
                    new win.g2.cpBgChangeWithScrolled.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;
}));