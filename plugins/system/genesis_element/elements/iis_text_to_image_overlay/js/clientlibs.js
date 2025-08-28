(function (global, factory) {
  global = global;
  global.g2 = global.g2 || {};
  global.g2.cpTextToInteractionOverlay = global.g2.cpTextToInteractionOverlay || {};
  global.g2.cpTextToInteractionOverlay.Component = factory();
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
        inner: '.cp-text-to-image-overlay__inner',
        dimm: '.cp-text-to-image-overlay__dimm',
        headline: '.cp-text-to-image-overlay__headline',
        media: '.cp-text-to-image-overlay__media',
        imageCover: '.cp-text-to-image-overlay__image',
        videoCover: '.cp-text-to-image-overlay__video',
        videoBtn: '.cp-text-to-image-overlay__toggle-btn',
        customEvent : '.Component' + (new Date()).getTime() + Math.random(),
      };
      this.opts = Util.def(defParams, (args || {}));
      if (!(this.obj = $(this.opts.obj)).length) return;
      this.init();
    }
    Component.prototype = {
      init : function () {
        this.setElements();
        this.bindEvents();
        this.setInitheight();
        this.setActiveVideo();
        this.buildControllerButton();
        this.build();
      },
      setElements : function () {
        this.overviewHead = this.obj[0];
        this.inner = this.obj[0].querySelector(this.opts.inner);
        this.dimm = this.obj[0].querySelector(this.opts.dimm);
        this.headline = this.obj[0].querySelector(this.opts.headline);
        this.media = this.obj[0].querySelector(this.opts.media);
        this.imageCover = this.obj[0].querySelector(this.opts.imageCover);
        this.videoCover = this.obj[0].querySelector(this.opts.videoCover);
        this.videoBtn = this.obj[0].querySelector(this.opts.videoBtn);
        this.deviceType;
        this.activeVideo;
        this.headerHeight;
        this.isPlay = false;

        //동영상 재생 버튼에 aria-label 설정
        Util.addVideoBtnLabel(this.obj[0]);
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
        this.headerHeight = document.querySelector('.site-navi-bar__sub')?.offsetHeight || document.querySelector('.site-navi-bar__main-inner')?.offsetHeight - 1 || 52;
      },
      setActiveVideo: function () {
        if (!this.videoCover) return;
        const width = window.innerWidth;
        if (this.activeVideo && !this.activeVideo.paused) {
          this.pauseVideo(this.activeVideo);
        }
        if (width < 1024) {
          this.activeVideo = this.videoCover.querySelector('.is-mo');
        } else {
          this.activeVideo = this.videoCover.querySelector('.is-pc');
        }
        this.initVideoLoad();
        this.controlVideoProgressbar(this.activeVideo);
      },
      initVideoLoad: function () {
        const handleObserver = (entries) => {
            if (entries[0].isIntersecting) {
              if (this.activeVideo.getAttribute('preload') === 'none') {
                this.activeVideo.setAttribute('preload', 'auto');
                this.activeVideo.addEventListener('ended', () => this.pauseVideo(this.activeVideo));
                if (this.activeVideo.paused) {
                  this.playVideo(this.activeVideo);
                }
              }
              intersectionObserver.disconnect();
            }
        }
        const intersectionObserver =  new IntersectionObserver(handleObserver, { threshold: 0.3 });
        intersectionObserver.observe(this.inner);
      },
      controlVideoProgressbar: function (video) {
        const strokeDashArr = 137;
        const progressbar = this.videoCover.querySelector('.cp-circle-progressbar__time');
        function progress() {
            progressbar.setAttribute('stroke-dasharray', strokeDashArr);
            progressbar.setAttribute('stroke-dashoffset', ((video.currentTime / video.duration) * - strokeDashArr) + strokeDashArr);
            window.requestAnimationFrame(progress);
        }
        progress();
      },
      playVideo: function(video) {
        if (video.paused) {
          video.play();
        }
        if (this.videoBtn) {
          this.videoCover.classList.add('play');
          this.videoBtn.setAttribute('aria-label', "동영상 일시정지");
        }
      },
      pauseVideo: function(video) {
        if (!video.paused) {
          video.pause();
        }
        if (this.videoBtn) {
          this.videoCover.classList.remove('play');
          this.videoBtn.setAttribute('aria-label', "동영상 재생");
        }
      },
      buildControllerButton: function () {
        if (!this.videoBtn) return;
        const handleClickButton = () => {
          if (this.isPlay) {
            this.pauseVideo(this.activeVideo);
            this.isPlay = false;
            
          } else {
            this.playVideo(this.activeVideo);
            this.isPlay = true;
          }
        }
        this.videoBtn.addEventListener('click', handleClickButton);
      },
      
      build: function () {
        const matchMedia = gsGsap.matchMedia();
        const tl = gsGsap.timeline();

        matchMedia.add("(min-width: 1024px)", () => {
          this.frameSt = ScrollTrigger.create({
            trigger: this.inner,
            pin: true,
            scrub: true,
            // anticipatePin: 1,
            start: () => `top top+=${this.headerHeight}`,
            // end: () => `+=${(this.inner.offsetHeight + 60) * 2}`,
            end: () => `+=${1080 * 2}`,
            animation: tl,
          });
        });

        matchMedia.add("(max-width: 1023px)", () => {
          this.frameStMo = ScrollTrigger.create({
            trigger: this.inner,
            pin: true,
            scrub: true,
            // anticipatePin: 1,
            start: () => `top top+=${this.headerHeight}`,
            // end: () => `+=${(this.inner.offsetHeight + 52) * 2}`,
            end: () => `+=${1000 * 2}`,
            animation: tl,
          });
        });

        let media;
        const isZoomIn = this.media.classList.contains('zoom-in');
        const hasTypeB = this.obj.hasClass('type-b')
        console.log('hasClass', hasTypeB);

        if (this.videoCover) {
          media = this.activeVideo;
        } else {
          media = this.imageCover;
        }

        if(!hasTypeB) {
          tl.to(this.dimm, {
            opacity: 0,
            duration: 2,
          }).to(this.headline, {
            y: -600,
            duration: 1.5,
            delay: 0.2,
          }, '<');
        }

        if(hasTypeB) {
          console.log('b');
          tl.to(this.dimm, {
            opacity: 0,
            duration: 2,
          });
          tl.to(this.headline, {
            opacity: 1,
            duration: 2,
          })
        }

        if (this.videoBtn) {
          tl.to(this.videoBtn, {
            opacity: 1,
            duration: 1,
          }, '<')
        }
        if (isZoomIn) {
          tl.to(media, {
            scale: 1.2,
            duration: 1,
          }, '-=1')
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
            this.setActiveVideo();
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
        obj : '.cp-text-to-image-overlay'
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
          new win.g2.cpTextToInteractionOverlay.Component(this.obj.eq(i));
        }
      }
    };
    return new Component();
  })();
  return Component;

}));
