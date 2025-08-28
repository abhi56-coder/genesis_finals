(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpImageCarouselBannerV3 = global.g2.cpImageCarouselBannerV3 || {};
    global.g2.cpImageCarouselBannerV3.Component = factory();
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
                cpInner: '.cp-image-carousel-banner-v3__inner',
                cpSwiper: '.cp-image-carousel-banner-v3__swiper',
                cpSwiperList: '.cp-image-carousel-banner-v3__swiper-list>li',
                cpSwiperVideo: '.cp-image-carousel-banner-v3__swiper-video',
                cpSwiperVideoBox: '.cp-image-carousel-banner-v3__swiper-video-box',
                cpSwiperBtn: '.cp-image-carousel-banner-v3__swiper-btn>button, .cp-image-carousel-banner-v3__swiper-btn>a',
                cpSwiperNaviPrev: '.cp-image-carousel-banner-v3__swiper-navigation-prev',
                cpSwiperNaviNext: '.cp-image-carousel-banner-v3__swiper-navigation-next',
                cpSwiperPagination: '.cp-image-carousel-banner-v3__swiper-pagination',
                cpTopBtn: '.cp-image-carousel-banner-v3__top-btn',
                customEvent: '.Component' + (new Date()).getTime() + Math.random(),
            };
            
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }

        Component.prototype = {
            init: function () {
                this.setElements();
                this.makeTopBtn();
                this.bindEvents();
                this.setSubNaviHeight();
                this.hideTopBtn();
                this.initSwiper();
                this.build();
            },
            setElements: function () {
                this.cpRoot = this.obj[0];
                this.cpInner = this.obj[0].querySelector(this.opts.cpInner);
                this.cpSwiperLists = Array.from(this.obj[0].querySelectorAll(this.opts.cpSwiperList));
                this.cpSwiperBtns = Array.from(this.obj[0].querySelectorAll(this.opts.cpSwiperBtn));
                this.cpTopBtn = this.obj[0].querySelector(this.opts.cpTopBtn);
                this.winWidth = window.innerWidth;
                this.winHeight = window.innerHeight;
                this.deviceType = this.setDeviceType();
                this.subNaviHeight = 0;
                this.cpSwiper = undefined;
                this.isSwiperAuto = (this.obj[0].querySelector(this.opts.cpSwiper).classList.contains('swiper-auto'));
                this.dataMoveCp = "";
                this.swiperVideoArr = [];
                this.swiperVideoMoArr = [];
                this.swiperVideoPcArr = [];
                this.activeVideoArr = [];
                this.isPlayArr = [];
                this.activeIdxArr = [];

                this.cpSwiperLists.forEach((val, idx) => {
                    const swiperVideoObj = val.querySelector(`${this.opts.cpSwiperVideo}`);

                    if (swiperVideoObj) {
                        this.swiperVideoArr.push(swiperVideoObj);
                        this.swiperVideoMoArr.push(swiperVideoObj.querySelector(`${this.opts.cpSwiperVideoBox}.is-mo video`));
                        this.swiperVideoPcArr.push(swiperVideoObj.querySelector(`${this.opts.cpSwiperVideoBox}.is-pc video`));
                        this.isPlayArr.push(false);
                    } else {
                        this.swiperVideoArr.push(null);
                        this.swiperVideoMoArr.push(null);
                        this.swiperVideoPcArr.push(null);
                        this.isPlayArr.push(null);
                    }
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
                this.winWidth = window.innerWidth;
                
                if (!this.deviceType) {
                    this.deviceType = _this.setDeviceType();
                    this.setSubNaviHeight();
                } else {
                    let nowDeviceType = _this.setDeviceType();
                    
                    if (this.deviceType !== nowDeviceType) {
                        this.deviceType = nowDeviceType;
                        this.setSubNaviHeight();
                    }
                }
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
            makeTopBtn: function() {
                document.querySelectorAll(this.opts.cpTopBtn).forEach((val) => {
                    val.remove();
                });

                let topBtnHtml = document.createElement('button');

                topBtnHtml.classList.add('cp-image-carousel-banner-v3__top-btn');
                topBtnHtml.innerHTML = `<span class="blind"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M8 18.5H18V8.5M6 6.5L17.5 18" stroke="white" stroke-width="2"/>
                    </svg>`;

                document.getElementById("app").appendChild(topBtnHtml);
                this.cpTopBtn = document.querySelector(this.opts.cpTopBtn);
            },
            setSubNaviHeight: function() {
                this.subNaviHeight = (this.winWidth < 1024) ? 52 : 60;
                this.subNaviHeight = document.querySelector('.site-navi-bar__sub')?.offsetHeight || document.querySelector('.site-navi-bar__main')?.offsetHeight || this.subNaviHeight;
            },
            hideTopBtn: function() {
                if (this.dataMoveCp != "") {
                    const moveCpWrap = document.querySelector(`#${this.dataMoveCp}`);
                    const options = {
                        root: null,
                        theshold: [0, 0.5, 1],
                    };

                    const callback = (entries, observer) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting && this.cpTopBtn) {
                                this.cpTopBtn.style.display = "none";
                                this.dataMoveCp = "";
                                observer.unobserve(entry.target);

                                if (moveCpWrap) {
                                    observer2.unobserve(moveCpWrap);
                                }
                            }
                        });
                    }

                    const callback2 = (entries, observer) => {
                        entries.forEach(entry => {
                            if (!entry.isIntersecting && this.cpTopBtn) {
                                this.cpTopBtn.style.display = "none";
                                this.dataMoveCp = "";
                                observer.unobserve(this.cpRoot);
                                observer2.unobserve(entry.target);
                            }
                        });
                    }

                    let observer = new IntersectionObserver(callback, options);
                    let observer2 = new IntersectionObserver(callback2, options);

                    observer.observe(this.cpRoot);

                    if (moveCpWrap) {
                        observer2.observe(moveCpWrap);
                    }
                }
            },
            initActiveVideo: function(type, activeIdx) {
                if (this.winWidth > 1199) {
                    this.activeIdxArr = [activeIdx, activeIdx + 1, activeIdx + 2, activeIdx + 3];
                } else if (this.winWidth > 1023) {
                    this.activeIdxArr = [activeIdx, activeIdx + 1, activeIdx + 2];
                } else if (this.winWidth > 0) {
                    this.activeIdxArr = [activeIdx];
                }

                this.swiperVideoArr.forEach((val, idx) => {
                    if (val != null && val != undefined) {
                        if (this.activeIdxArr.includes(idx)) {
                            this.isPlayArr[idx] = true;
                            val.classList.add('play');

                            this.setActiveVideo(idx);
                        } else if (type != "init") {
                            this.isPlayArr[idx] = false;
                            val.classList.remove('play');

                            this.swiperVideoPcArr[idx].pause();
                            this.swiperVideoMoArr[idx].pause();
                        }
                    }
                });
            },
            setActiveVideo: function (playIdx) {
                let nowVideo;
                
                if (this.winWidth < 1024) {
                    nowVideo = this.swiperVideoMoArr[playIdx];
                } else {
                    nowVideo = this.swiperVideoPcArr[playIdx];
                }

                if (this.activeVideoArr[playIdx] !== nowVideo) {
                    if (this.activeVideoArr[playIdx] && this.activeVideoArr[playIdx].getAttribute('preload') === 'auto') {
                        this.activeVideoArr[playIdx].pause();
                    }
                    
                    this.activeVideoArr[playIdx] = nowVideo;
                }

                if (this.isPlayArr[playIdx] && nowVideo.getAttribute('preload') === 'auto') {
                    nowVideo.play();
                }
                
                if (this.activeVideoArr[playIdx].getAttribute('preload') === 'none') {
                    this.initVideoLoad(playIdx);
                }
            },
            initVideoLoad: function (playIdx) {
                const handleObserver = (entries) => {
                    if (entries[0].isIntersecting) {
                        this.activeVideoArr[playIdx].setAttribute('preload', 'auto');

                        if (this.isPlayArr[playIdx]) {
                            this.swiperVideoArr[playIdx].classList.add('play');
                            this.activeVideoArr[playIdx].play();
                        }

                        intersectionObserver.disconnect();
                    }
                }
                
                const intersectionObserver =  new IntersectionObserver(handleObserver, { threshold: [0, 1] });
                intersectionObserver.observe(this.swiperVideoArr[playIdx]);
            },
            initSwiper: function () {
                const _this = this;

                if (this.cpSwiper == undefined) {
                    this.cpSwiper = new Swiper(this.opts.cpSwiper, {
                        observer: true,
                        observeParents: true,
                        speed: 600,
                        slidesPerView: 1,
                        slidesPerGroup: 1,
                        centeredSlides: false,
                        spaceBetween: 16,
                        effect: "slide",
                        touchRatio: 1,
                        autoplay: this.isSwiperAuto ? {
                            delay: 1500,
                            disableOnInteraction: false,
                            // stopOnLastSlide: true,
                        } : false,
                        loop: false,
                        loopAdditionSlides: 1,
                        watchSlidesProgress: true,
                        watchOverflow: true,
                        navigation: {
                            prevEl: _this.opts.cpSwiperNaviPrev,
                            nextEl: _this.opts.cpSwiperNaviNext,
                        },
                        pagination: {
                            el: _this.opts.cpSwiperPagination,
                            clickable: true,
                        },
                        keyboard: {
                            enabled: true,
                        },
                        a11y: (Util.languageParams.languageType == "ko") ? {
                            enabled: true,
                            notificationClass: 'swiper-notification',
                            prevSlideMessage: '이전 슬라이드',
                            nextSlideMessage: '다음 슬라이드',
                            firstSlideMessage: '첫번째 슬라이드',
                            lastSlideMessage: '마지막 슬라이드',
                            paginationBulletMessage: '{{index}}번째 슬라이드로 이동',
                        } : {
                            enabled: true,
                            notificationClass: 'swiper-notification',
                            prevSlideMessage: 'Previous slide',
                            nextSlideMessage: 'Next slide',
                            firstSlideMessage: 'This is the first slide',
                            lastSlideMessage: 'This is the last slide',
                            paginationBulletMessage: 'Go to slide {{index}}',
                        },
                        breakpoints: {
                            1023: {
                                slidesPerView: 3,
                            },
                            1199: {
                                slidesPerView: 4,
                                spaceBetween: 20,
                            },
                        },
                        on: {
                            init: function() {
                                _this.initActiveVideo('init', this.realIndex);
                            },
                            resize: function() {
                                _this.initActiveVideo('resize', this.realIndex);

                                if (_this.isSwiperAuto) {
                                    if (this.progress == 1) {
                                        _this.cpSwiper.autoplay.stop();
                                    } else {
                                        _this.cpSwiper.autoplay.start();
                                    }
                                }
                            },
                            slideChangeTransitionEnd: function() {
                                _this.initActiveVideo('slide', this.realIndex);

                                if (_this.isSwiperAuto) {
                                    if (this.progress == 1) {
                                        _this.cpSwiper.autoplay.stop();
                                    } else {
                                        _this.cpSwiper.autoplay.start();
                                    }
                                }
                            },
                        }
                    });
                } else {
                    this.cpSwiper.update();
                }
            },
            build: function () {
                const _this = this;

                const scrollMoveTop = () => {
                    let location = document.querySelector(".cp-image-carousel-banner-v3").offsetTop;
                    
                    window.scrollTo({top: (location - this.subNaviHeight), behavior: 'smooth'});
                }

                const scrollMoveCp = (moveCpId) => {
                    let location = document.querySelector(`#${moveCpId}`)?.offsetTop;
                    
                    if (location != undefined) {
                        window.scrollTo({top: (location - this.subNaviHeight), behavior: 'smooth'});

                        setTimeout(() => {
                            if (this.cpTopBtn) {
                                this.cpTopBtn.style.display = "block";
                                this.dataMoveCp = moveCpId;
                            }
                        }, 800);
                    }
                }

                this.cpSwiperBtns.forEach((cpSwiperBtn) => {
                    cpSwiperBtn.addEventListener('click', function(event) {
                        if (this.classList.contains('anchor-swiper-btn')) {
                            scrollMoveCp(this.getAttribute('data-move-cp'));
                        }
                    });
                });

                window.addEventListener('scroll', function() {
                    _this.hideTopBtn();
                });

                if (this.cpTopBtn) {
                    this.cpTopBtn.addEventListener('click', function(event) {
                        scrollMoveTop();
                    });
                }

                this.cpSwiperLists.forEach((val, idx) => {
                    val.addEventListener('focus', function() {
                        _this.cpSwiper.slideTo(idx);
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
} (this, function () { 
    'use strict';
    
    var Component = (function (isUndefined) {
        var win = window,
            $ = win.jQuery,
            Util = win.G2.util;
            
        function Component (args) {
            var defParams = {
                obj: '.cp-image-carousel-banner-v3'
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
                    new win.g2.cpImageCarouselBannerV3.Component(this.obj.eq(i));
                }
            }
        };
        
        return new Component();
    })();
    
    return Component;
}));
