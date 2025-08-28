(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpBarTabImagePopup = global.g2.cpBarTabImagePopup || {};
    global.g2.cpBarTabImagePopup.Component = factory();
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
                mediaPanel: '.cm-gallery-tab__visual',
                imageCover: '.cm-gallery-tab__image',
                videoCover: '.cm-gallery-tab__video',
                tabBtns: '.cm-gallery-tab__btn',
                contentPanel: '.cm-gallery-tab__panel',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                this.setElements();
                this.buildGalleryTab();
                this.bindEvents();
                this.initTabActive();
                this.initTabMedia();
                this.build();
            },
            setElements : function () {
                this.barTabImagePopup = this.obj[0];
                this.tabBtns = this.obj[0].querySelectorAll(this.opts.tabBtns);
                this.mediaPanels = this.obj[0].querySelectorAll(this.opts.mediaPanel);
                this.contentPanels = this.obj[0].querySelectorAll(this.opts.contentPanel);
                this.mediaList = []; // [mediaCover | videoCover, isVideo][]
                this.activeVideo;
                this.activePanelIdx = 0;
            },
            buildGalleryTab : function () {
                new galleryTab(this.obj);  
            },
            initTabActive: function () {
                if (!this.tabBtns || this.tabBtns.length === 0) return;
                const defaultSelectedMedia = this.mediaPanels[0];
                const defaultSelectedBtn = this.tabBtns[0];
                const defaultSelectedPanel = this.contentPanels[0];

                defaultSelectedMedia.classList.add('active');
                defaultSelectedMedia.setAttribute('aria-hidden', false);
                defaultSelectedBtn.classList.add('active');
                defaultSelectedBtn.setAttribute('aria-selected', true);
                defaultSelectedPanel.classList.add('active');
                defaultSelectedPanel.setAttribute('aria-hidden', false);
            },
            initTabMedia: function () {
                if (!this.mediaPanels || this.mediaPanels.length === 0) return;
                Array.from(this.mediaPanels).forEach((panel, i) => {
                    const videoCover = panel.querySelector(this.opts.videoCover);
                    if (!videoCover) {
                        const imageCover = panel.querySelector(this.opts.imageCover);
                        this.mediaList.push([imageCover, false]);
                    } else {
                        this.mediaList.push([videoCover, true]);
                        if (i === 0) {
                            this.setActiveVideo();
                            this.preloadVideo();
                        }
                    }
                });
            },
            setActiveVideo: function () {
                const isPcScreen = window.innerWidth > 1023;
                const nowSelectedMedia = this.mediaList[this.activePanelIdx];
                if (this.activeVideo) {
                    this.pauseVideo(this.activeVideo);
                }
                if (isPcScreen) {
                    this.activeVideo = nowSelectedMedia[0].querySelector('video.is-pc');
                } else {
                    this.activeVideo = nowSelectedMedia[0].querySelector('video.is-mo');
                }
            },
            preloadVideo: function () {
                if (!this.activeVideo) return;
                const handleObserver = (entries) => {
                    if (entries[0].isIntersecting) {
                        if (this.activeVideo.getAttribute('preload') === 'none') {
                            this.activeVideo.setAttribute('preload', 'auto');
                        }
                        this.playVideo(this.activeVideo);
                    } else {
                        this.pauseVideo(this.activeVideo);
                    }
                }
                const intersectionObserver =  new IntersectionObserver(handleObserver, { threshold: [0, 1] });
                intersectionObserver.observe(this.barTabImagePopup);
            },
            playVideo: function (video) {
                if (video.getAttribute('preload') === 'auto' && video.paused) {
                    video.play();
                }
            },
            pauseVideo: function (video) {
                if (!video.paused) {
                    video.pause();
                }
            },
            build: function () {
                const handlePanelMedia = (i) => {
                    this.activePanelIdx = i;
                    this.setActiveVideo();
                    this.preloadVideo();
                };

                Array.from(this.tabBtns).forEach((tabBtn, i) => {
                    tabBtn.addEventListener('click', () => handlePanelMedia(i));
                }) 
            },
            changeEvents : function (event) {
                var events = [],
                    eventNames = event.split(' ');
                for (var key in eventNames) {
                    events.push(eventNames[key] + this.opts.customEvent);
                }
                return events.join(' ');
            },
            bindEvents : function () {
                $(win).on(this.changeEvents('resize orientationchange'), $.proxy(this.resizeFunc, this));
            },
            resizeFunc : function () {
                this.setActiveVideo();
                this.preloadVideo();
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
                obj : '.cp-bar-tab-image-popup'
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
                    new win.g2.cpBarTabImagePopup.Component(this.obj.eq(i));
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
                anchorBtn : '.cp-modal-carousel-contents-v2__contents-link',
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
                this.initAnchorTitle();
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
                this.anchorBtn = this.obj[0].querySelector(this.opts.anchorBtn);
                this.anchorList = [];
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

                //[웹접근성] popup 내 아코디언 버튼 초기 aria-label 설정
                this.acorrdianBtnList.forEach((btn) => {
                    const isActive = btn.closest('li').classList.contains('active');
                    const btnText = btn.querySelector('span').textContent;
                    if(isActive) {
                        btn.setAttribute('aria-label', btnText + ' : 클릭해서 닫기');
                    } else {
                        btn.setAttribute('aria-label', btnText + ' : 클릭해서 열기');
                    }
                 });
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
            // [웹접근성] a태그 title 값 설정
            initAnchorTitle: function () {
                const aList = this.obj[0].querySelectorAll(this.opts.anchorBtn);
                aList.forEach(anchor => {
                    const links = anchor.querySelectorAll('a');
                    links.forEach((a) => {
                        Util.addLinkLabel(a); 
                    });
                });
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
                    const accorTitle = obj.querySelector('span').textContent;

                    // [웹접근성] 팝업 내 아코디언 버튼 aria-label 동적 변경
                    obj.setAttribute('aria-label', accorTitle + (!isActive ? ' : 클릭해서 닫기' : ' : 클릭해서 열기'));
                    Array.from(accordians).forEach((accordian) => {
                        const button = accordian.querySelector('button');
                        if (button && button !== obj) { 
                            const btnText = button.querySelector('span').textContent;
                            button.setAttribute('aria-label', btnText + ' : 클릭해서 열기');
                        }
                        accordian.classList.remove('active');
                    });
                    if (!isActive) {
                        content.classList.add('active');
                    } 
                };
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
                obj: '.cp-bar-tab-image-popup .cp-modal-carousel-contents-v2'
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
