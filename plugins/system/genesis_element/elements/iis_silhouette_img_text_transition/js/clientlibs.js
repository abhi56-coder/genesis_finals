(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpSilhouetteImgTextTransition = global.g2.cpSilhouetteImgTextTransition || {};
    global.g2.cpSilhouetteImgTextTransition.Component = factory();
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
                inner: '.cp-silhouette-img-text-transition__inner',
                intro: '.cp-silhouette-img-text-transition__intro',
                headline: '.cp-silhouette-img-text-transition__headline',
                introImg: '.cp-silhouette-img-text-transition__intro-img',
                introImgs: '.cp-silhouette-img-text-transition__intro-img img',
                introDimmed: '.cp-silhouette-img-text-transition__intro--dimmed',
                item: '.cp-silhouette-img-text-transition__item',
                itemDim: '.cp-silhouette-img-text-transition__item--dimmed',
                text: '.cp-silhouette-img-text-transition__text',
                textDim: '.cp-silhouette-img-text-transition__text-dimmed',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                Util.bindLazyLoad(this.obj);
                this.setElements()
                this.buildPc()
                this.buildMo()
                this.bindEvents(true)
            },
            setElements : function () {
                this.inner = this.obj.find(this.opts.inner)
                this.intro = this.obj.find(this.opts.intro)
                this.headline = this.obj.find(this.opts.headline)
                this.headlineDim = this.obj.find(this.opts.headlineDim)
                this.introImg = this.obj.find(this.opts.introImg)
                this.introImgs = this.obj.find(this.opts.introImgs)
                this.introDimmed = this.obj.find(this.opts.introDimmed)
                this.item = Array.from(this.obj[0].querySelectorAll(this.opts.item))
                this.itemDim = Array.from(this.obj[0].querySelectorAll(this.opts.itemDim))
                this.text = Array.from(this.obj[0].querySelectorAll(this.opts.text))
                this.textDim = Array.from(this.obj[0].querySelectorAll(this.opts.textDim))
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
            buildPc : function () {
                const introTlPc = gsGsap.timeline();
                const matchMedia = gsGsap.matchMedia();

                matchMedia.add("(min-width: 1024px)", () => {
                    const st = ScrollTrigger.create({
                        trigger: this.intro,
                        pin: true,
                        scrub: true,
                        anticipatePin: 1,
                        start: () => `top top`,
                        end: () => `+=${Util.winSize().h * 2}`,
                        animation: introTlPc,
                    });
                     
                    introTlPc.set(this.introImgs, {xPercent: -18})
                             .to(this.introDimmed, {opacity: 0})
                             .to(this.headline[0], {opacity:0, yPercent: -63, duration: 0.6},"<")
                             .to(this.introImgs, {xPercent: 0, duration: 0.6},"<")
                             .to(this.introImg[1], {opacity: 1})
                             .to(this.text[0],{y:0, opacity: 1, duration: 0.3},"<+=0.3")
                             .to(this.textDim[0], {opacity: 1, duration: 0.3},"<")
                             .to(this.introImg[0], {opacity: 0})   

                    // 접근성 제어 
                    this.text[0].addEventListener('focus', () => {
                        st.scroll(st.start + Util.winSize().h * 2);
                    })         
                });

                matchMedia.add("(min-width: 1024px", () => {
                    this.item.forEach((el, index) => {
                        const dimmedTlPc = gsGsap.timeline();
                        ScrollTrigger.create({
                            trigger: el,
                            scrub: true,
                            anticipatePin: 1,
                            start: () => `top-=75% top`,
                            end: () => `bottom bottom`,
                            animation: dimmedTlPc,
                        });
                
                        dimmedTlPc.to(this.itemDim[index], {opacity: 0})
                    });
                });

                matchMedia.add("(min-width: 1024px", () => {
                    this.item.forEach((el, index) => {
                        const textTlPc = gsGsap.timeline();
                        const stText = ScrollTrigger.create({
                            trigger: el,
                            pin: true,
                            scrub: true,
                            anticipatePin: 1,
                            start: () => `top top`,
                            end: () => `+=${Util.winSize().h * 2}`,
                            animation: textTlPc,
                        });
                
                        textTlPc.to(this.text[index + 1], {opacity: 1})
                                .to(this.textDim[index +1], {opacity: 1},"<")

                        // 접근성 제어 
                        this.text[index + 1].addEventListener('focus', () => {
                            stText.scroll(stText.start + Util.winSize().h * 2);
                        })          
                    });
                });

            },
            buildMo : function () {
                const introTlMo = gsGsap.timeline();
                const matchMedia = gsGsap.matchMedia();

                matchMedia.add("(max-width: 1023px)", () => {
                    const st = ScrollTrigger.create({
                        trigger: this.intro,
                        pin: true,
                        scrub: true,
                        anticipatePin: 1,
                        start: () => `top top`,
                        end: () => `+=${Util.winSize().h * 2}`,
                        animation: introTlMo,
                    })
                    introTlMo.set(this.introImgs, {xPercent: -35})
                             .to(this.introDimmed, {opacity: 0, duration: 2.5})
                             .to(this.headline[0], {opacity: 0 ,yPercent: -40},"<")
                             .to(this.introImgs, {xPercent: 0})
                             .to(this.introImg[1], {opacity: 1})
                             .to(this.text[0],{y:0, opacity: 1, duration: 0.3},"<+=0.3")
                             .to(this.textDim[0], {opacity: 1, duration: 0.3},"<")
                             .to(this.introImg[0], {opacity: 0})

                    // 접근성 제어 
                    this.text[0].addEventListener('focus', () => {
                        st.scroll(st.start + Util.winSize().h * 2);
                    })             
                })
                matchMedia.add("(max-width: 1023px", () => {
                    this.item.forEach((el,index) => {
                        const dimmedTlMo = gsGsap.timeline();  
                        ScrollTrigger.create({
                            trigger: el,
                            scrub: true,
                            anticipatePin: 1,
                            start: () => `top-=65% top`,
                            end: () => `bottom bottom`,
                            animation: dimmedTlMo,  
                        });
                        
                        dimmedTlMo.to(this.itemDim[index], {opacity: 0});
                    });
                });

                matchMedia.add("(max-width: 1023px", () => {
                    this.item.forEach((el,index) => {
                        const textTlMo = gsGsap.timeline();  
                        const stText = ScrollTrigger.create({
                            trigger: el,
                            pin: true,
                            scrub: true,
                            anticipatePin: 1,
                            start: () => `top top`,
                            end: () => `+=${Util.winSize().h * 2}`,
                            animation: textTlMo,  
                        });
                        
                        textTlMo.to(this.text[index + 1], {opacity: 1})
                                .to(this.textDim[index +1], {opacity: 1},"<")

                        // 접근성 제어 
                        this.text[index + 1].addEventListener('focus', () => {
                            stText.scroll(stText.start + Util.winSize().h * 2);
                        })            
                    });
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
                obj : '.cp-silhouette-img-text-transition'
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
                    new win.g2.cpSilhouetteImgTextTransition.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));