(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpExteriorDesign360V5 = global.g2.cpExteriorDesign360V5 || {};
    global.g2.cpExteriorDesign360V5.Component = factory();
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
                inner: '.cp-exterior-design-360-v5__inner',
                canvas: '.cp-exterior-design-360-v5__canvas',
                imgRequest: '.cp-exterior-design-360-v5__request',
                title: '.cm-section-title',
                titleText: '.cm-section-title__title',
                description: '.cp-exterior-design-360-v5__description',
                frameImg: '.cp-exterior-design-360-v5__request-img',
                canvasAlt: '.sr-only',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                this.setElements();
                this.setHeaderheight();
                this.setInitValues();
                this.initFrames();
                this.setFrameIndexList();

                this.buildMobile();
                this.buildPc();
                this.bindEvents(true);
            },
            setElements : function () {
                this.inner = this.obj[0].querySelector(`${this.opts.inner}.section-pc`);
                this.innerMobile = this.obj[0].querySelector(`${this.opts.inner}.section-mobile`);

                this.title = this.inner.querySelector(this.opts.title);
                this.titleMobile = this.innerMobile.querySelector(this.opts.title);
                this.titleText = this.title.querySelector(this.opts.titleText).innerText;
                this.titleTextMobile = this.titleMobile.querySelector(this.opts.titleText).innerText;
                this.descriptionList = this.inner.querySelectorAll(this.opts.description);
                this.descriptionListMobile = this.innerMobile.querySelectorAll(this.opts.description);
                this.descListLength = this.descriptionList?.length;
                this.descListLengthMobile = this.descriptionListMobile?.length;

                this.canvas = this.inner.querySelector(`${this.opts.canvas}.canvas-pc`);
                this.canvasMobile = this.innerMobile.querySelector(`${this.opts.canvas}.canvas-mobile`);

                this.request =  this.inner.querySelector(this.opts.imgRequest);
                this.requestMobile =  this.innerMobile.querySelector(this.opts.imgRequest);
                this.canvasAlt =  this.request.querySelector(this.opts.canvasAlt);
                this.canvasAltMobile =  this.requestMobile.querySelector(this.opts.canvasAlt);

                this.imgDataSet = this.request.dataset;
                this.imgDataSetMobile = this.requestMobile.dataset;
                
                this.headerHeight;
                this.imageSize = Util.winSize().w > 1023 ? 'large' : 'small';
                
                // { pc, mobile }
                this.exteriorType = {}; // A or B
                this.frameSize = {}; // number
                this.isScrollSnap = {}; // boolean
                this.isExpandDuration = {}; // boolean
                this.frameIndexList = {}; // number[]
                this.progress = { pc: 0, mobile: 0 }; // number
                this.frameIndex = { pc: 0, mobile: 0 }; // number
                this.descriptionInterval = { appear: {}, disappear: {} }
                this.descriptionIntervalMobile = { appear: {}, disappear: {} }

                this.prevSetIndex = undefined;
                this.interval;

                this.deviceType;

                // 시퀀스 이미지 변수
                this.frameMobile = [];
                this.frame = [];

                this.frameImagesPc = {
                    dirPath: '',
                    fileNameList: [],
                    extension: '',
                };
                this.frameImagesMo = {
                    dirPath: '',
                    fileNameList: [],
                    extension: '',
                };

                // timeline
                this.masterMo = gsGsap.timeline();
                this.timelineListMo = [];
                this.masterPc = gsGsap.timeline();
                this.timelineListPc = [];
    
            },
            setHeaderheight: function () { 
                this.headerHeight = document.querySelector('.site-navi-bar__sub')?.offsetHeight 
                    || document.querySelector('.site-navi-bar__main')?.offsetHeight || 52;
            },
            setInitValues: function () {
                this.exteriorType = {
                    pc: this.inner.dataset.exteriorType, 
                    mobile: this.innerMobile.dataset.exteriorType,
                };
                this.frameSize = {
                    pc: this.imgDataSet.fileMax, 
                    mobile: this.imgDataSetMobile.fileMaxMobile,
                };
                this.isScrollSnap = {
                    pc: this.inner.classList.contains('scroll-snap'), 
                    mobile: this.innerMobile.classList.contains('scroll-snap'),
                };
                this.isExpandDuration = {
                    pc: this.inner.classList.contains('expand-duration'), 
                    mobile: this.innerMobile.classList.contains('expand-duration'),
                }
                if (this.isScrollSnap.pc) {
                    Array.from(this.descriptionList).forEach((description) => {
                        const { appearIndex, disappearIndex } = description.dataset;
                        this.descriptionInterval.appear[appearIndex] = description;
                        this.descriptionInterval.disappear[disappearIndex] = description;
                    })
                }
                if (this.isScrollSnap.mobile) {
                    Array.from(this.descriptionListMobile).forEach((description) => {
                        const { appearIndex, disappearIndex } = description.dataset;
                        this.descriptionIntervalMobile.appear[appearIndex] = description;
                        this.descriptionIntervalMobile.disappear[disappearIndex] = description;
                    })
                }
            },
            setCanvasSize : function () {
                if (this.exteriorType.pc === 'A') {
                    this.context = this.canvas.getContext("2d");
                }
                if (this.exteriorType.mobile === 'A') {
                    this.contextMobile = this.canvasMobile.getContext("2d");
                }
            },
            preloadImages : function (isMobile, dirPath, fileName, extension) {
                const img = new Image();
                img.src = `${dirPath}/${fileName}.${extension}`;
                if (isMobile === true) {
                    this.frameMobile.push(img);
                } else {
                    this.frame.push(img);
                }
            },
            initFrames : function () {
                this.setCanvasSize();
                const { pc: pcType, mobile: moType } = this.exteriorType;
                const {dirPath, fileName, extension} = this.imgDataSet;
                const {dirPathMobile, fileNameMobile, extensionMobile} = this.imgDataSetMobile;
               
                this.frameImagesMo.dirPath = dirPathMobile;
                this.frameImagesMo.extension = extensionMobile;
                this.frameImagesPc.dirPath = dirPath;
                this.frameImagesPc.extension = extension;

                const matchMedia = gsGsap.matchMedia();
                for(let i = 0; i < this.frameSize.mobile; i++) {
                    // this.frameImagesMo.fileNameList.push(`${fileNameMobile}-frame-${i}-small`);
                    this.frameImagesMo.fileNameList.push(`${fileNameMobile}-frame${String(i).padStart(3, '0')}-small`);
                }
                if (moType === 'A') {
                    this.imgMobile = new Image();
                    this.imgMobile.src = `${this.frameImagesMo.dirPath}/${this.frameImagesMo.fileNameList[0]}.${this.frameImagesMo.extension}`;
                    this.imgMobile.addEventListener("load", () => this.updateFrames());

                    matchMedia.add('(max-width: 1023px)', () => {
                        if (this.frameMobile.length === 0) {
                            const { dirPath, fileNameList, extension } = this.frameImagesMo;
                            fileNameList.forEach((fileName) => {
                                this.preloadImages(true, dirPath, fileName, extension);
                            });
                        }
                    })
                }

                for(let i = 0; i < this.frameSize.pc; i++) {
                    // this.frameImagesPc.fileNameList.push(`${fileName}-frame-${i}-large`);
                    this.frameImagesPc.fileNameList.push(`${fileName}-frame${String(i).padStart(3, '0')}-large`);
                }
                if (pcType === 'A') {
                    this.img = new Image();
                    this.img.src = `${this.frameImagesPc.dirPath}/${this.frameImagesPc.fileNameList[0]}.${this.frameImagesPc.extension}`;
                    this.img.addEventListener("load", () => this.updateFrames());

                    matchMedia.add('(min-width: 1023px)', () => {
                        if (this.frame.length === 0) {
                            const { dirPath, fileNameList, extension } = this.frameImagesPc;
                            fileNameList.forEach((fileName) => {
                                this.preloadImages(false, dirPath, fileName, extension);
                            });
                        }
                    })
                }
            },
            createImage: function (isMobile, frameIndex, alt) {
                const parentArea = isMobile ? this.requestMobile : this.request;
                const { dirPath, fileNameList, extension } = isMobile ? this.frameImagesMo : this.frameImagesPc;
                const img = document.createElement('img');
                img.classList.add('cp-exterior-design-360-v5__request-img');
                img.src = `${dirPath}/${fileNameList[frameIndex]}.${extension}`;
                img.alt = alt; 
                parentArea.append(img);
                return img;
            },
            setFrameIndexList: function () {
                const frameIndexPc = [];
                const frameIndexMobile = [];
                if (this.exteriorType.pc === 'B') {
                    this.canvasAlt.setAttribute('aria-hidden', true);
                    const img = this.createImage(false, 0, this.titleText);
                    img.style.opacity = 1;
                }
                if (this.exteriorType.mobile === 'B') {
                    this.canvasAltMobile.setAttribute('aria-hidden', true);
                    const img = this.createImage(true, 0, this.titleTextMobile);
                    img.style.opacity = 1;
                }
                Array.from(this.descriptionList).forEach((description) => {
                    if (this.exteriorType.pc === 'A') {
                        const frameIndex = description.dataset.endFrame;
                        frameIndexPc.push(frameIndex);
                    }
                    if (this.exteriorType.pc === 'B') {
                        const frameIndex = description.dataset.frameIndex;
                        const frameAlt = description.dataset.frameAlt;
                        this.createImage(false, frameIndex, frameAlt);
                    }
                });
                Array.from(this.descriptionListMobile).forEach((description) => {
                    if (this.exteriorType.mobile === 'A') {
                        const frameIndex = description.dataset.endFrame;
                        frameIndexMobile.push(frameIndex);
                    }
                    if (this.exteriorType.mobile === 'B') {
                        const frameIndex = description.dataset.frameIndex;
                        const frameAlt = description.dataset.frameAlt;
                        this.createImage(true, frameIndex, frameAlt);
                    }
                })
                this.frameIndexList = {
                    pc: [...frameIndexPc], 
                    mobile: [...frameIndexMobile],
                };
            },
            // [end of init setting]----------------------------------------------------------------

            updateIndex: function (index, direction, isMobile) {
                if (this.prevSetIndex === undefined || this.prevSetIndex !== index) {
                    this.prevSetIndex = index;
                    this.animateFrames(index, direction, isMobile);
                }
            },
            
            animateFrames: function (i, direction, isMobile) {
                const isMobileIdx = isMobile ? 'mobile' : 'pc';
                let intervalTime = 20;
                if ((isMobile && this.isExpandDuration.mobile) || (!isMobile && this.isExpandDuration.pc)) {
                    intervalTime = 45;
                }
                if (this.interval) {
                    clearInterval(this.interval);
                }
                let endFrameIndex;
                if (this.frameIndexList[isMobileIdx] && this.frameIndexList[isMobileIdx][i]) {
                    endFrameIndex = this.frameIndexList[isMobileIdx][i];
                }
                if (direction < 0 && i === -1) {
                    endFrameIndex = 0;
                }
                if (isNaN(endFrameIndex)) return;
                this.interval = setInterval(() => {
                    if (isMobile === true) {
                        const { startFrame, endFrame } = this.titleMobile.dataset;
                        requestAnimationFrame(() => {
                            this.imgMobile = this.frameMobile[this.frameIndex.mobile];
                            this.updateFrames();
                        });
                        if (direction > 0) {
                            if (this.frameIndex.mobile === Number(startFrame)) {
                                this.displayText(this.titleMobile, true);
                            }
                            if (this.frameIndex.mobile === Number(endFrame)) {
                                this.displayText(this.titleMobile, false, true);
                            }
                            if (this.descriptionIntervalMobile.appear[this.frameIndex.mobile]) {
                                this.displayText(this.descriptionIntervalMobile.appear[this.frameIndex.mobile], true);
                            }
                            if (this.descriptionIntervalMobile.disappear[this.frameIndex.mobile]) {
                                const description = this.descriptionIntervalMobile.disappear[this.frameIndex.mobile];
                                const position = description.dataset.positionIndex;
                                const isUp = (position === 0 || position === 1) ? true : false;
                                this.displayText(description, false, isUp);
                            }
                            if (this.frameIndex.mobile + 1 > Number(endFrameIndex)) {
                                clearInterval(this.interval);
                                return;
                            } else {
                                this.frameIndex.mobile += 1;
                            }
                        } else {
                            if (this.frameIndex.mobile === Number(startFrame)) {
                                this.displayText(this.titleMobile, false, true);
                            }
                            if (this.frameIndex.mobile === Number(endFrame)) {
                                this.displayText(this.titleMobile, true);
                            }
                            if (this.descriptionIntervalMobile.appear[this.frameIndex.mobile]) {
                                const description = this.descriptionIntervalMobile.appear[this.frameIndex.mobile];
                                const position = description.dataset.positionIndex;
                                const isUp = (position === 0 || position === 1) ? false : true;
                                this.displayText(description, false, isUp);
                            }
                            if (this.descriptionIntervalMobile.disappear[this.frameIndex.mobile]) {
                                this.displayText(this.descriptionIntervalMobile.disappear[this.frameIndex.mobile], true);
                            }
                            if (i >= 0) {
                                if (this.frameIndex.mobile - 1 < Number(endFrameIndex)) {
                                    clearInterval(this.interval);
                                    return;
                                } else {
                                    this.frameIndex.mobile -= 1;
                                }
                            } else {
                                if (this.frameIndex.mobile - 1 < 0) {
                                    clearInterval(this.interval);
                                    return;
                                } else {
                                    this.frameIndex.mobile -= 1;
                                }
                            }
                        }
                    } else {
                        const { startFrame, endFrame } = this.title.dataset;
                        requestAnimationFrame(() => {
                            this.img = this.frame[this.frameIndex.pc];
                            this.updateFrames();
                        });
                        if (direction > 0) {
                            if (this.frameIndex.pc === Number(startFrame)) {
                                this.displayText(this.title, true);
                            }
                            if (this.frameIndex.pc === Number(endFrame)) {
                                this.displayText(this.title, false, true);
                            }
                            if (this.descriptionInterval.appear[this.frameIndex.pc]) {
                                this.displayText(this.descriptionInterval.appear[this.frameIndex.pc], true);
                            }
                            if (this.descriptionInterval.disappear[this.frameIndex.pc]) {
                                const description = this.descriptionInterval.disappear[this.frameIndex.pc];
                                const position = description.dataset.positionIndex;
                                const isUp = (position === 0 || position === 1) ? true : false;
                                this.displayText(description, false, isUp);
                            }
                            if (this.frameIndex.pc + 1 > Number(endFrameIndex)) {
                                clearInterval(this.interval);
                                return;
                            } else {
                                this.frameIndex.pc += 1;
                            }
                        } else {
                            if (this.frameIndex.pc === Number(startFrame)) {
                                this.displayText(this.title, false, true);
                            }
                            if (this.frameIndex.pc === Number(endFrame)) {
                                this.displayText(this.title, true);
                            }
                            if (this.descriptionInterval.appear[this.frameIndex.pc]) {
                                const description = this.descriptionInterval.appear[this.frameIndex.pc];
                                const position = description.dataset.positionIndex;
                                const isUp = (position === 0 || position === 1) ? false : true;
                                this.displayText(description, false, isUp);
                            }
                            if (this.descriptionInterval.disappear[this.frameIndex.pc]) {
                                this.displayText(this.descriptionInterval.disappear[this.frameIndex.pc], true);
                            }
                            if (i >= 0) {
                                if (this.frameIndex.pc - 1 < Number(endFrameIndex)) {
                                    clearInterval(this.interval);
                                    return;
                                } else {
                                    this.frameIndex.pc -= 1;
                                }
                            } else {
                                if (this.frameIndex.pc - 1 < 0) {
                                    clearInterval(this.interval);
                                    return;
                                } else {
                                    this.frameIndex.pc -= 1;
                                }
                            }
                        }
                    }
                }, intervalTime);
            },
            displayText: function (obj, isShow, isUp) {
                if(isShow) {
                    obj.style.opacity = 1;
                    obj.style.transform = 'translateY(0px)';
                    obj.setAttribute('aria-hidden', false);
                    obj.setAttribute('tabindex', 0);
                } else {
                    obj.style.opacity = 0;
                    obj.setAttribute('aria-hidden', true);
                    obj.setAttribute('tabindex', -1);
                    if (isUp) {
                        obj.style.transform = 'translateY(-50px)';
                    } else {
                        obj.style.transform = 'translateY(50px)';
                    }
                }
            },
            titleAnimationMobile: function (progress, index) {
                const frameSize = this.frameSize.mobile;
                const { startFrame, endFrame } = this.titleMobile.dataset;
                if (Math.ceil(progress * frameSize) >= startFrame && Math.ceil(progress * frameSize) <= endFrame) {
                    this.displayText(this.titleMobile, true);
                } else {
                    this.displayText(this.titleMobile, false, true);
                }
                if (this.isScrollSnap.mobile) {
                    // Array.from(this.descriptionListMobile).forEach((description, i) => {
                    //     if (i === index) {
                    //         this.displayText(description, true);
                    //     } else if (i < index) {
                    //         this.displayText(description, false, true);
                    //     } else {
                    //         this.displayText(description, false, false);
                    //     }
                    // });
                } else {
                    Array.from(this.descriptionListMobile).forEach((description, i) => {
                        // const startFrameIndex = description.dataset.startFrame;
                        // const endFrameIndex = description.dataset.endFrame;
                        // if (startFrameIndex < Math.ceil(progress * frameSize) - 3 && endFrameIndex >= Math.ceil(progress * frameSize) - 3) {
                        //     this.displayText(description, true);
                        // } else {
                        //     this.displayText(description, false, false);
                        // }
                        const appearFrameIndex = description.dataset.appearIndex;
                        const disappearFrameIndex = description.dataset.disappearIndex;
                        if (appearFrameIndex <= Math.ceil(progress * frameSize) && disappearFrameIndex >= Math.ceil(progress * frameSize)) {
                            this.displayText(description, true);
                        } else {
                            this.displayText(description, false, false);
                        }
                    });
                }
            },
            titleAnimationPc: function (progress, index) {
                const frameSize = this.frameSize.pc;
                const { startFrame, endFrame } = this.title.dataset;
                if (Math.ceil(progress * frameSize) >= startFrame && Math.ceil(progress * frameSize) <= endFrame) {
                    this.displayText(this.title, true);
                } else {
                    this.displayText(this.title, false, true);
                }
                if (this.isScrollSnap.pc) {
                    // Array.from(this.descriptionList).forEach((description, i) => {
                    //     if (i === index) {
                    //         this.displayText(description, true);
                    //     } else if (i < index) {
                    //         this.displayText(description, false, true);
                    //     } else {
                    //         this.displayText(description, false, false);
                    //     }
                    // });
                } else {
                    Array.from(this.descriptionList).forEach((description, i) => {
                        // const startFrameIndex = i === 0 ? 0 : this.descriptionList[i - 1].dataset.endFrame;
                        // const endFrameIndex = description.dataset.endFrame;
                        // if (startFrameIndex < Math.ceil(progress * frameSize) - 3 && endFrameIndex >= Math.ceil(progress * frameSize) - 3) {
                        //     this.displayText(description, true);
                        // } else {
                        //     this.displayText(description, false, false);
                        // }
                        const appearFrameIndex = description.dataset.appearIndex;
                        const disappearFrameIndex = description.dataset.disappearIndex;
                        if (appearFrameIndex < Math.ceil(progress * frameSize) - 3 && disappearFrameIndex >= Math.ceil(progress * frameSize) - 3) {
                            this.displayText(description, true);
                        } else {
                            this.displayText(description, false, false);
                        }
                    });
                }
            },
            // [end of handle animations]-----------------------------------------------------------
            
            setTimeline: function (isMobile) {
                if (isMobile && (!this.descriptionListMobile || this.descListLengthMobile === 0)) return;
                if (!isMobile && (!this.descriptionList || this.descListLength === 0)) return;

                let frameImgs;
                let title;
                let descriptionList;
                let isScrollSnap;
                if (isMobile) {
                    frameImgs = this.requestMobile.querySelectorAll(this.opts.frameImg);
                    title = this.titleMobile;
                    descriptionList = this.descriptionListMobile;
                    isScrollSnap = this.isScrollSnap.mobile;
                } else {
                    frameImgs = this.request.querySelectorAll(this.opts.frameImg);
                    title = this.title;
                    descriptionList = this.descriptionList;
                    isScrollSnap = this.isScrollSnap.pc;
                }

                for(let i = 0; i < descriptionList.length; i++) {
                    const tl = gsGsap.timeline();
                    const { translateX, positionIndex } = descriptionList[i].dataset;
                    let prevPositionIndex = 0;
                    let prevText;
                    if (i > 0) {
                        prevText = descriptionList[i - 1];
                        prevPositionIndex = prevText.dataset.positionIndex;
                    } else {
                        prevText = title;
                    }
                    if (i === 0) {
                        tl.set(title, {
                            y: 0,
                        }).set(frameImgs[0], {
                            opacity: 1,
                        }, '<').to(title, {
                            y: isMobile ? -300 : -400,
                            duration: 0.3,
                            delay: isScrollSnap ? 0 : 0.2,
                        })
                    }
                    tl.set(frameImgs[i], {
                        opacity: 1,
                    }).set(descriptionList[i], {
                        yPercent: positionIndex === '0' || positionIndex === '1' ? -100 : 100,
                    }).set(prevText, {
                        yPercent: 0,
                        opacity: 1,
                    }).to(frameImgs[i], {
                        opacity: 0,
                        duration: 0.2,
                        delay: isScrollSnap ? 0 : 0.2,
                    }).to(prevText, {
                        yPercent: prevPositionIndex === '0' || prevPositionIndex === '1' ? -100 : 100,
                        opacity: 0,
                        duration: 0.2,
                    }, '<').to(frameImgs[i + 1], {
                        opacity: 1,
                        xPercent: translateX,
                        duration: 0.25,
                    }, '-=0.05').to(descriptionList[i], {
                        opacity: 1,
                        duration: 0.3,
                        ease: 'none',
                    }, '<').to(descriptionList[i], {
                        yPercent: 0,
                        duration: 0.4,
                        ease: 'none',
                    }, '-=0.4')
                    if (isScrollSnap) {
                        tl.pause();
                        if (isMobile) {
                            this.timelineListMo.push(tl);
                        } else {
                            this.timelineListPc.push(tl);
                        }
                    } else {
                        tl.to({}, {delay: 0.2})
                        if (isMobile) {
                            this.masterMo.add(tl);
                        } else {
                            this.masterPc.add(tl);
                        }
                    }
                }
            },
            handleHiddenDiscription: function (isMobile) {
                if (isMobile && (!this.descriptionListMobile || this.descListLengthMobile === 0)) return;
                if (!isMobile && (!this.descriptionList || this.descListLength === 0)) return;

                let descriptionList;
                if (isMobile) {
                    descriptionList = this.descriptionListMobile;
                } else {
                    descriptionList = this.descriptionList;
                }

                const handleObserver = (entries) => {
                    if (entries[0].isIntersecting) {
                        console.log(entries[0])
                    }
                }
                const videoObserver =  new IntersectionObserver(handleObserver, { threshold: [0, 1] });
                if (isMobile) {
                    videoObserver.observe(this.innerMobile);
                } else {
                    videoObserver.observe(this.inner);
                }
            },
            descriptionAnimation: function (index, isMobile) {
                if (isMobile && (!this.descriptionListMobile || this.descListLengthMobile === 0)) return;
                if (!isMobile && (!this.descriptionList || this.descListLength === 0)) return;

                let descriptionList;
                if (isMobile) {
                    descriptionList = this.descriptionListMobile;
                } else {
                    descriptionList = this.descriptionList;
                }

                Array.from(descriptionList).forEach((description, i) => {
                    if (i === index - 1) {
                        clearTimeout(this.timeout);
                        this.timeout = setTimeout(() => {
                            description.style.opacity = 1;
                            description.style.transform = 'translateY(0px)';
                            description.setAttribute('aria-hidden', false);
                            description.setAttribute('tabindex', 0);
                        }, 200);
                    } else {
                        description.removeAttribute('style');
                        description.setAttribute('aria-hidden', true);
                        description.setAttribute('tabindex', -1);
                    }
                });
            },
            buildMobile: function () {
                const matchMedia = gsGsap.matchMedia();
                let totalScrollH;
                const basicHeight = 812;
                if (this.isScrollSnap.mobile) {
                    totalScrollH = basicHeight * this.descListLengthMobile * 1.2;
                } else {
                    totalScrollH = this.isExpandDuration.mobile ? basicHeight * 8 : basicHeight * 4;
                }

                if (this.exteriorType.mobile === 'A') {
                    this.build360FramesMo(matchMedia, totalScrollH);
                    return;
                }
                if (this.exteriorType.mobile === 'B') {
                    this.setTimeline(true);
                    this.buildImageFrameMo(matchMedia, totalScrollH);
                    return;
                }
            },
            buildPc: function () {
                const matchMedia = gsGsap.matchMedia();
                let totalScrollH;
                const basicHeight = 1080;
                if (this.isScrollSnap.pc) {
                    totalScrollH = basicHeight * (this.descListLength - 1) * 3;
                } else {
                    totalScrollH = this.isExpandDuration.pc ? basicHeight * 7 : basicHeight * 3.5;
                }
                if (this.exteriorType.pc === 'A') {
                    this.build360FramesPc(matchMedia, totalScrollH);
                    return;
                }
                if (this.exteriorType.pc === 'B') {
                    this.setTimeline(false);
                    this.buildImageFramePc(matchMedia, totalScrollH);
                    return;
                }
            },
            buildImageFrameMo: function (matchMedia, totalScrollH) {
               if (this.isScrollSnap.mobile) {
                    const displayAnimation = (index, direction) => {
                        if (direction === 1) {
                            if (index >= 0) {
                                this.timelineListMo[index].restart();
                            }
                        } else {
                            if (index < this.descListLengthMobile - 1) {
                                this.timelineListMo[index + 1].reverse();
                            }
                        }
                    }
            
                    let prevSetIndex = undefined;
                    const updateIndex = (index, direction) => {
                        if (prevSetIndex === undefined || prevSetIndex !== index) {
                            prevSetIndex = index;
                            displayAnimation(index, direction);
                        }
                    }

                    matchMedia.add("(max-width: 1023px)", () => {
                        if (this.stPc) {
                            this.stPc?.kill();
                            this.stPc = undefined;
                            this.inner.removeAttribute('style');
                        }
                        if (!this.stMobile) {
                            this.stMobile = ScrollTrigger.create({
                                id: 'stMobile',
                                trigger: this.innerMobile,
                                pin: true,
                                scrub: true,
                                // anticipatePin: 1,
                                start: () => `top top+=${this.headerHeight}`,
                                end: () => `+=${totalScrollH}`,
                                invalidateOnRefresh: true,
                                snap: {
                                    snapTo: 1 / this.descListLengthMobile,
                                    duration: 0.5,
                                    ease: 'power2.inOut',
                                    delay: 0,
                                },
                                onUpdate: (self) => {
                                    if (self.isActive) {
                                        const direction = self.direction;
                                        let index = Math.round(self.progress * this.descListLengthMobile);
                                        updateIndex(index - 1, direction);
                                        // this.descriptionAnimation(index, true);
                                    }
                                },
                                onLeaveBack: () => {
                                    Array.from(this.descriptionListMobile).forEach((description) => description.removeAttribute('style'))
                                },
                                // onLeave: () => {
                                //     Array.from(this.descriptionListMobile).forEach((description) => description.removeAttribute('style'))
                                // }
                            });
                        } else {
                            this.stMobile.refresh();
                        }
                    });
                } else {
                    matchMedia.add("(max-width: 1023px)", () => {
                        this.stPc?.disable();
                        if (!this.stMobile) {
                            this.stMobile = ScrollTrigger.create({
                                id: 'stMobile',
                                trigger: this.innerMobile,
                                pin: true,
                                scrub: true,
                                // anticipatePin: 1,
                                start: () => `top top+=${this.headerHeight}`,
                                end: () => `+=${totalScrollH}`,
                                invalidateOnRefresh: true,
                                animation: this.masterMo,
                            })
                        } else {
                            this.stMobile.enable();
                        }
                    })
                }
            },
            buildImageFramePc: function (matchMedia, totalScrollH) {
                if (this.isScrollSnap.pc) {
                    const displayAnimation = (index, direction) => {
                        if (direction === 1) {
                            if (index >= 0) {
                                this.timelineListPc[index].restart();
                            }
                        } else {
                            if (index < this.descListLength - 1) {
                                this.timelineListPc[index + 1].reverse();
                            }
                        }
                    }
            
                    let prevSetIndex = undefined;
                    const updateIndex = (index, direction) => {
                        if (prevSetIndex === undefined || prevSetIndex !== index) {
                            prevSetIndex = index;
                            displayAnimation(index, direction);
                        }
                    }

                    matchMedia.add("(min-width: 1023px)", () => {
                        if (this.stMobile) {
                            this.stMobile.kill();
                            this.stMobile = undefined;
                            this.innerMobile.removeAttribute('style');
                        }
                        if (!this.stPc) {
                            this.stPc = ScrollTrigger.create({
                                id: 'stPC',
                                trigger: this.inner,
                                pin: true,
                                scrub: true,
                                // anticipatePin: 1,
                                start: () => `top top+=${this.headerHeight}`,
                                end: () => `+=${totalScrollH}`,
                                invalidateOnRefresh: true,
                                snap: {
                                    snapTo: 1 / this.descListLength,
                                    duration: 0.5,
                                    ease: 'power2.inOut',
                                    delay: 0,
                                },
                                onUpdate: (self) => {
                                    if (self.isActive) {
                                        const direction = self.direction;
                                        let index = Math.round(self.progress * this.descListLength);
                                        updateIndex(index - 1, direction);
                                        // this.descriptionAnimation(index, false);
                                    }
                                },
                                onLeaveBack: () => {
                                    Array.from(this.descriptionList).forEach((description) => description.removeAttribute('style'))
                                },
                                // onLeave: () => {
                                //     Array.from(this.descriptionList).forEach((description) => description.removeAttribute('style'))
                                // }
                            });
                        } else {
                            this.stPc.refresh();
                        }
                    });
                } else {
                    matchMedia.add("(min-width: 1023px)", () => {
                        this.stMobile?.disable();
                        if (!this.stPc) {
                            this.stPc = ScrollTrigger.create({
                                id: 'stPc',
                                trigger: this.inner,
                                pin: true,
                                scrub: true,
                                // anticipatePin: 1,
                                start: () => `top top+=${this.headerHeight}`,
                                end: () => `+=${totalScrollH}`,
                                invalidateOnRefresh: true,
                                animation: this.masterPc,
                            })
                        } else {
                            this.stPc.enable();
                        }
                    })
                }
            },
            build360FramesMo : function (matchMedia, totalScrollH) {
                if (this.isScrollSnap.mobile) {
                    matchMedia.add("(max-width: 1023px)", () => {
                        if (this.stPc) {
                            this.stPc?.kill();
                            this.stPc = undefined;
                            this.inner.removeAttribute('style');
                        }
                        if (!this.stMobile) {
                            this.stMobile = ScrollTrigger.create({
                                id: 'stMobile',
                                trigger: this.innerMobile,
                                pin: true,
                                scrub: true,
                                // anticipatePin: 1,
                                start: () => `top top+=${this.headerHeight}`,
                                end: () => `+=${totalScrollH}`,
                                invalidateOnRefresh: true,
                                snap: {
                                    snapTo: 1 / this.descListLengthMobile,
                                    duration: 0.5,
                                    ease: 'power2.inOut',
                                    delay: 0,
                                },
                                onUpdate: (self) => {
                                    if (self.isActive) {
                                        const direction = self.direction;
                                        let index = Math.round(self.progress * this.descListLengthMobile);
                                        this.progress.mobile = self.progress;
                                        // this.titleAnimationMobile(self.progress, index - 1, direction);
                                        this.updateIndex(index - 1, direction, true);
                                    }
                                }
                            });
                        } else {
                            this.stMobile.refresh();
                        }
                    });

                } else {
                    matchMedia.add("(max-width: 1023px)", () => {
                        this.stPc?.disable();
                        if (!this.stMobile) {
                            this.stMobile = ScrollTrigger.create({
                                id: 'stMobile',
                                trigger: this.innerMobile,
                                pin: true,
                                scrub: true,
                                // anticipatePin: 1,
                                start: () => `top top+=${this.headerHeight}`,
                                end: () => `+=${totalScrollH}`,
                                invalidateOnRefresh: true,
                                onUpdate: self => {
                                    this.progress.mobile = self.progress;
                                    this.getCurrentImage(self.progress, true);
                                    this.titleAnimationMobile(self.progress);
                                }
                            })
                        } else {
                            this.stMobile.enable();
                        }
                    })
                }
            },

            build360FramesPc : function (matchMedia, totalScrollH) {
                if (this.isScrollSnap.pc) {
                    matchMedia.add("(min-width: 1023px)", () => {
                        if (this.stMobile) {
                            this.stMobile.kill();
                            this.stMobile = undefined;
                            this.innerMobile.removeAttribute('style');
                        }
                        if (!this.stPc) {
                            this.stPc = ScrollTrigger.create({
                                id: 'stPC',
                                trigger: this.inner,
                                pin: true,
                                scrub: true,
                                // anticipatePin: 1,
                                start: () => `top top+=${this.headerHeight}`,
                                end: () => `+=${totalScrollH}`,
                                invalidateOnRefresh: true,
                                snap: {
                                    snapTo: 1 / this.descListLength,
                                    duration: 0.5,
                                    ease: 'power2.inOut',
                                    delay: 0,
                                },
                                onUpdate: (self) => {
                                    if (self.isActive) {
                                        const direction = self.direction;
                                        let index = Math.round(self.progress * this.descListLength);
                                        this.progress.pc = self.progress;
                                        // this.titleAnimationPc(self.progress, index - 1, direction);
                                        this.updateIndex(index - 1, direction, false);
                                    }
                                }
                            });
                        } else {
                            this.stPc.refresh();
                        }
                    });
                } else {
                    matchMedia.add("(min-width: 1023px)", () => {
                        this.stMobile?.disable();
                        if (!this.stPc) {
                            this.stPc = ScrollTrigger.create({
                                id: 'stPC',
                                trigger: this.inner,
                                pin: true,
                                scrub: true,
                                // anticipatePin: 1,
                                start: () => `top top+=${this.headerHeight}`,
                                end: () => `+=${totalScrollH}`,
                                invalidateOnRefresh: true,
                                onUpdate: self => {
                                    this.progress.pc = self.progress;
                                    this.getCurrentImage(self.progress, false)
                                    this.titleAnimationPc(self.progress);
                                }
                            })
                        } else {
                            this.stPc.enable();
                        }
                    })
                }
            },
            // [end of build functions]-------------------------------------------------------------
            
            
            getCurrentImage : function (progress, isMobile) {
                let index;
                const isScrollSnap = isMobile ? this.isScrollSnap.mobile : this.isScrollSnap.pc;
                if (isScrollSnap) {
                    if (isMobile) {
                        index = this.frameIndex.mobile;
                    } else {
                        index = this.frameIndex.pc;
                    }
                } else {
                    if (isMobile === true) {
                        index = Math.min(this.frameSize.mobile - 1, Math.ceil(progress * this.frameSize.mobile));
                    } else {
                        index = Math.min(this.frameSize.pc - 1, Math.ceil(progress * this.frameSize.pc));
                    }
                }
                if (isMobile === true) {
                    requestAnimationFrame(() => {
                        this.imgMobile = this.frameMobile[index];
                        this.updateFrames();
                    })
                } else {
                    requestAnimationFrame(() => {
                        this.img = this.frame[index];
                        this.updateFrames();
                    })
                }
            },
            
            updateFrames : function () {
                if (!this.img && !this.imgMobile) return;

                // init canvas size.
                if (Util.winSize().w < 1023) {
                    if (this.exteriorType.mobile === 'A') {
                        const hRatio = this.canvasMobile.width / this.imgMobile.width;
                        const vRatio = this.canvasMobile.height / this.imgMobile.height;
                        const ratio = Math.max(hRatio, vRatio);
                        const centerShift_x = (this.canvasMobile.width - this.imgMobile.width * ratio) / 2;
                        const centerShift_y = (this.canvasMobile.height - this.imgMobile.height * ratio) / 2;
        
                        this.contextMobile.clearRect(0, 0, this.canvasMobile.width, this.canvasMobile.height);
                        this.contextMobile.drawImage(this.imgMobile, 0, 0, this.imgMobile.width, this.imgMobile.height, centerShift_x, centerShift_y, this.imgMobile.width * ratio, this.imgMobile.height * ratio);
                    } else {
                        return;
                    }
                } else {
                    if (this.exteriorType.pc === 'A') { 
                        const hRatio = this.canvas.width / this.img.width;
                        const vRatio = this.canvas.height / this.img.height;
                        const ratio = Math.max(hRatio, vRatio);
                        const centerShift_x = (this.canvas.width - this.img.width * ratio) / 2;
                        const centerShift_y = (this.canvas.height - this.img.height * ratio) / 2;
        
                        this.context.clearRect(0, 0, this.canvas.width, this.canvas.height);
                        this.context.drawImage(this.img, 0, 0, this.img.width, this.img.height, centerShift_x, centerShift_y, this.img.width * ratio, this.img.height * ratio);
                    } else {
                        return;
                    }
                }
            },
            resizeFunc : function () {
                if (!this.deviceType) {
                    this.deviceType = this.setDeviceType();
                    this.setHeaderheight();
                } else {
                    const nowDeviceType = this.setDeviceType();
                    if (this.deviceType !== nowDeviceType) {
                        this.setHeaderheight();
                        this.setCanvasSize();
                        this.getCurrentImage(this.progress, Util.winSize().w < 1023 ? true : false);
                        this.buildMobile();
                        this.buildPc();
                        this.deviceType = nowDeviceType;
                    }
                }
            },
            setDeviceType: function () {
                let deviceType;
                const width = window.innerWidth;
                
                if (width < 1023) {
                    deviceType = 'Mobile';
                } else if (width >= 1023 && width <= 1200) {
                    deviceType = 'Tablet';
                } else {
                    deviceType = 'PC';
                }
                return deviceType;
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
                obj : '.cp-exterior-design-360-v5'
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
                    new win.g2.cpExteriorDesign360V5.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;
    
    }));