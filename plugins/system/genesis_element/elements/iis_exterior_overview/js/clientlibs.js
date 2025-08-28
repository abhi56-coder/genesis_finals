(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpExteriorOverview = global.g2.cpExteriorOverview || {};
    global.g2.cpExteriorOverview.Component = factory();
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
                inner: '.cp-exterior-overview__inner',
                intro: '.cp-exterior-overview__intro',
                headline: '.cp-exterior-overview__headline',
                introItem: '.cp-exterior-overview__item',
                introImg: '.cp-exterior-overview__intro-img',
                textWrap: '.cp-exterior-overview__text-wrap',
                textInner: '.cp-exterior-overview__text-inner',
                text: '.cp-exterior-overview__text',
                dimmed: '.cp-exterior-overview__item--dim',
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
                this.setElements()
                this.buildPc()
                this.buildMo()
                this.bindEvents(true)
                this.resizeFunc()
            },
            setElements : function () {
                this.inner = this.obj.find(this.opts.inner)
                this.intro = this.obj.find(this.opts.intro)
                this.headline = this.obj.find(this.opts.headline)
                this.introItem = this.obj.find(this.opts.introItem)
                this.introImg = this.obj.find(this.opts.introImg)
                this.textWrap = this.obj.find(this.opts.textWrap)
                this.textInner = this.obj.find(this.opts.textInner)
                this.text = this.obj.find(this.opts.text)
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
            buildPc : function () {
                const matchMedia = gsGsap.matchMedia()
                const pcTl = gsGsap.timeline()

                if (!this.intro[0]) return


                matchMedia.add("(min-width: 1024px)", () => {
                    const pcSt = ScrollTrigger.create({
                        trigger: this.intro,
                        pin: true,
                        scrub: true,
                        start: () => `top top`,
                        end: () => `+=16000`,
                        // markers: true,
                        animation: pcTl
                    })

                    gsGsap.to(this.headline, {
                        opacity:0,
                        duration: 0.5,
                        yPercent: 100,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: this.headline,
                            scrub: true,
                            start: () => `top top+=${60}`,
                            end: () => `bottom top`
                        }
                    })

                    pcTl.to(this.introImg[0], {scale: 1.2, duration: 0.5})
                        .fromTo(this.text[0], {opacity: 0}, {opacity: 1, duration: 0.4}, '<')
                        .to(this.introImg[0], {scale: 1.8, xPercent: 7, duration: 0.5}, '<+=0.5')
                        .to(this.text[0], {opacity:0, duration: 0.4}, '<')
                        .fromTo(this.text[1], {opacity: 0}, {opacity: 1, duration: 0.4}, '<')

                        .to(this.introImg[0], {xPercent: -42, scale: 2, duration: 0.5}, '<+=0.5')
                        .to(this.text[1], {opacity:0, duration: 0.4}, '<')
                        .fromTo(this.text[2], {opacity: 0}, {opacity: 1, duration: 0.4}, '<')

                        .to(this.introItem[1], {yPercent: -100, duration: 0.5}, '<+=0.5')
                        .to(this.introItem[0], {yPercent: -30, duration: 0.5}, '<')
                        .to(this.text[2], {yPercent: -300, duration: 0.5}, '<')
                        .to(this.dimmed[0], {opacity: 1, duration: 0.4}, '<')
                        // item 2 interaction
                        .to(this.introImg[1], {scale: 1.3, xPercent:-7, duration: 0.5}, '<+=0.5')

                        .fromTo(this.text[3], {opacity: 0}, {opacity: 1, duration: 0.4}, '<')
                        .to(this.introImg[1], {xPercent: -20, scale: 1.5, duration: 0.5}, '<+=0.5')
                        .to(this.text[3], {opacity:0, duration: 0.2}, '<')

                        .fromTo(this.text[4], {opacity: 0}, {opacity: 1, duration: 0.4}, '<+=0.5')
                        .to(this.introItem[2], {yPercent: -100, duration: 0.5}, '<+=0.5')
                        .to(this.introItem[1], {yPercent: -130, duration: 0.5}, '<')
                        .to(this.text[4], {yPercent: -300, duration: 0.5}, '<')
                        .to(this.dimmed[1], {opacity: 1, duration: 0.4}, '<')
                        // item 3 interaction
                        .fromTo(this.text[5], {opacity: 0}, {opacity: 1, duration: 0.4}, '<+=0.5')
                        .fromTo(this.introImg[2], {transformOrigin: '50% 10%', scale: 1.2}, {scale: 1, duration: 0.5}, '<+=0.5')
                        .to(this.text[5], {opacity:0, duration: 0.4}, '<')
                        .fromTo(this.text[6], {opacity: 0}, {opacity: 1, duration: 0.4}, '<+=0.5')
                        .to(this.introItem[3], {yPercent: -100, duration: 0.5}, '<+=0.5')
                        .to(this.introItem[2], {yPercent: -130, duration: 0.5}, '<')
                        .to(this.text[6], {yPercent: -300, duration: 0.4}, '<')
                        .to(this.dimmed[2], {opacity: 1, duration: 0.4, delay: 0.3}, '<')
                        // item 4 interaction
                        .fromTo(this.introImg[3], { scale: 1.3}, {scale: 1, duration: 0.3}, '<+=0.5')
                        .fromTo(this.text[7], {opacity: 0}, {opacity: 1, duration: 0.4}, '<')
                        .set({}, {}, "+=0.5")

                    // [웹접근성] 탭 키로 각 텍스트에 포커스가 가도록 설정
                    this.text.each(function(idx) {
                        this.addEventListener('focus', function() {
                            let tabDuration = 0;

                            switch (idx) {
                                case 0: tabDuration = 0.5; break;
                                case 1: tabDuration = 1; break;
                                case 2: tabDuration = 1.5; break;
                                case 3: tabDuration = 2.5; break;
                                case 4: tabDuration = 3.4; break;
                                case 5: tabDuration = 4.4; break;
                                case 6: tabDuration = 5.4; break;
                                case 7: tabDuration = 6.7; break;
                                default: return;
                            }
                            
                            let tabScroll = pcSt.start + ((pcSt.end - pcSt.start) * (tabDuration / pcTl._dur));
                            window.scrollTo(0, tabScroll);
                        });
                    });
                })
            },
            buildMo: function () {
                const matchMedia = gsGsap.matchMedia()
                const moTl = gsGsap.timeline()
                const duration = {
                    slow: 0.8,
                    fast: 0.6,
                    verySlow: 1.2
                }
                const step = {
                    slow: '<+=0.8',
                    fast: '<+=0.6',
                    jump: '<+=1.2'
                }

                if (!this.intro[0]) return
                matchMedia.add("(max-width: 1023px)", () => {
                    const St = ScrollTrigger.create({
                        trigger: this.intro,
                        pin: true,
                        scrub: true,
                        smooth: 2,
                        start: () => `top top`,
                        end: () => `+=13500`,
                        // markers: false,
                        animation: moTl
                    })

                    gsGsap.to(this.headline, {
                        opacity:0,
                        duration: 0.5,
                        yPercent: 30,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: this.headline,
                            scrub: true,
                            start: () => `top top+=${60}`,
                            end: () => `bottom top`
                        }
                    })

                    moTl
                        .to(this.introImg[0].querySelectorAll('img')[1], {objectPosition: "45% 50%", scale: 1.2, duration: duration.slow}, '<')
                        .fromTo(this.text[0], {opacity: 0}, {opacity: 1, duration: duration.fast,}, step.fast)
                        .to(this.introImg[0].querySelectorAll('img')[1], {objectPosition: "30% 50%",scale: 1.6, duration: duration.slow}, step.slow)
                        .to(this.text[0], {opacity:0, duration: duration.fast}, '<')
                        .fromTo(this.text[1], {opacity: 0}, {opacity: 1, duration: duration.fast}, step.fast)
                        .to(this.introImg[0].querySelectorAll('img')[1], {objectPosition: `66% 50%`, duration: duration.slow}, step.slow)
                        .to(this.introImg[0].querySelectorAll('img')[1], {objectPosition: `70% 50%`, scale: 2.5, duration: duration.slow}, step.slow)
                        .to(this.text[1], {opacity:0, duration: duration.fast}, '<')
                        .fromTo(this.text[2], {opacity: 0}, {opacity: 1, duration: duration.fast, delay:0.2}, step.fast)
                        .to(this.introItem[1], {yPercent: -100, duration: duration.verySlow, ease: 'none'}, step.jump)
                        .to(this.introItem[0], {yPercent: -30, duration: duration.verySlow }, '<')
                        .to(this.text[2], {yPercent: -300, duration: duration.verySlow }, '<')
                        .to(this.dimmed[0], {opacity: 1, duration: duration.verySlow}, '<')
                        // item 2 interaction
                        .to(this.introImg[1].querySelectorAll('img')[1], {scale: 1.2, duration: duration.slow}, step.jump)
                        .fromTo(this.text[3], {opacity: 0}, {opacity: 1, duration: duration.fast}, '<')
                        .to(this.introImg[1].querySelectorAll('img')[1], {objectPosition: "60% 50%", scale: 1.5, duration: duration.slow}, step.jump)
                        .to(this.text[3], {opacity:0, duration: 0.1}, '<')
                        .fromTo(this.text[4], {opacity: 0}, {opacity: 1, duration: duration.fast, delay:0.2}, step.slow)
                        .to(this.introItem[2], {yPercent: -100, duration: duration.verySlow, ease: 'none'}, step.jump)
                        .to(this.introItem[1], {yPercent: -130, duration: duration.verySlow}, '<')
                        .to(this.text[4], {yPercent: -300, duration: duration.verySlow}, '<')
                        .to(this.dimmed[1], {opacity: 1, duration: duration.verySlow}, '<')
                        // item 3 interaction
                        .fromTo(this.text[5], {opacity: 0}, {opacity: 1, duration: duration.fast}, step.slow)
                        .fromTo(this.introImg[2].querySelectorAll('img')[1], {scale: 1.4, objectPosition: '44% 50%'}, {scale: 1, objectPosition: '50% 50%', duration: duration.slow}, step.jump)
                        .to(this.text[5], {opacity:0, duration: 0.1}, '<')
                        .fromTo(this.text[6], {opacity: 0}, {opacity: 1, duration: duration.fast, delay:0.2}, step.slow)
                        .to(this.introItem[3], {yPercent: -100, duration: duration.verySlow, ease: 'none'}, step.jump)
                        .to(this.introItem[2], {yPercent: -130, duration: duration.verySlow}, '<')
                        .to(this.text[6], {yPercent: -300, duration: duration.verySlow}, '<')
                        .to(this.dimmed[2], {opacity: 1, duration: duration.verySlow}, '<')
                        // item 4 interaction
                        .fromTo(this.introImg[3].querySelectorAll('img')[1], {transformOrigin: 'top', objectPosition: '70% 0%', scale: 1.3}, {scale: 1, duration: duration.slow}, step.jump)
                        .fromTo(this.text[7], {opacity: 0}, {opacity: 1, duration: duration.slow}, '<')
                        .set({}, {}, "+=1")

                    // [웹접근성] 탭 키로 각 텍스트에 포커스가 가도록 설정
                    this.text.each(function(idx) {
                        this.addEventListener('focus', function() {
                            let tabDuration = 0;

                            switch (idx) {
                                case 0: tabDuration = 1.2; break;
                                case 1: tabDuration = 2.6; break;
                                case 2: tabDuration = 5; break;
                                case 3: tabDuration = 7.6; break;
                                case 4: tabDuration = 9.6; break;
                                case 5: tabDuration = 11.6; break;
                                case 6: tabDuration = 13.8; break;
                                case 7: tabDuration = 16.4; break;
                                default: return;
                            }
                            
                            let tabScroll = St.start + ((St.end - St.start) * (tabDuration / moTl._dur));
                            window.scrollTo(0, tabScroll);
                        });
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
                obj : '.cp-exterior-overview'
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
                    new win.g2.cpExteriorOverview.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));