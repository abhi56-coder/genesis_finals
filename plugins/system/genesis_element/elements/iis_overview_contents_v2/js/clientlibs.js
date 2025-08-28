(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpOverviewContents = global.g2.cpOverviewContents || {};
    global.g2.cpOverviewContents.Component = factory();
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
                overviewCover : '.cp-overview-contents__cover',
                overviewConInr: '.cp-overview-contents__content-inner',
                overviewBgImgPc:'.cp-overview-contents__bg-img--pc',
                overviewBgImgMo:'.cp-overview-contents__bg-img--mo',
                overviewDimmed: '.cp-overview-contents__dimmed',
                overviewContent: '.cp-overview-contents__content',
                overviewTitle: '.cp-overview-contents__title',
                overviewDesc: '.cp-overview-contents__desc',
                overviewDescBox: '.cp-overview-contents__content-box--2',
                overviewToggleBtn: '.cp-overview-contents__toggle-btn',
                boostButton : '.cm-replay-btn--toggle',
                boostVideoWrap : '.cp-overview-contents__video-wrap',
                boostVideo : '.cp-overview-contents__video',
                progressbar: '.cp-circle-progressbar',
                progressbarTime: '.cp-circle-progressbar__time',
                subNaviHeight: null,
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init: function () {
                // Util.bindLazyLoad(this.obj);
                this.setElements();
                this.bindEvents();
                this.resizeFunc();
                this.build();
                this.buildBoost(true)
                this.controlVideoProgressbar()
            },
            setElements: function () {
                this.overviewCover = this.obj[0].querySelector(this.opts.overviewCover);
                this.overviewConInr = this.obj[0].querySelector(this.opts.overviewConInr);
                this.overviewBgImgPc = this.obj[0].querySelector(this.opts.overviewBgImgPc);
                this.overviewBgImgMo = this.obj[0].querySelector(this.opts.overviewBgImgMo);
                this.overviewDimmed = this.obj[0].querySelector(this.opts.overviewDimmed);
                this.overviewContent = this.obj[0].querySelector(this.opts.overviewContent);
                this.overviewTitle = this.obj[0].querySelector(this.opts.overviewTitle);
                this.overviewDescBox = this.obj[0].querySelector(this.opts.overviewDescBox);
                this.overviewDesc = this.obj[0].querySelector(this.opts.overviewDesc);
                this.overviewToggleBtn = this.obj[0].querySelector(this.opts.overviewToggleBtn);
                this.boostButton = this.obj.find(this.opts.boostButton)
                this.boostVideoWrap = this.obj.find(this.opts.boostVideoWrap)
                this.boostVideo = this.obj.find(this.opts.boostVideo)
                this.progressbar = this.obj.find(this.opts.progressbar)
                this.progressbarTime = this.obj.find(this.opts.progressbarTime)

                //동영상 재생 버튼에 aria-label 설정
                Util.addVideoBtnLabel(this.obj[0]);

                this.boostVideoWrap.each(function() {
	                  const isPlay = (this.classList.contains('play')) ? '동영상 일시정지' : '동영상 재생';
	                  this.querySelector('.cm-replay-btn--toggle')?.setAttribute('aria-label', isPlay);
                });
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
                $(win).on(this.changeEvents('resize orientationchange'), $.proxy(this.resizeFunc, this));
            },
            getSubNaviHeight: function () {
                const subNaviHeight = (document.querySelector('.site-navi-bar__sub') || {}).offsetHeight || 0

                if (Util.winSize().w <= RESPONSIVE.TABLET3.WIDTH) {
                    this.opts.subNaviHeight = subNaviHeight
                } else {
                    this.opts.subNaviHeight = subNaviHeight
                }
            },
            build: function () {
                const matchMedia = gsGsap.matchMedia();
                const tl = gsGsap.timeline({paused: true})
                const isDelayTitle = this.overviewTitle.classList.contains('wide');

                const overviewSt = ScrollTrigger.create({
                    trigger: this.overviewCover,
                    start: () => `top-=${this.opts.subNaviHeight} top`,
                    end: () => `bottom top+=250`,
                    pin: true,
                    scrub: true,
                    animation: tl,
                    anticipatePin: 1,
                    markers: false,
                })

                const aniTl = img => {
                    tl.addLabel('delay', 0)
                        .to(this.overviewTitle, {opacity: 0, duration: isDelayTitle ? 0.8 : 0.4}, `delay-=${isDelayTitle ? '0.75' : '0.4'}`)
                        .fromTo(this.overviewToggleBtn, {opacity: 1}, {opacity: 0, duration: 1, ease: 'none'}, "<-=0.75")
                        .fromTo(this.overviewDescBox, {opacity: 0}, {opacity: 1, duration: isDelayTitle ? 0.3 : 0.4}, `delay+=${isDelayTitle ? '0.75' : '0.35'}`)
                        .fromTo(this.overviewDimmed, {opacity: 0}, {opacity: 1, duration: 1, ease: 'none'}, "<-=0.75")
                        .to(this.overviewContent, {yPercent: -50, duration: 1, ease: 'none'}, 'delay')
                }

                gsGsap.fromTo(this.overviewDescBox, {opacity: 1}, {
                    opacity: 0,
                    duration: 1,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: this.obj[0].nextElementSibling,
                        start: () => 'top bottom',
                        end: () => 'top center',
                        scrub: true,
                    }
                })

                matchMedia.add('(min-width: 1024px)', () => {
                    aniTl(this.overviewBgImgPc);
                })

                matchMedia.add("(max-width: 1023px)", () => {
                    aniTl(this.overviewBgImgMo);
                })

                // focus
                this.overviewTitle.addEventListener('focus', (e) => overviewSt.scroll(overviewSt.start))
                this.overviewDescBox.addEventListener('focus', (e) => overviewSt.scroll(overviewSt.end))
            },
            buildBoost : function (type) {
                if (type) {
                    $(this.boostButton).on(this.changeEvents('click'), $.proxy(this.controlBoostVideo, this));
                } else {
                    $(this.boostButton).on(this.changeEvents('click'));
                }
            },
            controlBoostVideo : function (e) {
                const currentVideoWrap = e.currentTarget.parentNode.parentNode
                const currentVideo = currentVideoWrap.querySelector('.cp-overview-contents__video')
                const isPlay = currentVideoWrap.classList.contains("play")
                
                if (isPlay) {
                    currentVideoWrap.classList.remove('play');
	                e.currentTarget.setAttribute('aria-label', "동영상 재생");
	                currentVideo.pause();
	            } else {
	                currentVideoWrap.classList.add('play');
	                e.currentTarget.setAttribute('aria-label', "동영상 일시정지");
                    currentVideo.play();
                }
            },
            controlVideoProgressbar : function (video) {
                let strokeDashArray
                Util.winSize().w > 1023 ? strokeDashArray = 137 : strokeDashArray = 113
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
                this.getSubNaviHeight()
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
                obj : '.cp-overview-contents'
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
                    new win.g2.cpOverviewContents.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));
