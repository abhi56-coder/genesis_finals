(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpHorizontalCombi = global.g2.cpHorizontalCombi || {};
    global.g2.cpHorizontalCombi.Component = factory();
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
                combiInner: '.cp-horizontal-combi__inner',
                image: '.cp-horizontal-combi__image',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                this.setElements();
                this.bindEvents();
                this.resizeFunc();
                this.build();
            },
            setElements : function () {
                this.combiInnerAll = this.obj[0].querySelectorAll(this.opts.combiInner);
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
                $(win).on(this.changeEvents('resize orientationchange'), $.proxy(this.resizeFunc, this));
            },
            resizeFunc : function () {
                this.winWidth = Util.winSize().w;
            },
            build : function () {
                const matchMedia = gsGsap.matchMedia();

                this.combiInnerAll.forEach(el => {
                    const $image = el.querySelector(this.opts.image);

                    matchMedia.add('(min-width: 1024px)', () => {
                        if ($image) {
                            ScrollTrigger.create({
                                trigger: $image,
                                start: () => 'top bottom-=25%',
                                onEnter: () => {
                                    $image.classList.add('zoom');
                                },
                            });
                        }
                    });

                    matchMedia.add("(max-width: 1023px)", () => {
                        if ($image) {
                            ScrollTrigger.create({
                                trigger: $image,
                                start: () => 'top bottom-=25%',
                                onEnter: () => {
                                    $image.classList.remove('zoom');
                                },
                            });
                        }
                    })
                });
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
                obj : '.cp-horizontal-combi'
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
                    new win.g2.cpHorizontalCombi.Component(this.obj.eq(i));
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
    global.g2.cpModalCarouselCenter = global.g2.cpModalCarouselCenter || {};
    global.g2.cpModalCarouselCenter.Component = factory();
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
                visual: '.cp-modal-carousel-center__visual',
                container: '.cp-modal-carousel-center__container',
                content: '.cp-modal-carousel-center__content',
                customEvent: '.Component' + (new Date()).getTime() + Math.random(),
                baseOpts : {
                    layerOpts : {
                        IgnoreUtilFocusChanges : true
                    }
                },
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init: function () {
                new LayerMixRev(this.obj,this.opts.baseOpts)
                this.setElements();
                this.build();
            },
            setElements: function () {
                this.visual = this.obj.find(this.opts.visual)
                this.container = this.obj.find(this.opts.container)
                this.content = this.obj.find(this.opts.content)
            },
            build: function () {

                gsGsap.matchMedia()
                    .add("(max-width: 1023px)", () => {

                        // ScrollTrigger.create({
                        //     scroller: this.container,
                        //     trigger: this.content,
                        //     start: "top top",
                        //     end: "bottom top",
                        //     scrub: true,
                        // })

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
                obj: '.cp-modal-carousel-center'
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
                    new win.g2.cpModalCarouselCenter.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));

