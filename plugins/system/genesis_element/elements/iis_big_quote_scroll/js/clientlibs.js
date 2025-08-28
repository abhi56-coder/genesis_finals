(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpBigQuoteImgScroll = global.g2.cpBigQuoteImgScroll || {};
    global.g2.cpBigQuoteImgScroll.Component = factory();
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
                inner: '.cp-big-quote-img-scroll__inner',
                intro: '.cp-big-quote-img-scroll__intro',
                item: '.cp-big-quote-img-scroll__item',
                itemText: '.cp-big-quote-img-scroll__text',
                itemImg: '.cp-big-quote-img-scroll__item-img',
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
                this.buildPc();
                this.bulidMo();
                this.bindEvents(true);
                this.resizeFunc();
            },
            setElements : function () {
                this.inner = this.obj.find(this.opts.inner)
                this.intro = this.obj.find(this.opts.intro)
                this.item = this.obj.find(this.opts.item)
                this.itemText = this.obj.find(this.opts.itemText)
                this.itemImg = this.obj.find(this.opts.itemImg)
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
                const pcTl =  gsGsap.timeline()

                matchMedia.add('(min-width:1024px)', () => {
                    const st = ScrollTrigger.create({
                        trigger: this.inner,
                        pin: true,
                        scrub: true,
                        start: () => `top top`,
                        end: () => `+=8000`,
                        // markers: true,
                        animation: pcTl
                    })
                    this.itemImg.each((idx, el) => {
                        const isLast = idx === this.itemImg.length - 1
                        if (idx === 0) {
                            pcTl.to(this.itemImg[idx], {scale: 1.2, duration: 0.3})
                                .to(this.itemText[idx], {opacity: 1, duration: 0.3,}, "<")
                                .to(this.itemImg[idx], {scale: 1.5, duration: 0.3}, "<+=0.5")
                                .to(this.itemText[idx], {opacity: 0, duration: 0.3}, "<")
                                .to(this.itemText[idx + 1], {opacity: 1, duration: 0.3}, "<+=0.3")
                                .to(this.item[idx], {yPercent: -30, opacity: 0, duration: 0.5, ease: "none"}, "<+=0.3")
                                .to(this.item[idx + 1], {yPercent: -100, duration: 0.5, ease: "none"}, "<")
                        } else {
                            pcTl.to(this.itemText[idx + 1], {opacity: 1, duration: 0.5, delay: 0.3}, "<+=0.3")
                              .to(this.item[idx], {yPercent: isLast ? -100 : -130, opacity: isLast ? 1 : 0, duration: 0.5, ease: "none"}, !isLast?"<+=0.3":"<")
                            !isLast && pcTl.to(this.item[idx + 1], {yPercent: -100, duration: 0.5, ease: "none"}, "<")
                        }
                    })

                    // [웹접근성] 탭 키로 각 텍스트에 포커스가 가도록 설정
                    this.itemText.each(function(idx) {
                        this.addEventListener('focus', function() {
                            let tabDuration = 0;

                            if (idx == 0) { tabDuration = 0.3; }
                            else if (idx > 0) { tabDuration = 1.1 + ((idx - 1) * 0.9); }
                            
                            let tabScroll = st.start + ((st.end - st.start) * (tabDuration / pcTl._dur));
                            window.scrollTo(0, tabScroll);
                        });
                    });
                })
            },
            bulidMo: function () {
                const matchMedia = gsGsap.matchMedia()
                const moTl =  gsGsap.timeline()
                const itemLength = this.item.length * 3
                const duration = {
                    slow: 0.8,
                    fast: 0.6,
                    verySlow: 1.2,
                }
                const step = {
                    slow: '<+=0.8',
                    fast: '<+=0.6',
                    jump: '<+=1.2'
                }

                matchMedia.add('(max-width:1023px)', () => {
                    const st = ScrollTrigger.create({
                        trigger: this.inner,
                        pin: true,
                        scrub: true,
                        start: () => `top top`,
                        end: () => `+=8000`,
                        animation: moTl,
                        // markers: true,
                    })

                    this.itemImg.each((idx, el) => {
                        if (idx === 0) {
                            moTl.to(this.itemImg[idx], {scale: 1.5, duration: duration.slow})
                                .to(this.itemText[idx], {opacity: 1, duration: duration.slow}, "<")
                                .to(this.itemImg[idx], {scale: 2.3, xPercent: 40, duration: duration.slow}, step.jump)
                                .to(this.itemText[idx], {opacity: 0, duration: duration.slow}, "<")
                                .to(this.itemText[idx + 1], {opacity: 1, duration: duration.fast}, step.fast)
                                .to(this.item[idx], {yPercent: -30, opacity: 0, duration: duration.slow}, step.jump)
                                .to(this.item[idx + 1], {yPercent: -100, duration: duration.verySlow, ease: "none"}, "<")
                        } else {
                            const lastScene = idx === this.itemImg.length - 1
                            moTl.to(this.itemText[idx + 1], {opacity: 1, duration: duration.fast}, step.jump)
                                .to(this.itemImg[idx], {scale: idx === 2 ? 2 : 1.2}, "<")
                                .to(this.item[idx], {
                                    yPercent: lastScene ? -100 : -130,
                                    opacity: lastScene ? 1 : 0,
                                    duration: duration.slow
                                }, step.slow)
                            moTl.to(this.item[idx + 1], {
                                yPercent: -100,
                                duration: duration.slow,
                                ease: "none"
                            }, "<")
                        }
                    })
                    
                    // [웹접근성] 탭 키로 각 텍스트에 포커스가 가도록 설정
                    this.itemText.each(function(idx) {
                        this.addEventListener('focus', function() {
                            let tabDuration = 0;

                            if (idx == 0) { tabDuration = 0.8; }
                            else if (idx == 1) { tabDuration = 2.4; }
                            else if (idx > 1) { tabDuration = 4.8 + ((idx - 2) * 2); }
                                                        
                            let tabScroll = st.start + ((st.end - st.start) * (tabDuration / moTl._dur));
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
                obj : '.cp-big-quote-img-scroll'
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
                    new win.g2.cpBigQuoteImgScroll.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));