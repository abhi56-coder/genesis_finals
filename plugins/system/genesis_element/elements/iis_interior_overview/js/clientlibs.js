(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpInteriorOverview = global.g2.cpInteriorOverview || {};
    global.g2.cpInteriorOverview.Component = factory();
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
                input: '.cp-interior-overview__input',
                inner: '.cp-interior-overview__inner',
                intro: '.cp-interior-overview__intro',
                headlineWrap: '.cp-interior-overview__headline-wrap',
                headline: '.cp-interior-overview__headline',
                introImgWrap: '.cp-interior-overview__intro-img-wrap',
                introImg: '.cp-interior-overview__intro-img',
                textWrap : '.cp-interior-overview__text-wrap',
                text: '.cp-interior-overview__text',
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
                this.setScrollTimes();
                this.build();
                this.bindEvents(true);
                this.resizeFunc();
            },
            setElements : function () {
                this.inputList = this.obj[0].querySelectorAll(this.opts.input);
                this.inner = this.obj.find(this.opts.inner);
                this.intro = this.obj.find(this.opts.intro);
                this.introImgWrap = this.obj.find(this.opts.introImgWrap);
                this.headlineWrap = this.obj.find(this.opts.headlineWrap);
                this.headline = this.obj.find(this.opts.headline);
                this.introImg = this.obj.find(this.opts.introImg);
                this.textWrap = this.obj.find(this.opts.textWrap);
                this.text = this.obj.find(this.opts.text);
                this.ScrollTimes = {
                    scrollHeightPC: [10000, [500, 15000]],
                    scrollHeightMobile: [8000, [500, 15000]],
                    delay: [0.2, [0, 3]],
                    duration: [0.3, [0, 3]],
                }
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
            setScrollTimes: function () {
                Array.from(this.inputList).forEach((input) => {
                    const inputName = input.getAttribute('name');
                    const inputValue = input.value;
                    if (inputValue && Number(inputValue) >= 0) {
                        const valueRange = this.ScrollTimes[inputName].at(1);
                        if (inputValue >= valueRange[0] && inputValue <= valueRange[1]) {
                            this.ScrollTimes[inputName][0] = inputValue;
                        }
                    }
                })
            },
            build : function () {
                const endHeightPC = this.ScrollTimes.scrollHeightPC[0];
                const endHeightMobile = this.ScrollTimes.scrollHeightMobile[0];
                const duration = parseFloat(this.ScrollTimes.duration[0]);
                const delay = this.ScrollTimes.delay[0];
                const matchMedia = gsGsap.matchMedia();
                const tl = gsGsap.timeline();
                matchMedia.add({
                    isDesktop: '(min-width: 1024px)',
                    isMobile: '(max-width: 1023px)',
                }, (context) => {
                    const {isDesktop, isMobile} = context.conditions
                    if (isDesktop) {
                        let tlDuration = [];
                        const stPc = ScrollTrigger.create({
                            id: 'interiorOverviewPc',
                            trigger: this.intro,
                            pin: true,
                            scrub: true,
                            start: () => `top top`,
                            end: () => `+=${endHeightPC}`,
                            animation: tl,
                            // markers: true
                        })

                        tl.set(this.introImg[0], {y: 0})
                            .set(this.introImg[1], {y: 0})
                            .to(this.introImg[0], {scale: 1.15, duration, delay})
                            .to(this.introImg[1], {opacity: 1, scale: 1.15, duration}, "<")
                            .to(this.headlineWrap[0], {yPercent: -150, duration}, "<")
                            .to(this.introImgWrap, {scale: 1.2, duration}, "<+=0.3")
                            .from(this.textWrap[0], {opacity: 0}, "<")

                        this.text.each((idx, text) => {

                            if (idx === this.text.length - 1) {
                                tl.to(this.text[idx - 1], {opacity: 0, duration, delay: 0.8}, "<+=0.3")
                                    .to(this.introImgWrap, {yPercent: -44, scale: 1.8, ease: 'none', duration: 0.5}, "<")
                                    .to(this.text[idx], {opacity: 1, duration}, "<+=0.3")

                                tlDuration[idx] = tl._dur;
                            } else {
                                tl
                                    .to(this.introImgWrap, {
                                        scale: 1 + (0.2 * (idx + 2)),
                                        xPercent: idx === 0 ? 10 : 0,
                                        duration,
                                        delay:  0.8
                                    }, `<+=0.5`)
                                idx !== 0
                                    ? tl.to(this.text[idx - 1], {opacity: 0, duration}, "<")
                                        .to(this.text[idx], {opacity: 1, duration}, "<+=0.3")
                                    : tl.to(this.text[idx], {opacity: 1, duration}, "<")

                                tlDuration[idx] = (idx !== 0) ? tl._dur + (duration * (-6 / 17)) + (26 / 85) : tl._dur + (duration * (-6 / 17)) + (26 / 85) - 0.3;
                            }
                        })
                        tl.set({}, {}, "+=0.8")

                        // [웹접근성] 탭 키로 각 텍스트에 포커스가 가도록 설정
                        this.headline[0].addEventListener('focus', function() {
                            let tabScroll = stPc.start;
                            window.scrollTo(0, tabScroll);
                        });
                        this.text.each(function(idx) {
                            this.setAttribute('tabindex', 0);

                            this.addEventListener('focus', function() {
                                let tabScroll = stPc.start + ((stPc.end - stPc.start) * (tlDuration[idx] / tl._dur));
                                window.scrollTo(0, tabScroll);
                            });
                        });
                    } else if (isMobile) {
                        const img = this.introImg.find('img')

                        const stMo = ScrollTrigger.create({
                            id: 'interiorOverviewMo',
                            trigger: this.intro,
                            pin: true,
                            scrub: true,
                            start: () => `top top+=${52}`,
                            end: () => `+=${endHeightMobile}`,
                            animation: tl,
                            // markers: true,
                            onUpdate: self => {
                                self.progress
                            }
                        })

                        tl.set(this.introImg[0], {y: 0})
                            .set(this.introImg[1], {y: 0})
                            .to(this.introImg[1], {opacity: 1, duration: 1.5, delay:0.5}, "<")
                            .to(this.headlineWrap[0], {yPercent: -150, opacity: -0.5, duration: 1.5}, "<-=0.05")
                            .from(this.textWrap[0], {opacity: 0}, "<+=0.3")
                            .to(this.text[0], {opacity: 1, yPercent: 0, duration}, "<+=0.3")
                            .to(img, {scale: 1.4, objectPosition: "50% 50%", yPercent: -10, ease: "Power2.easeInOut", duration: 0.5, delay:0.5}, "<+=0.5")
                            .to(this.text[0], {opacity: 0, duration}, "<")
                            .to(this.text[1], {opacity: 1, yPercent: 0, duration}, "<+=0.3")
                            .to(img, {scale: 1.8, yPercent: -30, duration: 0.5, delay: 0.5}, "<+=0.5")
                            .to(this.text[1], {opacity: 0, duration}, "<")
                            .to(this.text[2], {opacity: 1, yPercent: 0, duration}, "<+=0.3")
                            .set({}, {}, "+=0.5")

                        // [웹접근성] 탭 키로 각 텍스트에 포커스가 가도록 설정
                        this.headline[0].addEventListener('focus', function() {
                            let tabScroll = stMo.start;
                            window.scrollTo(0, tabScroll);
                        });
                        this.text.each(function(idx) {
                            this.setAttribute('tabindex', idx < 3 ? 0 : -1);

                            this.addEventListener('focus', function() {
                                let tabDuration = 0;

                                if (idx == 0) {
                                    tabDuration = 1.8 + (duration * 0.2);
                                } else if (idx > 0) {
                                    if (duration < 1) { tabDuration = 2.55 + ((idx - 1) * 1.3) + (duration * 0.9); }
                                    else if (duration < 2) { tabDuration = 3.55 + ((idx - 1) * 1.4) - ((2 - duration) * 0.2); }
                                    else { tabDuration = 3.65 + ((idx - 1) * 1.5) - ((3 - duration) * 0.2); }
                                }

                                let tabScroll = stMo.start + ((stMo.end - stMo.start) * (tabDuration / tl._dur));
                                window.scrollTo(0, tabScroll);
                            });
                        });
                    }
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
                obj : '.cp-interior-overview'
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
                    new win.g2.cpInteriorOverview.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));