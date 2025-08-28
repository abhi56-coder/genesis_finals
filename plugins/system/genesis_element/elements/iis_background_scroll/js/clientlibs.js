(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpChangeBgWithScroll = global.g2.cpChangeBgWithScroll || {};
    global.g2.cpChangeBgWithScroll.Component = factory();
}(this, function () {
    'use strict';

    var Component = (function (isUndefined) {
        var win = window,
            $ = win.jQuery,
            Util = win.G2.util,
            RESPONSIVE = win.G2.RESPONSIVE;
        function Component(container, args) {
            if (!(this instanceof Component)) {
                return new Component(container, args);
            }
            var defParams = {
                obj: container,
                inner: '.cp-change-bg-with-scroll__inner',
                box: '.cp-change-bg-with-scroll__box',
                subNaviHeight: null,
                customEvent: '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init: function () {

                Util.loadToRefresh(this.obj);
                Util.bindLazyLoad(this.obj);
                this.scArr = []
                this.setElements()
                this.scrollMaskingFunc()
                this.accessibilityFunc()
                this.resizeFunc()
                this.bindEvents()
                this.activeIdx = 0;
                this.boxs.forEach((box, index) => {
                    box.style.zIndex = (this.boxs.length - index) * 10
                })
            },
            setElements: function () {
                this.inner = this.obj[0].querySelector(this.opts.inner)
                this.boxs = Array.from(this.obj[0].querySelectorAll(this.opts.box))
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
            },
            resizeFunc: function () {
                document.documentElement.style.setProperty('--app-height', window.innerHeight + 'px');
                this.boxs.forEach((box, index) => {
                    this.scArr[index] = ScrollTrigger.getById(`scrollMaskingSc${index}`)
                })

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
            scrollMaskingFunc: function () {
                const POLYGON_START = 'polygon(0% 100%, 100% 100%, 100% 0%, 0% 0%)';
                const POLYGON_END = 'polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)';
                const isScrollOnce = this.inner.classList.contains('scroll-once');
                const lastIndex = this.boxs.length - 1
                const innerHeight = Util.winSize().w <= RESPONSIVE.TABLET3.WIDTH ? window.innerHeight * 2 : window.innerHeight;
                this.boxs.forEach((box, index) => {
                    if (isScrollOnce) {
                        ScrollTrigger.create({
                            id: `scrollMaskingSc${index}`,
                            trigger: box,
                            pin: this.inner,
                            anticipatePin: index === 0 ? 1 : 0,
                            markers: false,
                            start: () => `top+=${(innerHeight * index) - this.opts.subNaviHeight}`,
                            end: () => `top+=${(innerHeight * index + (index < lastIndex ? innerHeight : 0)) - this.opts.subNaviHeight}`,
                            onUpdate: (self) => {
                                if (index < lastIndex) {
                                    gsGsap.to(box, {
                                        clipPath: self.progress * 100 < 50 ? POLYGON_START : POLYGON_END,
                                        snap: {
                                            y: 200,
                                        }
                                    })
                                }
                            },
                        })
                    } else {
                        ScrollTrigger.create({
                            id: `scrollMaskingSc${index}`,
                            trigger: box,
                            pin: this.inner,
                            anticipatePin: index === 0 ? 1 : 0,
                            markers: false,
                            start: () => `top+=${(innerHeight * index) - this.opts.subNaviHeight}`,
                            end: () => `top+=${(innerHeight * index + (index < lastIndex ? innerHeight : 0)) - this.opts.subNaviHeight}`,
                            onUpdate: (self) => {
                                if (index < lastIndex) {
                                    box.style.setProperty('--change-bg-with-scroll-progress', self.progress)
                                }
                            },
                        })
                    }
                })
            },
            accessibilityFunc: function () {
                // foucs시 해당 섹션으로 이동
                this.boxs.forEach((box, index) => {
                    box.addEventListener('focus', () => {
                        window.scrollTo(0, this.scArr[index].start)
                    })
                })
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
                obj: '.cp-change-bg-with-scroll'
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
                    new win.g2.cpChangeBgWithScroll.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));
