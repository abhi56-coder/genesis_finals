(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpBigQuoteImageVideoV4 = global.g2.cpBigQuoteImageVideoV4 || {};
    global.g2.cpBigQuoteImageVideoV4.Component = factory();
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
                inner: '.cp-big-quote-image-video-v4__inner',
                media: '.cp-big-quote-image-video-v4__media',
                imageCover: '.cp-big-quote-image-video-v4__image',
                videoCover: '.cp-big-quote-image-video-v4__video',
                headline: '.cp-big-quote-image-video-v4__headline',
                customEvent : '.Component' + (new Date()).getTime() + Math.random(),
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                this.setElements();
                this.initTimeline();
                this.bindEvents();
                this.setInitheight();
                this.build();
            },
            setElements : function () {
                this.overviewHead = this.obj[0];
                this.inner = this.obj[0].querySelector(this.opts.inner);
                this.media = this.obj[0].querySelectorAll(this.opts.media);
                this.headline = this.obj[0].querySelector(this.opts.headline);
                this.mediaLength = this.media.length;
                this.deviceType;
                this.isPlay = false;
                this.headerHeight = document.querySelector('.site-navi-bar__sub')?.offsetHeight
                    || document.querySelector('.site-navi-bar__main')?.offsetHeight || 52;
                this.scrollHeight;
                this.isScrollSnap = this.inner.dataset.scrollSnap;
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
            initTimeline: function () {
                const EASE = 'Power1.easeOut';
                const EASE_INOUT = 'power1.inOut'

                this.masterTl = gsGsap.timeline();
                this.tl1 = gsGsap.timeline();
                this.tl2 = gsGsap.timeline();
                this.tl3 = gsGsap.timeline();
                this.tl4 = gsGsap.timeline();

                if (this.media[0]) {
                    const mediaCover = this.media[0];
                    const isVideo = mediaCover.querySelector('video');
                    let media;
                    if (isVideo) {
                        media = mediaCover.querySelector(this.opts.videoCover);
                    } else {
                        media = mediaCover.querySelector(this.opts.imageCover);
                    }

                    this.tl1.to(mediaCover, { y: 0, duration: 0.8, ease: 'none' })
                        .to(mediaCover, { scale: 1, duration: 0.9, ease: EASE_INOUT })
                        .to(media, { scale: 1, duration: 0.9, ease: EASE_INOUT }, '<')
                }

                if (this.media[1]) {
                    const mediaCover = this.media[1];
                    this.tl2.to(mediaCover, { opacity: 1, duration: 1.5, ease: EASE_INOUT, delay: 0.2 })
                        .to(this.media[0], { opacity: 0, ease: EASE }, '-=0.5')
                }
                this.tl2.to(this.headline, { opacity: 1, y: 0, duration: 0.7, ease: EASE })

                if (this.media[2]) {
                    const mediaCover = this.media[2];
                    this.tl3.to(mediaCover, { opacity: 1, duration: 1.5, ease: EASE, delay: 0.2 });
                    this.tl4.to(mediaCover, { opacity: 1, duration: 1.5, ease: EASE, delay: 0.2 });
                }

                if (this.isScrollSnap === 'true') {
                    this.tl1.pause();
                    this.tl2.pause();
                    this.tl3.pause();
                    this.tl4.pause();
                } else {
                    this.masterTl.add(this.tl1).add(this.tl2).add(this.tl3);
                    this.masterTl.pause();
                    this.tl4.pause();
                }
            },
            setDeviceType: function () {
                let deviceType;
                const width = window.innerWidth;

                if (width < 1024) {
                    deviceType = 'Mobile';
                } else if (width >= 1024 && width <= 1200) {
                    deviceType = 'Tablet';
                } else {
                    deviceType = 'PC';
                }
                return deviceType;
            },
            setInitheight: function () {
                this.headerHeight = document.querySelector('.site-navi-bar__sub')?.offsetHeight
                    || document.querySelector('.site-navi-bar__main')?.offsetHeight || 52;
                const height = window.innerHeight;
                this.scrollHeight = window.innerWidth < 1024 ? height * this.mediaLength * 2 : height * this.mediaLength * 1.5;
            },
            build: function () {
                const timelineList = [this.tl1, this.tl2, this.tl3, this.tl4];

                const displayAnimation = (index, direction) => {
                    if (direction === 1) {
                        if (index >= 0) {
                            timelineList[index].restart();
                        }
                    } else {
                        if (index < this.mediaLength - 1) {
                            timelineList[index + 1].reverse();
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

                if (this.isScrollSnap === 'true') {
                    this.frameSt = ScrollTrigger.create({
                        trigger: this.inner,
                        pin: true,
                        scrub: true,
                        anticipatePin: 1,
                        invalidateOnRefresh: true,
                        snap: {
                            snapTo: 1 / (this.mediaLength+1)
                        },
                        start: () => `top top+=${this.headerHeight}`,
                        end: () => `+=${this.scrollHeight}`,
                        onUpdate: (self) => {
                            if (self.isActive) {
                                const direction = self.direction;
                                let index = Math.round(self.progress * (this.mediaLength+1));
                                updateIndex(index - 1, direction);
                            }
                        }
                    });
                } else {

                    this.frameSt = ScrollTrigger.create({
                        trigger: this.inner,
                        pin: true,
                        scrub: true,
                        anticipatePin: 1,
                        invalidateOnRefresh: true,
                        animation: this.masterTl,
                        start: () => `top top+=${this.headerHeight}`,
                        end: () => `+=${this.scrollHeight}`,
                    });
                }
            },
            resizeFunc: function () {
                if (!this.deviceType) {
                    this.deviceType = this.setDeviceType();
                    this.setInitheight();
                } else {
                    const nowDeviceType = this.setDeviceType();
                    if (this.deviceType !== nowDeviceType) {
                        this.setInitheight();
                        this.deviceType = nowDeviceType;
                    }
                }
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
                obj : '.cp-big-quote-image-video-v4'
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
                    new win.g2.cpBigQuoteImageVideoV4.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));
