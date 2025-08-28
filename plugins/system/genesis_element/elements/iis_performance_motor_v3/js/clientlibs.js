(function (global, factory) {
global = global;
global.g2 = global.g2 || {};
global.g2.cpPerformanceMotor = global.g2.cpPerformanceMotor || {};
global.g2.cpPerformanceMotor.Component = factory();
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
            motor : '.cp-performance-motor-v3__inner',
            headline: '.cp-performance-motor-v3__headline',
            motorTab : '.cp-performance-motor-v3__tab',
            motorTabPc : '.cp-performance-motor-v3__tab--pc',
            motorTabMo : '.cp-performance-motor-v3__tab--mo',
            motorImgWrap: '.cp-performance-motor-v3__img-wrap',
            motorImg : '.cp-performance-motor-v3__img--1',
            motorVisual : '.cm-gallery-tab__visual-area',
            motorCoverImg : '.cp-performance-motor-v3__img--0',
            motorText : '.cp-performance-motor-v3__text-wrap',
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
            this.setElements()
            this.buildMotor()

            this.buildGalleryTab();
            this.build();
        },
        setElements : function () {
            this.headline = this.obj[0].querySelector(this.opts.headline);
            this.motor = this.obj.find(this.opts.motor);
            this.motorTab = this.obj.find(this.opts.motorTab);
            this.motorTabMo = this.obj.find(this.opts.motorTabMo);
            this.motorTabPc = this.obj.find(this.opts.motorTabPc);
            this.motorImgWrap = this.obj.find(this.opts.motorImgWrap);
            this.motorImg = this.obj.find(this.opts.motorImg);
            this.motorDualImg = this.motorImg.find('img');
            this.motorVisual = this.obj.find(this.opts.motorVisual);
            this.motorCoverImg = this.obj.find(this.opts.motorCoverImg);
            this.motorText = this.obj.find(this.opts.motorText);
        },


        buildGalleryTab : function () {
            new galleryTab(this.obj, null, this.changeArrowGradient);  
        },

        changeArrowGradient : function (target) {
            if (target) {
                // 맵 배경색에 따른 화살표 그라데이션 색상 교체
                this.tabBtnAll.forEach((el, idx, arr) => {
                    const $tabBox = target.parentElement.parentElement.parentElement.parentElement;

                    if (target.parentElement === arr[2] || target.parentElement === arr[3]) {
                        $tabBox.classList.add('active');
                    } else {
                        $tabBox.classList.remove('active');
                    }
                })
            }
        },
        build: function () {
            this.changeArrowGradient();
        },
        changeEvents : function (event) {
            var events = [],
                eventNames = event.split(' ');
            for (var key in eventNames) {
                events.push(eventNames[key] + this.opts.customEvent);
            }
            return events.join(' ');
        },
        buildMotor : function () {
            this.headline?.setAttribute('tabindex', 0);
            
            const motorTl = gsGsap.timeline();
            const matchMedia = gsGsap.matchMedia();

            matchMedia.add("(max-width: 1023px)", () => {
                const motorImgWrapHeight = this.motorImgWrap[0] ? this.motorImgWrap[0].getBoundingClientRect().height : Util.winSize().h;
                // const motorTotalMo = motorImgWrapHeight * 1.5;
                const motorTotalMo = 2000;
                const motorStMo = ScrollTrigger.create({
                    trigger: this.motor[0],
                    pin: true,
                    scrub: 0.3,
                    animation: motorTl,
                    start: () => `top top`,
                    end: () => `+=${motorTotalMo}`
                })
                motorTl.to(this.motorCoverImg[0], {opacity: 0, duration: 0.7})
                    .to(this.motorText[0], {y: -80, duration: 0.3})
                if (this.headline) {
                    motorTl.to(this.headline, {opacity: 0, duration: 0.7}, '<')
                }

                /* 접근성 위치 */
                this.motorTabMo.each((index, el) => {
                    el.addEventListener('focus', () => {
                        motorStMo.scroll(motorStMo.start + motorTotalMo * (index === 0 ? 0 : 1));
                    })
                })
                this.motorTab[0].addEventListener('focus', () => {
                    motorStMo.scroll(motorStMo.end);
                })
            })

            matchMedia.add("(min-width: 1024px)", () => {
                const motorImgWrapHeight = this.motorImgWrap[0] ? this.motorImgWrap[0].getBoundingClientRect().height : Util.winSize().h;
                // const motorTotalPc = motorImgWrapHeight * 1.5;
                const motorTotalPc = 2000;
                const motorStPc = ScrollTrigger.create({
                    trigger: this.motor[0],
                    pin: true,
                    scrub: 0.3,
                    animation: motorTl,
                    start: () => `top top`,
                    end: () => `+=${motorTotalPc}`
                })

                motorTl.to(this.motorCoverImg[1], {opacity: 0, duration: 1})
                    .to(this.motorVisual, {xPercent: -20, scale: 0.9, duration: 0.7})
                if (this.headline) {
                    motorTl.to(this.headline, {opacity: 0, duration: 0.7}, '<')
                }
                motorTl.to(this.motorText[0], {yPercent: -100, opacity: 1, duration: 0.6}, "<+=0.1")
                /* 접근성 위치 */
                this.motorTabPc.each((index, el) => {
                    el.addEventListener('focus', (e) => {
                        motorStPc.scroll(motorStPc.start + motorTotalPc * 0.5 * (index === 0 ? 0 : 1));
                    })
                })
                this.motorTab[0].addEventListener('focus', () => {
                    motorStPc.scroll(motorStPc.end);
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
            obj : '.cp-performance-motor-v3'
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
                new win.g2.cpPerformanceMotor.Component(this.obj.eq(i));
            }
        }
    };
    return new Component();
})();
return Component;

}));
