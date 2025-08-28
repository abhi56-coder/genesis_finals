(function (global, factory) {
global = global;
global.g2 = global.g2 || {};
global.g2.cpInteriorContentsBgChange = global.g2.cpInteriorContentsBgChange || {};
global.g2.cpInteriorContentsBgChange.Component = factory();
}(this, function () { 'use strict';

var Component = (function (isUndefined) {
    var win = window,
        $ = win.jQuery,
        Util = win.G2.util;
    function Component (container, args) {
        if (!(this instanceof Component)) {
            return new Component(container, args);
        }
        var defParams = {
            obj : container,
            headline: '.cp-interior-contents-bg-change__headline',
            headlineDim: '.cp-interior-contents-bg-change__headline-dim',
            intro: '.cp-interior-contents-bg-change__intro',
            introImg: '.cp-interior-contents-bg-change__intro-img',
            introImgMo: '.cp-interior-contents-bg-change__intro-img--mo',
            swiperRoot: '.cp-interior-contents-bg-change__swiper',
            swiperItem: '.cm-swiper-cards__item',
            swiperItemTitle: '.cm-swiper-cards__title',
            swiperItemSport: '.cm-swiper-cards__item.is-sport',
            overlap: '.cp-interior-contents-bg-change__overlap-cards',
            overlapimgs : '.cm-overlap-cards__img-inr',
            overlapimg : '.cm-overlap-cards__img',
            overlapCardsSports : '.cm-overlap-cards__img.is-sport',
            overlapWrap: '.cm-overlap-cards__img-wrap',
            overlapTabs: '.cm-overlap-cards__tab',
            overlapTitle: '.cm-overlap-cards__title',
            shadowSport: '.cp-interior-contents-bg-change__sequence-shadow.is-sport',
            customEvent : '.Component' + (new Date()).getTime() + Math.random()
        };
        this.opts = Util.def(defParams, (args || {}));
        if (!(this.obj = $(this.opts.obj)).length) return;
        this.init();
    }
    Component.prototype = {
        init : function () {
            this.setElements() 
            this.buildPc()
            this.buildMo()
            this.bindEvents(true)
            this.resizeFunc()
        },
        setElements : function () {
            this.headline = this.obj.find(this.opts.headline)
            this.headlineDim = this.obj.find(this.opts.headlineDim)
            this.intro = this.obj.find(this.opts.intro)
            this.introImg = this.obj.find(this.opts.introImg)
            this.introImgMo = this.obj.find(this.opts.introImgMo)
            this.swiperRoot = this.obj.find(this.opts.swiperRoot)
            this.swiperItem = this.obj.find(this.opts.swiperItem)
            this.swiperItemSport = this.obj.find(this.opts.swiperItemSport)
            this.swiperItemTitle = this.obj.find(this.opts.swiperItemTitle)
            this.overlap = this.obj.find(this.opts.overlap)
            this.overlapimgs = this.overlap.find(this.opts.overlapimgs)
            this.overlapTabs = this.overlap.find(this.opts.overlapTabs)
            this.overlapimg = this.overlap.find(this.opts.overlapimg)
            this.overlapCardsSports = this.overlap.find(this.opts.overlapCardsSports)
            this.overlapTitle = this.overlap.find(this.opts.overlapTitle)
            this.overlapWrap = this.overlap.find(this.opts.overlapWrap)
        },
        changeEvents : function (event) {
            var events = [],
                eventNames = event.split(' ');
            for (var key in eventNames) {
                events.push(eventNames[key] + this.opts.customEvent);
            }
            return events.join(' ');
        },
        bindEvents : function (type) {
            if (type) {
                  $(win).on(this.changeEvents('resize orientationchange load'), $.proxy(this.resizeFunc, this));
              } else {
                  $(win).off(this.changeEvents('resize orientationchange load'));
            }
        },
        resizeFunc : function () {
            console.log("resizeFunc");        
        },
        buildPc : function () {
            const imagesNum =  this.overlapimgs.length
            const imagesSportsNum = this.overlapCardsSports.length 
            const customTrigger = ((imagesNum - imagesSportsNum)/imagesNum)
            const introTlPc = gsGsap.timeline();
            const matchMedia = gsGsap.matchMedia();

            matchMedia.add("(min-width: 1024px)", () => {
                this.stPc = ScrollTrigger.create({
                    trigger: this.intro,
                    pin: true,
                    scrub: true,
                    anticipatePin: 1,
                    start: () => `top top`,
                    end: () => `+=${Util.winSize().h}`,
                    animation: introTlPc,
                })

                introTlPc.set(this.introImg[0], {y: 0})
                    .set(this.introImg[1], {y: 0})
                    .to(this.introImg[0], {opacity: 1,})
                    .to(this.headline[0], {yPercent: -150}, "<")

                const changeBackground = {
                    type: 'custom',
                    animation: (tl) => {
                        tl.fromTo(this.obj[0], {backgroundColor: '#FFFFFF'}, {backgroundColor: '#000000', duration : 0.1}, `moveImg+=${customTrigger}`)
                        tl.fromTo(this.overlapTitle, {color: '#000000'}, {color : '#FFFFFF', duration : 0.1}, `moveImg+=${customTrigger}`)
                    }
                }
                Util.overlapCards('interiorBgChange', this.overlap , changeBackground, 0)
        
            })
                        
        },
        buildMo : function () {
            const introTlMo = gsGsap.timeline();
            const matchMedia = gsGsap.matchMedia();
            const clamp = (val, min, max) => val < min ? min : val > max ? max : val;
            const normalize = (val, min, max) => (clamp(val, min, max) - min) / (max - min);

            matchMedia.add("(max-width: 1023px)", () => {
                const itemNum = this.swiperItem.length
                const itemSportsNum = this.swiperItemSport.length
                const slideTit = this.swiperItemTitle

                new Swiper(this.swiperRoot, {
                    breakpoints: {
                        768: {
                            slidesPerView: 1.5,
                        },
                    },
                    slidesPerView: 1.13,
                    spaceBetween: 12,
                    centeredSlides: true,
                    on: {
                        progress:  function (progress) {
                            const slideProgress = normalize(progress, (1 / (itemNum - 1)) * (itemNum - itemSportsNum) - (1 / (itemNum - 1)) / itemNum , (1 / (itemNum - 1)) * (itemNum - itemSportsNum));
                            // const slideProgress = normalize(
                            //     progress, // var
                            //     Util.winSize().w > 768  // min
                            //         ? ((1 - (1 / (itemNum * 1.62))) / (itemNum - 2)) * (itemNum - itemSportsNum) - ((1 - (1 / (itemNum * 1.62))) / (itemNum - 2)) // table 
                            //         : (1 / (itemNum - 1)) * (itemNum - itemSportsNum) - (1 / (itemNum - 1)), // mobile
                            //     Util.winSize().w > 768 // max
                            //         ? ((1 - (1 / (itemNum * 1.5))) / (itemNum - 2)) * (itemNum - itemSportsNum) // table
                            //         : (1 / (itemNum - 1)) * (itemNum - itemSportsNum) // mobile
                            // );
                            const slideDimmed = document.querySelector('.cp-interior-contents-bg-change__swiper__dimmed')
                            const slideProgressR = 255 * slideProgress * 1.4
                            slideDimmed.style.opacity = slideProgress
                            slideTit.each((index, el) => {
                                el.style.color = `rgb(${slideProgressR}, ${slideProgressR}, ${slideProgressR})`;
                            });  
                        },
                    },
                })

                ScrollTrigger.create({
                    trigger: this.intro,
                    pin: true,
                    scrub: true,
                    anticipatePin: 1,
                    start: () => `top top+=${52}`,
                    end: () => `+=${Util.winSize().h * 2}`,
                    animation: introTlMo,
                })
                introTlMo.to(this.introImg[0], {opacity: 1, y: 0, duration: 0.4})
                    .to(this.introImg[1], {opacity: 0, y: 0, duration: 0.4}, "<")
                    .to(this.headline[0], {yPercent: -200, duration: 0.4}, "<")
                    .to(this.headlineDim[0], {opacity: 0, duration: 0.25}, "<+=0.15")
                    .to(this.introImgMo, {x: () => Util.winSize().w, xPercent: -100, duration: 0.6})
            })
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
            obj : '.cp-interior-contents-bg-change'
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
                new win.g2.cpInteriorContentsBgChange.Component(this.obj.eq(i));
            }
        }
    };
    return new Component();
})();
return Component;

}));
