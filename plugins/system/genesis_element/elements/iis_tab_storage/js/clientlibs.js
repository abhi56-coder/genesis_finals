(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpStorage = global.g2.cpStorage || {};
    global.g2.cpStorage.Component = factory();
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
                cover: '.cp-storage__cover',
                titleWrap: '.cp-storage__title-wrap',
                title: '.cp-storage__title',
                tabVisualWrap: '.cp-storage__tab-visual-wrap',
                tabBox: '.cp-storage__tab-box',
                tabDescWrap: '.cp-storage__desc-wrap',
                tabDesc: '.cp-storage__desc',
                btnWarp: '.cp-storage__btn-wrap',
                btn: '.cp-storage__btn',
                video: '.cp-storage__tab-visual video',
                replayBtn: '.cm-replay-btn',
                activeIdx: null,
                tabDecsCompleted: false,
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
                this.bindEvents(true);
                this.resizeFunc();
                this.build();
            },
            setElements : function () {
                this.cover = this.obj[0].querySelector(this.opts.cover);
                this.titleWrap = this.obj[0].querySelector(this.opts.titleWrap);
                this.title = this.obj[0].querySelector(this.opts.title);
                this.tabVisualWrap = this.obj[0].querySelector(this.opts.tabVisualWrap);
                this.tabBox = this.obj[0].querySelector(this.opts.tabBox);
                this.tabDescWrap = this.obj[0].querySelector(this.opts.tabDescWrap);
                this.tabDesc = this.obj[0].querySelector(this.opts.tabDesc);
                this.btnWarp = this.obj[0].querySelector(this.opts.btnWarp);
                this.btn = this.obj[0].querySelector(this.opts.btn);
                this.videoAll = this.obj[0].querySelectorAll(this.opts.video);
                this.replayBtn = this.obj[0].querySelector(this.opts.replayBtn);
            },
            buildGalleryTab : function () {
                new galleryTab(this.obj, null, this.videoControl);  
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
                $(win).on(this.changeEvents('resize orientationchange'), $.proxy(this.resizeFunc, this));
            },
            resizeFunc : function () {
                this.winWidth = Util.winSize().w;
            },
            scrollAnimation: function () {
                const tl = gsGsap.timeline({paused: true});
                let matchMedia = gsGsap.matchMedia();

                matchMedia.add({
                    isDesktop: '(min-width: 1024px)',
                    isMobile: '(max-width: 1023px)'
                  }, (context) => {
                    let { isDesktop, isMobile } = context.conditions;

                    if (isMobile) this.btnWarp.classList.remove('not-fixed');

                    const st = ScrollTrigger.create({
                        trigger: this.obj,
                        start: () => {
                            if (isDesktop) {
                                return 'top bottom'
                            } else {
                                return 'top+=30% bottom'
                            }
                        },
                        end: () => 'bottom bottom',
                        scrub: true,
                        animation: isDesktop ? tl : null,
                        onEnter: () => {
                            if (isMobile) this.btnWarp.classList.add('active');
                        },
                        onLeave: () => {
                            if (isMobile) {
                                this.btnWarp.classList.remove('active');
                            } else {
                                this.btnWarp.classList.add('active');
                                this.btnWarp.classList.add('not-fixed');
                            }
                        },
                        onEnterBack: () => {
                            if (isMobile) {
                                this.btnWarp.classList.add('active');
                            } else {
                                this.btnWarp.classList.remove('not-fixed');
                            }
                        },
                        onLeaveBack: () => {
                            if (isMobile) this.btnWarp.classList.remove('active');
                        }
                    })
                    
                    tl.to(this.tabVisualWrap, {y: 0, yPercent: 0, duration: 0.7})
                    .to(this.title, {y: 0, yPercent: 0, duration: 0.3}, '-=0.4')
                    .to(this.tabBox, {y: 0, yPercent: 0, opacity: 1, duration: 0.3, ease: 'none'})
                    .to(this.tabDesc, {
                        y: 0, 
                        yPercent: 0, 
                        opacity: 1, 
                        duration: 0.3,
                        ease: 'none',
                        onComplete: () => {
                            if (isDesktop) {
                                this.btnWarp.classList.add('active');
                                this.tabDecsCompleted = true
                            }
                        },
                        onUpdate: () => {
                            if (isDesktop) {
                                if (this.tabDecsCompleted) {
                                    this.btnWarp.classList.remove('active')
                                    this.tabDecsCompleted = false
                                }
                            }
                        }
                    },'<')
                    .set({}, {}, '+=0.2')

                    // [웹접근성] 탭 키로 각 항목에 포커스가 가도록 설정
                    if (isDesktop) {
                        this.tabDescWrap?.addEventListener('focus', function() {
                            let tabScroll = st.start + ((st.end - st.start) * (1 / tl._dur));
                            window.scrollTo(0, tabScroll);
                        });
                    }

                    this.btn?.addEventListener('focus', function() {
                        window.scrollTo(0, st.end - 1);
                    });
                });
            },
            videoControl : function (target) {
                //if (!this.videoAll || this.videoAll.length === 0) return;
                if (target) {
                    const $replayBtn = document.querySelector('.cm-replay-btn');
                    this.opts.activeIdx = this.opts.activeIndex;

                    // this.tab.querySelectorAll('.cp-storage__tab-visual video').forEach((el, idx, arr) => {
                    //     if (el !== arr[0]) {
                    //         if (el.currentTime > 0 && !el.paused && !el.ended)  {
                    //             el.pause();
                    //             setTimeout(() => el.currentTime = 0, 100);
                    //         } else {
                    //             if (this.opts.activeIdx !== 0) {
                    //                 arr[this.opts.activeIdx].play()
                    //             }
                    //         }
                    //     }
                    // });
                    this.tab.querySelectorAll('.cp-storage__tab-visual video').forEach((el, idx, arr) => {
                        if (el !== arr[0]) {
                            el.pause();
                            el.currentTime = 0
                            // setTimeout(() => el.currentTime = 0, 100);
                            const playVideo = () => {
                                if (this.opts.activeIdx !== 0) {
                                    arr[this.opts.activeIdx].play();
                                }
                            };
                            el.addEventListener('canplaythrough', playVideo);
                            setTimeout(playVideo, 100); 
                        }
                    });
                    
                    if (this.opts.activeIdx !== 0 && this.tab.querySelectorAll('.cp-storage__tab-visual.active video').length > 0) {
                        $replayBtn.classList.add('show');
                    } else {
                        $replayBtn.classList.remove('show');
                    }
                }
            },
            clickReplayBtn : function () {
                this.replayBtn.addEventListener('click', () => {
                    this.videoAll.forEach(el => {
                        const $parent = el.parentElement;

                        if ($parent.classList.contains('active')) {
                            const $targetVideo = $parent.querySelector(this.opts.video);
                            if ($targetVideo) $targetVideo.play();
                        }
                    });
                });
            },
            build : function () { 
                this.titleWrap?.setAttribute('tabindex', 0);
                this.tabBox?.setAttribute('tabindex', 0);
                this.tabDescWrap?.setAttribute('tabindex', 0);
                this.replayBtn?.setAttribute('tabindex', -1);

                this.scrollAnimation();
                this.clickReplayBtn();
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
                obj : '.cp-storage'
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
                    new win.g2.cpStorage.Component(this.obj.eq(i));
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
    global.g2.cpModalStorage = global.g2.cpModalStorage || {};
    global.g2.cpModalStorage.Component = factory();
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
                // layer
                obj: container,
                item: '.cp-modal-storage__item',
                infoBox: '.cp-modal-storage__info-box',
                imgBox: '.cp-modal-storage__img-box',
                breakPoint: 1023,
                customEvent: '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init: function () {
                new LayerMix(this.obj)
                this.resizeFunc()
                this.bindEvents()
            },
            changeElOrderForAccessibility: function () {
                Array.from(this.obj[0].querySelectorAll(this.opts.item)).forEach(item => {
                    const $imgBox = item.querySelector(this.opts.imgBox)
                    const $infoBox = item.querySelector(this.opts.infoBox)
                    item.insertBefore(...(this.isMobile ? [$imgBox, $infoBox] : [$infoBox, $imgBox]))
                })
            },
            resizeFunc: function () {
                this.isMobile = window.innerWidth < this.opts.breakPoint
                this.changeElOrderForAccessibility()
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
                $(win).on(this.changeEvents('resize'), $.proxy(this.resizeFunc, this))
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
}(this, function () {
    'use strict';

    var Component = (function (isUndefined) {
        var win = window,
            $ = win.jQuery,
            Util = win.G2.util;
        function Component(args) {
            var defParams = {
                obj: '.cp-modal-storage'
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
                    new win.g2.cpModalStorage.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));
