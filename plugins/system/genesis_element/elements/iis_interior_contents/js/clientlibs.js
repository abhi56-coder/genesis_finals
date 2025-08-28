(function (global, factory) {
global = global;
global.g2 = global.g2 || {};
global.g2.cpInteriorContents = global.g2.cpInteriorContents || {};
global.g2.cpInteriorContents.Component = factory();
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
            headline: '.cp-interior-contents__headline',
            headlineWrap: '.cp-interior-contents__headline-wrap',
            headlineDim: '.cp-interior-contents__headline-dim',
            intro: '.cp-interior-contents__intro',
            introImg: '.cp-interior-contents__intro-img',
            introImgMo: '.cp-interior-contents__intro-img--mo',
            introImgPc: '.cp-interior-contents__intro-img--pc',
            swiperRoot: '.cp-interior-contents__swiper',
            overlap: '.cp-interior-contents__overlap-cards',
            overlapimgs : '.cm-overlap-cards__img-inr',
            overlapTabs : '.cm-overlap-cards__tab',
            dimm: '.cp-interior-contents__intro-dimm',
            customEvent : '.Component' + (new Date()).getTime() + Math.random()
        };
        this.opts = Util.def(defParams, (args || {}));
        if (!(this.obj = $(this.opts.obj)).length) return;
        this.init();
    }
    Component.prototype = {
        init : function () {
            Util.bindLazyLoad(this.obj);
            this.setElements() 
            this.initType();
            this.buildPc()
            this.buildMo()
            // this.accessibilityFunc()
            this.bindEvents(true)
        },
        setElements : function () {
            this.component = this.obj[0];
            this.headline = this.obj.find(this.opts.headline)
            this.headlineWrap = this.obj.find(this.opts.headlineWrap)
            this.headlineDim = this.obj.find(this.opts.headlineDim)
            this.intro = this.obj[0].querySelector(this.opts.intro)
            this.introImg = this.obj.find(this.opts.introImg)
            this.introImgMo = this.obj[0].querySelector(this.opts.introImgMo)
            this.introImgPc = this.obj[0].querySelector(this.opts.introImgPc)
            this.swiperRoot = this.obj.find(this.opts.swiperRoot)
            this.dimm = this.obj.find(this.opts.dimm)
            this.overlap = this.obj.find(this.opts.overlap)
            this.overlapimgs = this.overlap.find(this.opts.overlapimgs)
            this.overlapTabs = this.overlap.find(this.opts.overlapTabs)
            this.animationType = this.intro.dataset.animationType || 'A';
            this.isScrollSnap = this.component.classList.contains('scroll-snap');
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
        initType: function () {
            this.intro.classList.add(`type-${this.animationType.toLowerCase()}`);
        },
        getTimeline: function (type, isPc, isMaster) {
            const typeAPc = gsGsap.timeline();
            const typeAMobile = gsGsap.timeline();

            const typeBMsterPC = gsGsap.timeline();
            const typeBDimmPC = gsGsap.timeline();
            const typeBPc = gsGsap.timeline();
            const typeBMsterMobile = gsGsap.timeline();
            const typeBDimmMobile = gsGsap.timeline();
            const typeBMobile = gsGsap.timeline();


            // Type A
            typeAPc.set(this.introImg[0], {y: 0, scale: 1})
                .set(this.introImg[1], {y: 0})
                .to(this.introImg[0], {opacity: 1, scale: 1.15, duration: 1})
                .to(this.introImg[1], {scale: 1.15, duration: 1}, "<")
                .to(this.headline[0], {yPercent: -20, duration: 1}, "<")
                .to(this.headline[0], {opacity: 0, duration: 0.5}, "-=0.5")
            
            typeAMobile.to(this.introImg[0], {opacity: 1, y: 0, scale: 1.05, duration: 0.4})
                .to(this.introImg[1], {opacity: 0, y: 0, scale: 1.05, duration: 0.4}, "<")
                .to(this.headline[0], {yPercent: -120, duration: 1}, "<")
                .to(this.headlineDim[0], {opacity: 0, duration: 0.5}, "<")
                .to(this.introImgMo, {x: () => Util.winSize().w, xPercent: -100, duration: 1}, '-=0.2')

            // Type B
            typeBDimmPC.set(this.introImgPc, {xPercent: 0})
                .to(this.introImg[1], {scale: 1, opacity: 0, duration: 1.4, ease: "power2.out"})
                .to(this.introImg[0], {scale: 1, duration: 1.4, ease: "power2.out"}, '<')
                .to(this.dimm[0], {opacity: 0, duration: 1.4, ease: "power2.out"}, '<')
            
            typeBPc.to(this.introImgPc, {xPercent: 8, duration: 2, ease: "power2.out"}) 
                .to(this.headlineWrap[0], {opacity: 1, duration: 2, ease: "power2.out"}, '<')
            
                  
            typeBDimmMobile.set(this.introImgMo, {xPercent: 0})
                .to(this.introImg[1], {scale: 1, opacity: 0, duration: 1.4, ease: "power2.out"})
                .to(this.introImg[0], {scale: 1, duration: 1.4, ease: "power2.out"}, '<')
                .to(this.dimm[0], {opacity: 0, duration: 1.4, ease: "power2.out"}, '<')
            
            typeBMobile.to(this.introImgMo, {x: '18%', duration: 2, ease: "power2.out"})
                .to(this.headlineWrap[0], {opacity: 1, duration: 2, ease: "power2.out"}, '<')
            

            
            if (this.isScrollSnap) {
                typeAPc.pause();
                typeAMobile.pause();

                typeBDimmPC.pause();
                typeBPc.pause();
                typeBDimmMobile.pause();
                typeBMobile.pause();
            } else {
                // master for scrollTrigger
                typeBMsterPC.add(typeBDimmPC).add(typeBPc);
                typeBMsterMobile.add(typeBDimmMobile).add(typeBMobile);

                typeAPc.pause();
                typeAMobile.pause();

                typeBMsterPC.pause();
                typeBMsterMobile.pause();
            }

            const timelineObj = {
                A: {
                    master: {
                        pc: typeAPc,
                        mobile: typeAMobile,
                    },
                    normal: {
                        pc: [typeAPc],
                        mobile: [typeAMobile],
                    }
                },
                B: {
                    master: {
                        pc: typeBMsterPC,
                        mobile: typeBMsterMobile,
                    },
                    normal: {
                        pc: [typeBDimmPC, typeBPc],
                        mobile: [typeBDimmMobile, typeBMobile],
                    }
                }
            }

            if (isPc) {
                return isMaster ? timelineObj[type].master.pc:  timelineObj[type].normal.pc;
            } else {
                return isMaster ? timelineObj[type].master.mobile : timelineObj[type].normal.mobile;
            }
        },
        buildPc : function () {
            const matchMedia = gsGsap.matchMedia();
            matchMedia.add("(min-width: 1024px)", () => {
                const basicHeight = 1080;
                if (this.isScrollSnap) {
                    const timelines = this.getTimeline(this.animationType, true, false);
                    const tlLength = timelines.length;
                    const scrollHeight = basicHeight * tlLength;

                    const displayAnimation = (index, direction) => {
                        if (direction === 1) {
                            if (index >= 0) {
                                timelines[index].restart();
                            }
                        } else {
                            if (index < tlLength - 1) {
                                timelines[index + 1].reverse();
                            }
                        }
                    }
            
                    let prevSetIndex = undefined;
                    const updateIndex = (index, direction) => {
                        if (prevSetIndex === undefined || prevSetIndex !== index) {
                            prevSetIndex = index;
                            displayAnimation(index, direction);
                        }
                    }

                    this.stPc = ScrollTrigger.create({
                        trigger: this.intro,
                        pin: true,
                        scrub: true,
                        start: () => `top top+=${60}`,
                        end: () => `+=${scrollHeight}`,
                        invalidateOnRefresh: true,
                        snap: {
                            snapTo: 1 / tlLength,
                            duration: 0.5,
                            ease: 'power2.out',
                        },
                        onUpdate: (self) => {
                            if (self.isActive) {
                                const direction = self.direction;
                                let index = Math.round(self.progress * tlLength);
                                updateIndex(index - 1, direction);
                            }
                        }
                    })
                } else {
                    this.stPc = ScrollTrigger.create({
                        trigger: this.intro,
                        pin: true,
                        scrub: true,
                        invalidateOnRefresh: true,
                        start: () => `top top+=${60}`,
                        end: () => `+=${basicHeight}`,
                        animation: this.getTimeline(this.animationType, true, true),
                    })
                }
            })

            if (this.overlap.length > 0) {
                Util.overlapCards('interior', this.overlap, null, -1)
            }
  
        },
        buildMo : function () {
            const matchMedia = gsGsap.matchMedia();

            matchMedia.add("(max-width: 1023px)", () => {
                const basicHeight = 812;
                if (this.isScrollSnap) {
                    const timelines = this.getTimeline(this.animationType, false, false);
                    const tlLength = timelines.length;
                    const scrollHeight = basicHeight * tlLength;

                    const displayAnimation = (index, direction) => {
                        if (direction === 1) {
                            if (index >= 0) {
                                timelines[index].restart();
                            }
                        } else {
                            if (index < tlLength - 1) {
                                timelines[index + 1].reverse();
                            }
                        }
                    }
            
                    let prevSetIndex = undefined;
                    const updateIndex = (index, direction) => {
                        if (prevSetIndex === undefined || prevSetIndex !== index) {
                            prevSetIndex = index;
                            displayAnimation(index, direction);
                        }
                    }

                    ScrollTrigger.create({
                        trigger: this.intro,
                        pin: true,
                        scrub: true,
                        start: () => `top top+=${52}`,
                        end: () => `+=${scrollHeight}`,
                        snap: {
                            snapTo: 1 / tlLength,
                            duration: 0.5,
                            ease: 'power2.out',
                        },
                        invalidateOnRefresh: true,
                        onUpdate: (self) => {
                            if (self.isActive) {
                                const direction = self.direction;
                                let index = Math.round(self.progress * tlLength);
                                updateIndex(index - 1, direction);
                            }
                        }
                    })
                } else {
                    ScrollTrigger.create({
                        trigger: this.intro,
                        pin: true,
                        scrub: true,
                        invalidateOnRefresh: true,
                        start: () => `top top+=${52}`,
                        end: () => `+=${basicHeight * 2}`,
                        animation: this.getTimeline(this.animationType, false, true),
                    })
                }
            })

            if (this.swiperRoot.length > 0) {
                Util.swiperCards(this.swiperRoot);
            }
        },
        // accessibilityFunc: function () {
        //     if (Util.winSize().w > 1023) {
        //         this.overlapSt = ScrollTrigger.getById(`overlapCards-interior`)
        //         this.overlapP = [0, 0.36, 0.67, 0.99]
        //         this.overlapTotalT = Util.winSize().h * 0.5 * this.overlapimgs.length;
        //         this.overlapTabs.each((index, el) => {
        //             el.addEventListener('focus', () => {
        //                 this.overlapSt.scroll(this.overlapSt.start + this.overlapTotalT * this.overlapP[index]);
        //             })
        //         })
        //     }
        // }, 
        resizeFunc: function () {
            // this.accessibilityFunc()
            // if (this.stPc) {
            //     this.stPc.update();
            // }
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
            obj : '.cp-interior-contents'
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
                new win.g2.cpInteriorContents.Component(this.obj.eq(i));
            }
        }
    };
    return new Component();
})();
return Component;

}));
