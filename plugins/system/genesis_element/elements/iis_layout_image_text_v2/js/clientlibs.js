(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpLayoutImageTextV2 = global.g2.cpLayoutImageTextV2 || {};
    global.g2.cpLayoutImageTextV2.Component = factory();
} (this, function () {
    'use strict';

    var Component = (function (isUndefined) {
        var win = window,
            $ = win.jQuery,
            Util = win.G2.util;

        function Component (container, args) {
            if (!(this instanceof Component)) {
                return new Component(container, args);
            }
            
            var defParams = {
                obj: container,
                cpInner: '.cp-layout-image-text-v2__inner',
                cpMain: '.cp-layout-image-text-v2__main',
                cpItem: '.cp-layout-image-text-v2__item',
                cpImg: '.cp-layout-image-text-v2__img',
                cpTxtInner: '.cp-layout-image-text-v2__txt-inner',
                cpVideo: '.cp-layout-image-text-v2__video',
                cpVideoBox: '.cp-layout-image-text-v2__video-box',
                cpVideoBtn: '.cp-layout-image-text-v2__toggle-btn',
                cpPopupBtn: '.jsAsyncModalOpener ',
                customEvent: '.Component' + (new Date()).getTime() + Math.random(),
            };

            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }

        Component.prototype = {
            init: function () {
                this.setElements();
                this.bindEvents();
                this.setSubNaviHeight();
                this.setScrollTrigger();
                this.setActiveVideo();
                this.controlVideoProgressbar();
                this.buildControllerButton();
                this.buildMo();
                this.buildPc();
            },
            setElements: function () {
                this.cpRoot = this.obj[0];
                this.cpInner = this.obj[0].querySelector(this.opts.cpInner);
                this.cpMain = this.obj[0].querySelector(this.opts.cpMain);
                this.cpMainImg = this.cpMain?.querySelector(this.opts.cpImg);
                this.cpVideo = this.obj[0].querySelector(this.opts.cpVideo);
                this.cpVideoMo = this.obj[0].querySelector(`${this.opts.cpVideoBox}.is-mo`);
                this.cpVideoPc = this.obj[0].querySelector(`${this.opts.cpVideoBox}.is-pc`);
                this.cpVideoBtn = this.obj[0].querySelector(this.opts.cpVideoBtn);
                this.cpItems = Array.from(this.obj[0].querySelectorAll(this.opts.cpItem));
                this.activeVideo;
                this.isPlay = true;
                this.winWidth = window.innerWidth;
                this.winHeight = window.innerHeight;
                this.deviceType = this.setDeviceType();
                this.subNaviHeight = 0;

                //동영상 재생 버튼에 aria-label 설정
                Util.addVideoBtnLabel(this.obj[0]);

                this.cpMain?.setAttribute('tabindex', 0);

                this.cpItems.forEach((cpItem) => {
                    const popupBtns = cpItem.querySelectorAll(this.opts.cpPopupBtn);
                    Array.from(popupBtns).forEach((popupBtn) => {
                        let anchorTitle = popupBtn.dataset.linkText ? popupBtn.dataset.linkText : popupBtn?.innerText.replace(/\n/g, ' ').trim();
                        anchorTitle = anchorTitle ? `${anchorTitle}: 팝업 열기` : "팝업 열기";
                        Util.addElLabel(popupBtn, anchorTitle);
                    });

                    cpItem.querySelector(this.opts.cpTxtInner)?.setAttribute('tabindex', 0);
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
                $(win).on(this.changeEvents('resize orientationchange'), $.proxy(this.resizeFunction, this));
                $(win).on(this.changeEvents('scroll'), $.proxy(this.scrollFunction, this));
            },
            resizeFunction: function () {
                const _this = this;

                if (!this.deviceType) {
                    this.deviceType = _this.setDeviceType();
                    this.setSubNaviHeight();
                } else {
                    let nowDeviceType = _this.setDeviceType();

                    if (this.deviceType !== nowDeviceType) {
                        this.deviceType = nowDeviceType;
                        this.setSubNaviHeight();
                        this.setActiveVideo();
                    }
                }

                this.setActiveVideo();
                this.controlVideoProgressbar();
            },
            scrollFunction: function () {
                const _this = this;
            },
            setDeviceType: function () {
                let deviceType;
                this.winWidth = window.innerWidth;

                if (this.winWidth < 1024) {
                    deviceType = 'Mobile';
                } else if (this.winWidth >= 1024 && this.winWidth < 1200) {
                    deviceType = 'Tablet';
                } else {
                    deviceType = 'PC';
                }

                return deviceType;
            },
            setSubNaviHeight: function() {
                this.subNaviHeight = (this.winWidth < 1024) ? 52 : 60;
                this.subNaviHeight = document.querySelector('.site-navi-bar__sub')?.offsetHeight || document.querySelector('.site-navi-bar__main')?.offsetHeight || this.subNaviHeight;
                this.cpRoot.style.setProperty('--sub-navi-height', `${this.subNaviHeight}px`);
            },
            setScrollTrigger: function() {
                let mainGap = 80;
                let itemGap = 250;
                let tl = gsGsap.timeline();

                if (this.cpMainImg) {
                    tl.fromTo(this.cpMainImg, {
                        scale: 1.1,
                    }, {
                        scale: 1,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: this.cpMain,
                            scrub: true,
                            start: () => `bottom+=${mainGap} bottom`,
                            end: () => `bottom+=${mainGap} bottom`,
                            invalidateOnRefresh: true,
                            //markers: true,
                        }
                    });
                }

                if (this.cpVideoMo) {
                    tl.fromTo(this.cpVideoMo, {
                        scale: 1.1,
                    }, {
                        scale: 1,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: this.cpVideo,
                            scrub: true,
                            start: () => `bottom+=${mainGap} bottom`,
                            end: () => `bottom+=${mainGap} bottom`,
                            invalidateOnRefresh: true,
                            //markers: true,
                        }
                    });
                }

                if (this.cpVideoPc) {
                    tl.fromTo(this.cpVideoPc, {
                        scale: 1.1,
                    }, {
                        scale: 1,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: this.cpVideo,
                            scrub: true,
                            start: () => `bottom+=${mainGap} bottom`,
                            end: () => `bottom+=${mainGap} bottom`,
                            invalidateOnRefresh: true,
                            //markers: true,
                        }
                    });
                }

                this.cpItems.forEach((val) => {
                    let cpItemImgs = Array.from(val.querySelectorAll(this.opts.cpImg));

                    if (val.classList.contains('layout-type-a') || val.classList.contains('layout-type-c')) {
                        cpItemImgs.forEach((val2) => {
                            tl.fromTo(val2, {
                                opacity: 0,
                            }, {
                                opacity: 1,
                                ease: 'none',
                                scrollTrigger: {
                                    trigger: val2,
                                    scrub: true,
                                    start: () => `top bottom`,
                                    end: () => `top bottom`,
                                    invalidateOnRefresh: true,
                                    //markers: true,
                                    onEnter: function() {
                                        val2.classList.add("on");
                                    },
                                    onLeaveBack() {
                                        val2.classList.remove("on");
                                    }
                                }
                            });
                        });
                    } else {
                        cpItemImgs.forEach((val2) => {
                            tl.fromTo(val2, {
                                scale: 1.1,
                            }, {
                                scale: 1,
                                ease: 'none',
                                scrollTrigger: {
                                    trigger: val2,
                                    scrub: true,
                                    start: () => `top+=${itemGap} bottom`,
                                    end: () => `top+=${itemGap} bottom`,
                                    invalidateOnRefresh: true,
                                    //markers: true,
                                }
                            });
                        });
                    }
                });

                tl.pause();
            },
            setActiveVideo: function () {
                if (this.cpVideo) {
                    let nowVideo;

                    if (this.winWidth < 1024) {
                        nowVideo = this.cpVideoMo.querySelector('video');
                    } else {
                        nowVideo = this.cpVideoPc.querySelector('video');
                    }

                    if (this.activeVideo !== nowVideo) {
                        if (this.activeVideo && this.activeVideo.getAttribute('preload') === 'auto') {
                            this.activeVideo.pause();
                        }

                        this.activeVideo = nowVideo;

                        if (this.isPlay && nowVideo.getAttribute('preload') === 'auto') {
                            nowVideo.play();
                        }
                    }

                    if (this.activeVideo.getAttribute('preload') === 'none') {
                        this.initVideoLoad();
                    }
                }
            },
            initVideoLoad: function () {
                const handleObserver = (entries) => {
                    if (entries[0].isIntersecting) {
                        this.activeVideo.setAttribute('preload', 'auto');

                        if (this.isPlay) {
                            this.activeVideo.play();
                            this.cpVideo.classList.add('play');
                            this.cpVideoBtn?.setAttribute('aria-label', "동영상 일시정지");
                        }

                        intersectionObserver.disconnect();
                    }
                }

                const intersectionObserver =  new IntersectionObserver(handleObserver, { threshold: [0, 1] });
                intersectionObserver.observe(this.cpVideo);
            },
            controlVideoProgressbar: function () {
                if (this.cpVideo) {
                    const strokeDashArr = 137;
                    const video = this.activeVideo;
                    const progressbar = this.cpVideo.querySelector('.cp-circle-progressbar__time');

                    function progress() {
                        progressbar.setAttribute('stroke-dasharray', strokeDashArr);
                        progressbar.setAttribute('stroke-dashoffset', ((video.currentTime / video.duration) * - strokeDashArr) + strokeDashArr);
                        window.requestAnimationFrame(progress);
                    }

                    progress();
                }
            },
            buildControllerButton: function () {
                if (this.cpVideo) {
                    const handleClickButton = () => {
                        if (this.isPlay) {
                            this.activeVideo.pause();
                            this.isPlay = false;
                            this.cpVideo.classList.remove('play');
                            this.cpVideoBtn?.setAttribute('aria-label', "동영상 재생");
                        } else {
                            this.activeVideo.play();
                            this.isPlay = true;
                            this.cpVideo.classList.add('play');
                            this.cpVideoBtn?.setAttribute('aria-label', "동영상 일시정지");
                        }
                    }
                    
                    this.cpVideoBtn.addEventListener('click', handleClickButton);
                }
            },
            buildMo: function () {
                const _this = this;
                let matchMedia = gsGsap.matchMedia();

                matchMedia.add("(max-width: 1023px)", () => {
                    
                });
            },
            buildPc: function () {
                const _this = this;
                let matchMedia = gsGsap.matchMedia();

                matchMedia.add("(min-width: 1024px)", () => {
                    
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
} (this, function () { 
    'use strict';
    
    var Component = (function (isUndefined) {
        var win = window,
            $ = win.jQuery,
            Util = win.G2.util;
            
        function Component (args) {
            var defParams = {
                obj: '.cp-layout-image-text-v2'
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
                    new win.g2.cpLayoutImageTextV2.Component(this.obj.eq(i));
                }
            }
        };
        
        return new Component();
    })();
    
    return Component;
}));
