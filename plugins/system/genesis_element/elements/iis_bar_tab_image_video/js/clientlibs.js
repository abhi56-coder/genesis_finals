(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpBarTabsImgVideo = global.g2.cpBarTabsImgVideo || {};
    global.g2.cpBarTabsImgVideo.Component = factory();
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
                inner: '.cp-bar-tabs-img-video__inner',
                intro: '.cp-bar-tabs-img-video__intro',
                headlineWrap: '.cp-bar-tabs-img-video__headline-wrap',
                headlineInner: '.cp-bar-tabs-img-video__headline-inr',
                videoImg: '.cp-bar-tabs-img-video__intro-img',
                imgWrap: '.cp-bar-tabs-img-video__intro-img-wrap',
                infosPc: '.cp-bar-tabs-img-video__info.is-pc',
                infosMo: '.cp-bar-tabs-img-video__info.is-mo',
                infoInr: '.cp-bar-tabs-img-video__info-inr',
                seeBtn: '.cp-bar-tabs-img-video__btn',
                textWrapMo: '.cp-bar-tabs-img-video__text-wrap.is-mo',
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
                this.videoImg = this.obj.find(this.opts.videoImg)
                this.headlineWrap = this.obj.find(this.opts.headlineWrap)
                this.headlineInner = this.obj.find(this.opts.headlineInner)
                this.imgWrap = this.obj.find(this.opts.imgWrap)
                this.infosPc = this.obj.find(this.opts.infosPc)
                this.infosMo = this.obj.find(this.opts.infosMo)
                this.infoInr = this.obj.find(this.opts.infoInr)
                this.seeBtn = this.obj.find(this.opts.seeBtn)
                this.textWrapMo = this.obj.find(this.opts.textWrapMo)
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
                const tl = gsGsap.timeline()
                const startPosition = this.headlineWrap[0].offsetHeight * 0.2
                const _this = this;

                matchMedia.add('(min-width:1024px)', () => {
                    let tlDuration = [];
                    const st = ScrollTrigger.create({
                        trigger: this.inner,
                        pin: true,
                        scrub: true,
                        start: () => `top-=60 top`,
                        // startTrigger: this.intro,
                        end: () => `${Util.winSize().h * 2}`,
                        animation: tl,
                        // markers: true
                    })

                    const textNum = 4
                    tl.to(this.headlineWrap, {opacity: 0, duration: 0.3}, "<")
                        .from(this.imgWrap, {yPercent: 90, duration: 0.3}, "<")
                    const imageNum = this.videoImg.length - 1
                    this.infosPc.each((idx, el) => {
                        if (idx === 4) return
                        tl.fromTo(this.infosPc[idx],{
                            opacity: 0,
                            yPercent: 10,
                        }, {
                            opacity: 1,
                            yPercent: 0,
                            duration: 0.3
                        }, `<+=0.6`)
                          .to(this.videoImg[idx + 1], {
                              opacity: 1,
                              duration: 0.3
                          }, "<")
                          .to(this.infoInr[idx - 1], {
                              opacity: 0,
                              y: -100,
                              duration: 0.3,
                          },`<`)

                          tlDuration[idx] = tl._dur;
                    })

                    // 협업 요청으로 인한 주석 처리
                    tl.to(this.seeBtn[0], {yPercent: -200, duration: 0.5, ease: 'Power2.easeInOut'})
                   
                    // [웹접근성] 탭 키로 각 텍스트에 포커스가 가도록 설정
                    this.headlineInner[0].addEventListener('focus', function() {
                        let tabScroll = st.start;
                        window.scrollTo(0, tabScroll);
                    });
                    this.infosPc.each(function(idx) {
                        this.querySelector(_this.opts.infoInr).addEventListener('focus', function() {
                            let tabScroll = st.start + ((st.end - st.start) * (tlDuration[idx] / tl._dur));
                            window.scrollTo(0, tabScroll);
                        });
                    });
                    this.seeBtn[0]?.addEventListener('focus', function() {
                        let tabScroll = st.end;
                        window.scrollTo(0, tabScroll);
                    });
                })

            },
            bulidMo: function () {
                const matchMedia = gsGsap.matchMedia()
                const moTl = gsGsap.timeline()
                const _this = this;

                matchMedia.add('(max-width:1023px)', () => {
                    let tlDuration = [];
                    const st = ScrollTrigger.create({
                        trigger: this.intro,
                        pin: true,
                        scrub: true,
                        start: () => `top top`,
                        end: () => `+=4000`,
                        animation: moTl,
                        // markers: true
                    })
                    const imageNum = this.videoImg.length - 1
                    moTl.to(this.imgWrap, {yPercent: -25, duration: 0.3})

                    this.infosMo.each((idx, el) => {
                        if (idx === 4) return
                        moTl.to(this.infosMo[idx], {
                            opacity: 1,
                            yPercent: -10,
                            duration: 0.5,
                        }, `<+=1`)
                          .to(this.videoImg[idx + 1], {
                              opacity: 1,
                              duration: 0.5,
                          }, "<")
                          .to(this.infosMo[idx - 1], {
                              opacity: 0,
                              y: -30,
                              duration: 0.5,
                          },`<`)
                          tlDuration[idx] = moTl._dur;
                    })

                    // console.log(this.textWrapMo)

                    // 협업 요청으로 인한 주석 처리
                    moTl.to(this.seeBtn[0], {yPercent: -100, duration: 0.5, ease: 'Power2.easeInOut'})
                      .to(this.intro, {yPercent: -10, duration: 0.5, ease: "none"}, "<")
                      .set({}, {}, '+=1')

                      // [웹접근성] 탭 키로 각 텍스트에 포커스가 가도록 설정
                    this.infosMo.each(function(idx) {
                        this.querySelector(_this.opts.infoInr).addEventListener('focus', function() {
                            let tabScroll = st.start + ((st.end - st.start) * (tlDuration[idx] / moTl._dur));
                            window.scrollTo(0, tabScroll);
                        });
                    });
                    this.seeBtn[0]?.addEventListener('focus', function() {
                        let tabScroll = st.end;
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
                obj : '.cp-bar-tabs-img-video'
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
                    new win.g2.cpBarTabsImgVideo.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));
(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpModalStorageTab = global.g2.cpModalStorageTab || {};
    global.g2.cpModalStorageTab.Component = factory();
}(this, function () {
    'use strict';

    var Component = (function (isUndefined) {
        var win = window,
            $ = win.jQuery,
            Util = win.G2.util;
        function Component(container, args) {
            if (!(this instanceof Component)) {
                return new Component(container, args);
            }
            var defParams = {
                // layer
                obj: container,
                customEvent: '.Component' + (new Date()).getTime() + Math.random(),
                item: '.cp-modal-storage-tab__item',
                infoBox: '.cp-modal-storage-tab__info-box',
                imgBox: '.cp-modal-storage-tab__img-box',
                tabBtnWrap: '.cp-modal-storage-tab__tab-wrap',
                tabBtn: '.cp-modal-storage-tab__tab',
                tabBox: '.cp-modal-storage-tab__box',
                breakPoint: 1023,
                baseOpts : {
                    layerOpts : {
                        IgnoreUtilFocusChanges : true
                    }
                }
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init: function () {
                new LayerMix(this.obj,this.opts.baseOpts)
                this.setElements()
                this.setUnderlineWidth()
                this.activeTabBtn()
                this.resizeFunc()
                this.bindEvents()
            },
            setElements:function () {
                this.tabBtn = this.obj[0].querySelectorAll(this.opts.tabBtn);
                this.tabBtnWrap = this.obj[0].querySelector(this.opts.tabBtnWrap);
                this.tabBox = this.obj[0].querySelector(this.opts.tabBox);
            },
            changeElOrderForAccessibility: function () {
                Array.from(this.obj[0].querySelectorAll(this.opts.item)).forEach(item => {
                    const $imgBox = item.querySelector(this.opts.imgBox)
                    const $infoBox = item.querySelector(this.opts.infoBox)
                    item.insertBefore(...(this.isMobile ? [$imgBox, $infoBox] : [$infoBox, $imgBox]))
                })
            },
            setUnderlineWidth: function () {
                if (Util.winSize().w < 1024) {
                    const moUnderbarWidth = this.tabBtnWrap.getAttribute('data-underbar-mo')
                    this.tabBtnWrap.style.setProperty('--tabUnderbarWidth', moUnderbarWidth)
                } else {
                    const pcUnderbarWidth = this.tabBtnWrap.getAttribute('data-underbar-pc')
                    this.tabBtnWrap.style.setProperty('--tabUnderbarWidth', pcUnderbarWidth)
                }
            },
            resizeFunc: function () {
                this.isMobile = window.innerWidth < this.opts.breakPoint
                this.changeElOrderForAccessibility()
            },
            changeEvents: function (event) {
                var events = [],
                    eventNames = event.split(' ');
                for (var key in eventNames) {
                    events.push(eventNames[key] + this.opts.customEvent);
                }
                return events.join(' ');
            },
            activeTabBtn: function () {
                const activeName = ['first', 'second', 'third']
                this.tabBtn.forEach((tab, idx) => {
                    // [웹접근성] 탭 활성화 여부 추가
                    if(tab.classList.contains('is-active')) {
                        tab.setAttribute('aria-label', tab.textContent + ' : 선택된 탭');
                    } else {
                        tab.setAttribute('aria-label', tab.textContent + ' : 선택되지 않은 탭');
                    }
                    tab.addEventListener('click', () => {

                        this.tabBtn.forEach((el) => {
                            el.classList.remove('is-active')
                            el.setAttribute('aria-selected', false)
                            el.setAttribute('aria-label', el.textContent + ' : 선택되지 않은 탭'); // [웹접근성] 탭 활성화 여부 추가
                        })
                        activeName.forEach((el, i) => {
                            this.tabBox.classList.remove(`is-${activeName[i]}-active`)
                        })
                        this.tabBox.classList.add(`is-${activeName[idx]}-active`)
                        tab.classList.add(`is-active`)
                        tab.setAttribute('aria-selected', true)
                        tab.setAttribute('aria-label', tab.textContent + ' : 선택된 탭'); // [웹접근성] 탭 활성화 여부 추가

                        this.tabBtnWrap.style.setProperty('--tabUnderbarWidth', tab.offsetWidth)
                        this.tabBtnWrap.style.setProperty('--offsetLeft', tab.offsetLeft)
                    })
                });
            },
            bindEvents: function () {
                $(win).on(this.changeEvents('resize'), $.proxy(this.resizeFunc, this))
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
}(this, function () {
    'use strict';

    var Component = (function (isUndefined) {
        var win = window,
            $ = win.jQuery,
            Util = win.G2.util;
        function Component(args) {
            var defParams = {
                obj: '.cp-modal-storage-tab'
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init: function () {
                this.callComponent();
            },
            callComponent: function () {
                for (var i = 0, max = this.obj.length; i < max; i++) {
                    new win.g2.cpModalStorageTab.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));

