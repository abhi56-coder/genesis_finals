(function (global, factory) {
  global = global;
  global.g2 = global.g2 || {};
  global.g2.cpFullWidthImageTextV2 = global.g2.cpFullWidthImageTextV2 || {};
  global.g2.cpFullWidthImageTextV2.Component = factory();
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
        inner: '.cp-full-width-image-text-v2__inner',
        cover: '.cp-full-width-image-text-v2__cover',
        content: '.cp-full-width-image-text-v2__content',
        dimm: '.cp-full-width-image-text-v2__dimm',
        media: '.cp-full-width-image-text-v2__media',
        videoCover: '.cp-full-width-image-text-v2__video',
        indicatorCover: '.cp-full-width-image-text-v2__indicator',
        progress: '.cp-full-width-image-text-v2__indicator-progress',
        pagination: '.cp-full-width-image-text-v2__indicator-pagination',
        progressInner: 'cp-full-width-image-text-v2__indicator-progress-inner',
        paginationIndex: 'cp-full-width-image-text-v2__indicator-pagination-index',
        paginationPer: 'cp-full-width-image-text-v2__indicator-pagination-per',
        paginationTotal: 'cp-full-width-image-text-v2__indicator-pagination-total',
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
        this.initVideoList();
        this.initIndicator();
        this.initTimeline();
        this.initTimelineMobile();
        this.build();
      },
      setElements : function () {
        this.overviewHead = this.obj[0];
        this.inner = this.obj[0].querySelector(this.opts.inner);
        this.cover = this.obj[0].querySelector(this.opts.cover);
        this.contents = this.obj[0].querySelectorAll(this.opts.content);
        this.dimms = this.obj[0].querySelectorAll(this.opts.dimm);
        this.medias = this.obj[0].querySelectorAll(this.opts.media);
        this.progress = this.obj[0].querySelector(this.opts.progress);
        this.pagination = this.obj[0].querySelector(this.opts.pagination);
        this.deviceType;
        this.headerHeight;
        this.scrollHeight;
        this.contentsLength = this.contents?.length;
        this.videoList = {};
        this.timelineList = [];
        this.masterTl = gsGsap.timeline();
        this.masterTl.pause();
        this.masterTlEnd = [0];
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
        
        if (width < 1023) {
          deviceType = 'Mobile';
        } else if (width >= 1023 && width <= 1200) {
          deviceType = 'Tablet';
        } else {
          deviceType = 'PC';
        }
        return deviceType;
      },
      setInitheight: function () { 
        this.headerHeight = document.querySelector('.site-navi-bar__sub')?.offsetHeight || document.querySelector('.site-navi-bar__main-inner')?.offsetHeight - 1 || 52;

        const width = window.innerWidth;
        // const height = this.inner.offsetHeight + 52;
        if (width < 1023) {
          this.scrollHeight = window.innerHeight * (this.contentsLength - 1);
          this.inner.classList.remove('scroll-snap');
        } else {
          this.scrollHeight = 1080 * (this.contentsLength - 1) * 3;
          this.inner.classList.add('scroll-snap');
        }
      },
      initVideoList: function () {
        if (!this.medias || this.medias.length === 0) return;
        Array.from(this.medias).forEach((media) => {
          const videoCover = media.querySelector(this.opts.videoCover);
          if (videoCover) {
            const videoMobile = videoCover.querySelector('video.is-mo');
            const videoPc = videoCover.querySelector('video.is-pc');
            if (Object.keys(this.videoList).length > 0) {
              this.videoList.mobile.push(videoMobile);
              this.videoList.pc.push(videoPc);
            } else {
              this.videoList.mobile = [videoMobile];
              this.videoList.pc = [videoPc];
            }
          }
        });
        this.setActiveVideo();
      },
      setActiveVideo: function () {
        const width = window.innerWidth;
        if (this.activeVideoList && this.activeVideoList.length > 0) {
          this.activeVideoList.forEach((video) => {
            if (!video.paused) {
              video.pause();
            }
          })
        }
        if (width < 1023) {
          this.activeVideoList = this.videoList?.mobile;
        } else {
          this.activeVideoList = this.videoList?.pc;
        }
        this.initVideoLoad();
      },
      initVideoLoad: function () {
        if (Object.keys(this.videoList).length === 0 || !this.activeVideoList) return;
        const handleObserver = (entries) => {
          if (entries[0].isIntersecting) {
            this.activeVideoList.forEach((video) => {
              if (video.getAttribute('preload') === 'none') {
                video.setAttribute('preload', 'auto');
              }
              if (video.paused) {
                video.play();
              }
            })
          } else {
            this.activeVideoList.forEach((video) => {
              if (!video.paused) {
                video.pause();
              }
            })
          }
        }
        const intersectionObserver =  new IntersectionObserver(handleObserver, { threshold: [0, 1] });
        intersectionObserver.observe(this.inner);
      },
      createElement: function (ele, className) {
        const element = document.createElement(ele);
        if (className) {
          element.classList.add(className);
        }
        return element;
      },
      initIndicator: function () {
        if (!this.contents || this.contentsLength === 0) return;

        const indexDiv = this.createElement('div', this.opts.paginationIndex);
        const perDiv = this.createElement('div', this.opts.paginationPer);
        const totalDiv = this.createElement('div', this.opts.paginationTotal);

        for(let i = 0; i < this.contentsLength; i++) {
          const span = this.createElement('span');
          span.innerText = i + 1;
          indexDiv.append(span);
        }
        perDiv.innerText = '/';
        totalDiv.innerText = this.contentsLength;
        this.pagination.append(indexDiv, perDiv, totalDiv);

        const pregressInner = this.createElement('div', this.opts.progressInner);
        pregressInner.style.setProperty('--progress', `${100 / this.contentsLength}%`);
        this.progress.append(pregressInner);
      },
      initTimeline: function () {
        if (!this.contents || this.contentsLength === 0) return;

        const matchMedia = gsGsap.matchMedia();

        matchMedia.add("(min-width: 1023px)", () => {
          //타임라인 초기화
          this.timelineList = [];

          const progressInner = this.progress.querySelector(`.${this.opts.progressInner}`);
          const pagination = this.pagination.querySelector(`.${this.opts.paginationIndex}`);
          const indexNums = Array.from(pagination.querySelectorAll('span'));

          const timeline = gsGsap.timeline();
          for(let i = 1; i < this.contentsLength; i++) {
            const content = this.contents[i];
            timeline.set(content, {
              yPercent: 100,
            })
          }
          timeline.set(progressInner, {
            height: `${100 / this.contentsLength}%`,
          }).set(indexNums[0], {
            opacity: 1,
          }).set([...indexNums.slice(1)], {
            opacity: 0,
          })
          const prevContents = [this.contents[0]];
          const prevDimms = [];
          const prevIndexList = [];
          for(let i = 1; i < this.contentsLength; i++) {
            const tl = gsGsap.timeline();
            const content = this.contents[i];
            const delayTimeStr = content.dataset.delayTime;
            const delayTime = (isNaN(delayTimeStr) || Number(delayTimeStr) === 0) ? 0 : Number(delayTimeStr);
            const prevDimm = this.dimms[i - 1];
            const relationTime = delayTime > 0 ? delayTime * 0.5 : 0.2;
            const durationTime = delayTime > 0 ? delayTime : 0.4;
            if (prevIndexList.length > 0 && prevDimms.length > 0) {
              tl.set([...prevIndexList], { opacity: 0 })
                .set([...prevDimms], { opacity: 1 })
            }
            tl.set([...prevContents], { yPercent: 0 })
              .set(progressInner, { height: `${100 * i / this.contentsLength}%` })
              .to(content, { yPercent: 0, duration: durationTime, delay: 0, ease: 'none' })
              .to(prevDimm, { opacity: 1, duration: durationTime, ease: 'none' }, '<')
              .to(indexNums[i - 1], { opacity: 0, duration: 0.1, ease: 'none' }, `-=${relationTime}`)
              .to(indexNums[i], { opacity: 1, duration: 0.1, ease: 'none' }, '<')
              .to(progressInner, { height: `${100 * (i + 1) / this.contentsLength}%` }, '<');
            tl.pause();
            this.timelineList.push(tl);
            prevContents.push(content);
            prevDimms.push(prevDimm);
            prevIndexList.push(indexNums[i - 1]);
          }
        });
      },

      initTimelineMobile: function () {
        if (!this.contents || this.contentsLength === 0) return;

        const matchMedia = gsGsap.matchMedia();

        matchMedia.add("(max-width: 1023px)", () => {
          //타임라인 초기화
          this.masterTl = gsGsap.timeline();

          const progressInner = this.progress.querySelector(`.${this.opts.progressInner}`);
          const pagination = this.pagination.querySelector(`.${this.opts.paginationIndex}`);
          const indexNums = Array.from(pagination.querySelectorAll('span'));
          const timeline = gsGsap.timeline();
          for(let i = 1; i < this.contentsLength; i++) {
            const content = this.contents[i];
            timeline.set(content, {
              yPercent: 100,
            })
          }
          timeline.set(progressInner, {
            height: `${100 / this.contentsLength}%`,
          }).set(indexNums[0], {
            opacity: 1,
          }).set([...indexNums.slice(1)], {
            opacity: 0,
          })
          
          for(let i = 1; i < this.contentsLength; i++) {
            const tl = gsGsap.timeline();
            const content = this.contents[i];
            const delayTimeStr = content.dataset.delayTime;
            const delayTime = (isNaN(delayTimeStr) || Number(delayTimeStr) === 0) ? 0 : Number(delayTimeStr);
            const prevDimm = this.dimms[i - 1];
            
            tl.to(content, { yPercent: 50, duration: 0.4, delay: delayTime, ease: 'none' })
              .to(indexNums[i - 1], { opacity: 0, duration: 0.1, ease: 'none' })
              .to(indexNums[i], { opacity: 1, duration: 0.1, ease: 'none' }, '<')
              .to(content, { yPercent: 0, duration: 0.4, ease: 'none' }, '<')
              .to(progressInner, { height: `${100 * (i + 1) / this.contentsLength}%` }, '<')
              .to(prevDimm, { opacity: 1, duration: 0.8, ease: 'none' }, '-=0.8');
            this.masterTl.add(tl);
            this.masterTlEnd[i] = tl._end;
          }
          const tl2 = gsGsap.timeline();
          tl2.to({}, {
            delay: 0.1,
          })
          this.masterTl.add(tl2);
        });
      },
      setCompleteTimeline: function() {
        const progressInner = this.progress?.querySelector(`.${this.opts.progressInner}`);
        const pagination = this.pagination.querySelector(`.${this.opts.paginationIndex}`);
        const indexNums = Array.from(pagination.querySelectorAll('span'));

        const timeline = gsGsap.timeline();
        const lastIndex = indexNums.at(-1);
        const otheIndexList = Array.from(indexNums).slice(0, indexNums.length - 1);
        const DimmsExceptLast = Array.from(this.dimms).slice(0, this.dimms.length - 1);
        timeline.set([...this.contents], { yPercent: 0 })
          .set([...otheIndexList], { opacity: 0 })
          .set(lastIndex, { opacity: 1 })
          .set(progressInner, { height: '100%' })
          .set([...DimmsExceptLast], { opacity: 1 })
      },
      build: function () {
        const matchMedia = gsGsap.matchMedia();
        const _this = this;

        // for PC
        matchMedia.add("(min-width: 1023px)", () => {
          const totalSnapCount = this.contentsLength - 1;

          const displayAnimation = (index, direction) => {
            if (direction === 1) {
                if (index >= 0) {
                  this.timelineList[index].restart();
                }
            } else {
                if (index < totalSnapCount - 1) {
                  if (index === totalSnapCount - 1) {
                    this.setCompleteTimeline();
                  }
                  this.timelineList[index + 1].reverse();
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

          this.st = ScrollTrigger.create({
            trigger: this.inner,
            pin: true,
            scrub: 1,
            invalidateOnRefresh: true,
            start: () => `top top+=${this.headerHeight}`,
            end: () => `+=${this.scrollHeight}`,
            snap: {
              snapTo: 1 / totalSnapCount,
              duration: 0.4,
              delay: 0,
              ease: 'power2.out',
            },
            onUpdate: (self) => {
              // if (self.isActive) {
                const direction = self.direction;
                let index = Math.round(self.progress * totalSnapCount);
                updateIndex(index - 1, direction);
              // }
            },
          });

          // [웹접근성] 탭 키로 각 항목에 포커스가 가도록 설정
          this.contents.forEach((val, idx) => {
            val.addEventListener('focus', function() {
              let contentScroll = _this.st.start + ((_this.st.end - _this.st.start) * _this.st.vars.snap['snapTo'] * idx);
              contentScroll = (idx == 0 && idx == _this.contentsLength - 1) ? _this.st.start : contentScroll;
              window.scrollTo(0, contentScroll);
            });
          });
        });

        // for Mobile
        matchMedia.add("(max-width: 1023px)", () => {
          this.stMobile = ScrollTrigger.create({
            trigger: this.inner,
            pin: true,
            scrub: 1,
            invalidateOnRefresh: true,
            start: () => `top top+=${this.headerHeight}`,
            end: () => `+=${this.scrollHeight}`,
            animation: this.masterTl,
          });
          
          // [웹접근성] 탭 키로 각 항목에 포커스가 가도록 설정
          this.contents.forEach((val, idx) => {
            val.addEventListener('focus', function() {
              let contentScroll = _this.stMobile.start + ((_this.stMobile.end - _this.stMobile.start) * (_this.masterTlEnd[idx] / _this.masterTl._dur));
              contentScroll = (idx == 0) ? _this.stMobile.start : contentScroll;
              window.scrollTo(0, contentScroll);
            });
          });
        });
        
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
        obj : '.cp-full-width-image-text-v2'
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
          new win.g2.cpFullWidthImageTextV2.Component(this.obj.eq(i));
        }
      }
    };
    return new Component();
  })();
  return Component;

}));