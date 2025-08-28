(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpCountingNumber = global.g2.cpCountingNumber || {};
    global.g2.cpCountingNumber.Component = factory();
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
                cpInner: '.cp-counting-number__inner',
                cpImg: '.cp-counting-number__img',
                cpVideo: '.cp-counting-number__video',
                cpVideoBox: '.cp-counting-number__video-box',
                cpVideoBtn: '.cp-counting-number__toggle-btn',
                cpValueNumber: '.cp-counting-number__txt-value-number',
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
                this.setActiveVideo();
                this.controlVideoProgressbar();
                this.buildControllerButton();
                this.resetValueNumber();
                this.build();
            },
            setElements: function () {
                this.cpRoot = this.obj[0];
                this.cpInner = this.obj[0].querySelector(this.opts.cpInner);
                this.cpImg = this.obj[0].querySelector(this.opts.cpImg);
                this.cpVideo = this.obj[0].querySelector(this.opts.cpVideo);
                this.cpVideoMo = this.obj[0].querySelector(`${this.opts.cpVideoBox}.is-mo`);
                this.cpVideoPc = this.obj[0].querySelector(`${this.opts.cpVideoBox}.is-pc`);
                this.cpVideoBtn = this.obj[0].querySelector(this.opts.cpVideoBtn);
                this.cpValueNumber = this.obj[0].querySelector(this.opts.cpValueNumber);
                this.activeVideo;
                this.isPlay = true;
                this.winWidth = window.innerWidth;
                this.winHeight = window.innerHeight;
                this.deviceType = this.setDeviceType();
                this.subNaviHeight = 0;
                this.dataNumber;
                this.dataNumberType;
                this.dataNumberTime;
                this.mediaTimeout;
                this.numberTimeout;

                //동영상 재생 버튼에 aria-label 설정
                Util.addVideoBtnLabel(this.obj[0]);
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
            resetVideoLoad: function() {
                const moVideo = this.cpVideoMo.querySelector('video');
                const pcVideo = this.cpVideoPc.querySelector('video');

                moVideo.setAttribute('preload', 'none');
                pcVideo.setAttribute('preload', 'none');

                moVideo.pause();
                pcVideo.pause();

                moVideo.currentTime = 0;
                pcVideo.currentTime = 0;

                this.activeVideo = (this.winWidth < 1024) ? moVideo : pcVideo;
                this.controlVideoProgressbar();

                this.cpVideo.classList.remove('play');
                this.isPlay = true;
                this.cpVideoBtn?.setAttribute('aria-label', "동영상 재생");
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
            initCountingNumber: function() {
                this.setActiveVideo();
                this.resetValueNumber();

                this.mediaTimeout = setTimeout(() => {
                    if (this.cpImg) {
                        this.cpImg.classList.add('active');
                    }
                    
                    if (this.cpVideo) {
                        this.cpVideo.classList.add('active');
                    }
                }, 400);

                this.numberTimeout = setTimeout(() => {
                    if (this.cpValueNumber) {
                        const handleObserver = (entries) => {
                            if (entries[0].isIntersecting) {
                                if (this.dataNumberType != "none") {
                                    this.initValueNumber();
                                }

                                intersectionObserver.disconnect();
                            }
                        }
                        
                        const intersectionObserver =  new IntersectionObserver(handleObserver, { threshold: [0, 0.5, 1] });
                        intersectionObserver.observe(this.cpValueNumber);
                    }
                }, 1600);
            },
            resetCountingNumber: function() {
                clearTimeout(this.mediaTimeout);
                clearTimeout(this.numberTimeout);

                this.resetValueNumber();

                if (this.cpImg) {
                    this.cpImg.classList.remove('active');
                }

                if (this.cpVideo) {
                    this.resetVideoLoad();
                    this.cpVideo.classList.remove('active');
                }
            },
            initValueNumber: function() {
                const numberWrapArr = Array.from(this.cpValueNumber.querySelectorAll(".value-number-wrap[data-number-value]"));
                const numberHeight = (numberWrapArr.length > 0) ? numberWrapArr[0].offsetHeight : 100;

                if (this.dataNumberType == "random") {
                    let randomNumberTime = parseFloat(this.dataNumberTime) * 1000;
                    randomNumberTime = ((randomNumberTime - 900) > 100) ? randomNumberTime - 900 : 100;

                    const shuffleArray = (array) => {
                        for (let i=0; i<array.length; i++) {
                            let j = Math.floor(Math.random() * (i + 1));
                            [array[i], array[j]] = [array[j], array[i]];
                        }

                        return array;
                    };

                    numberWrapArr.forEach((val, idx) => {
                        let numberArr = [1, 2, 3, 4, 5, 6, 7, 8, 9];
                        let numberHtml = "<li>0</li>";

                        shuffleArray(numberArr);

                        numberArr.forEach((val) => {
                            numberHtml += `<li>${val}</li>`;
                        });

                        val.querySelector("ul").innerHTML = numberHtml;
                    });

                    numberWrapArr.forEach((val, idx) => {
                        const dataNumberValue = parseInt(val.dataset.numberValue);
                        let reverseIdx = numberWrapArr.length - idx - 1;
                        let startTime;
                        let beforeTime = 0;
                        let endFlag = false;
                        let countingAnimationId;

                        const countingAnimation = (timestamp) => {
                            if (!startTime) {
                                startTime = timestamp + (reverseIdx * 300);
                            }
                            
                            let currentTime = timestamp - startTime;

                            if (currentTime > randomNumberTime + (idx * 800)) {
                                endFlag = true;
                            }

                            if ((currentTime - beforeTime > 150) || endFlag) {
                                let objList = val.querySelector("ul");
                                let objItems = objList.querySelectorAll("li");
                                let objClone = objItems[0].cloneNode(true);
                                let startTime2;
                                let yPosition = 0;
                                let countingPositionId;

                                objList.appendChild(objClone);
                                
                                if (endFlag) {
                                    objItems[objItems.length - 1].innerHTML = `${dataNumberValue}`;
                                    objList.style.transition = `transform ${1.2 + (idx * 0.3)}s`;
                                    objList.classList.add("finish");
                                }

                                const countingPosition = (timestamp2) => {
                                    if (!startTime2) {
                                        startTime2 = timestamp2;

                                        objItems[0].remove();
                                        objList.style.transform = 'translateY(0px)';
                                    }

                                    yPosition -= 10;
                                    objList.style.transform = `translateY(${yPosition}px)`;

                                    if (yPosition <= (numberHeight * -1)) {
                                        cancelAnimationFrame(countingPositionId);
                                        return;
                                    }

                                    countingPositionId = requestAnimationFrame(countingPosition);
                                }

                                requestAnimationFrame(countingPosition);

                                beforeTime = currentTime;
                            }

                            if (endFlag) {
                                cancelAnimationFrame(countingAnimationId);
                                return;
                            }

                            countingAnimationId = requestAnimationFrame(countingAnimation);
                        }

                        requestAnimationFrame(countingAnimation);
                    });
                } else {
                    const countingAnimation = (objArr) => {
                        const objReverseArr = [...objArr].reverse();
                        let numberTl = gsGsap.timeline();
                        let delay = 0;

                        numberTl.add("start");

                        objReverseArr.forEach((val, idx) => {
                            let reverseIdx = objReverseArr.length - idx - 1;

                            if (reverseIdx > 0) {
                                numberTl.to(
                                    val.querySelector("ul"),
                                    { y: ((reverseIdx * 10) * numberHeight * -1), ease: 'Power1.easeOut', duration: (reverseIdx * 0.8) },
                                    `start+=${delay}`
                                );

                                delay += 0.3;
                            }
                        });

                        objArr.forEach((val, idx) => {
                            const dataNumberValue = parseInt(val.dataset.numberValue);

                            numberTl.to(
                                val.querySelector("ul"),
                                { y: ((idx * 10 + dataNumberValue) * numberHeight * -1), ease: 'Power1.easeOut', duration: ((idx + 1) * 0.7) },
                                `start+=${delay}`
                            );

                            delay += 0.4;
                        });
                    }

                    numberWrapArr.forEach((val, idx) => {
                        let numberHtml = "";

                        for (let j=0; j<=idx; j++) {
                            for (let i=0; i<10; i++) {
                                numberHtml += `<li>${i}</li>`;
                            }
                        }

                        val.querySelector("ul").innerHTML = numberHtml;
                    });

                    if (numberWrapArr.length > 0) {
                        countingAnimation(numberWrapArr);
                    }
                }
            },
            resetValueNumber: function() {
                if (this.cpValueNumber) {
                    this.dataNumber = (this.cpValueNumber.dataset.number != undefined) ? this.cpValueNumber.dataset.number : "0";
                    this.dataNumberType = (this.cpValueNumber.dataset.numberType != undefined) ? this.cpValueNumber.dataset.numberType : "normal";
                    this.dataNumberTime = (this.cpValueNumber.dataset.numberTime != undefined) ? this.cpValueNumber.dataset.numberTime : "1";

                    const numberObj = this.cpValueNumber;
                    const numberArr = (this.dataNumber) ? [...this.dataNumber] : [];
                    let numberHtml = "";

                    numberObj.innerHTML = "";

                    numberArr.forEach((val, idx) => {
                        let numberWrapHtml = document.createElement("div");
                        numberWrapHtml.classList.add("value-number-wrap");
                        numberHtml = document.createElement("ul");

                        if (!isNaN(val)) {
                            numberHtml.innerHTML += `<li>${this.dataNumberType == "none" ? val : 0}</li>`;
                            numberWrapHtml.dataset.numberValue = val;
                        } else {
                            numberHtml.innerHTML += `<li>${val}</li>`;
                        }

                        numberWrapHtml.appendChild(numberHtml);
                        numberObj.appendChild(numberWrapHtml);
                    });
                }
            },
            build: function () {
                const _this = this;
                let tl = gsGsap.timeline({ paused: true });
                let initFlag = true;

                if (this.cpInner) {
                    const handleObserver = (entries) => {
                        if (entries[0].isIntersecting) {
                            initFlag = false;
                            this.initCountingNumber();

                            intersectionObserver.disconnect();
                        }
                    }
                    
                    const intersectionObserver =  new IntersectionObserver(handleObserver, { threshold: [0.1, 0.9] });
                    intersectionObserver.observe(this.cpInner);
                }

                const countingSt = ScrollTrigger.create({
                    trigger: this.cpInner,
                    pin: true,
                    scrub: true,
                    anticipatePin: 1,
                    start: () => `top+=10 bottom`,
                    end: () => `top+=10 bottom`,
                    animation: tl,
                    invalidateOnRefresh: true,
                    //markers: true,
                    onEnter: function() {
                        //console.log("onEnter");

                        if (!initFlag) {
                            _this.initCountingNumber();
                        }
                    },
                    onLeave: function() {
                        //console.log("onLeave");
                    },
                    onEnterBack: function() {
                        //console.log("onEnterBack");
                    },
                    onLeaveBack() {
                        //console.log("onLeaveBack");

                        if (!initFlag) {
                            _this.resetCountingNumber();
                        }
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
                obj: '.cp-counting-number'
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
                    new win.g2.cpCountingNumber.Component(this.obj.eq(i));
                }
            }
        };
        
        return new Component();
    })();
    
    return Component;
}));
