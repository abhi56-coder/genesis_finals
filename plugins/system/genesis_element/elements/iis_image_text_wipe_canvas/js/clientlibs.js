(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpImageTextWipeOption = global.g2.cpImageTextWipeOption || {};
    global.g2.cpImageTextWipeOption.Component = factory();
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
                inner: '.cp-image-text-wipe-option__inner',
                box: '.cp-image-text-wipe-option__box',
                imgBox: '.cp-image-text-wipe-option__img-box',
                textWrap: '.cp-image-text-wipe-option__txt-wrap',
                textBox: '.cp-image-text-wipe-option__txt-box',
                fullBox: '.cp-image-text-wipe-option__box-full',
                canvasWrap: '.cp-image-text-wipe-option__canvas-wrap',
                canvasMo: '.cp-image-text-wipe-option__canvas',
                canvasPc: '.cp-image-text-wipe-option__canvas',
                btnWrap: '.cp-image-text-wipe-option__btn-wrap',
                frameImgPc: '.cp-image-text-wipe-option__frames-img',
                frameImgMo: '.cp-image-text-wipe-option__frames-img-mo',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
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

                // Util.loadToRefresh(this.obj);
                Util.bindLazyLoad(this.obj);
                this.scArr = []
                this.setElements()
                this.setFrameImages()
                // this.obj.one('inView', ()=> {

                    this.initFrames()
                    this.scrollMaskingFunc()
                    this.accessibilityFunc()
                    this.resizeFunc()
                    this.bindEvents()

                    this.boxs.forEach((box, index) => {
                        box.style.zIndex = (this.boxs.length - index) * 10
                    })
                    this.canvasWrap[0].style.zIndex = (this.boxs.length + 1) * 10

                // })
            },
            setElements : function () {
                this.inner = this.obj[0].querySelector(this.opts.inner)
                this.boxs = Array.from(this.obj[0].querySelectorAll(this.opts.box))
                this.fullBox = this.obj.find(this.opts.fullBox)
                this.canvasWrap = this.obj.find(this.opts.canvasWrap)
                this.canvasMo = this.obj.find(this.opts.canvasMo)[0]
                this.canvasPc = this.obj.find(this.opts.canvasPc)[0]
                this.btnWrap = this.obj.find(this.opts.btnWrap)[0]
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
                $(win).on(this.changeEvents('resize'), $.proxy(this.resizeFunc, this))
            },
            build : function () {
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
                this.canvasVw = 1;
                this.canvasR = 4000/4000; /* h/w */

                this.setCanvasSize()

                this.img = new Image()
                this.img.src = Util.winSize().w < 1024
                ? `${this.frameImagesMo.basePath[0]}${this.frameImagesMo.subPath[0]}.${this.frameImagesMo.extention[0]}`
                : this.img.src = `${this.frameImagesPc.basePath[0]}${this.frameImagesPc.subPath[0]}.${this.frameImagesPc.extention[0]}`;

                this.img.addEventListener("load", (e) => {
                    this.updateFrames()
                });

                this.frame = []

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
            resizeFunc: function () {
                document.documentElement.style.setProperty('--app-height', window.innerHeight + 'px');
                this.boxs.forEach((box, index) => {
                    this.scArr[index] = ScrollTrigger.getById(`scrollMaskingSc${index}`)
                })
                this.btnWrap.classList.remove('active')
                this.setCanvasSize();
                this.getCurrentImage(this.progress, Util.winSize().w < 1024 ? 'mo' : 'pc');
                this.getSubNaviHeight()
            },
            getSubNaviHeight: function () {
                const subNaviHeight = (document.querySelector('.site-navi-bar__page-navi') || {}).offsetHeight || 0

                if (Util.winSize().w <= RESPONSIVE.TABLET3.WIDTH) {
                    this.opts.subNaviHeight = subNaviHeight
                } else {
                    this.opts.subNaviHeight = subNaviHeight
                }
            },
            setCanvasSize : function () {
                if (Util.winSize().w < 1024) {
                    this.context = this.canvasMo.getContext("2d");
                    this.canvasMo.width = 750;
                    this.canvasMo.height = 1624;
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
                this.frame.push(img)
            },
            getCurrentImage : function (progress, size) {
                let index
                if (Util.winSize().w < 1024) {
                    index = Math.min(this.frameCountMo - 1, Math.ceil(progress * this.frameCountMo));
                } else {
                    index = Math.min(this.frameCountPc - 1, Math.ceil(progress * this.frameCountPc));
                }
                requestAnimationFrame(() => {
                    this.img = this.frame[index]
                    this.updateFrames()
                })
            },
            scrollMaskingFunc: function () {
                const lastIndex = this.boxs.length - 1
                const tl = gsGsap.timeline()
                this.btnWrap.classList.remove('active');

                this.boxs.forEach((box, index) => {
                    ScrollTrigger.create({
                        id: `scrollMaskingSc${index}`,
                        trigger: box,
                        pin: this.inner,
                        scrub : true,
                        anticipatePin: index === 0 ? 1 : 0,
                        // markers: true,
                        start: () => `top+=${(window.innerHeight * index) - this.opts.subNaviHeight}`,
                        end: () => `top+=${(window.innerHeight * index + window.innerHeight * (index === lastIndex ? 3:1)) - this.opts.subNaviHeight}`,
                        onUpdate: (self) => {
                            if (index < lastIndex - 1) {
                                box.style.setProperty('--change-bg-with-scroll-progress', self.progress)
                            } else if (index === lastIndex) {
                                this.progress = self.progress;
                                this.getCurrentImage(self.progress, '');
                            }
                        },
                        onEnter: () => {
                            if(index === lastIndex - 1) {
                                gsGsap.fromTo(this.canvasWrap, {autoAlpha:0}, {autoAlpha:1})
                            }
                        },
                        onLeave: () => {
                            if(index === lastIndex - 1) {
                                this.btnWrap.classList.add('active')
                            }
                        },
                        onLeaveBack: () => {
                            if(index === lastIndex - 1) {
                                gsGsap.fromTo(this.canvasWrap, {autoAlpha:1}, {autoAlpha:0})
                            }
                        },
                    })
                })

                /* 협업 요청으로 인한 주석 처리 */
                ScrollTrigger.create({
                    id: `btnFixed`,
                    trigger: this.obj,
                    scrub: true,
                    start: () => `top top`,
                    end: () => `bottom bottom`,
                    // markers: true,
                    onLeave: () => {
                        this.btnWrap.classList.remove('active')
                    },
                    onEnterBack: () => {
                        this.btnWrap.classList.add('active')
                    },
                    onLeaveBack: () => {
                        this.btnWrap.classList.remove('active')
                    }
                })
            },
            updateFrames : function () {
                if (Util.winSize().w < 1024) {
                    /* mo */
                    this.context.drawImage(this.img, 0, 0, 750, 1624, 0, 0, 750, 1624);
                } else {
                    /* pc */
                    this.context.drawImage(this.img, 0, 0, 4000, 4000, 0, 0, Util.winSize().w * this.canvasVw, Util.winSize().w * this.canvasVw * this.canvasR);
                }
            },
            accessibilityFunc: function () {
                // foucs시 해당 섹션으로 이동
                this.boxs.forEach((box, index) => {
                    box.addEventListener('focus', () => {
                        window.scrollTo(0, this.scArr[index].start)
                    })
                })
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
                // 컴포넌트 최상단 selector 명
                obj : '.cp-image-text-wipe-option'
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
                    new win.g2.cpImageTextWipeOption.Component(this.obj.eq(i));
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
    global.g2.cpModalStorageGv70 = global.g2.cpModalStorageGv70 || {};
    global.g2.cpModalStorageGv70.Component = factory();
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
                item: '.cp-modal-storage-gv70__item',
                infoBox: '.cp-modal-storage-gv70__info-box',
                imgBox: '.cp-modal-storage-gv70__img-box',
                breakPoint: 1023,
                customEvent: '.Component' + (new Date()).getTime() + Math.random(),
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
                this.resizeFunc()
                this.bindEvents()
            },
            changeElOrderForAccessibility: function () {
                Array.from(this.obj[0].querySelectorAll(this.opts.item)).forEach(item => {
                    const $imgBox = item.querySelector(this.opts.imgBox)
                    const $infoBox = item.querySelector(this.opts.infoBox)
                    item.insertBefore(...(this.isMobile ? [$imgBox, $infoBox] : [$infoBox, $imgBox]))
                })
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
                obj: '.cp-modal-storage-gv70'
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
                    new win.g2.cpModalStorageGv70.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));

