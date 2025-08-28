(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.specContentIndicator = global.g2.specContentIndicator || {};
    global.g2.specContentIndicator.Component = factory();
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
                swiperRoot: '.cp-spec-contents-indicator__swiper',
                customEvent : '.Component' + (new Date()).getTime() + Math.random(),
                swiperPagination: '.cp-swiper-pagination'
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
                this.buildPc()
                this.buildMo()
                this.bindEvents(true)
                this.setSwiperScrollBar()
            },
            setElements : function () {
                this.swiperRoot = this.obj.find(this.opts.swiperRoot)
                this.swiperPagination = this.obj.find(this.opts.swiperPagination)
            },
            setSwiperScrollBar : function () {
                const scrollbar = document.createElement('span')
                scrollbar.classList.add('cp-scroll-bar')
                this.swiperPagination[0].insertBefore(scrollbar,null)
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
            buildPc : function () {
                //Util.swiperCards(this.swiperRoot);
            },
            buildMo : function () {
                // Util.swiperCards(this.swiperRoot);
            },
            resizeFunc: function () {
                // this.setSwiperScrollBar()
                Util.renderRefresh()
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
                obj : '.cp-spec-content-indicator'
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
                    new win.g2.specContentIndicator.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;
    
    }));
    