(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpPerformanceIntro = global.g2.cpPerformanceIntro || {};
    global.g2.cpPerformanceIntro.Component = factory();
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
                headline : '.cp-performance-intro__headline',
                intro : '.cp-performance-intro__inner',
                introImgWrap : '.cp-performance-intro__img-wrap',
                introImg : '.cp-performance-intro__img',
                introDesc : '.cp-performance-intro__desc',
                btnWarp: '.cp-performance-intro__btn-wrap',
                customEvent : '.Component' + (new Date()).getTime() + Math.random(),
                introVideo : '.cp-performance-intro__video',
                introVideoWrap : '.cp-performance-intro__video-wrap',
                introReplayBtn: '.cm-replay-btn',
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                this.setElements()
                /*   this.bindEvents(true) */
                this.buildIntro()
                this.replayIntro()
            },
            setElements : function () {
                this.headline = this.obj.find(this.opts.headline)
                this.intro = this.obj.find(this.opts.intro)
                this.introImgWrap = this.obj.find(this.opts.introImgWrap)
                this.introImg = this.obj.find(this.opts.introImg)
                this.introDesc = this.obj.find(this.opts.introDesc)
                this.btnWarp = this.obj[0].querySelector(this.opts.btnWarp);
                this.introVideo = this.obj.find(this.opts.introVideo)
                this.introVideoWrap = this.obj.find(this.opts.introVideoWrap)
                this.introReplayBtn = this.obj.find(this.opts.introReplayBtn)
            },
            changeEvents : function (event) {
                var events = [],
                    eventNames = event.split(' ');
                for (var key in eventNames) {
                    events.push(eventNames[key] + this.opts.customEvent);
                }
                return events.join(' ');
            },
            buildIntro : function () {
                const introTlMo = gsGsap.timeline();
                const introTlPc = gsGsap.timeline();
                const matchMedia = gsGsap.matchMedia();
                const videoType = this.introImgWrap[0] === undefined ? false: this.introImgWrap[0].classList.contains('cp-performance-intro__video-wrap');


                matchMedia.add("(max-width: 1023px)", () => { //isMobile
                    this.btnWarp.classList.remove('not-fixed');

                    ScrollTrigger.create({
                        trigger: this.intro,
                        scrub: true,
                        start: () => `top top+=30%`,
                        end: () => 'bottom bottom',
                        animation: introTlMo,
                        onEnter: () => {
                            if (videoType) {
                                this.introVideo[1].play();
                            }
                            this.btnWarp.classList.add('active');
                        },
                        onLeave: () => {
                            this.btnWarp.classList.remove('active');
                        },
                        onEnterBack: () => {
                            this.btnWarp.classList.add('active');
                        },
                        onLeaveBack: () => {
                            this.btnWarp.classList.remove('active');
                        }
                    })

                    if (videoType) {
                        introTlMo.to(this.introVideo[1], {yPercent: 0, y: -10, duration: 0.7})
                            .to(this.introDesc, {yPercent: 0, y: -10, duration: 0.7}, ">-=0.4")
                    } else {
                        introTlMo.to(this.introImg[1], {yPercent: 0, y: -20, duration: 0.7})
                            .to(this.introDesc, {yPercent: 0, y: -20, duration: 0.7}, ">-=0.4")
                    }
                })
                matchMedia.add("(min-width: 1024px)", () => { //isDesktop
                    ScrollTrigger.create({
                        trigger: this.intro,
                        scrub: true,
                        start: () => `top top`,
                        end: () => 'bottom bottom',
                        animation: introTlPc,
                        onEnter: () => {
                            if (videoType) {
                                this.introVideo[0].play();
                            }
                            this.btnWarp.classList.add('active');
                        },
                        onLeave: () => {
                            this.btnWarp.classList.add('not-fixed');
                        },
                        onEnterBack: () => {
                            this.btnWarp.classList.add('active');
                            this.btnWarp.classList.remove('not-fixed');
                        },
                        onLeaveBack: () => {
                            this.btnWarp.classList.remove('active');
                        }
                    })

                    if (videoType) {
                        introTlPc.to(this.introVideo[0], {y: -20})
                    } else {
                        introTlPc.to(this.introImg[0], {y: -20})
                    }
                })

                // [웹접근성] focus시 btn 노출
                $(this.btnWarp).find('.cp-performance-intro__btn').on('focus', function(){
                    $(this).closest('.cp-performance-intro__btn-wrap').addClass('active');
                });
            },
            replayIntro: function () {
                if (this.introImgWrap[0] && this.introImgWrap[0].classList.contains('cp-performance-intro__video-wrap')) {
                    this.introReplayBtn[0].addEventListener("click", () => {
                        this.introVideo[0].play();
                        this.introVideo[1].play();
                    })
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
                obj : '.cp-performance-intro'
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
                    new win.g2.cpPerformanceIntro.Component(this.obj.eq(i));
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
                customEvent: '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init: function () {
                new LayerMix(this.obj, {
                    mode: 'swiper'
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
