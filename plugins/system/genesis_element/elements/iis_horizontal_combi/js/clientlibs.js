(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpHorizontalCombiv1 = global.g2.cpHorizontalCombiv1 || {};
    global.g2.cpHorizontalCombiv1.Component = factory();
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
                combiInner: '.cp-horizontal-combi-v2__inner',
                image: '.cp-horizontal-combi-v2__image',
                // 영상 타입 추가
                boostVideoWrap : '.cp-horizontal-combi-v2__vid',
                boostVideo : '.cp-horizontal-combi-v2__video',
                boostButton : '.cm-replay-btn--toggle',
                progressbar: '.cp-circle-progressbar',
                progressbarTime: '.cp-circle-progressbar__time',
                sectionDesc : '.cm-section-desc__text',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                Util.bindLazyLoad(this.obj);
                this.setElements();
                this.resizeFunc();
                this.build();
                // 영상 타입 추가
                this.bindEvents(true);
                this.buildBoost(true)
                this.controlVideoProgressbar()
            },
            setElements : function () {
                this.combiInnerAll = this.obj[0].querySelectorAll(this.opts.combiInner);
                // 영상 타입 추가
                this.boostVideoWrap = this.obj.find(this.opts.boostVideoWrap)
                this.boostVideo = this.obj.find(this.opts.boostVideo)
                this.boostButton = this.obj.find(this.opts.boostButton)
                this.progressbar = this.obj.find(this.opts.progressbar)
                this.progressbarTime = this.obj.find(this.opts.progressbarTime)
                this.sectionDesc = this.obj[0].querySelector(this.opts.sectionDesc)

                //동영상 재생 버튼에 aria-label 설정
                Util.addVideoBtnLabel(this.obj);

                this.boostVideoWrap.each(function() {
                    const isPlay = (this.classList.contains('play')) ? '동영상 일시정지' : '동영상 재생';
                    const tagingText = (this.classList.contains('play')) ? 'stop' : 'play';
                    this.querySelector('.cm-replay-btn--toggle')?.setAttribute('aria-label', isPlay);
                    this.querySelector('.cm-replay-btn--toggle')?.setAttribute('data-link-text', tagingText);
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
                // $(win).on(this.changeEvents('resize orientationchange'), $.proxy(this.resizeFunc, this));
                // 영상 타입 추가
                if (type) {
                    $(win).on(this.changeEvents('resize orientationchange load'), $.proxy(this.resizeFunc, this));
                } else {
                    $(win).off(this.changeEvents('resize orientationchange load'));
                }
            },
            resizeFunc : function () {
                this.winWidth = Util.winSize().w;
                this.controlVideoProgressbar()
            },
            build : function () {
                //no description
                let textContent = this.sectionDesc.textContent.trim();
                if(textContent == ''){
                    this.obj[0].classList.add('no-desc');
                }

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
            // 영상 타입 추가
            buildBoost : function (type) {
                if (type) {
                    $(this.boostButton).on(this.changeEvents('click'), $.proxy(this.controlBoostVideo, this));
                } else {
                    $(this.boostButton).on(this.changeEvents('click'));
                }
            },
            controlBoostVideo : function (e) {
                const currentVideoWrap = e.currentTarget.parentNode.parentNode
                const currentButten = e.currentTarget
                const currentVideo = currentVideoWrap.querySelector('.cp-horizontal-combi-v2__video')
                const isPlay = currentVideoWrap.classList.contains("play")

                if (isPlay) {
                    currentVideoWrap.classList.remove('play');
                    currentButten.setAttribute('aria-label', "동영상 재생");
                    currentButten.setAttribute('data-link-text', "play");
                    currentVideo.pause();
                } else {
                    currentVideoWrap.classList.add('play');
                    currentButten.setAttribute('aria-label', "동영상 일시정지");
                    currentButten.setAttribute('data-link-text', "stop");
                    currentVideo.play();
                }
            },
            controlVideoProgressbar : function (video) {
                let strokeDashArray
                Util.winSize().w > 1023 ? strokeDashArray = 137 : strokeDashArray = 110
                Array.from(this.boostVideo).map((video, index) => {
                    if(video.classList.contains('is-with-btn')){
                        const progressbar = video.parentNode.querySelector('.cp-circle-progressbar__time')
                        function progress() {
                            if(ScrollTrigger.isInViewport(video)) {
                                progressbar?.setAttribute('stroke-dasharray', strokeDashArray)
                                progressbar?.setAttribute('stroke-dashoffset', ((video.currentTime / video.duration) * -strokeDashArray) + strokeDashArray)
                            }
                            window.requestAnimationFrame(progress)
                        }
                        progress()
                    }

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
                obj : '.cp-horizontal-combi-v2'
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
                    new win.g2.cpHorizontalCombiv1.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));