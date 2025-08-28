(function (global, factory) {
  global = global;
  global.g2 = global.g2 || {};
  global.g2.cpVisualOverviewHeadV5 = global.g2.cpVisualOverviewHeadV5 || {};
  global.g2.cpVisualOverviewHeadV5.Component = factory();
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
        inner: '.cp-visual-overview-head-v5__inner',
        media: '.cp-visual-overview-head-v5__media',
        videoCover: '.cp-visual-overview-head-v5__video',
        videoBtn: '.cp-visual-overview-head-v5__toggle-btn',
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
        this.setActiveVideo();
        this.initVideoBtn();
        this.build();
      },
      setElements : function () {
        this.overviewHead = this.obj[0];
        this.inner = this.obj[0].querySelector(this.opts.inner);
        this.media = this.obj[0].querySelector(this.opts.media);
        this.videoCover = this.media.querySelector(this.opts.videoCover);
        this.videoBtn = this.media.querySelector(this.opts.videoBtn);
        this.deviceType;
        this.activeVideo;
        this.isPlaying;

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
        } else {
          deviceType = 'PC';
        }
        return deviceType;
      },
      setActiveVideo: function () {
        if (!this.videoCover) return;
        const width = window.innerWidth;
        if (this.activeVideo && !this.activeVideo.paused) {
          this.pauseVideo();
        }
        if (width < 1024) {
          this.activeVideo = this.videoCover.querySelector('video.is-mo');
        } else {
          this.activeVideo = this.videoCover.querySelector('video.is-pc');
        }
        this.initVideoLoad();
        this.controlVideoProgressbar(this.activeVideo);
      },
      initVideoBtn: function () {
        if (!this.videoBtn) return;
        
        const handleClickBtn = () => {
          if (this.isPlaying) {
            this.pauseVideo();
            this.videoCover.classList.remove('play');
            this.videoBtn?.setAttribute('aria-label', "동영상 재생");
            this.isPlaying = false;
          } else {
            this.playVideo();
            this.videoCover.classList.add('play');
            this.videoBtn?.setAttribute('aria-label', "동영상 일시정지");
            this.isPlaying = true;
          }
        }

        this.videoBtn.addEventListener('click', handleClickBtn);
        if (this.isPlaying === undefined) {
          this.isPlaying = true;
          this.videoCover.classList.add('play');
          this.videoBtn?.setAttribute('aria-label', "동영상 일시정지");
        }
      },
      controlVideoProgressbar: function (video) {
        if (!this.videoBtn) return;
        const strokeDashArr = 137;
        const progressbar = this.videoCover.querySelector('.cp-circle-progressbar__time');
        function progress() {
            progressbar.setAttribute('stroke-dasharray', strokeDashArr);
            progressbar.setAttribute('stroke-dashoffset', ((video.currentTime / video.duration) * - strokeDashArr) + strokeDashArr);
            window.requestAnimationFrame(progress);
        }
        progress();
      },
      playVideo: function () {
        if (this.activeVideo.paused) {
          this.activeVideo.play();
        }
      },
      pauseVideo: function () {
        if (!this.activeVideo.paused) {
          this.activeVideo.pause();
        }
      },
      initVideoLoad: function () {
        if (!this.activeVideo) return;
        const handleObserver = (entries) => {
          if (entries[0].isIntersecting) {
            if (this.activeVideo.getAttribute('preload') === 'none') {
              this.activeVideo.setAttribute('preload', 'auto');
            }
            if (this.isPlaying === undefined || (this.videoBtn && this.isPlaying === true)) {
              this.playVideo();
            }
          } else {
            this.pauseVideo();
          }
        }
        const intersectionObserver =  new IntersectionObserver(handleObserver, { threshold: [0, 1] });
        intersectionObserver.observe(this.inner);
      },
      build: function () {
        
      },
      resizeFunc: function () {
        if (!this.deviceType) {
          this.deviceType = this.setDeviceType();
        } else {
          const nowDeviceType = this.setDeviceType();
          if (this.deviceType !== nowDeviceType) {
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
        obj : '.cp-visual-overview-head-v5'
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
          new win.g2.cpVisualOverviewHeadV5.Component(this.obj.eq(i));
        }
      }
    };
    return new Component();
  })();
  return Component;

}));
