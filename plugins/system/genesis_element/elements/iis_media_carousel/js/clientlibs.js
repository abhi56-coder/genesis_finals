(function (global, factory) {
global = global;
global.g2 = global.g2 || {};
global.g2.mediaCarouselPopup = global.g2.mediaCarouselPopup || {};
global.g2.mediaCarouselPopup.Component = factory();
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
            container: '.cp-media-carousel-popup__container',
            controller: '.cp-media-carousel-popup__controller',
            contentsBody: '.cp-media-carousel-popup__body',
            contentsItem: '.cp-media-carousel-popup__item',
            contentsMedia: '.cp-media-carousel-popup__media',
            pagination: '.cp-media-carousel-popup__pagination',
            boostVideoWrap : '.cp-media-carousel-popup__video-wrap',
            boostVideo : '.cp-media-carousel-popup__video',
            boostButton : '.cm-replay-btn--toggle',
            progressbar: '.cp-circle-progressbar',
            progressbarTime: '.cp-circle-progressbar__time',
            customEvent : '.Component' + (new Date()).getTime() + Math.random(),
            title : '.cp-media-carousel-popup__head',
        };
        this.opts = Util.def(defParams, (args || {}));
        if (!(this.obj = $(this.opts.obj)).length) return;
        this.init();
    }
    Component.prototype = {
        init : function () {
            Util.bindLazyLoad(this.obj);
            this.setElements();
            this.initCtaAttribute();
            // this.setInitController();
            this.buildSwiper();
            this.bindEvents(true);
            this.buildBoost(true);
            this.controlVideoProgressbar();
        },
        setElements : function () {
            this.container = this.obj[0].querySelector(this.opts.container);
            this.controller = this.obj[0].querySelector(this.opts.controller);
            this.buttons = this.controller.querySelectorAll('button');
            this.contentsBody = this.obj[0].querySelector(this.opts.contentsBody);
            this.contentsItems = this.obj[0].querySelectorAll(this.opts.contentsItem);
            this.itemLength = this.contentsItems.length;
            this.pagination = this.obj[0].querySelector(this.opts.pagination);
            this.boostVideoWrap = this.obj.find(this.opts.boostVideoWrap);
            this.boostVideo = this.obj.find(this.opts.boostVideo);
            this.boostButton = this.obj.find(this.opts.boostButton);
            this.progressbar = this.obj.find(this.opts.progressbar);
            this.progressbarTime = this.obj.find(this.opts.progressbarTime);
            this.isOverFlowLayout = this.container.classList.contains('overflow');
            this.totalPaginationSize = 1;
            this.title = this.obj.find(this.opts.title);

            //동영상 재생 버튼에 aria-label 설정
            Util.addVideoBtnLabel(this.obj[0]);

            this.boostVideoWrap.each(function() {
                const isPlay = (this.classList.contains('play')) ? '동영상 일시정지' : '동영상 재생';
                this.querySelector('.cm-replay-btn--toggle')?.setAttribute('aria-label', isPlay);
            });

            // [웹접근성] title영역에 tabindex속성 추가
            this.title.attr('tabindex', 0);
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
        initCtaAttribute: function () {
            if (!this.contentsItems || this.contentsItems?.length === 0) return;
            Array.from(this.contentsItems).forEach((item) => {
                const aList = item.querySelectorAll('a');
                const btnList = item.querySelectorAll('button');
                if (aList) {
                    aList.forEach((a) => {
                        Util.addLinkLabel(a);
                    });
                }
                if (btnList) {
                    const BTN_TEXT = '팝업 열기';
                    btnList.forEach((btn) => {
                        const btnText = (btn.querySelector('span') || btn).innerText;
                        btn.setAttribute('aria-label', `${btnText}: ${BTN_TEXT}`);
                    });
                }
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
            const currentVideo = currentVideoWrap.querySelector('.cp-media-carousel-popup__video')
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
        controlVideoProgressbar : function () {
            const strokeDashArray = Util.winSize().w > 1023 ? 137 : 113;
            const breakType = Util.winSize().w > 1023 ? '.is-pc' : '.is-mo';
            Array.from(this.boostVideo).map((video) => {
                const progressbar = video.parentNode.querySelector('.cp-circle-progressbar__time' + breakType);
                const progress = () => {
                    if(ScrollTrigger.isInViewport(video)) {
                        progressbar?.setAttribute('stroke-dasharray', strokeDashArray);
                        progressbar?.setAttribute('stroke-dashoffset', ((video.currentTime / video.duration) * -strokeDashArray) + strokeDashArray);
                    }
                    window.requestAnimationFrame(progress);
                }
                progress(); 
            })
        },
        setMediaRetio: function () {
            if (this.itemLength <= 2) {
                Array.from(this.contentsItems).forEach((item) => {
                    item.classList.add('two-item');
                })
            }
        },
        setControllerPosition: function () {
            const media = this.contentsItems[0].querySelectorAll(this.opts.contentsMedia);
            let mediaHeight;
            if (media[0].offsetHeight > 0) {
                mediaHeight = media[0].offsetHeight;
            } else if (media[1]) {
                mediaHeight = media[1].offsetHeight;
            } else {
                mediaHeight = 100;
            }
            Array.from(this.buttons).forEach((button) => {
                button.style.top = `${mediaHeight * 0.5 - 24}px`;
            })
        },
        buildSwiper : function () {
            if ((window.innerWidth > 1023 && this.itemLength > 3) || window.innerWidth < 1024) {
                let swiper;
                const _this = this;
                let offsetWidth = 0;
                let isAlignLeft = this.contentsBody.classList.contains("type-align-left");
                if (window.innerWidth < 1024 && (this.isOverFlowLayout || isAlignLeft)) {
                    offsetWidth = this.contentsItems[0].offsetWidth / 2 - this.contentsBody.offsetWidth / 2
                } 
                if (!swiper) {
                    const swiperOption = {
                        slidesPerView: 'auto',
                        spaceBetween: 0,
                        deSticky: true,
                        grabCursor: true,
                        centeredSlides: window.innerWidth > 1023 ? false : true,
                        slidesOffsetBefore: offsetWidth,
                        loop: false,
                        pagination: { 
                            el: this.pagination,
                            // [웹접근성] pagination focus 가도록 소스 추가
                            clickable: true,
                            renderBullet: function (index, className) {
                                return '<button class="swiper-pagination-bullet" data-bullet-index="' + index + '"></button>'
                            },
                        },
                        navigation: {
                            nextEl: this.buttons[1],
                            prevEl: this.buttons[0],
                        },
                        on: {
                            resize: function () {
                                if (window.innerWidth > 1023) {
                                    this.params.centeredSlides = false;
                                } else {
                                    if (_this.isOverFlowLayout || isAlignLeft) {
                                        this.params.slidesOffsetBefore = this.slides[0].offsetWidth / 2 - _this.contentsBody.offsetWidth / 2;
                                    } else {
                                        this.params.slidesOffsetBefore = 0;
                                    }
                                    this.params.centeredSlides = true;
                                }
                                swiper.update();
                            }
                        },
                        breakpoints: {
                            1024: { 
                                slidesPerView: 'auto',
                                spaceBetween: 0,
                            },
                            0: {
                                slidesPerView: 'auto',
                                spaceBetween: 0,
                            }
                        }
                    }
                    swiper = new Swiper(this.contentsBody, swiperOption);
                } else {
                    swiper.update();
                }
            } else if (window.innerWidth > 1023 && this.itemLength <= 3) {
                this.pagination.style.display = 'none';
                this.controller.style.display = 'none';
            }
        },
        resizeFunc: function () {
            const resizingTimeout = setTimeout(() => {
                this.controlVideoProgressbar();
                this.setMediaRetio();
                this.setControllerPosition();
                clearTimeout(resizingTimeout);
            }, 50);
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
            obj : '.cp-media-carousel-popup'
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
                new win.g2.mediaCarouselPopup.Component(this.obj.eq(i));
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
                obj: '.cp-media-carousel-popup .cp-modal-carousel-contents-v2'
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

