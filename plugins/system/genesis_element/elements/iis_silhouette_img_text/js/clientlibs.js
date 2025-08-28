(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpSilhouetteImgTextV2 = global.g2.cpSilhouetteImgTextV2 || {};
    global.g2.cpSilhouetteImgTextV2.Component = factory();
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
                headline: '.cp-silhouette-img-text-v2__headline',
                headlineTitle: '.cp-silhouette-img-text-v2__headline-title',
                inner: '.cp-silhouette-img-text-v2__inner',
                request: '.cp-silhouette-img-text-v2__request',
                canvas: '.cp-silhouette-img-text-v2__canvas',
                canvasWrap: '.cp-silhouette-img-text-v2__canvas-wrap',
                textInfo: '.cp-silhouette-img-text-v2__info',
                textInfoInr: '.cp-silhouette-img-text-v2__info-inr',
                dimmed: '.cp-silhouette-img-text-v2__dimmed',
                frameImgPc: '.cp-silhouette-img-text-v2__frames-img',
                frameImgMo: '.cp-silhouette-img-text-v2__frames-img-mo',
                context: null,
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
                this.setElements();
                this.setFrameImages()
                this.initFrames()
                this.build();
                this.bindEvents(true);
                this.resizeFunc();
            },
            setElements : function () {
                this.headline = this.obj.find(this.opts.headline)
                this.headlineTitle = this.obj.find(this.opts.headlineTitle)
                this.inner = this.obj.find(this.opts.inner)
                this.request = this.obj.find(this.opts.request)
                this.canvas = this.obj.find(this.opts.canvas)[0]
                this.canvasWrap = this.obj.find(this.opts.canvasWrap)
                this.textInfo = this.obj.find(this.opts.textInfo)
                this.textInfoInr = this.obj.find(this.opts.textInfoInr)
                this.dimmed = this.obj.find(this.opts.dimmed)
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
            bindEvents : function (type) { // 이벤트 리스너 등록/해제
                if (type) {
                    $(win).on(this.changeEvents('resize orientationchange load'), $.proxy(this.resizeFunc, this));
                } else {
                    $(win).off(this.changeEvents('resize orientationchange load'));
                }
            },
            build : function () {
                const matchMedia = gsGsap.matchMedia();
                const frameT = Util.winSize().h * 1.5;
                const scrollT = Util.winSize().h * 2;
                const totalT = frameT + scrollT;
                const customR = frameT/totalT;

                matchMedia.add("(max-width: 1023px)", () => {
                    const tlMo = gsGsap.timeline()
                    const stMo = ScrollTrigger.create({
                        id: 'frameSt',
                        trigger: this.inner,
                        pin: true,
                        pinSpacing: false,
                        scrub: true,
                        anticipatePin: 1,
                        // invalidateOnRefresh: true,
                        animation: tlMo,
                        // markers: true,
                        start: () => `top top+=${52}`,
                        end: () => `+=${totalT/2}`,
                        endTrigger: this.textInfo,
                        onUpdate: self => {
                            this.progress = self.progress;
                            this.getCurrentImage(self.progress, 'small')
                        }
                    })

                    tlMo //.to(this.headline, {yPercent: -100, opacity: 0, duration: 0.6})
                      .to(this.dimmed, {opacity: 1, duration: 1}, ">+=2.5" )
                      // .to(this.textInfo, {top: '50%', opacity: 1, ease: 'none', delay: 0.2}, "<")
                      // .to(this.textInfo, {opacity: 0, yPercent: -100, ease: 'none', duration: 0.5}, "<+=0.5")
                })

                matchMedia.add("(min-width: 1024px)", () => {
                    const tlPc = gsGsap.timeline()
                    const stPc = ScrollTrigger.create({
                        trigger: this.inner,
                        pin: true,
                        pinSpacing: false,
                        scrub: true,
                        anticipatePin: 1,
                        // invalidateOnRefresh: true,
                        // markers: true,
                        start: () => `top top+=${60}`,
                        // end: () => `+=${totalT}`,
                        end: () => `+=${totalT}`,
                        onUpdate: self => {
                            this.progress = self.progress;
                            self.trigger.style.setProperty('-------------progress', self.progress)

                            if (self.progress < customR) {
                                this.getCurrentImage(self.progress / customR, 'large');
                            } else {
                                this.getCurrentImage(1, 'large');
                            }
                        }
                    })


                    this.headlineTitle[1].addEventListener('focus', () => {
                        stPc.scroll(stPc.start + 1) 
                    })
                    this.textInfoInr[1].addEventListener('focus', () => {
                        stPc.scroll(stPc.start + totalT / 2)
                        console.log('laaaaast') 
                    })

                })

                gsGsap.to(this.headline, {opacity:0, scrollTrigger:{
                    trigger: this.headline,
                    scrub: true,
                    start: "top bottom",
                    end: "top center",
                    // markers: true
                }})
            },
            reInit : function (e) {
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
                this.canvasR = 2400/2400; /* h/w */

                this.setCanvasSize()

                this.img = new Image()
                this.img.src = Util.winSize().w < 1024
                ? `${this.frameImagesMo.basePath[0]}${this.frameImagesMo.subPath[0]}.${this.frameImagesMo.extention[0]}`
                : this.img.src = `${this.frameImagesPc.basePath[0]}${this.frameImagesPc.subPath[0]}.${this.frameImagesPc.extention[0]}`;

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
                    this.context = this.canvas.getContext("2d");
                    this.canvas.width = 1600;
                    this.canvas.height = 1600;
                } else {
                    this.context = this.canvas.getContext("2d");
                    this.canvas.width = 2400;
                    this.canvas.height = 2400;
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
                    this.context.drawImage(this.img, 0, 0, 2400, 2400, 0, 0, 1600, 1600);
                } else {
                    /* pc */
                    this.context.drawImage(this.img, 0, 0, 2400, 2400, 0, 0, 2400, 2400);
                }
            },
            resizeFunc : function () {
                this.setCanvasSize();
                this.getCurrentImage(this.progress, Util.winSize().w < 1024 ? 'small' : 'large');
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
                obj : '.cp-silhouette-img-text-v2'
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
                    new win.g2.cpSilhouetteImgTextV2.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));
