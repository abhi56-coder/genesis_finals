(function (global, factory) {
global = global;
global.g2 = global.g2 || {};
global.g2.contentsSlide = global.g2.contentsSlide || {};
global.g2.contentsSlide.Component = factory();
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
            swiperRoot: '.cp-contents-slide__swiper',
            overlap: '.cp-contents-slide__overlap-cards',
            overlapimgs : '.cm-overlap-cards__img-inr',
            overlapTabs : '.cm-overlap-cards__tab',
            boostVideoWrap : '.cp-contents-slide__video-wrap',
            boostVideo : '.cp-contents-slide__video',
            boostButton : '.cm-replay-btn--toggle',
            progressbar: '.cp-circle-progressbar',
            progressbarTime: '.cp-circle-progressbar__time',
            customEvent : '.Component' + (new Date()).getTime() + Math.random(),
            contentsContainer: '.cp-contents-slide__container'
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
            this.buildBoost(true)
            this.controlVideoProgressbar()
        },
        setElements : function () {
            this.swiperRoot = this.obj.find(this.opts.swiperRoot)
            this.overlap = this.obj.find(this.opts.overlap)
            this.overlapimgs = this.overlap.find(this.opts.overlapimgs)
            this.overlapTabs = this.overlap.find(this.opts.overlapTabs)
            this.contentsContainer = this.obj.find(this.opts.contentsContainer)
            this.boostVideoWrap = this.obj.find(this.opts.boostVideoWrap)
            this.boostVideo = this.obj.find(this.opts.boostVideo)
            this.boostButton = this.obj.find(this.opts.boostButton)
            this.progressbar = this.obj.find(this.opts.progressbar)
            this.progressbarTime = this.obj.find(this.opts.progressbarTime)

            //동영상 재생 버튼에 aria-label 설정
            Util.addVideoBtnLabel(this.obj);

            this.boostVideoWrap.each(function() {
                const isPlay = (this.classList.contains('play')) ? '동영상 일시정지' : '동영상 재생';
                this.querySelector('.cm-replay-btn--toggle')?.setAttribute('aria-label', isPlay);
            });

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
        bindEvents : function (type) {
            if (type) {
                  $(win).on(this.changeEvents('resize orientationchange load'), $.proxy(this.resizeFunc, this));
              } else {
                  $(win).off(this.changeEvents('resize orientationchange load'));
            }
        },
        buildPc : function () {
            if (this.contentsContainer[0]) {
                Util.overlapCards('contents-slide', this.contentsContainer, null, -1)
            } else {
                Util.overlapCards('contents-slide', this.overlap, null, -1)
            }
        },
        buildMo : function () {
            Util.swiperCards(this.swiperRoot);
        },
        buildBoost : function (type) {
            if (type) {
                $(this.boostButton).on(this.changeEvents('click'), $.proxy(this.controlBoostVideo, this));
            } else {
                $(this.boostButton).on(this.changeEvents('click'));
            }
        },
        controlBoostVideo : function (e) {
            const currentVideoWrap = e.currentTarget.parentNode
            const currentButten = e.currentTarget
            const currentVideo = currentVideoWrap.querySelector('.cp-contents-slide__video')
            const isPlay = currentVideoWrap.classList.contains("play")

            if (isPlay) {
                currentVideoWrap.classList.remove('play');
                currentButten.setAttribute('aria-label', "동영상 재생");
                currentVideo.pause();
            } else {
                currentVideoWrap.classList.add('play');
                currentButten.setAttribute('aria-label', "동영상 일시정지");
                currentVideo.play();
            }
        },
        controlVideoProgressbar : function (video) {
            let strokeDashArray
            Util.winSize().w > 1023 ? strokeDashArray = 137 : strokeDashArray = 110
            Array.from(this.boostVideo).map((video, index) => {
                const progressbar = video.parentNode.querySelector('.cp-circle-progressbar__time')
                function progress() {
                    if(ScrollTrigger.isInViewport(video)) {
                        progressbar.setAttribute('stroke-dasharray', strokeDashArray)
                        progressbar.setAttribute('stroke-dashoffset', ((video.currentTime / video.duration) * -strokeDashArray) + strokeDashArray)
                    }
                    window.requestAnimationFrame(progress)
                }
                progress()
            })
        },
        resizeFunc: function () {
            this.controlVideoProgressbar()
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
            obj : '.cp-contents-slide'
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
                new win.g2.contentsSlide.Component(this.obj.eq(i));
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

