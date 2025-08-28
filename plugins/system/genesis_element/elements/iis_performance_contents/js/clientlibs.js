(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpPerformanceContents = global.g2.cpPerformanceContents || {};
    global.g2.cpPerformanceContents.Component = factory();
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
                even : '.cp-performance-contents__even',
                evenTabsMo : '.cp-performance-contents__even-tab',
                evenTexts : '.cp-performance-contents__even-text',
                evenTextWrap : '.cp-performance-contents__even-text-wrap',
                evenImgs : '.cp-performance-contents__even-img',
                evenImgInrs : '.cp-performance-contents__even-img-inr',
                evenDim : '.cp-performance-contents__dim',
                swiperRoot: '.cp-performance-contents__swiper',
                overlap : '.cp-performance-contents__overlap-cards',
                boost : '.cp-performance-contents__boost',
                overlapimgs : '.cm-overlap-cards__img-inr',
                overlapText : '.cp-performance-contents__overlap-text',
                overlapTabs : '.cm-overlap-cards__tab',
                boostVideoWrap : '.cp-performance-contents__video-wrap',
                boostVideo : '.cp-performance-contents__video',
                boostButton : '.cm-replay-btn--toggle',
                introToggleBtn: '.cp-performance-contents__toggle-btn',
                progressbar: '.cp-circle-progressbar',
                progressbarTime: '.cp-circle-progressbar__time',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                this.setElements()
                this.bindEvents(true)
                this.buildClipping()
                this.buildEven()
                this.buildBoost(true)
                this.controlVideoProgressbar()
            },
            setElements : function () {
                this.even = this.obj.find(this.opts.even)
                this.evenTabsMo = this.obj.find(this.opts.evenTabsMo)
                this.evenTexts = this.obj.find(this.opts.evenTexts)
                this.evenTextWrap = this.obj.find(this.opts.evenTextWrap)
                this.evenImgs = this.obj.find(this.opts.evenImgs)
                this.evenImgInrs = this.obj.find(this.opts.evenImgInrs)
                this.evenDim = this.even.find(this.opts.evenDim)
                this.swiperRoot = this.obj.find(this.opts.swiperRoot)
                this.overlap = this.obj.find(this.opts.overlap)
                this.boost = this.obj.find(this.opts.boost)
                this.overlapimgs = this.overlap.find(this.opts.overlapimgs)
                this.overlapText = this.obj.find(this.opts.overlapText)
                this.overlapTabs = this.overlap.find(this.opts.overlapTabs)
                this.boostVideoWrap = this.obj.find(this.opts.boostVideoWrap)
                this.boostVideo = this.obj.find(this.opts.boostVideo)
                this.boostButton = this.obj.find(this.opts.boostButton)
                this.introToggleBtn = this.obj.find(this.opts.introToggleBtn)
                this.progressbar = this.obj.find(this.opts.progressbar)
                this.progressbarTime = this.obj.find(this.opts.progressbarTime)

                //동영상 재생 버튼에 aria-label 설정
                Util.addVideoBtnLabel(this.obj);
                const _this = this;

                this.boostVideoWrap.each(function() {
	                const isPlay = (this.classList.contains('play')) ? '동영상 일시정지' : '동영상 재생';
	
	                if (this.closest(`${_this.opts.boost}`)) {
	                    this.querySelector(`${_this.opts.boostButton}.is-pc`)?.setAttribute('aria-label', isPlay);
	                    this.querySelector(`${_this.opts.boostButton}.is-mo`)?.setAttribute('aria-hidden', true);
	                } else if (this.closest(`${_this.opts.swiperRoot}`)) {
	                    this.querySelector(`${_this.opts.boostButton}.is-mo`)?.setAttribute('aria-label', isPlay);
	                    this.querySelector(`${_this.opts.boostButton}.is-pc`)?.setAttribute('aria-hidden', true);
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
                    $(win).on(this.changeEvents('scroll'), $.proxy(this.scrollFunc, this));
                    $(win).on(this.changeEvents('resize orientationchange load'), $.proxy(this.resizeFunc, this));
                } else {
                    $(win).off(this.changeEvents('scroll'));
                    $(win).on(this.changeEvents('resize orientationchange load'));
                }
            },
            buildClipping : function () {
                const matchMedia = gsGsap.matchMedia();

                // set clipping size
                this.evenImgInrs[0].style.clipPath = `inset(${120}px ${65}px)`

                matchMedia.add("(max-width: 1023px)", () => {
                    ScrollTrigger.create({
                        trigger: this.even,
                        scrub: 0.3,
                        start: () => `top bottom`,
                        end: () => `+=${Util.winSize().h - 52}`,
                        onUpdate: self => {
                            this.evenImgInrs[0].style.clipPath = `inset(${120 - 120 * self.progress}px ${65 - 65 * self.progress}px)`
                        }
                    })
                })
            },
            buildEven : function () {
                const evenTl = gsGsap.timeline();
                const matchMedia = gsGsap.matchMedia();
                const unitH = Util.winSize().h;

                matchMedia.add("(max-width: 1023px)", () => {
                    const evenStMo = ScrollTrigger.create({
                        trigger: this.even,
                        pin: true,
                        scrub: 0.3,
                        animation: evenTl,
                        start: () => `top top+=52`,
                        end: () => `+=${unitH * 3}`
                    })

                    evenTl.addLabel("start").to(this.evenTexts[0], {opacity: 1, duration: 0.4}, "<")
                    this.evenImgInrs.each((index, el) => {
                        if (index !== 2) {
                            evenTl.to(el, {opacity: 0, duration: 1}, `${index === 0 ? 'start+=0.4' : '>+=0.2'}`)
                                .to(this.evenTexts[index + 1], {opacity: 1, duration: 1}, "<")
                                .to(this.evenImgs[index + 1], {opacity: 1, duration: 1}, "<")
                                .to(this.evenTextWrap, {yPercent: () => -25 * (index + 1), duration: 0.5}, "<")
                        }
                    })

                    Util.swiperCards(this.swiperRoot);

                    /* 접근성 위치 */
                    this.evenMoP = [0, 0.6, 0.9]
                    this.evenTabsMo.each((index, el) => {
                        el.addEventListener('focus', () => {
                            evenStMo.scroll(evenStMo.start + unitH * 3 * this.evenMoP[index]);
                        })
                    })
                })

                matchMedia.add("(min-width: 1024px)", () => {
                    const infoInrs = this.overlap.find('.cm-overlap-cards__info-inr')
                    const infos = this.overlap.find('.cm-overlap-cards__info')

                    const textAni = (tl, idx, num) => {
                        tl.to(this.overlapText[idx], {opacity: 1, duration: 0.5}, `moveImg+=${(idx - 1) * 0.5}`)

                        if (idx === num - 1) {
                            tl.to(infoInrs[1], {opacity: 1, yPercent: -100, duration: 0.5})
                                .to(infos[0], {opacity: 0, duration: 0.8}, "<")
                                .to(infoInrs[0], {yPercent: -50, duration: 0.8}, "<")
                        }
                    }

                    Util.overlapCards('performance', this.overlap, textAni, 0)
                })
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
                const currentVideo = currentVideoWrap.querySelector('.cp-performance-contents__video')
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
                    const progressbar = video.parentNode.querySelector('.cp-circle-progressbar__time' + (Util.winSize().w > 1023 ? '.is-pc' : '.is-mo'))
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
            // accessibilityFunc: function () {
            //     if (Util.winSize().w > 1023) {
            //         this.overlapSt = ScrollTrigger.getById(`overlapCards-performance`)
            //         this.overlapP = [0, 0.27, 0.54, 0.93]
            //         this.overlapTotalT = Util.winSize().h * 0.5 * this.overlapimgs.length;
            //         this.overlapTabs.each((index, el) => {
            //             el.addEventListener('focus', () => {
            //                 this.overlapSt.scroll(this.overlapSt.start + this.overlapTotalT * this.overlapP[index]);
            //             })
            //         })
            //     }
            // },
            resizeFunc : function () {
                //this.accessibilityFunc()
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
                obj : '.cp-performance-contents'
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
                    new win.g2.cpPerformanceContents.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));
