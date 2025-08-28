(function (global, factory) {
  global = global;
  global.g2 = global.g2 || {};
  global.g2.cpTrunkFullVisualImage = global.g2.cpTrunkFullVisualImage || {};
  global.g2.cpTrunkFullVisualImage.Component = factory();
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
        headlineDim: '.cp-trunk-full-visual-image__headline-dim',
        headlineDesc: '.cp-trunk-full-visual-image__headline-desc',
        intro: '.cp-trunk-full-visual-image__intro',
        customEvent : '.Component' + (new Date()).getTime() + Math.random(),
      };
      this.opts = Util.def(defParams, (args || {}));
      if (!(this.obj = $(this.opts.obj)).length) return;
      this.init();
    }
    Component.prototype = {
      init : function () {
        Util.bindLazyLoad(this.obj);
        this.setElements();
        this.build();
        this.bindEvents(true);
      },
      setElements : function () {
        this.headlineDim = this.obj.find(this.opts.headlineDim);
        this.headlineDesc = this.obj.find(this.opts.headlineDesc);
        this.intro = this.obj.find(this.opts.intro);
        this.isNoInteraction = this.intro.hasClass('interaction-off');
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
      build: function () {
        if (this.isNoInteraction) return;
        this.buildPc();
        this.buildMo();
      },
      buildPc : function () {
        const introTlPc = gsGsap.timeline();
        const matchMedia = gsGsap.matchMedia();

        matchMedia.add("(min-width: 1024px)", () => {
          this.stPc = ScrollTrigger.create({
            trigger: this.intro,
            pin: true,
            scrub: true,
            anticipatePin: 1,
            start: () => `top top+=${60}`,
            end: () => `+=${Util.winSize().h * 1.5}`,
            animation: introTlPc,
            //markers: true,
          })
          introTlPc
            .to(this.headlineDesc[0], {yPercent: -50, opacity: 1, duration: 0.3})
            .to(this.headlineDesc[0], { duration: 0.5 , delay: 0.5})
        })
      },
      buildMo : function () {
        const introTlMo = gsGsap.timeline();
        let matchMedia = gsGsap.matchMedia();

        matchMedia.add("(max-width: 1023px)", () => {
          ScrollTrigger.create({
            trigger: this.intro,
            pin: true,
            scrub: true,
            anticipatePin: 1,
            start: () => `top top+=${52}`,
            end: () => `+=${Util.winSize().h * 1.5}`,
            animation: introTlMo,
          })
          introTlMo
            .to(this.headlineDesc[1], {yPercent: -50, opacity: 1, duration: 0.25}, "<+=0.1")
            .to(this.headlineDesc[1], { duration: 0.2 , delay: 0.2})
        })

      //  document.querySelectorAll('img').forEach((img)  => {
      //  img.addEventListener("load", () => {
      //    Util.renderRefresh()
      //    });
      //  })

      },

      resizeFunc: function () {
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
        obj : '.cp-trunk-full-visual-image'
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
          new win.g2.cpTrunkFullVisualImage.Component(this.obj.eq(i));
        }
      }
    };
    return new Component();
  })();
  return Component;

}));
