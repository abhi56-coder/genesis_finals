(function (global, factory) {
global = global;
global.g2 = global.g2 || {};
global.g2.cpExteriorContentsCanvas = global.g2.cpExteriorContentsCanvas || {};
global.g2.cpExteriorContentsCanvas.Component = factory();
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
            intro: '.cp-exterior-contents-canvas__intro',
            anchor: '.cp-exterior-contents-canvas__anchor',
            inner: '.cp-exterior-contents-canvas__inner',
            canvasWrap: '.cp-exterior-contents-canvas__canvas-wrap',
            canvas: '.cp-exterior-contents-canvas__canvas',
            sequence: '.cp-exterior-contents-canvas__sequence',
            dim: '.cp-exterior-contents-canvas__dim',
            headline: '.cp-exterior-contents-canvas__headline',
            frameImgPc: '.cp-exterior-contents-canvas__frames-img',
            frameImgMo: '.cp-exterior-contents-canvas__frames-img-mo',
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
            this.setElements()
            this.setFrameImages()

            // this.obj.one('inView', ()=> {

                this.initFrames()
                this.buildMo()
                this.buildPc()
                this.bindEvents(true)

            // })
        },
        setElements : function () {
            this.intro = this.obj.find(this.opts.intro)
            this.anchor = this.obj.find(this.opts.anchor)[0]
            this.canvasWrap = this.obj.find(this.opts.canvasWrap)
            this.canvas = this.canvasWrap.find(this.opts.canvas)[0]
            this.inner = this.obj.find(this.opts.inner)
            this.sequence = this.obj.find(this.opts.sequence)
            this.dim = this.obj.find(this.opts.dim)
            this.headline = this.obj.find(this.opts.headline)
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
            const tl = gsGsap.timeline();

            matchMedia.add("(max-width: 1023px)", () => {
                this.frameSt = ScrollTrigger.create({
                    id: 'frameSt',
                    trigger: this.inner,
                    pin: true,
                    scrub: true,
                    anticipatePin: 1,
                    // invalidateOnRefresh: true,
                    animation: tl,
                    start: () => `top top+=${52}`,
                    end: () => `+=${Util.winSize().h * 4}`,
                    onUpdate: self => {
                        this.progress = self.progress;
                        this.getCurrentImage(self.progress, 'small')
                    }
                })
                tl.to(this.dim, {opacity: 0, duration: 0.2}, "<-=1")
                  .to(this.headline, {yPercent:-200, duration:0.5, ease: "none"}, "-=0.7")
            })
        },
        buildPc : function () {
            const tl = gsGsap.timeline();
            const matchMedia = gsGsap.matchMedia();
            const frameT = Util.winSize().h * 1.5;
            const scrollT = Util.winSize().h * 2;
            const totalT = frameT + scrollT;
            const customR = frameT/totalT;

            matchMedia.add("(min-width: 1024px)", () => {
                this.stPc = ScrollTrigger.create({
                    trigger: this.inner,
                    pin: true,
                    scrub: true,
                    anticipatePin: 1,
                    // invalidateOnRefresh: true,
                    start: () => `top top+=${60}`,
                    end: () => `+=${totalT}`,
                    animation: tl,
                    onUpdate: self => {
                        this.progress = self.progress;
                        this.getCurrentImage(self.progress, 'large')

                        // if (self.progress > customR) {
                        //     this.getCurrentImage(customR/self.progress, 'large');
                        // } else {
                        //     this.getCurrentImage(1, 'large');
                        // }
                    }
                })
                tl.to(this.dim, {opacity: 0, duration: 0.3}, "<-=1")
                        .to(this.headline, {yPercent:-200, duration:0.3}, "-=0.7")

                    this.anchor.addEventListener('focus', () => {
                        this.stPc.scroll(this.stPc.start + totalT * 0.25 )
                    })
                    this.headline[0].addEventListener('focus', () => {
                        this.stPc.scroll(this.stPc.start + totalT * 0.3)
                    })
            })


        },
        setFrameImages : function () {
            const pathRegex = /^(\/[^\/]+){1,}\//
            const fileRegex = /([^\/]+)\.(\w+)$/
            console.log(this.frameImgPc.length);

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
            this.canvasVw = 0.802;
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
                // this.canvas.width = Util.winSize().w * this.canvasVw;
                // this.canvas.height = Util.winSize().w * this.canvasVw * this.canvasR;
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
            obj : '.cp-exterior-contents-canvas'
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
                new win.g2.cpExteriorContentsCanvas.Component(this.obj.eq(i));
            }
        }
    };
    return new Component();
})();
return Component;

}));