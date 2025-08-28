(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpColorViewWithToggle = global.g2.cpColorViewWithToggle || {};
    global.g2.cpColorViewWithToggle.Component = factory();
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
                obj: container,
                typeBtnWrap: '.cp-color-view-with-toggle__type-btn-wrap',
                typeBtn: '.cp-color-view-with-toggle__type-btn',
                colorBtnGroup: '.cp-color-view-with-toggle__color-btn-group',
                colorBtn: '.cp-color-view-with-toggle__color-btn',
                tabPanel: '.cp-color-view-with-toggle__tab-panel',
                tabPanelgroup: '.cp-color-view-with-toggle__tab-panel-group',
                imgBox: '.cp-color-view-with-toggle__img-box',
                desc: '.cp-color-view-with-toggle__desc',
                breakPoint: 1023,
                customEvent: '.Component' + (new Date()).getTime() + Math.random(),
                tabsWrap: '.cp-color-view-with-toggle__tabs_wrap',
                tabBtn: '.cm-toggle-btn__tabs_wrap-btn',
                tabPanelWrap: '.cp-color-view-with-toggle__tab-panel-wrap',
                imgBoxWrap: '.cp-color-view-with-toggle__img-wrap'
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init: function () {
                // type 목록
                this.types = this.obj[0].dataset.colorViewTypes.split(',')

                // 현재 type - index
                this.typeIndex = Number(this.obj[0].dataset.colorViewActiveTypeIndex)

                // 현재 type
                this.type = this.types[this.typeIndex]

                this.typeHistory = [this.type, this.type]

                // type 전환시 초기화 할 탭 목록
                this.initialTabs = this.obj[0].dataset.colorViewInitialTabs.split(',')
                this.initialTabsDefault = JSON.parse(this.obj[0].dataset.colorViewInitialTabsDefault)
                this.excludedColors = JSON.parse(this.obj[0].dataset.colorViewExcluded)

                // 타입 별 노출 제외 색상 변환
                Object.entries(this.excludedColors).map(([key]) => {
                    Object.entries(this.excludedColors[key]).map(([subKey, value]) => {
                        this.excludedColors[key][subKey] = value.split(",")
                    })
                })

                this.toggle = Object.keys(this.excludedColors)[0]

                this.tabHistory = [this.initialTabs[this.typeIndex], this.initialTabs[this.typeIndex]]

                Util.loadToRefresh(this.obj);
                Util.bindLazyLoad(this.obj);
                this.setElements()
                this.cloneElements()
                this.activeTabPanel()
                this.changeType()
                this.changeColor()
                this.resizeFunc()
                this.bindEvents()
                this.activeTabBtn()
            },
            setElements: function () {
                this.typeBtns = Array.from(this.obj[0].querySelectorAll(this.opts.typeBtn))
                this.colorBtnGroups = Array.from(this.obj[0].querySelectorAll(this.opts.colorBtnGroup))
                this.colorBtns = Array.from(this.obj[0].querySelectorAll(this.opts.colorBtn))
                this.tabPanelGroups = Array.from(this.obj[0].querySelectorAll(this.opts.tabPanelgroup))
                
                this.tabPanels = Array.from(this.obj[0].querySelectorAll(this.opts.tabPanel))
                this.bgCurrent = this.obj[0].querySelector(this.opts.bgCurrent)
                this.bgPrev = this.obj[0].querySelector(this.opts.bgPrev)
                this.tabsWrap = this.obj[0].querySelector(this.opts.tabsWrap)
                this.tabBtns = Array.from(this.obj[0].querySelectorAll(this.opts.tabBtn))
                this.tabPanelWrap = this.obj[0].querySelector(this.opts.tabPanelWrap)
                this.imgBox = Array.from(this.obj[0].querySelectorAll(this.opts.imgBox))
                this.imgBoxWraps = Array.from(this.obj[0].querySelector(this.opts.imgBoxWrap))
                this.desc = this.obj[0].querySelector(this.opts.desc)
            },
            resizeFunc: function () {
                this.isMobile = window.innerWidth <= 1023
                document.documentElement.style.setProperty('--app-height', window.innerHeight + 'px');
                
                this.changeElOrderForAccessibility()

                if (this.isMobile) {
                    setTimeout(() => {
                        this.customizeHeight()
                    }, 500)
                }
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
                $(win).on(this.changeEvents('resize load'), $.proxy(this.resizeFunc, this))
            },
            cloneElements: function () {
                let clonedColorBtnGroup
                let clonedDesc
                let clonedTypeBtnWrap
                this.tabPanelGroups.forEach((tabPanelgroup, tabPanelGroupIdx) => {
                    const tabPanels = tabPanelgroup.querySelectorAll(this.opts.tabPanel)
                    tabPanels.forEach((tabPanel, tabPanelIdx) => {
                        const imgBox = tabPanel.querySelector(this.opts.imgBoxWrap)
                        clonedColorBtnGroup = tabPanels[0].querySelector(this.opts.colorBtnGroup).cloneNode(true)
                        const commonContentWrap = this.tabPanelGroups[0].querySelectorAll(this.opts.tabPanel)[0]
                        clonedDesc = commonContentWrap.querySelector(this.opts.desc).cloneNode(true)
                        clonedTypeBtnWrap = commonContentWrap.querySelector(this.opts.typeBtnWrap).cloneNode(true)

                        if (!(tabPanelIdx == 0 && tabPanelGroupIdx == 0)) {
                            tabPanel.insertBefore(clonedTypeBtnWrap, imgBox)
                            tabPanel.insertBefore(clonedDesc, imgBox)
                        }
                        if (tabPanelIdx !== 0) {
                            tabPanel.insertBefore(clonedColorBtnGroup, imgBox)
                        }
                    })
                })
                
                this.setElements()
            },
            customizeHeight: function () {
                // 모바일 컨텐츠 높이 통일
                let tempArr = []
                let lagestLength
                const totalBtns = this.colorBtnGroups[0].querySelectorAll(this.opts.colorBtn).length // 등록된 버튼의 총 개수
                const singleBtnHeight = Math.max(...this.colorBtns.map(btn => btn.offsetHeight)) // 버튼 하나의 높이값
                const imgSize = Math.max(...this.imgBox.map(img => img.offsetHeight))
                const descSize = this.desc.offsetHeight
                const excludedItems = Object.entries(this.excludedColors) // 객체 배열로 전환
                excludedItems.forEach(element => {
                    const typeLength = Object.values(element[1])[0]
                    tempArr.push(typeLength[0].length === 0 ? 0 : typeLength.length)
                    lagestLength = Math.min(...tempArr)
                });

                const calcLength = totalBtns - lagestLength
                
                this.obj[0].style.setProperty('--color-view-lagest-height', null)
                // const lagestHeight = Math.max(...this.tabPanels.map(tabPanel => tabPanel.offsetHeight))
                this.obj[0].style.setProperty('--color-view-lagest-height', `${292 + imgSize + descSize + (calcLength * singleBtnHeight)}px`)
            },
            changeElOrderForAccessibility: function () {
                // pc, mo 상이한 디자인에 따라 컨텐츠 순서 변경(접근성 대응)
                this.tabPanelGroups.forEach((tabPanelgroup, tabPanelGroupIdx) => {
                    const tabPanels = tabPanelgroup.querySelectorAll(this.opts.tabPanel)
                    tabPanels.forEach((tabPanel, tabPanelIdx) => {
                        const targetDesc = tabPanel.querySelector(this.opts.desc)
                        const imgBox = tabPanel.querySelector(this.opts.imgBoxWrap)
                        if (this.isMobile) {
                            tabPanel.insertBefore(targetDesc, null)
                        } else {
                            tabPanel.insertBefore(targetDesc, imgBox)
                        }
                    })
                })
            },
            getMatchElementList: function (list, dataName, compareTarget) {
                return list.filter(item => item.dataset[dataName] === compareTarget)
            },
            activeTabPanel: function (focusParam) {
                
                const currentTabPanelGroup = this.getMatchElementList(this.tabPanelGroups, 'colorViewTabPanelGroup', this.typeHistory[1])[0]
                
                const currentTabPanels = Array.from(currentTabPanelGroup.querySelectorAll(this.opts.tabPanel))

                currentTabPanels.forEach(tabPanel => {
                    tabPanel.classList.remove('s-current')
                    tabPanel.classList.remove('s-prev')
                    tabPanel.setAttribute('aria-hidden', true)
                })
                
               

                this.getMatchElementList(currentTabPanels, 'colorViewTabPanel', this.tabHistory[0])[0].classList.add('s-prev')
                const currentPanel = this.getMatchElementList(currentTabPanels, 'colorViewTabPanel', this.tabHistory[1])[0]
                currentPanel.classList.add('s-current')
                currentPanel.setAttribute('aria-hidden', false)

                // tab style 초기화
                this.tabBtns.forEach(tabBtn => {
                    tabBtn.style.removeProperty('background')
                })

                // this.tabBtns.forEach(tabBtn => {
                //     if (tabBtn.classList.contains('s-active')) {
                //         tabBtn.style.background = currentPanel.dataset.btnColor
                //     }
                // })

                // 영역 내 버튼요소 tabindex 초기화
                this.obj[0].querySelectorAll(this.opts.typeBtn).forEach(btnItem => btnItem.setAttribute('tabindex', -1))
                this.obj[0].querySelectorAll(this.opts.colorBtn).forEach(btnItem => btnItem.setAttribute('tabindex', -1))

                // 현재 활성화된 탭 내 tabindex 활성화
                currentPanel.querySelectorAll(this.opts.typeBtn).forEach(btnItem => btnItem.setAttribute('tabindex', 0))
                currentPanel.querySelectorAll(this.opts.colorBtn).forEach(btnItem => btnItem.setAttribute('tabindex', 0))

                // focus
                const {onTypeBtn, onTabBtn} = focusParam || {}
                const activeColor = currentPanel.querySelector(`${this.opts.colorBtn}[data-color-view-btn="${this.tabHistory[1]}"]`)
                if (activeColor.classList.contains('s-inversion')) {
                    console.log*
                    this.tabsWrap.classList.add('is-inversion')
                } else {
                    this.tabsWrap.classList.remove('is-inversion')
                }

                if (onTypeBtn) {
                    currentPanel.querySelector(`${this.opts.typeBtn}[data-color-view-type="${this.typeHistory[1]}"]`).focus()
                }
                if (onTabBtn) {
                    currentPanel.querySelector(`${this.opts.colorBtn}[data-color-view-btn="${this.tabHistory[1]}"]`).focus()
                }

                this.setColorsByTab()
            },
            removeFirstCls: function () {
                this.obj[0].classList.remove('s-first')
            },
            changeType: function () {
                this.typeBtns.forEach((typeBtn => {
                    typeBtn.addEventListener('click', () => {
                        // s-first 제거 (초기 애니메이션 적용x)
                        this.removeFirstCls()

                        this.type = typeBtn.dataset.colorViewType

                        if (this.typeHistory.length >= 2) this.typeHistory.shift()
                        this.typeHistory.push(this.type)

                        // type 버튼 활성화
                        this.typeBtns.forEach(typeBtn => {
                            typeBtn.classList.remove('s-active')
                            typeBtn.setAttribute('aria-selected', false)
                        })
                        this.typeBtns.filter(typeBtn => typeBtn.dataset.colorViewType === this.type).forEach(typeBtn => {
                            typeBtn.classList.add('s-active')
                            typeBtn.setAttribute('aria-selected', true)
                        })

                        // 탭 패널 그룹 활성화
                        const currentTabPanelGroup = this.getMatchElementList(this.tabPanelGroups, 'colorViewTabPanelGroup', this.typeHistory[1])[0]
                        this.tabPanelGroups.forEach(tabPanelGroup => {
                            tabPanelGroup.classList.remove('s-current')
                            tabPanelGroup.classList.remove('s-prev')
                            tabPanelGroup.setAttribute('aria-hidden', true)
                        })
                        currentTabPanelGroup.setAttribute('aria-hidden', false)
                        currentTabPanelGroup.classList.add('s-current')

                        this.typeIndex = Array.prototype.indexOf.call(this.tabPanelGroups, currentTabPanelGroup)

                        // color 버튼, 탭 패널 초기화
                        this.tabHistory = [this.typeHistory[0] !== this.typeHistory[1] ? this.initialTabs[this.typeIndex] : this.tabHistory[1], this.initialTabs[this.typeIndex]]
                        // console.log(this.tabHistory)

                        const initialTab = this.initialTabsDefault[this.toggle].split(",")[this.types.indexOf(this.type)]

                        this.tabHistory = [this.typeHistory[0] !== this.typeHistory[1] ? initialTab : this.tabHistory[1], initialTab]

                        // color 버튼 활성화
                        this.activeColorBtn(currentTabPanelGroup)

                        // 탭 패널 활성화
                        this.activeTabPanel({
                            onTypeBtn: true,
                            onTabBtn: false,
                        })
                    })
                }))
            },
            changeColor: function () {
                this.colorBtns.forEach(colorBtn => {
                    colorBtn.addEventListener('click', () => {
                        // s-first 제거 (초기 애니메이션 적용x)
                        this.removeFirstCls()

                        const panelName = colorBtn.dataset.colorViewBtn

                        if (this.tabHistory.length >= 2) this.tabHistory.shift()
                        this.tabHistory.push(panelName)

                        const currentTabPanelGroup = this.getMatchElementList(this.tabPanelGroups, 'colorViewTabPanelGroup', this.type)[0]

                        const tabPanels = this.getMatchElementList(this.tabPanels,'colorViewTabPanel', this.tabHistory[1])
                        if (tabPanels[0].classList.contains('s-inversion')) {
                            this.tabsWrap.classList.add('is-inversion')
                        } else {
                            this.tabsWrap.classList.remove('is-inversion')
                        }
                        // color 버튼 활성화
                        this.activeColorBtn(currentTabPanelGroup)

                        // 탭 패널 활성화
                        this.activeTabPanel({
                            onTypeBtn: false,
                            onTabBtn: true,
                        })
                    })
                })
            },
            activeColorBtn: function (currentTabPanelGroup) {
                const currentTabPanelColorBtns = currentTabPanelGroup.querySelectorAll(this.opts.colorBtn)
                currentTabPanelColorBtns.forEach(colorBtn => {
                    colorBtn.classList.remove('s-active')
                    colorBtn.setAttribute('aria-selected', false)
                })
                this.getMatchElementList(Array.from(currentTabPanelColorBtns), 'colorViewBtn', this.tabHistory[1]).forEach(colorBtn => {
                    colorBtn.classList.add('s-active')
                    colorBtn.setAttribute('aria-selected', true)
                })
            },
            changeBtnColor: () => {
                console.log(this.tabHistory[1])
            },
            activeTabBtn: function () {
                let isDisabled = false
                this.tabBtns.forEach((tabBtn) => {
                    tabBtn.addEventListener('click', () => {
                        if(isDisabled) return
                        isDisabled = true
                        // s-first 제거 (초기 애니메이션 적용x)
                        this.removeFirstCls()

                        this.tabBtns.forEach((tab) => {
                            tab.classList.remove('s-active')
                            tab.setAttribute('aria-selected', false)
                        })
                        tabBtn.classList.add('s-active')
                        tabBtn.setAttribute('aria-selected', true)

                        if (tabBtn.classList.contains('cp-first-tab')) {
                            this.toggle = Object.keys(this.excludedColors)[0]
                            this.tabPanelWrap.classList.remove('is-sport')
                        } else {
                            this.toggle = Object.keys(this.excludedColors)[1]
                            this.tabPanelWrap.classList.add('is-sport')
                        }

                        const currentTabPanelGroup = this.getMatchElementList(this.tabPanelGroups, 'colorViewTabPanelGroup', this.type)[0]

                        this.typeIndex = Array.prototype.indexOf.call(this.tabPanelGroups, currentTabPanelGroup)

                        // color 버튼, 탭 패널 초기화
                        // this.tabHistory = [this.typeHistory[0] !== this.typeHistory[1] ? this.initialTabs[this.typeIndex] : this.tabHistory[1], this.initialTabs[this.typeIndex]]
                        const initialTab = this.initialTabsDefault[this.toggle].split(",")[this.types.indexOf(this.type)]
                        this.tabHistory = [this.tabHistory[1], initialTab]

                        // color 버튼 활성화
                        this.activeColorBtn(currentTabPanelGroup)

                        // 탭 패널 활성화
                        this.activeTabPanel({
                            onTypeBtn: false,
                            onTabBtn: true,
                        })

                        setTimeout(() => {
                        isDisabled = false
                        }, 500)
                    })
                })
            },
            setColorsByTab: function () {
                // console.log(this.excludedColors)
                // this.tabPanels.map(panel => {
                //     const currentGroup = panel.parentNode.parentNode.dataset['colorViewTabPanelGroup']
                //     const currentColor = panel.dataset['colorViewTabPanel']
                //     if(this.excludedColors[this.toggle][currentGroup].includes(currentColor)) {
                //         panel.style.visibility = 'hidden'
                //     }else{
                //         panel.style.visibility = 'visibility'
                //     }
                // })

                this.colorBtns.map(btn => {
                    const currentGroup = $(btn).closest("[data-color-view-tab-panel-group]")[0].dataset['colorViewTabPanelGroup']
                    const currentColor = btn.dataset['colorViewBtn']
                    btn.style.display = this.excludedColors[this.toggle][currentGroup].includes(currentColor) ? 'none' : ''
                })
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
                obj: '.cp-color-view-with-toggle'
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
                    new win.g2.cpColorViewWithToggle.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));
