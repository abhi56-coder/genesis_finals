(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.variousTabsAndMediaArea = global.g2.variousTabsAndMediaArea || {};
    global.g2.variousTabsAndMediaArea.Component = factory();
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
                head: '.cp-various-tabs-and-media-area__head',
                tabBtn: '.cm-gallery-tab__btn',
                container: '.cp-various-tabs-and-media-area__container',
                navigation: '.cp-various-tabs-and-media-area__navigation',
                contentsBody: '.cp-various-tabs-and-media-area__body',
                contentsItem: '.cp-various-tabs-and-media-area__item',
                contentsMedia: '.cp-various-tabs-and-media-area__media',
                pagination: '.cp-various-tabs-and-media-area__pagination',
                boostVideo: '.cp-various-tabs-and-media-area__video',
                boostVideoBox: '.cp-various-tabs-and-media-area__video-box',
                boostToggleBtn: '.cp-various-tabs-and-media-area__toggle-btn',
                customEvent: '.Component' + (new Date()).getTime() + Math.random(),
            };
            
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }

        Component.prototype = {
            init: function () {
                this.setElements();
                this.bindEvents(true);
                this.buildGalleryTab();
                this.buildSwiper();
                this.setActiveVideo();
                this.controlVideoProgressbar();
                this.buildControllerButton();
                this.buildTabButton();
            },
            setElements: function () {
                this.overviewHead = this.obj[0];
                this.head = this.obj[0].querySelector(this.opts.head);
                this.tabBtn = this.obj[0].querySelectorAll(this.opts.tabBtn);
                this.container = this.obj[0].querySelectorAll(this.opts.container);
                this.navigation = [];
                this.buttons = [];
                this.contentsBody = [];
                this.contentsItems = [];
                this.itemLength = [];
                this.pagination = [];
                this.boostVideo = this.obj[0].querySelectorAll(this.opts.boostVideo);
                this.boostVideoMo = [];
                this.boostVideoPc = [];
                this.boostToggleBtn = [];
                this.activeVideo = [];
                this.isPlay = [];
                this.winWidth = window.innerWidth;
                this.winHeight = window.innerHeight;
                this.deviceType = this.setDeviceType();

                //동영상 재생 버튼에 aria-label 설정
                Util.addVideoBtnLabel(this.obj[0]);

                Array.from(this.container).forEach((val, idx) => {
                    val.dataset.containerIdx = idx;
                    this.navigation[idx] = val.querySelector(this.opts.navigation);
                    this.buttons[idx] = this.navigation[idx].querySelectorAll('button');
                    this.contentsBody[idx] = val.querySelector(this.opts.contentsBody);
                    this.contentsItems[idx] = val.querySelectorAll(this.opts.contentsItem);
                    this.itemLength[idx] = this.contentsItems[idx].length;
                    this.pagination[idx] = val.querySelector(this.opts.pagination);
                });

                Array.from(this.boostVideo).forEach((val2, idx2) => {
                    val2.dataset.videoIdx = idx2;
                    this.boostVideoMo[idx2] = val2.querySelector(`${this.opts.boostVideoBox}.is-mo`);
                    this.boostVideoPc[idx2] = val2.querySelector(`${this.opts.boostVideoBox}.is-pc`);
                    this.boostToggleBtn[idx2] = val2.querySelector(this.opts.boostToggleBtn);
                    this.activeVideo[idx2];
                    this.isPlay[idx2] = (val2.classList.contains('play')) ? '동영상 일시정지' : '동영상 재생';
                    val2.querySelector('.cm-replay-btn--toggle')?.setAttribute('aria-label', this.isPlay[idx2]);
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
            bindEvents: function (type) {
                if (type) {
                    $(win).on(this.changeEvents('resize orientationchange load'), $.proxy(this.resizeFunc, this));
                } else {
                    $(win).off(this.changeEvents('resize orientationchange load'));
                }
            },
            resizeFunc: function () {
                const _this = this;
                this.winWidth = window.innerWidth;
                this.winHeight = window.innerHeight;
                
                if (!this.deviceType) {
                    this.deviceType = _this.setDeviceType();
                } else {
                    let nowDeviceType = _this.setDeviceType();
                    
                    if (this.deviceType !== nowDeviceType) {
                        this.deviceType = nowDeviceType;
                        this.setActiveVideo();
                    }
                }

                const resizingTimeout = setTimeout(() => {
                    this.setActiveVideo();
                    this.controlVideoProgressbar();
                    this.setVideoAllStop();
                    this.setMediaRetio();
                    this.setNavigationPosition();
                    clearTimeout(resizingTimeout);
                }, 50);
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
            buildGalleryTab: function () {
                new galleryTab(this.obj, null);
            },
            buildSwiper : function () {
                this.head.setAttribute('tabindex', 0);
                let swiper = [];

                Array.from(this.container).forEach((val, idx) => {
                    let dataContainerIdx = val.dataset.containerIdx;

                    if ((window.innerWidth > 1023 && this.itemLength[dataContainerIdx] > 3) || window.innerWidth < 1024) {
                        const _this = this;
                        let offsetWidth = 0;
                        let isOverFlowLayout = val.classList.contains("overflow");
                        let isAlignLeft = this.contentsBody[dataContainerIdx].classList.contains("type-align-left");
                        

                        if (window.innerWidth < 1024 && (isOverFlowLayout || isAlignLeft)) {
                            offsetWidth = this.contentsItems[dataContainerIdx][0].offsetWidth / 2 - this.contentsBody[dataContainerIdx].offsetWidth / 2
                        }
                        
                        if (!swiper[dataContainerIdx]) {
                            const swiperOption = {
                                slidesPerView: 'auto',
                                spaceBetween: 0,
                                deSticky: true,
                                grabCursor: true,
                                centeredSlides: window.innerWidth > 1023 ? false : true,
                                slidesOffsetBefore: offsetWidth,
                                loop: false,
                                pagination: { 
                                    el: this.pagination[dataContainerIdx],
                                    // [웹접근성] pagination focus 가도록 소스 추가
                                    clickable: true,
                                },
                                navigation: {
                                    prevEl: this.buttons[dataContainerIdx][0],
                                    nextEl: this.buttons[dataContainerIdx][1],
                                },
                                on: {
                                    resize: function () {
                                        if (window.innerWidth > 1023) {
                                            this.params.centeredSlides = false;
                                        } else {
                                            if (isOverFlowLayout || isAlignLeft) {
                                                this.params.slidesOffsetBefore = this.slides[0].offsetWidth / 2 - _this.contentsBody[dataContainerIdx].offsetWidth / 2;
                                            } else {
                                                this.params.slidesOffsetBefore = 0;
                                            }
                                            this.params.centeredSlides = true;
                                        }

                                        swiper[dataContainerIdx].update();
                                    },
                                    transitionStart:function() {
                                        _this.setVideoAllStop();
                                    },
                                },
                            }

                            swiper[dataContainerIdx] = new Swiper(this.contentsBody[dataContainerIdx], swiperOption);
                        } else {
                            swiper[dataContainerIdx].update();
                        }
                    } else if (window.innerWidth > 1023 && this.itemLength[dataContainerIdx] <= 3) {
                        this.pagination[dataContainerIdx].style.display = 'none';
                        this.navigation[dataContainerIdx].style.display = 'none';
                    }
                    
                    // [웹접근성] 탭 키로 활성화된 항목으로 슬라이드 되도록 설정
                    this.contentsItems[dataContainerIdx].forEach((val, idx) => {
                        val.addEventListener('focus', function() {
                            swiper[dataContainerIdx].slideTo(idx);
                        });

                        val.querySelectorAll("button, a").forEach((val2, idx2) => {
                            val2.addEventListener('focus', function() {
                                swiper[dataContainerIdx].slideTo(idx);
                            })
                        });
                    });
                });
            },
            setActiveVideo: function () {
                Array.from(this.boostVideo).forEach((val2, idx2) => {
                    let dataVideoIdx = val2.dataset.videoIdx;
                    let nowVideo;
                    
                    if (this.winWidth < 1024) {
                        nowVideo = this.boostVideoMo[dataVideoIdx].querySelector('video');
                    } else {
                        nowVideo = this.boostVideoPc[dataVideoIdx].querySelector('video');
                    }
            
                    // video control
                    if (this.activeVideo[dataVideoIdx] !== nowVideo) {
                        if (this.activeVideo[dataVideoIdx] && this.activeVideo[dataVideoIdx].getAttribute('preload') === 'auto') {
                            this.activeVideo[dataVideoIdx].pause();
                        }
                        
                        this.activeVideo[dataVideoIdx] = nowVideo;
                        
                        if (this.isPlay[dataVideoIdx] && nowVideo.getAttribute('preload') === 'auto') {
                            nowVideo.play();
                        }
                    }
                    
                    if (this.activeVideo[dataVideoIdx].getAttribute('preload') === 'none') {
                        this.initVideoLoad(val2, dataVideoIdx);
                    }
                });
            },
            initVideoLoad: function (val2, dataVideoIdx) {
                const handleObserver = (entries) => {
                    if (entries[0].isIntersecting) {
                        this.activeVideo[dataVideoIdx].setAttribute('preload', 'auto');
                        
                        if (this.isPlay[dataVideoIdx]) {
                            this.activeVideo[dataVideoIdx].play();
                            val2.classList.add('play');
                            this.boostToggleBtn[dataVideoIdx].setAttribute('aria-label', "동영상 일시정지");
                        }

                        intersectionObserver.disconnect();
                    }
                }
                
                const intersectionObserver =  new IntersectionObserver(handleObserver, { threshold: [0, 1] });
                intersectionObserver.observe(val2);
            },
            controlVideoProgressbar: function () {
                Array.from(this.boostVideo).forEach((val2, idx2) => {
                    let dataVideoIdx = val2.dataset.videoIdx;
                    const strokeDashArr = 137;
                    const video = this.activeVideo[dataVideoIdx];
                    const progressbar = val2.querySelector('.cp-circle-progressbar__time');

                    function progress() {
                        progressbar.setAttribute('stroke-dasharray', strokeDashArr);
                        progressbar.setAttribute('stroke-dashoffset', ((video.currentTime / video.duration) * - strokeDashArr) + strokeDashArr);
                        window.requestAnimationFrame(progress);
                    }

                    progress();
                });
            },
            buildControllerButton: function () {
                Array.from(this.boostVideo).forEach((val2, idx2) => {
                    let dataVideoIdx = val2.dataset.videoIdx;

                    const handleClickButton = () => {
                        if (this.isPlay[dataVideoIdx]) {
                            this.activeVideo[dataVideoIdx].pause();
                            this.isPlay[dataVideoIdx] = false;
                            val2.classList.remove('play');
                            this.boostToggleBtn[dataVideoIdx].setAttribute('aria-label', "동영상 재생");
                        } else {
                            this.activeVideo[dataVideoIdx].play();
                            this.isPlay[dataVideoIdx] = true;
                            val2.classList.add('play');
                            this.boostToggleBtn[dataVideoIdx].setAttribute('aria-label', "동영상 일시정지");
                        }
                    }
                    
                    this.boostToggleBtn[dataVideoIdx].addEventListener('click', handleClickButton);
                });
            },
            buildTabButton: function() {
                Array.from(this.tabBtn).forEach((val3, idx3) => {
                    const handleClickButton = () => {
                        this.setVideoAllStop();
                    }
                    
                    val3.addEventListener('click', handleClickButton);
                });
            },
            setVideoAllStop: function() {
                Array.from(this.isPlay).forEach((val2, idx2) => {
                    if (val2 === true) {
                        this.activeVideo[idx2].pause();
                        this.isPlay[idx2] = false;
                        this.boostVideo[idx2].classList.remove('play');
                        this.boostToggleBtn[idx2].setAttribute('aria-label', "동영상 재생");
                    }
                });
            },
            setMediaRetio: function () {
                Array.from(this.container).forEach((val, idx) => {
                    let dataContainerIdx = val.dataset.containerIdx;

                    if (this.itemLength[dataContainerIdx] <= 2) {
                        Array.from(this.contentsItems[dataContainerIdx]).forEach((item) => {
                            item.classList.add('two-item');
                        });
                    }
                });
            },
            setNavigationPosition: function () {
                Array.from(this.container).forEach((val, idx) => {
                    let dataContainerIdx = val.dataset.containerIdx;
                    
                    const media = this.contentsItems[dataContainerIdx][0]?.querySelectorAll(this.opts.contentsMedia);
                    let mediaHeight;

                    if (media != undefined) {
                        if (media[0].offsetHeight > 0) {
                            mediaHeight = media[0].offsetHeight;
                        } else if (media[1]) {
                            mediaHeight = media[1].offsetHeight;
                        } else {
                            mediaHeight = 100;
                        }
    
                        Array.from(this.buttons[dataContainerIdx]).forEach((button) => {
                            button.style.top = `${mediaHeight * 0.5 - 24}px`;
                        });
                    }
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
                obj: '.cp-various-tabs-and-media-area'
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
                    new win.g2.variousTabsAndMediaArea.Component(this.obj.eq(i));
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
    global.g2.cpModalCarouselContents = global.g2.cpModalCarouselContents || {};
    global.g2.cpModalCarouselContents.Component = factory();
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
                obj: container,
                contentBody: '.cp-modal-carousel-contents-v2__body',
                contentsCover: '.cp-modal-carousel-contents-v2__grid',
                modalWrapper: '.cp-modal-carousel-contents-v2__wrapper',
                contents: '.cp-modal-carousel-contents-v2__item',
                pagination: '.cp-modal-carousel-contents-v2__pagination',
                prevBtn: '.cp-modal-carousel-contents-v2__controller-left',
                nextBtn: '.cp-modal-carousel-contents-v2__controller-right',
                closeBtn: '.cp-modal-carousel-contents-v2__close-wrap button',
                dimm: '.cp-modal-carousel-contents-v2__dimmed',
                accordian: '.cp-modal-carousel-contents-v2__accordian',
                acorrdianBtn: '.cp-modal-carousel-contents-v2__accordian-btn',
                acorrdianPanel: '.cp-modal-carousel-contents-v2__accordian-panel',
                media: '.cp-modal-carousel-contents-v2__media',
                video: '.cp-modal-carousel-contents-v2__video',
                videoBtn: '.cp-modal-carousel-contents-v2__toggle-btn', 
                openModalBtn: '.js-modal-carousel-opener',
                customEvent: '.Component' + (new Date()).getTime() + Math.random(), 
            }; 
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init: function () {
                this.setElements();
                // this.setInitialIdx();
                this.setController(0);
                this.setImageRatio();
                this.setVideoList();
                this.build();
            },
            setElements: function () {
                this.contentBody = this.obj[0].querySelector(this.opts.contentBody);
                this.modalWrapper = this.obj[0].querySelector(this.opts.modalWrapper);
                this.contentsCover = this.obj[0].querySelector(this.opts.contentsCover);
                this.contents = this.obj[0].querySelectorAll(this.opts.contents);
                this.pagination = this.obj[0].querySelector(this.opts.pagination);
                this.prevBtn = this.obj[0].querySelector(this.opts.prevBtn);
                this.nextBtn = this.obj[0].querySelector(this.opts.nextBtn);
                this.contentsLen = this.obj[0].querySelectorAll(this.opts.contents).length;
                this.closeBtn = this.obj[0].querySelector(this.opts.closeBtn);
                this.dimmArea = this.obj[0].querySelector(this.opts.dimm);
                this.openModalBtn = this.obj[0].parentNode.querySelectorAll(this.opts.openModalBtn);
                this.accordianList = this.obj[0].querySelectorAll(this.opts.accordian);
                this.acorrdianBtnList = this.obj[0].querySelectorAll(this.opts.acorrdianBtn);
                this.acorrdianPanelList = this.obj[0].querySelectorAll(this.opts.acorrdianPanel);
                this.videoList = this.obj[0].querySelectorAll(this.opts.video);
                this.swiper;
                this.activeIdx = 0;
                this.ACTIVE = 'active';
                this.DISABLED = 'disabled';
                this.SWIPE_LENGTH = 60;
                this.videoListPerContentPC;
                this.videoListPerContentMobile;

                //동영상 재생 버튼에 aria-label 설정
                Util.addVideoBtnLabel(this.obj[0]);

                this.videoList.forEach((val) => {
                    const isPlay = (val.classList.contains('play')) ? '동영상 일시정지' : '동영상 재생';
                    val.querySelector('.cm-replay-btn--toggle')?.setAttribute('aria-label', isPlay);
                });

                //[웹접근성] popup wrap aria-modal 추가
                $(this.modalWrapper).attr('aria-modal', 'true');
            },
            bindEvents : function () {
                $(win).on(this.changeEvents('resize orientationchange'), $.proxy(this.resizeFunc, this));
            },
            resizeFunc : function () {},
            setInitialIdx: function () {
                // const idx = Array.from(this.contents).findIndex((content) => content.classList.contains('active'));
                // if (idx > -1) {
                //     this.activeIdx = idx;
                // } else {
                //     this.activeIdx = 0;
                //     this.contents[0].classList.add(this.ACTIVE);
                // }
            },
            setController: function (activeIdx) {
                if (!this.prevBtn || !this.nextBtn) return;
                this.prevBtn.classList.remove(this.DISABLED);
                this.nextBtn.classList.remove(this.DISABLED);
                if (this.contentsLen < 2) {
                    this.prevBtn.style.display = 'none';
                    this.nextBtn.style.display = 'none';
                    return;
                } else {
                    if (activeIdx === 0) {
                        this.prevBtn.classList.add(this.DISABLED);
                    }
                    if (activeIdx === this.contentsLen - 1) {
                        this.nextBtn.classList.add(this.DISABLED);
                    }
                }
            },
            setImageRatio: function () {
                if (this.accordianList && this.accordianList.length > 0) {
                    this.contentBody.classList.add('accordianPanel');
                }
            },
            initLoadVideos: function () {
                if (this.videoList && this.videoList.length > 0) {
                    Array.from(this.videoList).forEach((videoCover) => {
                        const video = videoCover.querySelector('video');
                        video.setAttribute('preload', 'auto');
                    });
                }
            },
            handleClickVideoBtn: function (isMobile, videoCover, btn) {
                const video = videoCover.querySelector('video');
                if (isMobile) {
                    video.play();
                    btn.style.display = 'none';
                } else {
                    const isPlay = video.paused;
                    if (!isPlay) {
                        video.pause();
                        videoCover.classList.remove('play');
                        videoCover.querySelector('.cm-replay-btn--toggle')?.setAttribute('aria-label', "동영상 재생");
                    } else {
                        video.play();
                        videoCover.classList.add('play');
                        videoCover.querySelector('.cm-replay-btn--toggle')?.setAttribute('aria-label', "동영상 일시정지");
                    }
                }
            },
            setVideoList: function () {
                this.videoListPerContentPC = [];
                this.videoListPerContentMobile = [];

                for (let i = 0; i < this.contentsLen; i++) {
                    const media = this.contents[i].querySelector(this.opts.media);
                    if (media) {
                        const videoCoverPc = media.querySelector(`${this.opts.video}.is-pc`);
                        const videoCoverMobile = media.querySelector(`${this.opts.video}.is-mo`);
                        const videoPc = videoCoverPc.querySelector('video');
                        const videoMobile = videoCoverMobile.querySelector('video');
                        const videoBtnPc =  videoCoverPc.querySelector(this.opts.videoBtn);
                        const videoBtnMobile =  videoCoverMobile.querySelector(this.opts.videoBtn);
                        this.videoListPerContentPC.push(videoPc);
                        this.videoListPerContentMobile.push(videoMobile);
                        videoBtnPc.addEventListener('click', () => this.handleClickVideoBtn(false, videoCoverPc));
                        videoBtnMobile.addEventListener('click', () => this.handleClickVideoBtn(true, videoCoverMobile, videoBtnMobile));
                        videoMobile.addEventListener('pause', () => this.pauseVideo(videoMobile, true));
                        videoMobile.addEventListener('play', () => this.playVideo(videoMobile, true));
                    } else {
                        this.videoListPerContentPC.push(null);
                        this.videoListPerContentMobile.push(null);
                    }
                }
            },
            playVideo: function (video, isMobile) {
                video.play();
                const videoCover = video.closest(this.opts.video);
                if (isMobile) {
                    const btn = videoCover.querySelector(this.opts.videoBtn);
                    btn.style.display = 'none';
                } else {
                    videoCover.classList.add('play');
                    videoCover.querySelector('.cm-replay-btn--toggle')?.setAttribute('aria-label', "동영상 일시정지");
                }
            },
            pauseVideo: function (video, isMobile) {
                video.pause();
                const videoCover = video.closest(this.opts.video);
                if (isMobile) {
                    const btn = videoCover.querySelector(this.opts.videoBtn);
                    btn.style.display = '';
                } else {
                    videoCover.classList.remove('play');
                    videoCover.querySelector('.cm-replay-btn--toggle')?.setAttribute('aria-label', "동영상 재생");
                }
            },
            videoControlOnSwipe: function (activeIdx) {
                if (!this.videoList || this.videoList.length === 0) return;

                for(let i = 0; i < this.contentsLen; i++) {
                    if (i === activeIdx) continue;
                    const videoPC = this.videoListPerContentPC[i];
                    const videoMobile = this.videoListPerContentMobile[i];
                    if (videoPC !== null && videoMobile !== null) {
                        if (!videoPC.paused) {
                            this.pauseVideo(videoPC, false);
                            return;
                        }
                        if (!videoMobile.paused) {
                            this.pauseVideo(videoMobile, true);
                            return;
                        }
                    }
                }
            },
            videoControlOnCloseModal: function () {
                if (this.videoListPerContentPC.length === 0) return;
                const videoPc = this.videoListPerContentPC[this.activeIdx];
                const videoMobile = this.videoListPerContentMobile[this.activeIdx];
                if (videoPc && !videoPc.paused) {
                    const videoCover = videoPc.closest(this.opts.video);
                    videoPc.pause();
                    videoCover.classList.remove('play');
                    videoCover.querySelector('.cm-replay-btn--toggle')?.setAttribute('aria-label', "동영상 재생");
                }
                if (videoMobile && !videoMobile.paused) {
                    const videoCover = videoMobile.closest(this.opts.video);
                    const btn = videoCover.querySelector(this.opts.videoBtn);
                    videoMobile.pause();
                    btn.style.display = '';
                }
            },
            buildSwiper: function () {
                const _this = this;
                if (this.contentBody.offsetWidth > 0) {
                    if (!this.swiper) {
                        const swiperOption = {
                            slidesPerView: 'auto',
                            spaceBetween: 64,
                            deSticky: true,
                            loop: false,
                            pagination: { 
                                el: this.pagination,
                            },
                            navigation: {
                                nextEl: this.nextBtn,
                                prevEl: this.prevBtn,
                            },
                            on: {
                                slideChange: function () {
                                    _this.activeIdx = this.activeIndex;
                                    _this.setController(this.activeIndex);
                                    _this.videoControlOnSwipe(this.activeIndex);
                                },
                                resize: function () {
                                    _this.swiper.update();
                                }
                            },
                            breakpoints: {
                                1600: { 
                                    slidesPerView: 'auto',
                                    spaceBetween: 64,
                                },
                                1024: { 
                                    slidesPerView: 'auto',
                                    spaceBetween: 32,
                                },
                                0: {
                                    slidesPerView: 'auto',
                                    spaceBetween: 16,
                                }
                            }
                        }
                        this.swiper = new Swiper(this.contentBody, swiperOption);
                        this.swiper.update(this.swiper);
                    } else {
                        this.swiper.update();
                    }
                }
            },
            build: function () {
                const handleModalOpen = (obj) => {
                    const targetId = obj.dataset.layerTarget;
                    if (targetId === `#${this.obj[0].id}`) {
                        const targetModal = document.querySelector(targetId);
                        targetModal.style.display = 'block';
                        document.body.style.overflow = 'hidden';
                        setTimeout(() => {
                            this.modalWrapper.style.opacity = 1;
                            this.buildSwiper();
                            this.initLoadVideos();
                        }, 50);
                    } else {
                        return;
                    }
                };

                const resetModalContents = () => {
                    this.activeIdx = 0;
                    this.setController(0);
                    this.swiper.activeIndex = 0;
                    this.swiper.update();
                }

                const handleCloseModal = () => {
                    this.modalWrapper.style.opacity = 0;
                    this.obj[0].style.display = 'none';
                    document.body.style.overflow = '';
                    this.videoControlOnCloseModal();
                    resetModalContents(); 
                };

                this.closeBtn?.addEventListener('click', handleCloseModal);
                this.dimmArea?.addEventListener('click', handleCloseModal);

                // [웹접근성] 팝업 esc로 종료
                this.modalWrapper.addEventListener('keydown', function(e) {
                    if(e.key === 'Escape') {
                        handleCloseModal();
                    };
                });

                Array.from(this.openModalBtn).forEach((btn) => {
                    btn.addEventListener('click', () => handleModalOpen(btn));
                });


                const handleClickAccrodian = (obj) => {
                    const content = obj.parentNode;
                    const accordians = obj.closest(this.opts.accordian).querySelectorAll('li');
                    const isActive = content.classList.contains('active');
                    Array.from(accordians).forEach((accordian) => {
                        accordian.classList.remove('active');
                    });
                    if (!isActive) {
                        content.classList.add('active');
                    } 
                }
                Array.from(this.acorrdianBtnList).forEach((btn) => {
                    btn.addEventListener('click', () => handleClickAccrodian(btn));
                })

                // [웹접근성] 팝업 외부 tab 포커싱 방지
                const modalTabFocus = (e) => {
                    const focusableEl = this.modalWrapper.querySelectorAll('button, a, input, select, textarea, [tabindex]:not([tabindex="-1"])')
                    const firstFocusableEl = focusableEl[0];
                    const lastFocusableEl = focusableEl[focusableEl.length - 1];

                    if(e.key === 'Tab') {
                        if(document.activeElement === lastFocusableEl && !e.shiftKey) {
                            firstFocusableEl.focus();
                            e.preventDefault();
                        } else if (document.activeElement === firstFocusableEl && e.shiftKey) {
                            lastFocusableEl.focus();
                            e.preventDefault();
                        }
                    }
                }

                this.modalWrapper.addEventListener('keydown', modalTabFocus);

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
                obj: '.cp-various-tabs-and-media-area .cp-modal-carousel-contents-v2'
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
                    new win.g2.cpModalCarouselContents.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));

