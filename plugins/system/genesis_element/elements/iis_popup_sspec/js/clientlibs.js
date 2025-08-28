(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpPopupSpec = global.g2.cpPopupSpec || {};
    global.g2.cpPopupSpec.Component = factory();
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
                element : '.cp-popup-spec__content',
                titleCover: '.cp-popup-spec__title',
                videoCover: '.cp-popup-spec__vid',
                eleVideo : '.cp-popup-spec__vid video',
                eleReplayBtn: '.cm-replay-btn',
                specNumberCover: '.cp-popup-spec__textarea-cover',
                specName: '.cp-popup-spec__details-name',
                specCover: '.cp-popup-spec__details-cover',
                specItem: '.cp-popup-spec__details-item',
                specNumber: '.cp-popup-spec__details-num',
                specUnit: 'cp-popup-spec__details-unit',
                countingnumWrap: '.cp-number-count__txt',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {            
                this.setElements();
                this.bindEvents(true);
                this.initSetSpecStyle();
                this.handleReplay();
                this.setSpecNameHeight();
                this.buildMobile();
                this.buildPC();
            },
            setElements : function () {
                this.element = this.obj[0].querySelector(this.opts.element);
                this.titleCover = this.obj[0].querySelector(this.opts.titleCover);
                this.videoCover = this.obj[0].querySelector(this.opts.videoCover);
                this.eleVideo = this.obj[0].querySelectorAll(this.opts.eleVideo);
                this.eleReplayBtn = this.obj[0].querySelector(this.opts.eleReplayBtn);
                this.specNumberCover = this.obj[0].querySelector(this.opts.specNumberCover);
                this.specNames = this.obj[0].querySelectorAll(this.opts.specName);
                this.specCovers = this.obj[0].querySelectorAll(this.opts.specCover);
                this.specItems = this.obj[0].querySelectorAll(this.opts.specItem);
                this.specNumbers = this.obj[0].querySelectorAll(this.opts.specNumber);
                this.countingnumWrap = this.obj[0].querySelectorAll(this.opts.countingnumWrap);
                this.activeVideo = window.innerWidth > 1023 ? 
                    this.videoCover.querySelector('.is-pc') : this.videoCover.querySelector('.is-mo');
                this.deviceType = window.innerWidth > 1023 ? 'PC' : 'Mobile';
                this.isNoneInteraction = this.specNumberCover.classList.contains('none-interaction');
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
                    $(win).on(this.changeEvents('scroll'), $.proxy(this.resizeFunction, this));
                } else {
                    $(win).off(this.changeEvents('scroll'));
                }

                $(win).on(this.changeEvents('resize orientationchange'), $.proxy(this.setSpecNameHeight, this));
            },
            buildElement : function () {
                this.element.classList.add('move');
                this.eleVideo[0].play();
                this.eleVideo[1].play();
            },
            initSetSpecStyle: function () {
                if (!this.specNames || this.specNames.length === 0) return;
                Array.from(this.specNames).forEach((specName, i) => {
                    const nameWidth = specName.offsetWidth;
                    const numberText = this.specCovers[i].querySelector('.number-blind');
                    if (isNaN(numberText.innerText)) {
                        const input = numberText.innerText.replace(/(\d+)([a-zA-Z]+)/g, (match, num, text) => {
                            return `${num}<div class="cp-popup-spec__details-unit">${text}</div>`;
                        })
                        numberText.innerHTML = input
                    }
                    const numberWidth = numberText.offsetWidth;
                    if ((nameWidth > numberWidth && nameWidth > 200) || numberWidth < 50) {
                        this.specItems[i].classList.add('short');
                    }
                })
            },
            fadeUpContents: function () {
                this.specNumberCover.style.opacity = 1;
                this.specNumberCover.style.transform = 'translateY(0)';
                const fadeUpTransition = setTimeout(() => {
                    this.removeCountNums();
                    this.startCount();
                    clearTimeout(fadeUpTransition);
                }, 800);
            },
            removeCountNums: function () {
                const constNumWrap = this.specNumbers[0].querySelector(this.opts.countingnumWrap);
                if (constNumWrap || constNumWrap !== null) {
                    Array.from(this.specNumbers).forEach((specNum) => {
                        const wrap = specNum.querySelector(this.opts.countingnumWrap);
                        const unit = specNum.nextElementSibling;

                        if (unit?.classList.contains('cp-popup-spec__details-unit')) {
                            unit.style.opacity = "";
                        }

                        wrap.remove();
                    })
                }
            },
            startCount: function () {
                let blankPattern = /[\s]/g;
                let dotPattern = /[.,]/g;

                for (let number of this.specNumbers) {
                    let numberVal = number;
                    let unitVal = numberVal.nextElementSibling;
                    let numberArr = [...numberVal.getAttribute("data-number")];
                    let numberHtml = "";
                    let onlyNumberIdx = 0;
                    let onlyNumberArr = [];
                    // number.innerHTML = "";
                    let numberCoverHtml = document.createElement("div");
                    numberCoverHtml.classList.add("cp-number-count__txt");
                    numberArr.forEach((val, idx) => {
                        let appendFlag = true;
                        let numberWrapHtml = document.createElement("div");
                        numberHtml = document.createElement("ul");
                        numberWrapHtml.classList.add("cp-number-count__txt-wrap");

                        if (blankPattern.test(val) || val == " ") {
                            numberWrapHtml.classList.add("is-blank");
                            numberHtml.innerHTML += `<li>${val}</li>`;
                        } else if (dotPattern.test(val)) {
                            numberHtml.innerHTML += `<li>${val}</li>`;
                        } else if (!isNaN(val)) {
                            numberWrapHtml.classList.add("is-number");

                            for (let j=0; j<=onlyNumberIdx; j++) {
                                for (let i=0; i<10; i++) {
                                    numberHtml.innerHTML += `<li>${i}</li>`;
                                }
                            }

                            onlyNumberIdx++;
                            onlyNumberArr.push(val);
                        } else {
                            const lastVal = numberCoverHtml.lastChild;

                            if (lastVal?.classList.contains('is-string')) {
                                lastVal.querySelector("ul>li").innerHTML += `${val}`;
                                appendFlag = false;
                            } else {
                                numberWrapHtml.classList.add("is-string");
                                numberHtml.innerHTML += `<li>${val}</li>`;
                            }
                        }

                        if (appendFlag) {
                            numberWrapHtml.appendChild(numberHtml);
                            numberCoverHtml.appendChild(numberWrapHtml);
                        }
                    });
                    numberVal.append(numberCoverHtml);

                    if (unitVal?.classList.contains('cp-popup-spec__details-unit')) {
                        unitVal.style.opacity = "1";
                    }

                    setNumberCount(number, onlyNumberArr);
                }
                
                function setNumberCount (obj, objArr) {
                    let numberList = obj.querySelector("li");
                    let numberHeight = numberList?.offsetHeight;
                    let counterTimeline = gsGsap.timeline();
                    const setCount = (i) => {
                        let rv = -(numberHeight * i);
                        return rv;
                    };
                    const countAnimation = (objVals) => {
                        let delay = 0;
                        counterTimeline.add("start");
                        for (let objVal in objVals) {
                            let k = objVals.length - objVal - 1;
                            if (k > 0) {
                                counterTimeline.to(
                                    obj.querySelectorAll(".cp-number-count__txt-wrap.is-number")[k].querySelector("ul"),
                                    { y: setCount((parseInt(k) * 10)), ease: "Power1.easeOut", duration: parseInt(k) * 0.8 },
                                    `start+=${delay}`
                                );
                                delay += 0.3;
                            }
                        }
                        for (let objVal2 in objVals) {
                            counterTimeline.to(
                                obj.querySelectorAll(".cp-number-count__txt-wrap.is-number")[objVal2].querySelector("ul"),
                                { y: setCount((parseInt(objVal2) * 10) + parseInt(objVals[objVal2])), ease: "Power1.easeOut", duration: (parseInt(objVal2) + 1) * 0.7 },
                                `start+=${delay}`
                            );
                            delay += 0.4;
                        }
                    };
                    countAnimation(objArr);
                }
            },
            handleReplay: function () {
                this.eleReplayBtn?.addEventListener('click', () => {
                    this.eleVideo[0].play();
                    this.eleVideo[1].play();
                    if (!this.isNoneInteraction) {
                        this.removeCountNums();
                        this.startCount();
                    }
                })
            },
            buildMobile: function () {
                const introTlMobile = gsGsap.timeline();
                const matchMedia = gsGsap.matchMedia();

                matchMedia.add("(max-width: 1024px)", () => {
                    this.stPc = ScrollTrigger.create({
                        trigger: this.element,
                        anticipatePin: 1,
                        start: () => `top top`,
                        // end: () => `+=${Util.winSize().h}`,
                        end: () => `+=200`,
                        animation: introTlMobile,
                        onLeave: () => {
                            this.activeVideo.play();
                            if (!this.isNoneInteraction) {
                                this.removeCountNums();
                                this.fadeUpContents();
                            }
                        },
                        onLeaveBack: () => {
                            this.activeVideo.currentTime = 0;
                        }
                    });
                    introTlMobile.set(this.activeVideo, {x: 0, y: 0})
                        .set(this.videoCover, {width: '100%'})
                        .to(this.activeVideo, {x: 0, y: 0})
                        .to(this.videoCover, {width: '100%'}, "<");
                    
                });
            }, 
            buildPC: function () {
                const introTlPc = gsGsap.timeline();
                const matchMedia = gsGsap.matchMedia();

                matchMedia.add("(min-width: 1024px)", () => {
                    this.stPc = ScrollTrigger.create({
                        trigger: this.element,
                        anticipatePin: 1,
                        start: () => `top top`,
                        // end: () => `+=${Util.winSize().h}`,
                        end: () => `+=100`,
                        animation: introTlPc,
                        onLeave: () => {
                            this.activeVideo.play();
                            if (!this.isNoneInteraction) {
                                this.removeCountNums();
                                this.fadeUpContents();
                            }
                        },
                        onLeaveBack: () => {
                            this.activeVideo.currentTime = 0;
                        }
                    });
                    introTlPc.set(this.activeVideo, {x: 0, y: 0})
                        .set(this.videoCover, {width: '100%'})
                        .to(this.activeVideo, {x: 0, y: 0})
                        .to(this.videoCover, {width: '100%'}, "<")
                });
            },
            resizeFunction: function () {
                const newDeviceType = window.innerWidth > 1023 ? 'PC' : 'Mobile';
                const newActiveVideo =  window.innerWidth > 1023 ? 
                    this.videoCover.querySelector('.is-pc') : this.videoCover.querySelector('.is-mo');
                if (this.deviceType !== newDeviceType) {
                    ScrollTrigger.refresh();
                    this.activeVideo = newActiveVideo;
                    this.deviceType = newDeviceType;
                }
            },
            setSpecNameHeight: function() {
                let specNameHeight = 0;

                Array.from(this.specItems).forEach((val, idx) => {
                    let specNameObj = val.querySelector(".cp-popup-spec__details-name");

                    if (specNameObj) {
                        specNameObj.style.height = ``;

                        if (this.deviceType == "Mobile") {
                            if (idx % 2 == 0) {
                                specNameHeight = specNameObj.offsetHeight;
                            } else {
                                specNameHeight = (specNameObj.offsetHeight > specNameHeight) ? val.specNameObj.offsetHeight : specNameHeight;
                                specNameObj.style.height = `${specNameHeight}px`;
                                this.specItems[(idx - 1)].querySelector(".cp-popup-spec__details-name").style.height = `${specNameHeight}px`;
                            }
                        }
                    }
                });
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
                obj : '.cp-popup-spec'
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
                    new win.g2.cpPopupSpec.Component(this.obj.eq(i));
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
                obj: '.cp-popup-spec .cp-modal-carousel-contents-v2'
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

(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpModalWithSpec = global.g2.cpModalWithSpec || {};
    global.g2.cpModalWithSpec.Component = factory();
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
                contentBody: '.cp-modal-with-spec__body',
                modalWrapper: '.cp-modal-with-spec__wrapper',
                pagination: '.cp-modal-with-spec__pagination',
                contentsCover: '.cp-modal-with-spec__media-cover',
                contents: '.cp-modal-with-spec__item',
                closeBtn: '.cp-modal-with-spec__close-wrap button',
                dimmArea: '.cp-modal-with-spec__dimmed',
                acorrdianBtn: '.cp-modal-with-spec__accordian-btn',
                acorrdianPanel: '.cp-modal-with-spec__accordian-panel',
                openModalBtn: '.js-modal-carousel-opener',
                fetchParams: '.cp-modal-with-spec__param',
                tabs: '.cp-modal-with-spec__tabs',
                accordian: '.cp-modal-with-spec__accordian',
                customEvent: '.Component' + (new Date()).getTime() + Math.random(), 
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init: function () {
                this.setElements();
                this.build();
            },
            setElements: function () {
                this.contentBody = this.obj[0].querySelector(this.opts.contentBody);
                this.modalWrapper = this.obj[0].querySelector(this.opts.modalWrapper);
                this.pagination = this.obj[0].querySelector(this.opts.pagination);
                this.contentsCover = this.obj[0].querySelector(this.opts.contentsCover);
                this.contents = this.obj[0].querySelectorAll(this.opts.contents);
                this.closeBtn = this.obj[0].querySelector(this.opts.closeBtn);
                this.dimmArea = this.obj[0].querySelector(this.opts.dimmArea);
                // this.openModalBtn = document.querySelectorAll(this.opts.openModalBtn);
                this.openModalBtn = this.obj[0].parentNode.querySelectorAll(this.opts.openModalBtn);
                this.fetchParams = this.obj[0].querySelectorAll(this.opts.fetchParams);
                this.tabs = this.obj[0].querySelector(this.opts.tabs);
                this.accordian = this.obj[0].querySelector(this.opts.accordian);
                this.contentsLength = this.contents.length;
                this.swiper;
                this.specData;
                this.fetchOption = {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'charset': 'UTF-8' },
                };

                //[웹접근성] popup wrap aria-modal 추가
                $(this.modalWrapper).attr('aria-modal', 'true');
            },
            bindEvents : function () {
                $(win).on(this.changeEvents('resize orientationchange'), $.proxy(this.resizeFunc, this));
            },
            resizeFunc : function () {
                if (!this.swiper && this.contentBody.offsetWidth > 0) {
                    this.buildSwiper();
                }
            },
            buildSwiper: function () { 
                const _this = this; 
                if (!this.swiper) {
                    if (window.innerWidth < 1024 || (window.innerWidth > 1023 && this.contentsLength > 3)) {
                        const swiperOption = {
                            slidesPerView: 'auto',
                            spaceBetween: 0,
                            pagination: { 
                                el: this.pagination,
                            },
                            deSticky: true,
                            loop: false,
                            on: {
                                resize: function () {
                                    _this.swiper.update();
                                }
                            },
                        }
                        this.swiper = new Swiper(this.contentsCover, swiperOption);
                    }
                } else {
                    if (window.innerWidth < 1024 || (window.innerWidth > 1023 && this.contentsLength > 3)) {
                        this.swiper.update();
                    } else {
                        this.swiper.destroy();
                    }
                }

            },
            getParam: function (obj) {
                const paramList = [];
                for(let key in obj) {
                    let value = obj[key];
                    if (typeof value === 'string' && value.includes(' ')) {
                        value = value.split(' ').join('+');
                    }
                    const param = `${key}=${value}`;
                    paramList.push(param);
                }
                const requestParam = paramList.join('&');
                return requestParam;
            },
            createElement: function (element, classList) {
                const _element = document.createElement(element);
                _element.classList.add(...classList);
                return _element;
            },
            paintTabs: function (tabList) {
                tabList.forEach((tab, i) => {
                    const li = this.createElement('li', i === 0 ? ['cp-modal-with-spec__tab', 'active'] : ['cp-modal-with-spec__tab']);
                    li.dataset.tabIndex = i;
                    li.innerText = tab;
                    this.tabs.append(li);

                    // [웹접근성] tabindex / aria-label 추가 및 keydown 이벤트 추가
                    if(i === 0) {
                        li.setAttribute('tabindex', '0');
                    } else {
                        li.setAttribute('tabindex', '-1');
                    }
                    li.addEventListener('keydown', function(e){
                    if(e.key === 'Enter' || e.keyCode === 13) {
                        const allEl = document.querySelectorAll('.cp-modal-with-spec__tab');
                        allEl.forEach(item => {
                            if(item !== this) {
                                item.classList.remove('active');
                            }
                        });
                        this.classList.add('active');
                    }
                    });
                    if(li.classList.contains('active')) {
                        li.setAttribute('aria-label', tab + ' : 내용 열림') ;
                    } else {
                        li.removeAttribute('aria-label');
                    }
                })

                //[웹접근성] tab 키보드로 포커싱 이동
                const tabListLen = this.obj[0].querySelectorAll('li').length;
                let currentFocusEl = this.obj[0].querySelector('.cp-modal-with-spec__tab');
                let currentIdUpdate = '';

                this.obj[0].querySelectorAll('.cp-modal-with-spec__tab').forEach((el, idx)=>{
                    el.addEventListener('focus', () => {
                        currentFocusEl = el;
                        const currentFocusId = currentFocusEl.textContent;
                        const currentIdAlter = currentFocusId.replace(/:.*/, '');
                        currentIdUpdate = currentIdAlter.replace(/[\s!@#$%^&*()_+={}\[\]:;"'<>,.?/\\|`~\-]/g, '');
                    })

                    el.addEventListener('keydown', (e) => {
                        switch (e.key) {
                            case 'ArrowLeft':
                                if (idx > 0) {
                                    const previousTab = this.obj[0].querySelectorAll('.cp-modal-with-spec__tab')[idx - 1];
                                    previousTab.focus();
                                    previousTab.click();
                                    currentFocusEl = previousTab;
                                }
                                break;
                            case 'ArrowRight':
                                if (idx < tabListLen - 1) {
                                    const nextTab = this.obj[0].querySelectorAll('.cp-modal-with-spec__tab')[idx + 1];
                                    nextTab.focus();
                                    nextTab.click();
                                    currentFocusEl = nextTab;
                                }
                                break;
                            default:
                                return;
                        }
                    });

                    el.addEventListener('keydown', (e) => {
                        if (e.key === 'Tab' && !e.shiftKey) {
                            e.preventDefault();
                            const tabContent = this.obj[0].querySelectorAll('.cp-modal-with-spec__accordian-li');
                            tabContent.forEach((cont) => {
                                const contTit = cont.querySelector('.el-title').textContent;
                                const titText = contTit.replace(/[\s!@#$%^&*()_+={}\[\]:;"'<>,.?/\\|`~\-]/g, '');
                                if(titText === currentIdUpdate) {
                                    const accorBtn = cont.querySelector('button');
                                    if(accorBtn) {
                                        accorBtn.focus();
                                    }
                                }
                            });
                        }
                    });


                })
            },
            paintAccordianList: function (contentObj) {
                const contentList = Object.entries(contentObj).sort((a, b) => a[1].index - b[1].index);
                contentList.forEach((content, i) => {
                    const li = this.createElement('li', i === 0 ? ['cp-modal-with-spec__accordian-li', 'active'] : ['cp-modal-with-spec__accordian-li']);
                    const title = this.createElement('div', ['cp-modal-with-spec__accordian-title']);
                    const panel = this.createElement('div', ['cp-modal-with-spec__accordian-panel']);
                    const button = this.createElement('button', ['cp-modal-with-spec__accordian-btn']);
                    const h3 = this.createElement('h3', ['el-title']);
                    h3.innerText = content[0];
                    button.dataset.panelIndex = i;
                    title.append(h3, button);
                    content[1].contents.forEach((set) => {
                        const setDiv = this.createElement('div', ['cp-modal-with-spec__accordian-panel-set']);
                        const setTile = this.createElement('h4', ['el-title']);
                        const setContent = this.createElement('div', ['el-content']);
                        setTile.innerHTML = set.itemNm;
                        setContent.innerHTML = set.itemTxt;
                        setDiv.append(setTile, setContent);
                        panel.append(setDiv);
                    });
                    li.append(title, panel);
                    this.accordian.append(li);

                    //[웹접근성] 아코디언 aria-label 추가
                    $(button).each((idx, btn) => {
                        const btnText = $(btn).prev('.el-title').text();
                        if($(btn).parents('li').hasClass('active')) {
                            $(btn).attr('aria-label', btnText + ' : 클릭해서 닫기');
                        } else {
                            $(btn).attr('aria-label', btnText + ' : 클릭해서 열기');
                        }
                    })
                });
            },
            paintData: function (dataList) {
                const tabList = [];
                const contentObj = {};
                dataList.forEach((data) => {
                    const tabTitle = data.tmplTitlName;
                    if (!tabList.includes(tabTitle)) {
                        tabList.push(tabTitle);
                    }
                    const content = {
                        itemNm: data.itemNm,
                        itemTxt: data.itemTxt,
                    };
                    if (!contentObj[tabTitle]) {
                        contentObj[tabTitle] = {
                            index: Object.keys(contentObj).length,
                            contents: [content],
                        };
                    } else {
                        contentObj[tabTitle].contents.push(content);
                    }
                });
                this.paintTabs(tabList);
                this.paintAccordianList(contentObj);
            },
            fetchSpecVehicleData: async function () {
                const mockData = {
                    vehiclesList: [
                        {
                            carnNm: "Electrified G80",
                            dtlCd: "A",
                            mdelCd: "JI3B",
                            viewName: "전기모터 AWD",
                        }
                    ],
                };
                const paramObj = {};
                Array.from(this.fetchParams).forEach((param) => {
                    const name = param.getAttribute('name');
                    const value = param.value;
                    paramObj[name] = value;
                })
                paramObj.init = true;
                paramObj.frontPubYn = 'N';
                const requestParam = new URLSearchParams(paramObj).toString();
                const url = `/wsvc/kr/api/v2/specVehicle/data?${requestParam}`;
                let data;
                try {
                    const response = await fetch(url, this.fetchOption);
                    const json = await response.json();
                    if (json.code === 1) {
                    data = json.data.vehiclesList[0];
                        this.fetchSpecData({
                            modelCd: data.mdelCd,
                            modelName: data.carnNm,
                            modelTrim: data.dtlCd,
                            tirmName: data.viewName,
                            selIndex: 0,
                            langCd: paramObj.langCd,
                            frontPubYn: paramObj.frontPubYn,
                        });
                    }
                } catch (e) {
                    data = mockData.vehiclesList[0];
                    this.fetchSpecData({
                        modelCd: data.mdelCd,
                        modelName: data.carnNm,
                        modelTrim: data.dtlCd,
                        tirmName: data.viewName,
                        selIndex: 0,
                        langCd: paramObj.langCd,
                        frontPubYn: paramObj.frontPubYn,
                    });
                }
            },
            fetchSpecData: async function (param) {
                const {modelCd, modelName, modelTrim, tirmName, selIndex, langCd, frontPubYn} = param;
                const mockData = {
                    specList: [
                        {
                            itemNm: "전장 (mm)",
                            itemSortNo: 0,
                            itemTxt: "5,005",
                            tmplTitlName: "제원",
                        },
                        {
                            itemNm: "전폭 (mm)",
                            itemSortNo: 1,
                            itemTxt: "1,925",
                            tmplTitlName: "제원",
                        },
                        {
                            itemNm: "전장 (mm)",
                            itemSortNo: 2,
                            itemTxt: "5,005",
                            tmplTitlName: "제원",
                        },
                        {
                            itemNm: "내장",
                            itemSortNo: 3,
                            itemTxt: "· 8인치 TFT LCD 클러스터<br>\r\n· 전자식 변속 다이얼 (SBW)<br>\r\n· 제네시스 통합 컨트롤러<br>\r\n· 회생제동 컨트롤 패들쉬프트<br>\r\n· 하이패스 시스템<br>\r\n· 프레임리스 룸미러 (ECM)<br>\r\n· 알루미늄 내장재<br>\r\n· 터치타입 공조 패널<br>\r\n· 앰비언트 무드램프<br>\r\n· 앞좌석 LED 풋램프<br>\r\n· 메탈 도어스커프<br>\r\n· 투톤 가죽 스티어링 휠 (옵시디언 블랙 모노톤 선택 시 블랙 모노톤으로 적용)",
                            tmplTitlName: "기본 사양",
                        },
                        {
                            itemNm: "안전",
                            itemSortNo: 4,
                            itemTxt: "· 10 에어백 시스템 (앞좌석 어드밴스드, 운전석 무릎, 앞좌석 센터 사이드, 앞 & 뒤 사이드, 전복 대응 커튼)<br>\r\n· 급제동 경보기능<br>\r\n· 지능형 속도 제한 보조<br>\r\n· 차로 이탈방지 보조<br>\r\n· 진동경고 스티어링 휠<br>\r\n· 하이빔 보조<br>\r\n· 운전자 주의 경고<br>\r\n· 전방 충돌방지 보조 (차량, 보행자, 자전거 탑승자, 교차로 대향차)<br>\r\n· 후측방 충돌방지 보조<br>\r\n· 후방 교차 충돌방지 보조<br>\r\n· 후진 가이드 램프<br>\r\n· 안전 하차 보조<br>\r\n· 후석 승객 알림<br>\r\n· 다중 충돌방지 자동제동 시스템",
                            tmplTitlName: "기본 사양",
                        },
                        {
                            itemNm: "필수 선택 사양",
                            itemSortNo: 5,
                            itemTxt: "글로시 컬러 (유광, 8종 중 선택, 기본 사양)",
                            tmplTitlName: "패키지 & 옵션",
                        },
                    ],
                }
                const paramObj = {
                    modelCd: modelCd || 'JI3B',
                    modelName: modelName || 'Electrified G80',
                    modelTrim: `${modelCd}${modelTrim}` || 'JI3BA',
                    tirmName: tirmName || '전기모터 AWD',
                    selIndex: selIndex || 0,
                    langCd: langCd || 'ko-KR',
                    frontPubYn: frontPubYn || 'N'
                };
                const requestParam = new URLSearchParams(paramObj).toString();
                const url = `/wsvc/kr/api/v2/spec/data?${requestParam}`;
                let data;
                try {
                    const response = await fetch(url, this.fetchOption);
                    const json = await response.json();
                    if (json.code === 1) {
                        data = json.data.specList;
                        this.paintData(data);
                        this.specData = data;
                    }
                } catch (e) {
                    data = mockData.specList;
                    this.paintData(data);
                }
            },
            build: function () {
                const handleModalOpen = (obj) => {
                    const targetId = obj.dataset.layerTarget;
                    if (targetId === `#${this.obj[0].id}`) {
                        const targetModal = this.obj[0].parentNode.querySelector(targetId);
                        targetModal.style.display = 'block';
                        document.body.style.overflow = 'hidden';
                        setTimeout(() => {
                            this.modalWrapper.style.opacity = 1;
                            this.buildSwiper();
                            if (!this.specData) {
                                this.fetchSpecVehicleData();
                            }
                        }, 50);
                    }
                };

                const handleCloseModal = () => {
                    this.modalWrapper.style.opacity = 0;
                    this.obj[0].style.display = 'none';
                    document.body.style.overflow = '';
                };

                this.closeBtn.addEventListener('click', handleCloseModal);
                this.dimmArea.addEventListener('click', handleCloseModal);

                Array.from(this.openModalBtn).forEach((btn) => {
                    btn.addEventListener('click', () => handleModalOpen(btn));
                });

                // [웹접근성] 팝업 esc로 종료
                this.modalWrapper.addEventListener('keydown', function(e) {
                    if(e.key === 'Escape') {
                        handleCloseModal();
                    };
                });

                let activePanelIdx = 0;

                const handlePanelCollapse = (index) => {
                    const tabs = this.tabs.querySelectorAll('.cp-modal-with-spec__tab');
                    const panels = this.accordian.querySelectorAll('.cp-modal-with-spec__accordian-li');
                    tabs[activePanelIdx]?.classList.remove('active');
                    panels[activePanelIdx]?.classList.remove('active');
                    const tabHeight = this.tabs.offsetHeight;
                    if (index !== activePanelIdx) {
                        const panelTop = panels[index].offsetTop;
                        tabs[index].classList.add('active');
                        panels[index].classList.add('active');
                        // tbd...
                        // setTimeout(() => {
                        //     this.contentBody.scrollTo({
                        //         top: panelTop - tabHeight,
                        //         left: 0,
                        //         behavior: 'smooth'
                        //     })
                        // }, 1000);
                        activePanelIdx = index;
                    } else {
                        activePanelIdx = -1;
                    }
                }

                const handleClickTab = (e) => {
                    const tabIndex = e.target.dataset.tabIndex;
                    handlePanelCollapse(tabIndex);

                    //[웹접근성] 탭 클릭시 아코디언 / 탭 타이틀 aria-label 변경
                    this.obj.find('.cp-modal-with-spec__accordian-btn').each((idx, btn) => {
                        const btnText = $(btn).prev('.el-title').text();
                        if($(btn).parents('li').hasClass('active')) {
                            $(btn).attr('aria-label', btnText + ' : 클릭해서 닫기');
                        } else {
                            $(btn).attr('aria-label', btnText + ' : 클릭해서 열기');
                            $(btn).parents('li').removeAttr('aria-label');
                        }
                    });
                    const tabTit = this.obj.find('.cp-modal-with-spec__tab');

                    tabTit.each((idx, tit) => {
                        const titText = $(tit).text();
                        if($(tit).hasClass('active')) {
                            $(tit).attr('aria-label', titText + ' : 내용 열림') ;
                        } else {
                            $(tit).removeAttr('aria-label') ;
                        }
                    });
                }

                const handleClickAccordian = (e) => {
                    if (e.target.nodeName === 'BUTTON') {
                        const accorList = e.target.closest('.cp-modal-with-spec__accordian-li');
                        const accorTit = accorList.querySelector('.el-title').textContent;
                        const panelIndex = e.target.dataset.panelIndex;
                        handlePanelCollapse(panelIndex);

                        //[웹접근성] 아코디언 버튼 aria-label 동적 변경
                        const allButtons = this.obj[0].querySelectorAll('.cp-modal-with-spec__accordian-li button');
                        allButtons.forEach(button => {
                            const otherTit = button.closest('.cp-modal-with-spec__accordian-li').querySelector('.el-title');
                            if (button !== e.target) {
                                button.setAttribute('aria-label', otherTit.textContent + ' : 클릭해서 열기');
                            }
                        });
                        if (accorList.classList.contains('active')) {
                            e.target.setAttribute('aria-label', accorTit + ' : 클릭해서 닫기');
                        } else {
                            e.target.setAttribute('aria-label', accorTit + ' : 클릭해서 열기');
                        }
                    } else {
                        return;
                    }
                }

                this.tabs.addEventListener('click', handleClickTab);
                this.accordian.addEventListener('click', handleClickAccordian);

                // [웹접근성] tab keydown 이벤트 추가
                this.tabs.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.keyCode === 13) {
                        const tabIndex = e.target.dataset.tabIndex;
                        const event = new MouseEvent('click', {
                            bubbles: true,
                            cancelable: true,
                        });
                        e.target.dispatchEvent(event);
                    }
                });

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
                obj: '.cp-popup-spec .cp-modal-with-spec'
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
                    new win.g2.cpModalWithSpec.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));

