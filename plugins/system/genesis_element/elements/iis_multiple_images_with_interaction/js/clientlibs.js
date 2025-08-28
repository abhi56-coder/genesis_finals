(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpMultipleInteractionImages = global.g2.cpMultipleInteractionImages || {};
    global.g2.cpMultipleInteractionImages.Component = factory();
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
                inner: '.cp-multiple-interaction-images__inner',
                imgWrap: '.cp-multiple-interaction-images__img-wrap',
                img: '.cp-multiple-interaction-images__img',
                text: '.cp-multiple-interaction-images__text',
                textWrap: '.cp-multiple-interaction-images__text-wrap',
                textInner: '.cp-multiple-interaction-images__text-inner',
                previewWrap: '.cp-multiple-interaction-images__preview-wrap',
                previewImgWrap: '.cp-multiple-interaction-images__preview-img-wrap',
                previewImg: '.cp-multiple-interaction-images__preview-img',
                previewTextWrap: '.cp-multiple-interaction-images__preview-text-wrap',
                previewTextInner: '.cp-multiple-interaction-images__preview-text-inner',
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
                this.imgs = this.obj.find(this.opts.img)
                this.carImgs =this.obj[0].querySelectorAll(this.opts.img);
                this.texts = this.obj[0].querySelectorAll(this.opts.text);
                this.textWrap = this.obj.find(this.opts.textWrap)
                this.textInner = this.obj.find(this.opts.textInner)
                this.previewWrap = this.obj.find(this.opts.previewWrap)
                this.previewImgWrap = this.obj.find(this.opts.previewImgWrap)
                this.previewImg = this.obj.find(this.opts.previewImg)
                this.previewImgs = this.obj[0].querySelectorAll(this.opts.previewImg);
                this.previewTextWrap = this.obj.find(this.opts.previewTextWrap)
                this.previewTextInner = this.obj.find(this.opts.previewTextInner)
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

                matchMedia.add("(max-width: 1023px)", () => {
                    const bgCoverStMo = ScrollTrigger.create({
                        trigger: this.inner,
                        pin: true,
                        scrub: true,
                        animation: bgCoverTl,
                        start: () => `top top`,
                        end: () => `${Util.winSize().h * 2}`,
                        // markers: true
                    })
                    bgCoverTl.to(this.imgs[1], {opacity: 1, duration: 0.5})
                      .from(this.textInner, { opacity: 0, duration: 0.3}, "<+=0.2")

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
                })

            },
            buildPc: function () {
                const matchMedia = gsGsap.matchMedia()
                const bgCoverTl = gsGsap.timeline({paused: true})
                const previewTl = gsGsap.timeline({paused: true})

                matchMedia.add("(min-width: 1024px)", () => {
                    const bgCoverStPc = ScrollTrigger.create({
                        trigger: this.inner,
                        pin: true,
                        scrub: true,
                        animation: bgCoverTl,
                        start: () => `top top`,
                        end: () => `${Util.winSize().h * 1.5}`,
                        // markers: true
                    })
                    bgCoverTl.to(this.imgs[1], {opacity: 1, duration: 0.5})
                      .from(this.textInner, {opacity: 0, duration: 0.2}, "<")

                    const previewPc= ScrollTrigger.create({
                        trigger: this.previewWrap,
                        pin: true,
                        scrub: true,
                        animation: previewTl,
                        start: () => `top top`,
                        end: () => `${Util.winSize().h * 1.5}`,
                    })
                    previewTl.fromTo(this.previewImg[1], {opacity: 0}, {opacity: 1})
                      .fromTo(this.previewTextWrap, {opacity: 0}, {opacity: 1}, "<")
                    
                    // 접근성 제어
                    this.obj[0].addEventListener('focus', () => {
                        bgCoverStPc.scroll(bgCoverStPc.start)
                    })
                    this.obj[0].addEventListener('mousedown', e => {
                        e.preventDefault();
                    })
                    this.carImgs.forEach(carImg => {
                        carImg.addEventListener('focus',() => {
                            bgCoverStPc.scroll(bgCoverStPc.start + Util.winSize().h * 1.5 )
                        })
                    })
                    this.texts.forEach((text,index) => {
                        if(index === 0) {
                            text.addEventListener('focus',() => {
                                bgCoverStPc.scroll(bgCoverStPc.start + Util.winSize().h * 1.5 )
                            })
                        }
                    })
                    this.previewImgs.forEach(previewImg => {
                        previewImg.addEventListener('focus', () => {
                            previewPc.scroll(previewPc.start + Util.winSize().h * 1.5 )
                        })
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
                obj : '.cp-multiple-interaction-images'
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
                    new win.g2.cpMultipleInteractionImages.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;
}));