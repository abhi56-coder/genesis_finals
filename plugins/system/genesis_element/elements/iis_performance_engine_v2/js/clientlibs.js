(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpPerformanceengineV2 = global.g2.cpPerformanceengineV2 || {};
    global.g2.cpPerformanceengineV2.Component = factory();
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
                inner: '.cp-performance-engine-v2__inner',
                imgWrap: '.cp-performance-engine-v2__img-wrap',
                imgBox: '.cp-performance-engine-v2__img-box',
                img: '.cp-performance-engine-v2__img',
                textWrap: '.cp-performance-engine-v2__text-wrap',
                text: '.cp-performance-engine-v2__text',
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
                this.buildGalleryTab();
                this.buildPc()
                this.buildMo()
                this.bindEvents(true)
                this.resizeFunc()
            },
            setElements : function () {
                this.inner = this.obj.find(this.opts.inner)
                this.imgWrap = this.obj.find(this.opts.imgWrap)
                this.imgBox = this.obj.find(this.opts.imgBox)
                this.imgs = this.obj.find(this.opts.img)
                this.imglist = Array.from(this.obj[0].querySelectorAll(this.opts.img))
                this.textWrap = this.obj.find(this.opts.textWrap)
                this.text = this.obj.find(this.opts.text)
                this.textlist = Array.from(this.obj[0].querySelectorAll(this.opts.text))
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
            buildGalleryTab : function () {
                new galleryTab(this.obj, null, this.changeArrowGradient);
            },

            changeArrowGradient : function (target) {
                if (target) {
                    // 맵 배경색에 따른 화살표 그라데이션 색상 교체
                    this.tabBtnAll.forEach((el, idx, arr) => {
                        const $tabBox = target.parentElement.parentElement.parentElement.parentElement;

                        if (target.parentElement === arr[2] || target.parentElement === arr[3]) {
                            $tabBox.classList.add('active');
                        } else {
                            $tabBox.classList.remove('active');
                        }
                    })
                }
            },
            buildPc : function () {
                const matchMedia = gsGsap.matchMedia()
                const tl = gsGsap.timeline({paused: true})
                const imgNum = this.imgs.length

                matchMedia.add("(min-width: 1024px)", () => {

                    gsGsap.from(this.imgBox, {opacity:0, ease: "Power2.easeInOut", scrollTrigger: {
                            trigger: this.imgBox,
                            scrub: true,
                            start: "top bottom",
                            end: "bottom bottom",
                            // markers: true
                        }})

                    const st = ScrollTrigger.create({
                        trigger: this.inner,
                        pin: true,
                        scrub: true,
                        start: () => `top+${60} top`,
                        end: () => `+=2500`,
                        animation: tl,
                        anticipatePin: 1

                    })

                    tl.to(this.imgs[1], {opacity: 0.5, duration: 0.5}, '<+=0.5')
                      .to(this.text[0], {opacity: 1, duration: 0.3}, '<')
                      .to(this.imgBox, {scale: 0.78, duration: 0.2, delay: 0.5}, '<+=0.5')
                      .to(this.imgs[1], {opacity: 0, duration: 0.2}, '<')
                      .to(this.text[0], {opacity: 0, duration: 0.2}, '<')
                      .to(this.text[1], {opacity: 1, duration: 0.3}, '<+=0.2')
                    
                    // [웹접근성] 탭 키로 각 항목에 포커스가 가도록 설정
                    this.imgs[0].addEventListener('focus', function() {
                        let tabScroll = st.start;
                        window.scrollTo(0, tabScroll);
                    });
                    this.imgs[1].addEventListener('focus', function() {
                        let tabScroll = st.start;
                        window.scrollTo(0, tabScroll);
                    });
                    this.text[0].addEventListener('focus', function() {
                        let tabScroll = st.start + ((st.end - st.start) * (1 / tl._dur));
                        window.scrollTo(0, tabScroll);
                    });
                    this.text[1].addEventListener('focus', function() {
                        let tabScroll = st.start + ((st.end - st.start) * (2 / tl._dur));
                        window.scrollTo(0, tabScroll);
                    });
                })
            },
            buildMo: function () {
                const matchMedia = gsGsap.matchMedia()
                const tl = gsGsap.timeline()

                matchMedia.add("(max-width: 1023px)", () => {
                    const st = ScrollTrigger.create({
                        trigger: this.inner,
                        pin: true,
                        scrub: true,
                        start: () => `top+${52} top`,
                        end: () => `+=4000`,
                        // markers: true,
                        animation: tl,
                    })
                    tl.to(this.imgs[1], {opacity: 0.5, duration: 0.2, delay: 0.1}, '<')
                      .to(this.text[0], {opacity: 1, duration: 0.25}, '<')
                      .to(this.imgBox, {scale: 1.16615, right:'-17%', duration: 0.25}, '<+=0.35')
                      .to(this.imgs[1], {opacity: 0, duration: 0.25}, '<')
                      .to(this.text[0], {opacity: 0, y:-20, duration: 0.25}, '<')
                      .to(this.text[1], {opacity: 1, duration: 0.4}, '<+=0.2')

                      // [웹접근성] 탭 키로 각 항목에 포커스가 가도록 설정
                    this.imgs[0].addEventListener('focus', function() {
                        let tabScroll = st.start;
                        window.scrollTo(0, tabScroll);
                    });
                    this.imgs[1].addEventListener('focus', function() {
                        let tabScroll = st.start;
                        window.scrollTo(0, tabScroll);
                    });
                    this.text[0].addEventListener('focus', function() {
                        let tabScroll = st.start + ((st.end - st.start) * (0.35 / tl._dur));
                        window.scrollTo(0, tabScroll);
                    });
                    this.text[1].addEventListener('focus', function() {
                        let tabScroll = st.start + ((st.end - st.start) * (1.05 / tl._dur));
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
                obj : '.cp-performance-engine-v2'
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
                    new win.g2.cpPerformanceengineV2.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));