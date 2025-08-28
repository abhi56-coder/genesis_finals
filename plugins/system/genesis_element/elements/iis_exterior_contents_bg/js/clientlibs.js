(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpExteriorContentsBgChangeV2 = global.g2.cpExteriorContentsBgChangeV2 || {};
    global.g2.cpExteriorContentsBgChangeV2.Component = factory();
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
                intro: '.cp-exterior-contents-with-bg-change-v2__intro',
                canvasWrapMo: '.cp-exterior-contents-with-bg-change-v2__canvas-wrap',
                canvasMo: '.cp-exterior-contents-with-bg-change-v2__canvas',
                inner: '.cp-exterior-contents-with-bg-change-v2__inner',
                sequence: '.cp-exterior-contents-with-bg-change-v2__sequence',
                canvasPc: '.cp-exterior-contents-with-bg-change-v2__canvas',
                info: '.cp-exterior-contents-with-bg-change-v2__info',
                tabsPc: '.cp-exterior-contents-with-bg-change-v2__tab',
                items: '.cp-exterior-contents-with-bg-change-v2__item',
                imgs: '.cp-exterior-contents-with-bg-change-v2__img',
                swiperRoot: '.cp-exterior-contents-with-bg-change-v2__swiper',
                swiperItem: '.cm-swiper-cards__item',
                swiperItemTitle: '.cm-swiper-cards__title',
                swiperItemSport: '.cm-swiper-cards__item.is-sport',
                dimmed: '.cp-exterior-contents-with-bg-change-v2__dimmed',
                shadow: '.cp-exterior-contents-with-bg-change-v2__sequence-shadow',
                shadowSport: '.cp-exterior-contents-with-bg-change-v2__sequence-shadow.is-sport',
                frameImgPc: '.cp-exterior-contents-with-bg-change-v2__frames-img',
                frameImgMo: '.cp-exterior-contents-with-bg-change-v2__frames-img-mo',
                context: null,
                customEvent : '.Component' + (new Date()).getTime() + Math.random(),

            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                /* 시퀀스 이미지 변수 */
                this.frameImagesPc = {
                    basePath: [],
                    subPath: [],
                    extention: [],
                }
                this.frameImagesMo = {
                    basePath: [],
                    subPath: [],
                    extention: [],
                }

                this.progress = 0
                Util.bindLazyLoad(this.obj);
                this.setElements()
                this.setFrameImages()
                this.initFrames()
                this.buildMo()
                this.buildPc()
                this.bindEvents(true)
            },
            setElements : function () {
                this.intro = this.obj.find(this.opts.intro)
                this.canvasWrapMo = this.obj.find(this.opts.canvasWrapMo)
                this.canvasMo = this.canvasWrapMo.find(this.opts.canvasMo)[0]
                this.inner = this.obj.find(this.opts.inner)
                this.sequence = this.obj.find(this.opts.sequence)
                this.canvasPc = this.sequence.find(this.opts.canvasPc)[0]
                this.info = this.sequence.find(this.opts.info)
                this.tabsPc = this.sequence.find(this.opts.tabsPc)
                this.items = this.sequence.find(this.opts.items)
                this.imgs = this.sequence.find(this.opts.imgs)
                this.swiperRoot = this.obj.find(this.opts.swiperRoot)
                this.swiperItem =  this.obj.find(this.opts.swiperItem);
                this.swiperItemSport =  this.obj.find(this.opts.swiperItemSport);
                this.dimmed = this.obj[0].querySelector(this.opts.dimmed);
                this.shadow = this.obj[0].querySelector(this.opts.shadow);
                this.shadowSport = this.obj[0].querySelector(this.opts.shadowSport);
                this.swiperItemTitle = this.obj.find(this.opts.swiperItemTitle)
                this.frameImgPc = this.obj.find(this.opts.frameImgPc)
                this.frameImgMo = this.obj.find(this.opts.frameImgMo)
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
            buildMo : function () {
                const matchMedia = gsGsap.matchMedia();
                const clamp = (val, min, max) => val < min ? min : val > max ? max : val;
                const normalize = (val, min, max) => (clamp(val, min, max) - min) / (max - min);
                
                matchMedia.add("(max-width: 1023px)", () => {
                    
                    this.frameSt = ScrollTrigger.create({
                        id: 'frameSt',
                        trigger: this.canvasWrapMo,
                        pin: true,
                        scrub: true,
                        anticipatePin: 1,
                        // invalidateOnRefresh: true,
                        start: () => `top top`,
                        end: () => `+=${Util.winSize().h * 2}`,
                        onUpdate: self => {
                            this.progress = self.progress;
                            this.getCurrentImage(self.progress, 'small')
                        }
                    })

                    const itemNum = this.swiperItem.length
                    const itemSportsNum = this.swiperItemSport.length
                    const itemTitle = this.swiperItemTitle
                    
                    // Util.swiperCards(this.swiperRoot);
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
                                const slideDimmed = document.querySelector('.cp-exterior-contents-with-bg-change-v2__swiper__dimmed')
                                const slideProgressR = 255 * slideProgress * 1.4
                                
                                slideDimmed.style.opacity = slideProgress
                                itemTitle.each((index, el) => {
                                    el.style.color = `rgb(${slideProgressR}, ${slideProgressR}, ${slideProgressR})`;
                                })
                            },
                        },
                    })

                })
            },
            buildPc : function () {
                const tl = gsGsap.timeline();
                const matchMedia = gsGsap.matchMedia();
                const frameT = Util.winSize().h * 2;
                const scrollT = Util.winSize().h * 6;
                const totalT = frameT + scrollT;
                const customR = frameT/totalT;
                const itemsNum = this.items.length;
                const clamp = (val, min, max) => val < min ? min : val > max ? max : val;
                const normalize = (val, min, max) => (clamp(val, min, max) - min) / (max - min);
                const transformPoint = 0.575

                matchMedia.add("(min-width: 1024px)", () => {
                    this.stPc = ScrollTrigger.create({
                        trigger: this.inner,
                        pin: true,
                        scrub: true,
                        anticipatePin: 1,
                        invalidateOnRefresh: true,
                        start: () => `top top`,
                        end: () => `+=${totalT}`,
                        animation: tl,
                        onUpdate: self => {

                            this.progress = self.progress;
                            self.trigger.style.setProperty('--progress', self.progress)
                            //bg transition
                            const progress = normalize(self.progress, transformPoint, transformPoint + 0.05);
                            //const progressR = Math.round(240 - progress * 240);
                            //this.obj[0].style.backgroundColor = `rgb(${progressR}, ${progressR}, ${progressR})`;
                            this.dimmed.style.opacity = progress

                            if (self.progress < customR) {
                                this.getCurrentImage(self.progress/customR, 'large');
                            } else {
                                this.getCurrentImage(1, 'large');
                            }
                        }
                    })

                    const infos = this.sequence.find(".cp-exterior-contents-with-bg-change-v2__info")
                    const infoInrs = this.sequence.find(".cp-exterior-contents-with-bg-change-v2__info-inr")
                    const inr = this.sequence.find(".cp-exterior-contents-with-bg-change-v2__img-wrap")
                    const inr2 = this.sequence.find(".cp-exterior-contents-with-bg-change-v2__img-inr")
                    const img = this.sequence.find(".cp-exterior-contents-with-bg-change-v2__img")
                   
                    // cp-exterior-contents-with-bg-change-v2__img 이동
                    // appearR = ( 우측 사이드에 노출되는 일부 이미지 width / 전체 이미지 width) X 100 
                    const appearR = [0, 9.8, 16, 9.8, 9.8, 16 ] 

                    // cp-exterior-contents-with-bg-change-v2__img-wrap 이동
                    // 50 - (각 appearR 값) 
                    const toCenterR = [0, 40.2, 34, 40.2 , 40.2, 34] 

                    // cp-exterior-contents-with-bg-change-v2__item 이동
                    // 50 - ( 좌측 사이드에 노출되는 일부 이미지 width / 전체 이미지 width) X 100  
                    const fromCenterR = [62, 40.2, 34, 40.2 , 40.2, 34]

                    //cp-exterior-contents-with-bg-change-v2__img-inr 이동 
                    // 차량 이미지 사라지는 이동거리 
                    const disappearR = [50, 50, 50, 50 ,50 ]

                    img.each((idx, el) => {
                        if (idx >= 1) {
                            tl.addLabel("start").set(el, {yPercent: -50}, "start")
                        }
                    })
                    tl.set(infos, { zIndex: -1 })
                    tl.to([img[1]], {xPercent: () => - appearR[1], duration: 0.1}, `start+=${1}`)
                      .to(this.intro, {y: () => -169, yPercent: () => -100, duration: 0.2}, `<`)
                      .to(infoInrs[0], {yPercent: () => -150, opacity: 1, duration: 0.2}, `<+=0.1`)

                    this.items.each(function (idx, el) {
                        if (idx === 5) return
                        if (idx === 0) {
                            tl.to(el, {x: () =>  - Util.winSize().w/2, xPercent: () => - fromCenterR[0], duration: 0.5}, ">+=0.1")
                        } else {
                            tl.to(el, {x: () => - Util.winSize().w/2, xPercent: () => - fromCenterR[idx], duration: 0.5}, "+=0.1")
                              .to(inr2[idx - 1], {xPercent: () => - disappearR[1], duration: 0.2}, "<")
                        }
                        tl.to(inr[idx + 1], {x: () => - Util.winSize().w/2, xPercent: () => - toCenterR[idx + 1], duration: 0.5}, "<")
                        .to(img[idx + 2], {xPercent: () => - appearR[idx + 2], duration: 0.1}, "<+=0.3")
                        .to(infos[idx + 1], {zIndex:1}, "<")
                        .to(infoInrs[idx + 1], {display: 'block', opacity: 1, duration: 0.2}, "<")
                        .to(infos[idx], {opacity: 0, duration: 0.2}, "<")
                    })

                    /* 접근성 위치 */
                    this.tabsPc.each((index, el) => {
                        el.addEventListener('focus', () => {
                            this.stPc.scroll(this.stPc.start + frameT + scrollT/(itemsNum - 1) * index);
                        })
                    })
                })
                
            },
            setFrameImages : function () {
                const pathRegex = /^(\/[^\/]+){1,}\//
                const fileRegex = /([^\/]+)\.(\w+)$/

                for (let i = 0; i < this.frameImgPc.length; i++) {
                    
                    const frameImgSrc = this.frameImgPc[i].dataset.srcset
                    const pathResult = frameImgSrc.match(pathRegex)
                    
                    const nameResult = frameImgSrc.match(fileRegex)
                    const extentionResult = frameImgSrc.match(fileRegex)
                    if (pathResult !== null) {
                        this.frameImagesPc.basePath.push(pathResult[0]);
                        this.frameImagesPc.subPath.push(nameResult[1])
                        this.frameImagesPc.extention.push(extentionResult[2])
                    }
                }
                console.log(this.frameImagesPc)
                for (let i = 0; i < this.frameImgMo.length; i++) {
                    const frameImgSrc = this.frameImgMo[i].dataset.srcset
                    const pathResult = frameImgSrc.match(pathRegex)
                    const nameResult = frameImgSrc.match(fileRegex)
                    const extentionResult = frameImgSrc.match(fileRegex)
                    if (pathResult !== null) {
                        this.frameImagesMo.basePath.push(pathResult[0]);
                        this.frameImagesMo.subPath.push(nameResult[1])
                        this.frameImagesMo.extention.push(extentionResult[2])
                    }
                }
            },
            initFrames : function () {
                this.frameCountMo = this.frameImgMo.length
                this.frameCountPc = this.frameImgPc.length
                this.canvasVw = 0.802;
                this.canvasR = 2780/4040; /* h/w */

                this.setCanvasSize()

                this.img = new Image()
                this.img.src = Util.winSize().w < 1024
                ? `${this.frameImagesMo.basePath[0]}${this.frameImagesMo.subPath[0]}.${this.frameImagesMo.extention[0]}`
                : this.img.src = `${this.frameImagesPc.basePath[0]}${this.frameImagesPc.subPath[0]}.${this.frameImagesPc.extention[0]}`;
                // alert(this.frameImagesPc.basePath[0])   
                //alert(`${this.frameImagesPc.basePath[0]}${this.frameImagesPc.subPath[0]}.${this.frameImagesPc.extention[0]}`)

                this.img.addEventListener("load", (e) => {
                    this.updateFrames() 
                });

                this.frame = {
                    small: [],
                    large: []
                }

                gsGsap.matchMedia()
                .add('(max-width: 1023px)', () => {
                    for (let i = 0; i < this.frameCountMo; i++) {
                        this.preloadImages(i, 'small', this.frameImagesMo.basePath[i], this.frameImagesMo.subPath[i], this.frameImagesMo.extention[i]);
                    }
                })
                .add('(min-width: 1024px)', () => {
                    for (let i = 0; i < this.frameCountPc; i++) {
                        this.preloadImages(i, 'large', this.frameImagesPc.basePath[i], this.frameImagesPc.subPath[i], this.frameImagesPc.extention[i]);
                    }
                })
            },
            setCanvasSize : function () {
                if (Util.winSize().w < 1024) {
                    this.context = this.canvasMo.getContext("2d");
                    this.canvasMo.width = 1200;
                    this.canvasMo.height = 1200;
                } else {
                    this.context = this.canvasPc.getContext("2d");
                    this.canvasPc.width = Util.winSize().w * this.canvasVw;
                    this.canvasPc.height = Util.winSize().w * this.canvasVw * this.canvasR;
                }
            },
            preloadImages : function (index, size, basePath, subPath, extention) {
                /* size : small, large */
                const img = new Image();
                img.src = `${basePath}${subPath}.${extention}`
                this.frame[size].push(img)
            },
            getCurrentImage : function (progress, size) {
                let index
                if (Util.winSize().w < 1024) {
                    index = Math.min(this.frameCountMo - 1, Math.ceil(progress * this.frameCountMo));
                } else {
                    index = Math.min(this.frameCountPc - 1, Math.ceil(progress * this.frameCountPc));
                }
                
    
                requestAnimationFrame(() => {
                    this.img = this.frame[size][index]
                    this.updateFrames()
                })
            },
            updateFrames : function () {
                if (Util.winSize().w < 1024) {
                    /* mo */
                    this.context.drawImage(this.img, 0, 0, 1200, 1200, 0, 0, 1200, 1200);
                } else {
                    /* pc */
                    console.log(this.img)
                    this.context.drawImage(this.img, 0, 0, 4040, 2780, 0, 0, Util.winSize().w * this.canvasVw, Util.winSize().w * this.canvasVw * this.canvasR);
                }
            },
            resizeFunc : function () {
                this.setCanvasSize();
                this.getCurrentImage(this.progress, Util.winSize().w < 1024 ? 'small' : 'large');
                if (Util.winSize().w >= 1024) {
                    this.stPc.refresh()
                }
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
}(this, function () { 'use strict';

    var Component = (function (isUndefined) {
        var win = window,
          $ = win.jQuery,
          Util = win.G2.util;
        function Component (args) {
            var defParams = {
                obj : '.cp-exterior-contents-with-bg-change-v2'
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
                    new win.g2.cpExteriorContentsBgChangeV2.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));
