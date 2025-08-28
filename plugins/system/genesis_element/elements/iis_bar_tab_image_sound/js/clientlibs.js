(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpBarTabImageSound = global.g2.cpBarTabImageSound || {};
    global.g2.cpBarTabImageSound.Component = factory();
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
                gradient: '.cp-bar-tab-image-sound__tab-gradient',
                mediaPanel: '.cm-gallery-tab__visual',
                imageCover: '.cm-gallery-tab__image',
                videoCover: '.cm-gallery-tab__video',
                tabBtnWrap: '.cm-gallery-tab__btn-wrap',
                tabBtns: '.cm-gallery-tab__btn',
                contentPanel: '.cm-gallery-tab__panel',
                audio: '.cp-bar-tab-image-sound__audio-source',
                disclaimer: '.cp-bar-tab-image-sound__audio-disclaimer',
                hiddenArea: '.cp-bar-tab-image-sound__hidden',
                audioBtn: '.cp-bar-tab-image-sound__audio-btn',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                this.setElements();
                this.bindEvents();
                this.buildGalleryTab();
                this.initTabActive();
                this.initTabMedia();
                this.initTabGradient();
                this.initTabAudio();
                this.build();
            },
            setElements : function () {
                this.barTabImageSound = this.obj[0];
                this.gradient = this.obj[0].querySelector(this.opts.gradient);
                this.tabBtnWrap = this.obj[0].querySelector(this.opts.tabBtnWrap);
                this.tabBtns = this.obj[0].querySelectorAll(this.opts.tabBtns);
                this.mediaPanels = this.obj[0].querySelectorAll(this.opts.mediaPanel);
                this.contentPanels = this.obj[0].querySelectorAll(this.opts.contentPanel);
                this.hiddenArea = this.obj[0].querySelector(this.opts.hiddenArea);
                this.mediaList = []; // [mediaCover | videoCover, isVideo][]
                this.audioList = []; // [audio, isPlay][]
                this.gradientList =[]; // [type, color][]
                this.activeVideo;
                this.activeAudio;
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
            initTabGradient: function() {
                if (!this.tabBtns || this.tabBtns.length === 0) return;
                Array.from(this.tabBtns).forEach((btn, i) => {
                    const { gradientType, gradientColor } = btn.dataset;
                    if (gradientColor && gradientColor.length > 0) {
                        this.gradientList.push([gradientType, gradientColor]);
                        if (i === 0) {
                            this.gradient.style.setProperty('--gradientColor', gradientColor);
                        }
                    } else {
                        this.gradientList.push(null);
                    }
                });
                if (this.gradientList[this.activePanelIdx] && this.gradientList[this.activePanelIdx][0] === 'A') {
                    this.gradient.classList.add('active');
                    this.gradient.style.setProperty('--gradientColor', this.gradientList[this.activePanelIdx][1]);
                }
            },
            setActiveAudio: function (i) {
                if(this.activeAudio && !this.activeAudio.paused) {
                    this.activeAudio.ended();
                }
                const audio = this.audioList[i][0];
                this.activeAudio = audio;
                
            },
            handleClickAudioBtn: function (i) {
                const audio = this.audioList[i][0];
                const isPlay = this.audioList[i][1];
                if (isPlay) {
                    this.pauseAudio(audio, i);
                } else {
                    this.playAudio(audio, i);
                }
            },
            setPreloadAudio: function (audio) {
                if (audio.getAttribute('preload') === 'none') {
                    audio.setAttribute('preload', 'auto');
                }
            },
            initLoadAudio: function (audio) {
                const handleObserver = (entries) => {
                    if (entries[0].isIntersecting) {
                        this.setPreloadAudio(audio);
                        intersectionObserver.disconnect();
                    }
                }
                const intersectionObserver =  new IntersectionObserver(handleObserver, { threshold: [0, 1] });
                intersectionObserver.observe(this.barTabImageSound);
            },
            initTabAudio: function () {
                Array.from(this.contentPanels).forEach((panel, i) => {
                    const audio = panel.querySelector(this.opts.audio);
                    if (!audio) {
                        this.audioList.push(null);
                    } else {
                        const audioCover = document.createElement('div');
                        audioCover.classList.add('cp-bar-tab-image-sound__audio');
                        const btnCover = document.createElement('div');
                        btnCover.classList.add('cp-bar-tab-image-sound__audio-btn-cover');
                        const disclaimer = panel.querySelector(this.opts.disclaimer) || '';
                        let thisAudio = audio;
                        if (Util.isIOS) {
                            const src = audio.querySelector('source').getAttribute('src');
                            const audioIOS = new Audio();
                            // audioIOS.autoplay = true;
                            audioIOS.src = src;
                            audioIOS.preload = 'auto';
                            // audioIOS.muted = true;
                            // audioIOS.currentTime = 0;
                            audioIOS.load();
                            // audioIOS.addEventListener('canplay', () => {
                            //     audioIOS.pause();
                            //     audioIOS.muted = false;
                            // });
                            thisAudio = audioIOS;
                        }
                        this.setPreloadAudio(thisAudio);
                        thisAudio.addEventListener('ended', () => this.pauseAudio(thisAudio, i));
                        this.audioList.push([thisAudio, false]);
                        const audioBtn = this.hiddenArea.querySelector(this.opts.audioBtn).cloneNode(true);
                        audioBtn.addEventListener('click', () => this.handleClickAudioBtn(i));
                        btnCover.append(audioBtn);
                        audioCover.append(btnCover, disclaimer);
                        panel.append(audioCover);
                    }
                })
            },
            playAudio: function (audio, i) {
                const targetPanel = this.contentPanels[i];
                if (!targetPanel.querySelector(this.opts.audio)) return;
                if (audio.getAttribute('preload') === 'auto' && (audio.paused || audio.ended)) {
                    audio.play();
                }
                this.handleAudioConditions(targetPanel, i, true);
            },
            pauseAudio: function (audio, i) {
                const targetPanel = this.contentPanels[i];
                if (!targetPanel.querySelector(this.opts.audio)) return;
                if (!audio.paused && !audio.ended) {
                    audio.pause();
                }
                this.handleAudioConditions(targetPanel, i, false);
            },
            endAudio: function (audio, i) {
                const targetPanel = this.contentPanels[i];
                if (!targetPanel.querySelector(this.opts.audio)) return;
                if (!audio.paused || (audio.paused && !audio.ended)) {
                    audio.pause();
                    audio.currentTime = 0;
                }
                this.handleAudioConditions(targetPanel, i, false);
            },
            handleAudioConditions: function(targetPanel, i, isActive) {
                const btn = targetPanel.querySelector(this.opts.audioBtn);
                if (isActive) {
                    btn.classList.add('active');
                    this.audioList[i][1] = true;
                } else {
                    btn.classList.remove('active');
                    this.audioList[i][1] = false;
                }
                
                const gradient = this.gradientList[i];
                if (gradient && gradient[0] === 'B') {
                    if (isActive) {
                        this.gradient.classList.add('active');
                    } else {
                        this.gradient.classList.remove('active');
                    }
                }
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
                intersectionObserver.observe(this.barTabImageSound);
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
            handleSetGradient: function (i) {
                this.gradient.classList.remove('active');
                const gradient = this.gradientList[i];
                if (gradient) {
                    this.gradient.style.setProperty('--gradientColor', gradient[1]);
                    if (gradient[0] === 'A') {
                        this.gradient.classList.add('active');
                    }
                }
            },
            build: function () {
                const handlePanelMedia = (i) => {
                    const audio = this.audioList[this.activePanelIdx]?.[0];
                    this.endAudio(audio, this.activePanelIdx);
                    this.activePanelIdx = i;
                    this.setActiveVideo();
                    this.handleSetGradient(i);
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
                obj : '.cp-bar-tab-image-sound'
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
                    new win.g2.cpBarTabImageSound.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));
