(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpFullWidthOverviewList = global.g2.cpFullWidthOverviewList || {};
    global.g2.cpFullWidthOverviewList.Component = factory();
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
                inner: '.cp-full-width-overview-list__inner',
                headlineWrap: '.cp-full-width-overview-list__headline-wrap',
                overlap: '.cp-full-width-overview-list__overlap-cards',
                overlapInr: '.cm-overlap-cards__inr',
                overlapimgs : '.cm-overlap-cards__img-inr',
                overlapTabs : '.cm-overlap-cards__tab',
                overlapCardImgWrap: '.cm-overlap-cards__img-wrap',
                intro: '.cp-full-width-overview-list__intro',
                fullImgWrap: '.cp-full-width-overview-list__full-wrap',
                fullImg: '.cp-full-width-overview-list__full-img',
                dimmed: '.cp-full-width-overview-list__dim',
                overlapCardsMo: '.cp-full-width-overview-list__overlap-cards-mo',
                cardsContainer: '.cp-full-width-overview-list__overlap-cards-mo',
                moFullImg: '.cp-full-width-overview-list__img-full',
                moCard: '.cp-full-width-overview-list__card',
                btn: 'cm-section-btn',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                // Util.loadToRefresh(this.obj);
                Util.bindLazyLoad(this.obj);
                this.setElements();
                this.buildPc();
                this.buildMo();

                // this.bindEvents(true);
                // this.resizeFunc();
            },
            setElements : function () {
                this.timeout;
                this.inner = this.obj.find(this.opts.inner)
                this.headlineWrap = this.obj.find(this.opts.headlineWrap)
                this.intro = this.obj.find(this.opts.intro)
                this.fullImgWrap = this.obj.find(this.opts.fullImgWrap)
                this.fullImg = this.obj.find(this.opts.fullImg)
                this.dimmed = this.obj.find(this.opts.dimmed)
                this.overlap = this.obj.find(this.opts.overlap)
                this.overlapInr = this.obj.find(this.opts.overlapInr)
                this.overlapimgs = this.overlap.find(this.opts.overlapimgs)
                this.overlapCardImgWrap = this.overlap.find(this.opts.overlapCardImgWrap)
                this.overlapTabs = this.overlap.find(this.opts.overlapTabs)
                this.overlapCardsMo = this.obj.find(this.opts.overlapCardsMo)
                this.cardsContainer = this.obj.find(this.opts.cardsContainer)
                this.moFullImg = this.obj.find(this.opts.moFullImg)
                this.moCard = this.obj.find(this.opts.moCard)
                this.btn = this.overlap.find(this.opts.btn)

                // [웹접근성] button 팝업인 경우 aria-label 추가
                const cardBtn = this.obj.find('.cm-section-btn');

                cardBtn.each((i, btn) => {
                    const btnPop = $(btn).hasClass('js-layer-opener');
                    const btnText = $(btn).text();
                    const textUpdate = btnText.replace(/\n/g, ' ').trim()
                    if(btnPop) {
                        $(btn).attr('aria-label', textUpdate + ' 자세히 보기 : 팝업 열기');
                    }
                });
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
                const matchMedia = gsGsap.matchMedia();

                matchMedia.add("(min-width: 1024px)", () => {
                    const tlPc = gsGsap.timeline();
                    const infos = this.overlap.find(".cm-overlap-cards__info");
                    const infoInrs = this.overlap.find(".cm-overlap-cards__info-inr");
                    const imagesImgWrap = this.overlap.find(".cm-overlap-cards__img-wrap");
                    const overlapBtns = this.overlap.find(".cm-section-btn")
                    // const overlapBtn = ".cm-section-btn"

                    // 스크롤 트리거 삭제
                    ScrollTrigger.getById("fullWidthOverviewListStPc") && ScrollTrigger.getById("fullWidthOverviewListStPc").kill(true);
                    ScrollTrigger.getById("fullWidthOverviewListStMo") && ScrollTrigger.getById("fullWidthOverviewListStMo").kill(true);

                    // PC,MOBILE 경게 이동시 오류 수정
                    this.moFullImg[0].style.cssText = "";

                    const images = $('.cp-full-width-overview-list__overlap-cards .cm-overlap-cards__img-inr');
                    if(images.is(":visible")) {
                        const imagesImgs = this.overlapCardImgWrap.find(".cm-overlap-cards__img img");
                        const imagesNum = imagesImgs.length
                        const totalT = Util.winSize().h * 2 * imagesNum - (Util.winSize().h - imagesImgs[0].height);

                        ScrollTrigger.create({
                            id: "fullWidthOverviewListStPc",
                            trigger: this.inner,
                            pin: true,
                            scrub: true,
                            start: () => `top top`,
                            end: () => `+=${totalT} top`,
                            animation: tlPc,
                            anticipatePin: 1,
                            // invalidateOnRefresh: true
                            // markers: true
                        });

                        const positionX = images[1].getClientRects()[0].x
                        const positionY = Util.winSize().w < 1920 ? 170 : 140

                        tlPc.set(this.fullImg, {width: Util.winSize().w, height: Util.winSize().h})
                            .to(this.headlineWrap, {opacity: 0, duration: 0.3})
                            .to(this.fullImg, {
                                width: images[1].offsetWidth,
                                height: images[1].offsetHeight,
                                x: positionX,
                                y: positionY,
                                duration: 0.5,
                            }, "<+=0.3")
                            .to(this.dimmed[1], {autoAlpha: 0, duration: 0.5}, "<")
                            .addLabel('visibleImg')
                            .to(this.fullImg, {autoAlpha: 0, duration: 0.3, ease: "none"}, "<+=0.5")
                            .set([this.dimmed[1], this.fullImgWrap], {visibility: 'hidden'}, "<")
                            // .set([this.dimmed[1], this.fullImgWrap, this.headlineWrap], {visibility: 'hidden'}, "<")
                            // .fromTo(infoInrs[0].parentNode.querySelector(overlapBtn) ? [infoInrs[0], infoInrs[0].parentNode.querySelector(overlapBtn)] : infoInrs[0], {autoAlpha: 0}, {autoAlpha: 1, duration: 0.3}, "<")
                            .fromTo([infoInrs[0], overlapBtns[0]], {opacity: 0}, {opacity: 1, duration: 0.3}, "<")
                            .addLabel('moveImg')
                            .to(imagesImgWrap, {
                                y: () => Util.winSize().h - 210,
                                yPercent: -100,
                                duration: 1,
                                ease: "none",
                                delay: 0.3,
                            }, "<")

                        imagesImgs.each(function (idx, el) {
                            if (idx === 0 || idx === imagesNum) return
                            tlPc
                                .to([infoInrs[idx], overlapBtns[idx]], {
                                    opacity: 1,
                                    yPercent: 0,
                                    duration: 0.3 / (imagesNum)
                                }, `moveImg+=${(1 / (imagesNum) + (idx - 1) / (imagesNum - 1)) - (1.5 * (idx / 50))}`)
                                .to(infos[idx], {
                                    // visibility: 'visible',
                                    zIndex: idx,
                                    duration: 0.1,
                                }, '<')
                                .to(infos[idx - 1], {
                                    opacity: 0,
                                    y: -120,
                                    duration: 0.3 / (imagesNum)
                                }, `moveImg+=${(1 / (imagesNum) + (idx - 1) / (imagesNum - 1)) - (1.5 * (idx / 50))}`)
                        })
                        tlPc.fromTo(this.overlapCardImgWrap.find('.cm-overlap-cards__img')[0], {visibility: 'hidden'}, {visibility: 'visible'}, "visibleImg")
                            clearTimeout(this.timeout)
                            this.timeout = setTimeout(function() {
                                ScrollTrigger && ScrollTrigger.getAll().forEach(function(t) {
                                    t.refresh()
                                })
                            }, 200);
                    }
                    this.overlapSt = ScrollTrigger.getById(`fullWidthOverviewListStPc`)
                    this.imagesImgs = this.overlapCardImgWrap.find(".cm-overlap-cards__img img");
                    this.totalT = Util.winSize().h * 2 * this.imagesImgs.length - (Util.winSize().h - this.imagesImgs[0].height);
                    this.overlapP = []
                    for (let i = 0; i < this.overlapimgs.length; i++) {
                        const transitionPoints = 0.5 / (this.overlapimgs.length - 1)
                        this.overlapP.push(i * transitionPoints)
                    }
                    const moveProgress = this.overlapP.map((progress, idx) => {
                        if (idx === 0) {
                            return 0.5
                        } else if (idx === this.overlapimgs.length - 1) {
                            return 0.99
                        } else {
                            return progress + 0.5
                        }
                    })
                    
                    this.headlineWrap[0].querySelector('.cp-full-width-overview-list__headline').addEventListener('focus', () => {
                        this.overlapSt.scroll(this.overlapSt.start);
                    })

                    this.overlapTabs.each((index, el) => {
                        el.addEventListener('focus', () => {
                            this.overlapSt.scroll(this.overlapSt.start + this.totalT * moveProgress[index]);
                        })
                    })

                    setTimeout(() => {
                        ScrollTrigger && ScrollTrigger.getAll().forEach(t => {
                            t.refresh()
                        })
                    },100)

                    $(win).one(this.changeEvents('resize orientationchange load'), $.proxy(this.resizeFunc, this));
                })

            },
            buildMo: function () {
                const matchMedia = gsGsap.matchMedia();

                matchMedia.add("(max-width: 1023px)", () => {
                    const tl = gsGsap.timeline();
                    
                    // 스크롤 트리거 삭제
                    ScrollTrigger.getById("fullWidthOverviewListStPc") && ScrollTrigger.getById("fullWidthOverviewListStPc").kill(true);
                    ScrollTrigger.getById("fullWidthOverviewListStMo") && ScrollTrigger.getById("fullWidthOverviewListStMo").kill(true);
    
                    // PC,MOBILE 경게 이동시 오류 수정
                    this.fullImg[0].style.cssText = "";

                    const moCard = $('.cp-full-width-overview-list__card')
                    const targetImage = moCard.first().find('.cp-full-width-overview-list__img img')[0];
    
                    ScrollTrigger.create({
                        id: "fullWidthOverviewListStMo",
                        trigger: this.inner,
                        pin: true,
                        scrub: true,
                        start: () => `top top`,
                        end: () => `${Util.winSize().h * 2}`,
                        animation: tl,
                        anticipatePin: 1,
                        // markers: true
                    });

                    tl.set(this.moFullImg,{ width:'100%'})
                      .to(this.headlineWrap, {opacity: 0, duration: 0.3})
                      .to(this.dimmed[0], {opacity: 0}, "<")
                      .to(this.moFullImg, {
                          width: targetImage.offsetWidth,
                          height: targetImage.offsetHeight,
                          x: 20,
                          y: 60,
                          duration: 1
                      }, "<+=0.3")
                      .to(this.headlineWrap, {visibility: 'hidden'}, "<")
                      .to([this.dimmed[0], this.fullImgWrap], {visibility: 'hidden'}, "<")

                      clearTimeout(this.timeout)
                      this.timeout =   setTimeout(function() {
                          ScrollTrigger && ScrollTrigger.getAll().forEach(function(t) {
                              t.refresh()
                          })
                      }, 200);
                })
            },
            reInit : function (e) {
            },
            resizeFunc: function () {
                clearTimeout(this.timeout)
                this.timeout =   setTimeout(() => {
                    this.buildPc();
                    this.buildMo();
                }, 1000);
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
                obj : '.cp-full-width-overview-list'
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
                    new win.g2.cpFullWidthOverviewList.Component(this.obj.eq(i));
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
    global.g2.cpModalWithMobileSwiper = global.g2.cpModalWithMobileSwiper || {};
    global.g2.cpModalWithMobileSwiper.Component = factory();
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
                baseOpts : {
                    mode: 'swiper',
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
                new LayerMix(this.obj, this.opts.baseOpts)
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
}(this, function () {
    'use strict';

    var Component = (function (isUndefined) {
        var win = window,
            $ = win.jQuery,
            Util = win.G2.util;
        function Component(args) {
            var defParams = {
                obj: '.cp-modal-with-mobile-swiper'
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
                    new win.g2.cpModalWithMobileSwiper.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));

