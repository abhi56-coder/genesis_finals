(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpAccessoriesV3 = global.g2.cpAccessoriesV3 || {};
    global.g2.cpAccessoriesV3.Component = factory();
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
                popupBtn: '.js-modal-carousel-opener',
                youtubePopupBtn: '.jsYoutubePopupOpener',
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
                this.initAnchorTitle();
            },
            setElements: function () {
                this.cpRoot = this.obj[0];
                this.popupBtns = this.obj[0].querySelectorAll(this.opts.popupBtn);
                this.youtubePopupBtns = this.obj[0].querySelectorAll(this.opts.youtubePopupBtn);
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
                } else {
                    let nowDeviceType = _this.setDeviceType();
                    
                    if (this.deviceType !== nowDeviceType) {
                        this.deviceType = nowDeviceType;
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
            initAnchorTitle: function() {
                this.cpRoot.querySelectorAll('a')?.forEach((val) => {
                    Util.addLinkLabel(val);
                });

                Array.from(this.popupBtns).forEach((popupBtn) => {
                    let anchorTitle = popupBtn.dataset.linkText ? popupBtn.dataset.linkText : popupBtn?.innerText.replace(/\n/g, ' ').trim();
                    anchorTitle = anchorTitle ? `${anchorTitle}: 팝업 열기` : "팝업 열기";
                    Util.addElLabel(popupBtn, anchorTitle);
                });

                Array.from(this.youtubePopupBtns).forEach((youtubePopupBtn) => {
                    let anchorTitle = youtubePopupBtn.dataset.linkText ? youtubePopupBtn.dataset.linkText : youtubePopupBtn?.innerText.replace(/\n/g, ' ').trim();
                    anchorTitle = anchorTitle ? `${anchorTitle}: 팝업 열기` : "팝업 열기";
                    Util.addElLabel(youtubePopupBtn, anchorTitle);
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
                obj: '.cp-accessories-v3'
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
                    new win.g2.cpAccessoriesV3.Component(this.obj.eq(i));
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
    global.g2.accessoriesV3CpYoutubeFrame = global.g2.accessoriesV3CpYoutubeFrame || {};
    global.g2.accessoriesV3CpYoutubeFrame.Component = factory();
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
                btn: '.jsYoutubePopupOpener',
                playBtn: '.jsPlayYoutube',
                popupWrapper: '.cp-youtube-frame__popup__wrapper',
                popupDimm: '.cp-youtube-frame__popup__dimmed',
                closePopupBtn: '.cp-youtube-frame__popup__close-wrap-btn',
                youtubePlayer: '.cp-youtube-frame__popup__video',
                btnListCover: '.cp-youtube-frame__popup__list',
                activeLine: 'active-line',
                player: '.cp-youtube-frame__popup__video',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                this.setElements();
                this.initPopupBtns();
                this.bindEvents();
            },
            setElements : function () {
                this.youtubeFrame = this.obj[0];
                this.parentCp = this.youtubeFrame.closest('.cp-accessories-v3');
                this.btns = this.parentCp.querySelectorAll(this.opts.btn);
                this.playBtns = [];
                this.players = {}; // Youtube Player 객체
                this.playerId = undefined;
                this.activeIdx = -1;
                this.activeLine = undefined;
                this.activeLineHeigth = 0;
                this.activePopup = undefined;
                this.isMobile = window.innerWidth < 1024;
                this.lastFocusedElement = null;
                this.isLangKo = window.G2.util.languageParams?.languageType === "ko";
                this.videoId = { pc: [], mobile: [] };
                this.videoTimeStamps = { pc: [], mobile: [] };
                this.SCRIPT_ID = 'youtubeIframeApi';
                this.FRAME_URL = "https://www.youtube.com/iframe_api";
                this.isYouTubeAPILoaded = false;
                this.isPopupOpen = false;
                this.isVideoLoading = {};
            },
            initDatas: function () {
                this.playBtns = [];
                this.activeIdx = -1;
                this.activeLine = undefined;
                this.lastFocusedElement = null;
                this.videoId = { pc: [], mobile: [] };
                this.videoTimeStamps = { pc: [], mobile: [] };
                this.playerId = undefined;
                this.isYouTubeAPILoaded = false;
            },
            initPopupBtns: function () {
                Array.from(this.btns).forEach((btn) => {
                    const popupId = btn.dataset.popupId;
                    btn.addEventListener('click', () => this.handleOpenPopup(popupId));
                });
            },
            setVideoInfos: function (btn) {
                const videoUrl = btn.dataset.videoUrl;
                const videoUrlMobile = btn.dataset.videoUrlMobile;
                const videoStartTimeStr = btn.dataset.startTime;
                const videoStartTimeMobileStr = btn.dataset.startTimeMobile;
                const url = new URL(videoUrl);
                const searchParams = new URLSearchParams(url.search);
                const videoId = searchParams.get('v');
                const videoStartTime = videoStartTimeStr ? Number(videoStartTimeStr) : 0;
               
                let videoIdMobile;
                let searchParamsMobile;
                let videoStartTimeMobile;
                if (videoUrlMobile) {
                    const urlMobile = new URL(videoUrlMobile);
                    searchParamsMobile = new URLSearchParams(urlMobile.search);
                    videoIdMobile = searchParamsMobile.get('v');
                    if (!videoIdMobile) {
                        videoIdMobile = videoUrlMobile.split('/').at(-1);
                    }
                    videoStartTimeMobile = videoStartTimeMobileStr ? Number(videoStartTimeMobileStr) : 0;
                } else {
                    videoIdMobile = videoId;
                    videoStartTimeMobile = videoStartTime;
                }
                this.videoId.pc.push(videoId);
                this.videoId.mobile.push(videoIdMobile);
                this.videoTimeStamps.pc.push(videoStartTime);
                this.videoTimeStamps.mobile.push(videoStartTimeMobile);
            },
            initPlayBtns: function (popup) {
                this.playBtns = popup.querySelectorAll(this.opts.playBtn);
                Array.from(this.playBtns).forEach((btn, i) => {
                    this.setVideoInfos(btn);
                    const btnText = btn.querySelector('span').innerText;
                    btn.setAttribute('aria-label', `${btnText}: ${this.isLangKo ? '영상 보기' : 'Watch Video'}`)
                    btn.addEventListener('click', () => this.handleClickPlayBtn(i));
                });
                if (this.activeIdx < 0) {
                    this.playBtns[0].click();
                }
            },
            initCloseBtns: function (popup) {
                const closeBtn = popup.querySelector(this.opts.closePopupBtn);
                const popupDimm = popup.querySelector(this.opts.popupDimm);
                closeBtn.addEventListener('click', () => this.handleClosePopup(popup));
                closeBtn.setAttribute('aria-label', this.isLangKo ? '팝업 닫기' : 'Close Popup');
                popupDimm.addEventListener('click', () => this.handleClosePopup(popup));
            },
            setDatas: function (popup) {
                const player = popup.querySelector(this.opts.youtubePlayer);
                this.playerId = player.getAttribute('id');
                this.activePopup = popup;
                this.lastFocusedElement = document.activeElement;
            },
            initActiveLines: function () {
                this.activeLine = this.activePopup.querySelector(`.${this.opts.activeLine}`);
                if (!this.activeLine) {
                    const btnListCover = this.activePopup.querySelector(this.opts.btnListCover);
                    const activeDiv = document.createElement('div');
                    activeDiv.classList.add(this.opts.activeLine);
                    btnListCover.append(activeDiv);
                    this.activeLine = activeDiv;
                }
                this.activeLineHeigth = this.playBtns[0]?.offsetHeight || 39;
                this.activeLine.style.height = `${this.activeLineHeigth}px`;
            },
            setActiveLinePosition: function (index) {
                this.activeLine.style.top = `${this.activeLineHeigth * index}px`;
            },
            loadYouTubeAPI: function (callback) {
                if (window.YT && window.YT.Player) {
                    this.isYouTubeAPILoaded = true;
                    callback();
                    return;
                }
                if (!document.getElementById(this.SCRIPT_ID)) {
                    const script = document.createElement('script');
                    script.id = this.SCRIPT_ID;
                    script.src = this.FRAME_URL;
                    document.body.appendChild(script);
                }
                const that = this;
                window.onYouTubeIframeAPIReady = function () {
                    that.isYouTubeAPILoaded = true;
                    callback();
                };
            },
            onPlayerReady: function (that, playerId) {
                that.isVideoLoading[playerId] = false;
                console.log("🚀 YouTube Player Ready on genesis.com");
            },
            onPlayerStateChange: function (that, event) {
                if (event.data === YT.PlayerState.ENDED) {
                    if (that.activeIdx < 0) {
                        that.playBtns[0].click();
                        return;
                    }
                    let nextIdx = that.activeIdx + 1;
                    if (that.activeIdx === that.playBtns.length - 1) {
                        nextIdx = 0;
                    }
                    that.playBtns[nextIdx].click();
                }
            },
            createPlayer(playerId) {
                const [videoId, startTime] = this.getVideoPlayInfoByIdx(0);
                if (!this.isYouTubeAPILoaded) {
                    if (this.createPlayerTimeout) {
                        clearTimeout(this.createPlayerTimeout);
                    }
                    this.createPlayerTimeout = setTimeout(() => this.createPlayer(playerId), 100);
                    return;
                }
                
                if (this.players[playerId]) {
                    this.changeVideo(playerId, videoId, startTime);
                } else {
                    this.players[playerId] = new YT.Player(playerId, {
                        videoId: videoId,
                        playerVars: { 
                            'autoplay': 1, 
                            'controls': 1, 
                            'rel': 0, 
                            'modestbranding': 1, 
                            'start': startTime,
                        },
                        events: {
                            'onReady': () => this.onPlayerReady(this, playerId),
                            'onStateChange': (e) => this.onPlayerStateChange(this, e),
                        }
                    });
                }
            },
            moveToSelectTime: function (playerId, startTime) {
                const isCanMoveToTime = !this.isVideoLoading[playerId] 
                    && this.players[playerId] 
                    && typeof this.players[playerId].seekTo === 'function';
                const fn = () => {
                    if (!startTime) return;
                    if (this.moveToSelectTimeTimout) clearTimeout(this.moveToSelectTimeTimout);
                    this.moveToSelectTimeTimout = setTimeout(() => {
                        this.players[playerId].seekTo(startTime);
                    }, 1000);
                };
                this.setTimeoutByCondition(isCanMoveToTime, fn, 1000);
            },
            changeVideo: function (playerId, videoId, startTime) {
                const isCanChangeVideo = this.players[playerId] && typeof this.players[playerId].loadVideoById === 'function';
                const fn = () => this.players[playerId].loadVideoById(videoId);
                this.setTimeoutByCondition(isCanChangeVideo, fn);
                this.moveToSelectTime(playerId, startTime);
            },
            pausePlayer(playerId) {
                const isCanPauseVideo = this.players[playerId] && typeof this.players[playerId].pauseVideo === 'function';
                const fn = () => this.players[playerId].pauseVideo();
                this.setTimeoutByCondition(isCanPauseVideo, fn);
            },
            setBackCondition: function (isOpen) {
                const parbases = document.querySelectorAll('.parbase');
                if (isOpen) {
                    document.body.style.overflow = 'hidden';
                    Array.from(parbases).forEach((parbase) => {
                        parbase.setAttribute('aria-hidden', true);
                    });
                } else {
                    document.body.style.overflow = '';
                    Array.from(parbases).forEach((parbase) => {
                        parbase.setAttribute('aria-hidden', false);
                    });
                }
            },
            // [util function] -----------------------------------------------------------------------------------------
            /**
             * 
             * @param {boolean} condition 
             * @param {() => void} callback 
             * @param {number} time 
             */
            setTimeoutByCondition: function (condition, callback, time) {
                let timeout;
                if (!time) time = 500;

                if (condition) {
                    callback();
                } else {
                    if (timeout) clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        if (condition) callback();
                    }, time);
                }
            },
            /**
             * 
             * @param {number} index 
             * @returns [videoId, startTime]
             */
            getVideoPlayInfoByIdx: function (index) {
                const videoId = this.isMobile ? this.videoId.mobile[index] : this.videoId.pc[index];
                const startTime = this.isMobile ? this.videoTimeStamps.mobile[index] : this.videoTimeStamps.pc[index];
                return [videoId, startTime];
            },
            // [event handler] -----------------------------------------------------------------------------------------
            handleOpenPopup: function (popupId) {
                if (this.isOpenPopup) return;
                this.isPopupOpen = true;
                
                const popup = document.querySelector(popupId);
                const popupWrapper = popup.querySelector(this.opts.popupWrapper);
                this.setDatas(popup);
                this.setBackCondition(true);
                popup.style.display= 'block';
                if (this.openPopupTimeout) {
                    clearTimeout(this.openPopupTimeout);
                }
                this.openPopupTimeout = setTimeout(() => {
                    popupWrapper.style.opacity = 1;
                    this.initPlayBtns(popup);
                    this.initCloseBtns(popup);
                    this.loadYouTubeAPI(() => this.createPlayer(this.playerId));
                }, 50);
            },
            handleClosePopup: function (popup) {
                this.isPopupOpen = false;
                this.setBackCondition(false);
                popup.style.display = 'none';
                const popupWrapper = popup.querySelector(this.opts.popupWrapper);
                popupWrapper.style.opacity = 0;
                if (this.lastFocusedElement) {
                    this.lastFocusedElement.focus();
                }
                this.pausePlayer(this.playerId);
                this.initDatas();
            },
            handleClickPlayBtn: function (index) {
                Array.from(this.playBtns).forEach((btn) => {
                    btn.classList.remove('active');
                })
                this.playBtns[index]?.classList.add('active');
                this.activeIdx = index;
                const [videoId, startTime] = this.getVideoPlayInfoByIdx(index);
                this.changeVideo(this.playerId, videoId, startTime);
                if (!this.activeLine) {
                    this.initActiveLines();
                }
                this.setActiveLinePosition(index);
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
                const isMobile = window.innerWidth < 1024;
                if (isMobile !== this.isMobile) {
                    this.activeLineHeigth = this.playBtns[0]?.offsetHeight;
                    this.isMobile = isMobile;
                }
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
                obj : '.cp-accessories-v3 .cp-youtube-frame__popup'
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
                    new win.g2.accessoriesV3CpYoutubeFrame.Component(this.obj.eq(i));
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
                obj: '.cp-accessories-v3 .cp-modal-carousel-contents-v2'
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

