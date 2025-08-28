(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpInteriorOverviewColorChip = global.g2.cpInteriorOverviewColorChip || {};
    global.g2.cpInteriorOverviewColorChip.Component = factory();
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
                cpInner: '.cp-interior-overview-color-chip__inner',
                cpTabList: '.cp-interior-overview-color-chip__tab-list',
                cpTab: '.cp-interior-overview-color-chip__tab',
                cpPanelList: '.cp-interior-overview-color-chip__panel-list',
                cpPanel: '.cp-interior-overview-color-chip__panel',
                cpPanelTxt: '.cp-interior-overview-color-chip__panel-txt',
                cpPanelTitle: '.cp-interior-overview-color-chip__panel-title',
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
                this.setPanelHeight();

                if (!this.scrollNone) {
                    this.scrollMaskingFuncMo();
                    this.scrollMaskingFuncPc();
                }

                this.clickMaskingFunc();
            },
            setElements: function () {
                this.cpRoot = this.obj[0];
                this.cpInner = this.obj[0].querySelector(this.opts.cpInner);
                this.cpTabList = this.obj[0].querySelector(this.opts.cpTabList);
                this.cpTabs = Array.from(this.obj[0].querySelectorAll(this.opts.cpTab));
                this.cpPanelList = this.obj[0].querySelector(this.opts.cpPanelList);
                this.cpPanels = Array.from(this.obj[0].querySelectorAll(this.opts.cpPanel));
                this.cpPanelTxts = Array.from(this.obj[0].querySelectorAll(this.opts.cpPanelTxt));
                this.winWidth = window.innerWidth;
                this.winHeight = window.innerHeight;
                this.deviceType = this.setDeviceType();
                this.subNaviHeight = 0;
                this.tabWidth = 0;
                this.panelHeight = 0;
                this.panelArr = [];
                this.panelIdx = -1;
                this.colorChipCnt = 0;
                this.scrollNone = (this.cpInner.classList.contains('scroll-none'));
                this.POLYGON_START = 'polygon(0% 100%, 100% 100%, 100% 0%, 0% 0%)';
                this.POLYGON_END = 'polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)';
                this.moSt = [];
                this.pcSt = [];
                this.innerHeight = (this.winWidth < 1024) ? this.cpInner.offsetHeight + 52 : this.cpInner.offsetHeight + 60;

                if (this.scrollNone) {
                    this.cpRoot.setAttribute('tabindex', '0');
                }

                this.cpTabs.forEach((cpTab, idx) => {
                    const dataColorChip = cpTab.dataset.colorChip;
                    const panelTitle = this.cpPanels[idx].querySelector(`${this.opts.cpPanelTitle} span.is-pc`).innerText;
                    cpTab.setAttribute('id', `colorChipTab${idx}`);
                    cpTab.setAttribute('aria-controls', `colorChipPanel${idx}`);
                    cpTab.setAttribute('aria-label', panelTitle);

                    if (this.scrollNone) {
                        cpTab.setAttribute('tabindex', '0');
                    }

                    if (dataColorChip != undefined && dataColorChip != "") {
                        const dataColorChipArr = dataColorChip.split('|');
                        const dataColorChipCnt = dataColorChipArr.length;

                        if (dataColorChipCnt == 1) {
                            cpTab.style.backgroundColor = dataColorChipArr[0];
                            this.tabWidth = this.tabWidth + 40;
                            this.colorChipCnt++;
                        } else if (dataColorChipCnt > 1) {
                            cpTab.style.backgroundImage = `linear-gradient(to bottom, ${dataColorChipArr[0]} 50%, ${dataColorChipArr[1]} 50%)`;
                            this.tabWidth = this.tabWidth + 40;
                            this.colorChipCnt++;
                        } else {
                            cpTab.style.display = "none";
                        }
                    } else {
                        cpTab.style.display = "none";
                    }
                });

                this.cpPanels.forEach((cpPanel, idx) => {
                    let cpPanelImg = cpPanel.querySelector(".cp-interior-overview-color-chip__panel-img");

                    cpPanel.setAttribute('id', `colorChipPanel${idx}`);
                    cpPanel.setAttribute('aria-labelledby', `colorChipTab${idx}`);

                    if (!this.scrollNone) {
                        cpPanel.setAttribute('tabindex', '0');
                    }

                    if (cpPanelImg) {
                        cpPanelImg.style.zIndex = (this.cpPanels.length - idx) * 10;
                    }
                });

                this.cpRoot.style.setProperty('--tab-width', `${this.tabWidth}px`);
                this.cpRoot.dataset.colorChipCnt = this.colorChipCnt;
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
                this.winWidth = window.innerWidth;
                this.winHeight = window.innerHeight;
                this.innerHeight = (this.winWidth < 1024) ? this.cpInner.offsetHeight + 52 : this.cpInner.offsetHeight + 60;

                if (!this.deviceType) {
                    this.deviceType = _this.setDeviceType();
                    this.setSubNaviHeight();
                } else {
                    let nowDeviceType = _this.setDeviceType();

                    if (this.deviceType !== nowDeviceType) {
                        this.deviceType = nowDeviceType;
                        this.setSubNaviHeight();
                    }
                }

                let innerRect = this.cpInner.getBoundingClientRect();
                let heightGap = innerRect.height - (this.winHeight - this.subNaviHeight);
                let paddingGap = this.scrollNone ? ((this.winWidth < 1024) ? 40 : 120) : 0;
                let boundary = innerRect.top - this.subNaviHeight + heightGap - paddingGap;

                if (boundary < 0) {
                    this.setPanelHeight(heightGap);
                } else {
                    this.setPanelHeight();
                }
            },
            scrollFunction: function () {
                const _this = this;
                let innerRect = this.cpInner.getBoundingClientRect();
                let heightGap = innerRect.height - (this.winHeight - this.subNaviHeight);
                let paddingGap = this.scrollNone ? ((this.winWidth < 1024) ? 40 : 120) : 0;
                let boundary = innerRect.top - this.subNaviHeight + heightGap - paddingGap;

                if (boundary < 0) {
                    this.setPanelHeight(heightGap);
                } else {
                    this.setPanelHeight();
                }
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
            setPanelHeight: function(heightGap) {
                let tabTop = 0;
                let panelTop = 0;
                let panelHeight = 0;
                let panelEtHeight = 0;

                heightGap = (!isNaN(heightGap)) ? heightGap : 0;

                this.cpPanelTxts.forEach((cpPanelTxt) => {
                    cpPanelTxt.style.height = "auto";

                    if (panelHeight < Math.floor(cpPanelTxt.offsetHeight)) {
                        panelHeight = Math.floor(cpPanelTxt.offsetHeight);
                    }
                });

                this.cpPanelTxts.forEach((cpPanelTxt) => {
                    let cpPanelObj = cpPanelTxt.closest(this.opts.cpPanel);

                    cpPanelTxt.style.height = `${panelHeight}px`;

                    let cpPanelEyebrow = cpPanelObj.querySelector(".cp-interior-overview-color-chip__panel-eyebrow");
                    let cpPanelTitle = cpPanelObj.querySelector(this.opts.cpPanelTitle);
                    let panelEyebrowHeight = cpPanelEyebrow ? cpPanelEyebrow.offsetHeight : 0;
                    let panelTitlewHeight = cpPanelTitle ? cpPanelTitle.offsetHeight : 0;

                    if (panelEtHeight < panelEyebrowHeight + panelTitlewHeight) {
                        panelEtHeight = panelEyebrowHeight + panelTitlewHeight;
                    }
                });

                if (this.winWidth < 1024) {
                    tabTop = this.winHeight - this.subNaviHeight - panelHeight + heightGap;
                } else {
                    tabTop = this.winHeight - this.subNaviHeight - panelHeight + panelEtHeight + heightGap;
                }

                panelTop = this.winHeight - this.subNaviHeight - panelHeight + heightGap;

                setTimeout(() => {
                    this.cpRoot.style.setProperty('--tab-top', `${tabTop}px`);
                    this.cpRoot.style.setProperty('--panel-top', `${panelTop}px`);
                }, 50);
            },
            setAriaAttribute: function (target, isSelected) {
                const ariaLabel = target.getAttribute('aria-label')?.split(':')[0];
                if (isSelected) {
                    target.setAttribute('aria-selected', true);
                    target.setAttribute('aria-label', `${ariaLabel}: 선택됨`);
                } else {
                    target.setAttribute('aria-selected', false);
                    target.setAttribute('aria-label', `${ariaLabel}: 선택 안됨`);
                }
            },
            setScrollPosition: function (type, obj, idx, lastIdx, progress) {
                let prog = 0;

                if (idx < lastIdx) {
                    const scrollPositionTop = (obj2, idx2) => {
                        this.cpTabs.forEach((cpTab) => {
                            this.setAriaAttribute(cpTab, false);
                        });

                        this.cpPanels.forEach((cpPanel) => {
                            cpPanel.classList.remove('active');
                        });

                        if (idx2 < this.cpTabs.length - 1) {
                            this.setAriaAttribute(this.cpTabs[idx2 + 1], true);
                            obj2.nextElementSibling.classList.add('active');
                            this.panelIdx = idx2 + 1;
                        }
                    }

                    const scrollPositionBottom = (obj2, idx2) => {
                        this.cpTabs.forEach((cpTab) => {
                            this.setAriaAttribute(cpTab, false);
                        });

                        this.cpPanels.forEach((cpPanel) => {
                            cpPanel.classList.remove('active');
                        });

                        if (idx2 < this.cpTabs.length) {
                            this.setAriaAttribute(this.cpTabs[idx2], true);
                            obj2.classList.add('active');
                            this.panelIdx = idx2;
                        }
                    }

                    let cpPanelImg = obj.querySelector(".cp-interior-overview-color-chip__panel-img");

                    if (cpPanelImg) {
                        gsGsap.to(cpPanelImg, {
                            clipPath: progress * 100 < 50 ? this.POLYGON_START : this.POLYGON_END,
                            snap: {
                                y: 200,
                            }
                        });
                    }

                    if (type == "refresh") {
                        if (progress * 100 > 50) {
                            scrollPositionTop(obj, idx);
                        } else if (progress > 0 && progress * 100 < 50) {
                            scrollPositionBottom(obj, idx);
                        }
                    } else if (type == "update") {
                        if ((prog < 50 || prog == 100) && progress * 100 > 50) {
                            scrollPositionTop(obj, idx);
                        } else if ((prog > 50 || prog == 0) && progress * 100 < 50) {
                            scrollPositionBottom(obj, idx);
                        }
                    }
                }

                if (type == "update") {
                    prog = progress * 100;
                }
            },
            clickMaskingFunc: function () {
                const _this = this;

                const handleMaskingFunc = (obj, idx) => {
                    _this.cpTabs.forEach((cpTab) => {
                        this.setAriaAttribute(cpTab, false);
                    });

                    _this.cpPanels.forEach((cpPanel) => {
                        cpPanel.classList.remove('active');
                    });

                    if (idx > _this.panelIdx && idx > 0) {
                        for (let i=0; i<idx; i++) {
                            let cpPanelImg = _this.cpPanels[i]?.querySelector(".cp-interior-overview-color-chip__panel-img");

                            if (cpPanelImg) {
                                gsGsap.to(cpPanelImg, {
                                    clipPath: _this.POLYGON_END,
                                });
                            }
                        }
                    } else if (idx < _this.panelIdx) {
                        for (let i=idx; i<_this.panelIdx; i++) {
                            let cpPanelImg = _this.cpPanels[i]?.querySelector(".cp-interior-overview-color-chip__panel-img");

                            if (cpPanelImg) {
                                gsGsap.to(cpPanelImg, {
                                    clipPath: _this.POLYGON_START,
                                });
                            }
                        }
                    }

                    this.setAriaAttribute(obj, true);
                    _this.panelIdx = idx;

                    if (_this.cpPanels[idx] != undefined) {
                        _this.cpPanels[idx].classList.add('active');

                        if (!_this.scrollNone) {
                            window.scrollTo(0, _this.panelArr[idx].start);
                        }
                    }
                }

                this.cpTabs.forEach((cpTab, idx) => {
                    if (idx == 0) {
                        handleMaskingFunc(cpTab, idx);
                    }

                    cpTab.addEventListener('click', () => handleMaskingFunc(cpTab, idx));
                    cpTab.addEventListener('focus', () => handleMaskingFunc(cpTab, idx));
                });

                this.cpPanels.forEach((cpPanel, idx) => {
                    cpPanel.addEventListener('focus', () => handleMaskingFunc(this.cpTabs[idx], idx));
                });
            },
            scrollMaskingFuncMo: function () {
                const _this = this;
                const lastIdx = this.cpPanels.length - 1;
                let matchMedia = gsGsap.matchMedia();

                matchMedia.add("(max-width: 1023px)", () => {
                    if (this.pcSt.length > 0) {
                        this.pcSt.forEach(trigger => trigger.kill());
                        this.pcSt = [];
                    }
        
                    if (this.moSt.length == 0) {
                        this.cpInner.removeAttribute('style');

                        this.cpPanels.forEach((obj, idx) => {
                            this.moSt[idx] = ScrollTrigger.create({
                                id: `colorChipPanel${idx}`,
                                trigger: obj,
                                pin: this.cpInner,
                                anticipatePin: (idx === 0) ? 1 : 0,
                                invalidateOnRefresh: true,
                                //markers: true,
                                start: () => `top+=${(this.innerHeight * 2 * idx) - this.subNaviHeight}`,
                                end: () => `top+=${(this.innerHeight * 2 * idx + (idx < lastIdx ? this.innerHeight * 2 : 0)) - this.subNaviHeight}`,
                                onRefresh: (self) => {
                                    _this.setScrollPosition("refresh", obj, idx, lastIdx, self.progress);
                                },
                                onUpdate: (self) => {
                                    _this.setScrollPosition("update", obj, idx, lastIdx, self.progress);
                                },
                            });
        
                            this.panelArr[idx] = ScrollTrigger.getById(`colorChipPanel${idx}`);
                        });
                    } else {
                        this.moSt.forEach(trigger => trigger.refresh());
                    }
                });
            },
            scrollMaskingFuncPc: function () {
                const _this = this;
                const lastIdx = this.cpPanels.length - 1;
                let matchMedia = gsGsap.matchMedia();

                matchMedia.add("(min-width: 1024px)", () => {
                    if (this.moSt.length > 0) {
                        this.moSt.forEach(trigger => trigger.kill());
                        this.moSt = [];
                    }
        
                    if (this.pcSt.length == 0) {
                        this.cpInner.removeAttribute('style');

                        this.cpPanels.forEach((obj, idx) => {
                            this.pcSt[idx] = ScrollTrigger.create({
                                id: `colorChipPanel${idx}`,
                                trigger: obj,
                                pin: this.cpInner,
                                anticipatePin: (idx === 0) ? 1 : 0,
                                invalidateOnRefresh: true,
                                //markers: true,
                                start: () => `top+=${(this.innerHeight * idx) - this.subNaviHeight}`,
                                end: () => `top+=${(this.innerHeight * idx + (idx < lastIdx ? this.innerHeight : 0)) - this.subNaviHeight}`,
                                onRefresh: (self) => {
                                    _this.setScrollPosition("refresh", obj, idx, lastIdx, self.progress);
                                },
                                onUpdate: (self) => {
                                    _this.setScrollPosition("update", obj, idx, lastIdx, self.progress);
                                },
                            });
        
                            this.panelArr[idx] = ScrollTrigger.getById(`colorChipPanel${idx}`);
                        });
                    } else {
                        this.pcSt.forEach(trigger => trigger.refresh());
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
                obj: '.cp-interior-overview-color-chip'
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
                    new win.g2.cpInteriorOverviewColorChip.Component(this.obj.eq(i));
                }
            }
        };
        
        return new Component();
    })();
    
    return Component;
}));
