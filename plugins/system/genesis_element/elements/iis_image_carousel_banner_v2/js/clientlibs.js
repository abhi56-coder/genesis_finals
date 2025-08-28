(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpImageCarouselBannerV2 = global.g2.cpImageCarouselBannerV2 || {};
    global.g2.cpImageCarouselBannerV2.Component = factory();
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
                cpBannerList: '.cp-image-carousel-banner-v2__banner-list>li',
                cpBannerBtn: '.cp-image-carousel-banner-v2__banner-btn>button, .cp-image-carousel-banner-v2__banner-btn>a',
                cpDimmed: '.cp-image-carousel-banner-v2__dimmed',
                cpTopBtn: '.cp-image-carousel-banner-v2__top-btn',
                customEvent: '.Component' + (new Date()).getTime() + Math.random(),
            };
            
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }

        Component.prototype = {
            init: function () {
                this.setElements();
                this.makeTopBtn();
                this.bindEvents();
                this.setSubNaviHeight();
                this.setDimmedBackground();
                this.setTextPosition();
                this.hideTopBtn();
                this.build();
            },
            setElements: function () {
                this.cpRoot = this.obj[0];
                this.cpBannerLists = Array.from(this.obj[0].querySelectorAll(this.opts.cpBannerList));
                this.cpBannerBtns = Array.from(this.obj[0].querySelectorAll(this.opts.cpBannerBtn));
                this.cpDimmed = this.obj[0].querySelector(this.opts.cpDimmed);
                this.cpTopBtn = this.obj[0].querySelector(this.opts.cpTopBtn);
                this.winWidth = window.innerWidth;
                this.winHeight = window.innerHeight;
                this.deviceType = this.setDeviceType();
                this.subNaviHeight = 0;
                this.dataMoveCp = "";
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

                this.setTextPosition();
            },
            scrollFunction: function () {
                const _this = this;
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
            makeTopBtn: function() {
                document.querySelectorAll(this.opts.cpTopBtn).forEach((val) => {
                    val.remove();
                });

                let topBtnHtml = document.createElement('button');

                topBtnHtml.classList.add('cp-image-carousel-banner-v2__top-btn');
                topBtnHtml.innerHTML = `<span class="blind"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M8 18.5H18V8.5M6 6.5L17.5 18" stroke="white" stroke-width="2"/>
                    </svg>`;

                document.getElementById("app").appendChild(topBtnHtml);
                this.cpTopBtn = document.querySelector(this.opts.cpTopBtn);
            },
            setSubNaviHeight: function() {
                this.subNaviHeight = (this.winWidth < 1024) ? 52 : 60;
                this.subNaviHeight = document.querySelector('.site-navi-bar__sub')?.offsetHeight || document.querySelector('.site-navi-bar__main')?.offsetHeight || this.subNaviHeight;
            },
            setDimmedBackground: function(obj) {
                if (!obj && this.cpBannerLists.length > 0) {
                    obj = this.cpBannerLists[0];
                }

                if (obj) {
                    let cpBannerImg = obj.querySelector("img.is-active").dataset.srcset;

                    if (cpBannerImg == undefined) {
                        cpBannerImg = obj.querySelector("img.is-active").getAttribute('src');
                    }

                    if (this.cpDimmed) {
                        this.cpDimmed.style.backgroundImage = `url(${cpBannerImg})`;
                    }
                }
            },
            handleTextPosition: function(obj, overFlag) {
                const cpBannerTxt = obj.querySelector(".cp-image-carousel-banner-v2__banner-txt");
                const cpBannerDesc = obj.querySelector(".cp-image-carousel-banner-v2__banner-desc");
                const cpBnnerBtns = obj.querySelectorAll(".cp-image-carousel-banner-v2__banner-btn>button, .cp-image-carousel-banner-v2__banner-btn>a");

                if (cpBannerTxt) {
                    const cpBannerDescHeight = (cpBannerDesc) ? cpBannerDesc.offsetHeight : 0;
                    const cpTranslate = (this.winWidth >= 1024 && !overFlag) ? cpBannerDescHeight : 0;
                    const cpOpacity = (this.winWidth >= 1024 && !overFlag) ? 0 : 1;

                    cpBannerTxt.style.transform = `translateY(${cpTranslate}px)`;

                    if (cpBannerDesc) {
                        cpBannerDesc.style.opacity = cpOpacity;
                    }

                    Array.from(cpBnnerBtns).forEach((cpBnnerBtn) => {
                        cpBnnerBtn.querySelector("svg").style.transform = `translateY(${cpTranslate}px)`;
                        cpBnnerBtn.querySelector("svg").style.opacity = cpOpacity;
                    });
                }
            },
            setTextPosition: function() {
                this.cpBannerLists.forEach((cpBannerList) => {
                    this.handleTextPosition(cpBannerList, false);
                });
            },
            hideTopBtn: function() {
                if (this.dataMoveCp != "") {
                    const moveCpWrap = document.querySelector(`#${this.dataMoveCp}`);
                    const options = {
                        root: null,
                        theshold: [0, 0.5, 1],
                    };

                    const callback = (entries, observer) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting && this.cpTopBtn) {
                                this.cpTopBtn.style.display = "none";
                                this.dataMoveCp = "";
                                observer.unobserve(entry.target);
                                if (moveCpWrap) {
                                    observer2.unobserve(moveCpWrap);
                                }
                            }
                        });
                    }

                    const callback2 = (entries, observer) => {
                        entries.forEach(entry => {
                            if (!entry.isIntersecting && this.cpTopBtn) {
                                this.cpTopBtn.style.display = "none";
                                this.dataMoveCp = "";
                                observer.unobserve(this.cpRoot);
                                observer2.unobserve(entry.target);
                            }
                        });
                    }

                    let observer = new IntersectionObserver(callback, options);
                    let observer2 = new IntersectionObserver(callback2, options);

                    observer.observe(this.cpRoot);
                    if (moveCpWrap) {
                        observer2.observe(moveCpWrap);
                    }
                }
            },
            build: function () {
                const _this = this;

                const scrollMoveTop = () => {
                    let location = document.querySelector(".cp-image-carousel-banner-v2").offsetTop;
                    
                    window.scrollTo({top: (location - this.subNaviHeight), behavior: 'smooth'});
                }

                const scrollMoveCp = (moveCpId) => {
                    let location = document.querySelector(`#${moveCpId}`)?.offsetTop;
                    
                    window.scrollTo({top: (location - this.subNaviHeight), behavior: 'smooth'});

                    setTimeout(() => {
                        if (this.cpTopBtn) {
                            this.cpTopBtn.style.display = "block";
                            this.dataMoveCp = moveCpId;
                        }
                    }, 800);
                }

                this.cpBannerLists.forEach((cpBannerList) => {
                    cpBannerList.addEventListener('mouseenter', function(event) {
                        _this.setDimmedBackground(this);
                        _this.handleTextPosition(this, true);
                    });

                    cpBannerList.addEventListener('mouseleave', function(event) {
                        _this.handleTextPosition(this, false);
                        this.blur();
                    });

                    cpBannerList.addEventListener('focus', function(event) {
                        _this.setDimmedBackground(this);
                        _this.handleTextPosition(this, true);
                    });

                    cpBannerList.addEventListener('blur', function(event) {
                        _this.handleTextPosition(this, false);
                    });

                    if (cpBannerList.querySelectorAll("button, a").length == 0) {
                        cpBannerList.setAttribute('tabindex', '0');
                    }
                });

                this.cpBannerBtns.forEach((cpBannerBtn) => {
                    cpBannerBtn.addEventListener('click', function(event) {
                        if (this.classList.contains('anchor-banner-btn')) {
                            scrollMoveCp(this.getAttribute('data-move-cp'));
                        }
                        
                        this.blur();
                    });

                    cpBannerBtn.addEventListener('focus', function(event) {
                        _this.setDimmedBackground(this.closest("li"));
                        _this.handleTextPosition(this.closest("li"), true);
                    });

                    cpBannerBtn.addEventListener('blur', function(event) {
                        _this.handleTextPosition(this.closest("li"), false);
                    });
                });

                window.addEventListener('scroll', function() {
                    _this.hideTopBtn();
                });

                if (this.cpTopBtn) {
                    this.cpTopBtn.addEventListener('click', function(event) {
                        scrollMoveTop();
                    });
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
} (this, function () { 
    'use strict';
    
    var Component = (function (isUndefined) {
        var win = window,
            $ = win.jQuery,
            Util = win.G2.util;
            
        function Component (args) {
            var defParams = {
                obj: '.cp-image-carousel-banner-v2'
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
                    new win.g2.cpImageCarouselBannerV2.Component(this.obj.eq(i));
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
    global.g2.cpModalWithSpec = global.g2.cpModalWithSpec || {};
    global.g2.cpModalWithSpec.Component = factory();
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
                contentBody: '.cp-modal-with-spec__body',
                modalWrapper: '.cp-modal-with-spec__wrapper',
                pagination: '.cp-modal-with-spec__pagination',
                contentsCover: '.cp-modal-with-spec__media-cover',
                contents: '.cp-modal-with-spec__item',
                closeBtn: '.cp-modal-with-spec__close-wrap button',
                dimmArea: '.cp-modal-with-spec__dimmed',
                acorrdianBtn: '.cp-modal-with-spec__accordian-btn',
                acorrdianPanel: '.cp-modal-with-spec__accordian-panel',
                openModalBtn: '.js-modal-carousel-opener',
                fetchParams: '.cp-modal-with-spec__param',
                tabs: '.cp-modal-with-spec__tabs',
                accordian: '.cp-modal-with-spec__accordian',
                customEvent: '.Component' + (new Date()).getTime() + Math.random(), 
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init: function () {
                this.setElements();
                this.build();
            },
            setElements: function () {
                this.contentBody = this.obj[0].querySelector(this.opts.contentBody);
                this.modalWrapper = this.obj[0].querySelector(this.opts.modalWrapper);
                this.pagination = this.obj[0].querySelector(this.opts.pagination);
                this.contentsCover = this.obj[0].querySelector(this.opts.contentsCover);
                this.contents = this.obj[0].querySelectorAll(this.opts.contents);
                this.closeBtn = this.obj[0].querySelector(this.opts.closeBtn);
                this.dimmArea = this.obj[0].querySelector(this.opts.dimmArea);
                // this.openModalBtn = document.querySelectorAll(this.opts.openModalBtn);
                this.openModalBtn = this.obj[0].parentNode.querySelectorAll(this.opts.openModalBtn);
                this.fetchParams = this.obj[0].querySelectorAll(this.opts.fetchParams);
                this.tabs = this.obj[0].querySelector(this.opts.tabs);
                this.accordian = this.obj[0].querySelector(this.opts.accordian);
                this.contentsLength = this.contents.length;
                this.swiper;
                this.specData;
                this.fetchOption = {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'charset': 'UTF-8' },
                };

                //[웹접근성] popup wrap aria-modal 추가
                $(this.modalWrapper).attr('aria-modal', 'true');
            },
            bindEvents : function () {
                $(win).on(this.changeEvents('resize orientationchange'), $.proxy(this.resizeFunc, this));
            },
            resizeFunc : function () {
                if (!this.swiper && this.contentBody.offsetWidth > 0) {
                    this.buildSwiper();
                }
            },
            buildSwiper: function () { 
                const _this = this; 
                if (!this.swiper) {
                    if (window.innerWidth < 1024 || (window.innerWidth > 1023 && this.contentsLength > 3)) {
                        const swiperOption = {
                            slidesPerView: 'auto',
                            spaceBetween: 0,
                            pagination: { 
                                el: this.pagination,
                            },
                            deSticky: true,
                            loop: false,
                            on: {
                                resize: function () {
                                    _this.swiper.update();
                                }
                            },
                        }
                        this.swiper = new Swiper(this.contentsCover, swiperOption);
                    }
                } else {
                    if (window.innerWidth < 1024 || (window.innerWidth > 1023 && this.contentsLength > 3)) {
                        this.swiper.update();
                    } else {
                        this.swiper.destroy();
                    }
                }

            },
            getParam: function (obj) {
                const paramList = [];
                for(let key in obj) {
                    let value = obj[key];
                    if (typeof value === 'string' && value.includes(' ')) {
                        value = value.split(' ').join('+');
                    }
                    const param = `${key}=${value}`;
                    paramList.push(param);
                }
                const requestParam = paramList.join('&');
                return requestParam;
            },
            createElement: function (element, classList) {
                const _element = document.createElement(element);
                _element.classList.add(...classList);
                return _element;
            },
            paintTabs: function (tabList) {
                tabList.forEach((tab, i) => {
                    const li = this.createElement('li', i === 0 ? ['cp-modal-with-spec__tab', 'active'] : ['cp-modal-with-spec__tab']);
                    li.dataset.tabIndex = i;
                    li.innerText = tab;
                    this.tabs.append(li);

                    // [웹접근성] tabindex / aria-label 추가 및 keydown 이벤트 추가
                    if(i === 0) {
                        li.setAttribute('tabindex', '0');
                    } else {
                        li.setAttribute('tabindex', '-1');
                    }
                    li.addEventListener('keydown', function(e){
                    if(e.key === 'Enter' || e.keyCode === 13) {
                        const allEl = document.querySelectorAll('.cp-modal-with-spec__tab');
                        allEl.forEach(item => {
                            if(item !== this) {
                                item.classList.remove('active');
                            }
                        });
                        this.classList.add('active');
                    }
                    });
                    if(li.classList.contains('active')) {
                        li.setAttribute('aria-label', tab + ' : 내용 열림') ;
                    } else {
                        li.removeAttribute('aria-label');
                    }
                })

                //[웹접근성] tab 키보드로 포커싱 이동
                const tabListLen = this.obj[0].querySelectorAll('li').length;
                let currentFocusEl = this.obj[0].querySelector('.cp-modal-with-spec__tab');
                let currentIdUpdate = '';

                this.obj[0].querySelectorAll('.cp-modal-with-spec__tab').forEach((el, idx)=>{
                    el.addEventListener('focus', () => {
                        currentFocusEl = el;
                        const currentFocusId = currentFocusEl.textContent;
                        const currentIdAlter = currentFocusId.replace(/:.*/, '');
                        currentIdUpdate = currentIdAlter.replace(/[\s!@#$%^&*()_+={}\[\]:;"'<>,.?/\\|`~\-]/g, '');
                    })

                    el.addEventListener('keydown', (e) => {
                        switch (e.key) {
                            case 'ArrowLeft':
                                if (idx > 0) {
                                    const previousTab = this.obj[0].querySelectorAll('.cp-modal-with-spec__tab')[idx - 1];
                                    previousTab.focus();
                                    previousTab.click();
                                    currentFocusEl = previousTab;
                                }
                                break;
                            case 'ArrowRight':
                                if (idx < tabListLen - 1) {
                                    const nextTab = this.obj[0].querySelectorAll('.cp-modal-with-spec__tab')[idx + 1];
                                    nextTab.focus();
                                    nextTab.click();
                                    currentFocusEl = nextTab;
                                }
                                break;
                            default:
                                return;
                        }
                    });

                    el.addEventListener('keydown', (e) => {
                        if (e.key === 'Tab' && !e.shiftKey) {
                            e.preventDefault();
                            const tabContent = this.obj[0].querySelectorAll('.cp-modal-with-spec__accordian-li');
                            tabContent.forEach((cont) => {
                                const contTit = cont.querySelector('.el-title').textContent;
                                const titText = contTit.replace(/[\s!@#$%^&*()_+={}\[\]:;"'<>,.?/\\|`~\-]/g, '');
                                if(titText === currentIdUpdate) {
                                    const accorBtn = cont.querySelector('button');
                                    if(accorBtn) {
                                        accorBtn.focus();
                                    }
                                }
                            });
                        }
                    });


                })
            },
            paintAccordianList: function (contentObj) {
                const contentList = Object.entries(contentObj).sort((a, b) => a[1].index - b[1].index);
                contentList.forEach((content, i) => {
                    const li = this.createElement('li', i === 0 ? ['cp-modal-with-spec__accordian-li', 'active'] : ['cp-modal-with-spec__accordian-li']);
                    const title = this.createElement('div', ['cp-modal-with-spec__accordian-title']);
                    const panel = this.createElement('div', ['cp-modal-with-spec__accordian-panel']);
                    const button = this.createElement('button', ['cp-modal-with-spec__accordian-btn']);
                    const h3 = this.createElement('h3', ['el-title']);
                    h3.innerText = content[0];
                    button.dataset.panelIndex = i;
                    title.append(h3, button);
                    content[1].contents.forEach((set) => {
                        const setDiv = this.createElement('div', ['cp-modal-with-spec__accordian-panel-set']);
                        const setTile = this.createElement('h4', ['el-title']);
                        const setContent = this.createElement('div', ['el-content']);
                        setTile.innerHTML = set.itemNm;
                        setContent.innerHTML = set.itemTxt;
                        setDiv.append(setTile, setContent);
                        panel.append(setDiv);
                    });
                    li.append(title, panel);
                    this.accordian.append(li);

                    //[웹접근성] 아코디언 aria-label 추가
                    $(button).each((idx, btn) => {
                        const btnText = $(btn).prev('.el-title').text();
                        if($(btn).parents('li').hasClass('active')) {
                            $(btn).attr('aria-label', btnText + ' : 클릭해서 닫기');
                        } else {
                            $(btn).attr('aria-label', btnText + ' : 클릭해서 열기');
                        }
                    })
                });
            },
            paintData: function (dataList) {
                const tabList = [];
                const contentObj = {};
                dataList.forEach((data) => {
                    const tabTitle = data.tmplTitlName;
                    if (!tabList.includes(tabTitle)) {
                        tabList.push(tabTitle);
                    }
                    const content = {
                        itemNm: data.itemNm,
                        itemTxt: data.itemTxt,
                    };
                    if (!contentObj[tabTitle]) {
                        contentObj[tabTitle] = {
                            index: Object.keys(contentObj).length,
                            contents: [content],
                        };
                    } else {
                        contentObj[tabTitle].contents.push(content);
                    }
                });
                this.paintTabs(tabList);
                this.paintAccordianList(contentObj);
            },
            fetchSpecVehicleData: async function () {
                const mockData = {
                    vehiclesList: [
                        {
                            carnNm: "Electrified G80",
                            dtlCd: "A",
                            mdelCd: "JI3B",
                            viewName: "전기모터 AWD",
                        }
                    ],
                };
                const paramObj = {};
                Array.from(this.fetchParams).forEach((param) => {
                    const name = param.getAttribute('name');
                    const value = param.value;
                    paramObj[name] = value;
                })
                paramObj.init = true;
                paramObj.frontPubYn = 'N';
                const requestParam = new URLSearchParams(paramObj).toString();
                const url = `/wsvc/kr/api/v2/specVehicle/data?${requestParam}`;
                let data;
                try {
                    const response = await fetch(url, this.fetchOption);
                    const json = await response.json();
                    if (json.code === 1) {
                    data = json.data.vehiclesList[0];
                        this.fetchSpecData({
                            modelCd: data.mdelCd,
                            modelName: data.carnNm,
                            modelTrim: data.dtlCd,
                            tirmName: data.viewName,
                            selIndex: 0,
                            langCd: paramObj.langCd,
                            frontPubYn: paramObj.frontPubYn,
                        });
                    }
                } catch (e) {
                    data = mockData.vehiclesList[0];
                    this.fetchSpecData({
                        modelCd: data.mdelCd,
                        modelName: data.carnNm,
                        modelTrim: data.dtlCd,
                        tirmName: data.viewName,
                        selIndex: 0,
                        langCd: paramObj.langCd,
                        frontPubYn: paramObj.frontPubYn,
                    });
                }
            },
            fetchSpecData: async function (param) {
                const {modelCd, modelName, modelTrim, tirmName, selIndex, langCd, frontPubYn} = param;
                const mockData = {
                    specList: [
                        {
                            itemNm: "전장 (mm)",
                            itemSortNo: 0,
                            itemTxt: "5,005",
                            tmplTitlName: "제원",
                        },
                        {
                            itemNm: "전폭 (mm)",
                            itemSortNo: 1,
                            itemTxt: "1,925",
                            tmplTitlName: "제원",
                        },
                        {
                            itemNm: "전장 (mm)",
                            itemSortNo: 2,
                            itemTxt: "5,005",
                            tmplTitlName: "제원",
                        },
                        {
                            itemNm: "내장",
                            itemSortNo: 3,
                            itemTxt: "· 8인치 TFT LCD 클러스터<br>\r\n· 전자식 변속 다이얼 (SBW)<br>\r\n· 제네시스 통합 컨트롤러<br>\r\n· 회생제동 컨트롤 패들쉬프트<br>\r\n· 하이패스 시스템<br>\r\n· 프레임리스 룸미러 (ECM)<br>\r\n· 알루미늄 내장재<br>\r\n· 터치타입 공조 패널<br>\r\n· 앰비언트 무드램프<br>\r\n· 앞좌석 LED 풋램프<br>\r\n· 메탈 도어스커프<br>\r\n· 투톤 가죽 스티어링 휠 (옵시디언 블랙 모노톤 선택 시 블랙 모노톤으로 적용)",
                            tmplTitlName: "기본 사양",
                        },
                        {
                            itemNm: "안전",
                            itemSortNo: 4,
                            itemTxt: "· 10 에어백 시스템 (앞좌석 어드밴스드, 운전석 무릎, 앞좌석 센터 사이드, 앞 & 뒤 사이드, 전복 대응 커튼)<br>\r\n· 급제동 경보기능<br>\r\n· 지능형 속도 제한 보조<br>\r\n· 차로 이탈방지 보조<br>\r\n· 진동경고 스티어링 휠<br>\r\n· 하이빔 보조<br>\r\n· 운전자 주의 경고<br>\r\n· 전방 충돌방지 보조 (차량, 보행자, 자전거 탑승자, 교차로 대향차)<br>\r\n· 후측방 충돌방지 보조<br>\r\n· 후방 교차 충돌방지 보조<br>\r\n· 후진 가이드 램프<br>\r\n· 안전 하차 보조<br>\r\n· 후석 승객 알림<br>\r\n· 다중 충돌방지 자동제동 시스템",
                            tmplTitlName: "기본 사양",
                        },
                        {
                            itemNm: "필수 선택 사양",
                            itemSortNo: 5,
                            itemTxt: "글로시 컬러 (유광, 8종 중 선택, 기본 사양)",
                            tmplTitlName: "패키지 & 옵션",
                        },
                    ],
                }
                const paramObj = {
                    modelCd: modelCd || 'JI3B',
                    modelName: modelName || 'Electrified G80',
                    modelTrim: `${modelCd}${modelTrim}` || 'JI3BA',
                    tirmName: tirmName || '전기모터 AWD',
                    selIndex: selIndex || 0,
                    langCd: langCd || 'ko-KR',
                    frontPubYn: frontPubYn || 'N'
                };
                const requestParam = new URLSearchParams(paramObj).toString();
                const url = `/wsvc/kr/api/v2/spec/data?${requestParam}`;
                let data;
                try {
                    const response = await fetch(url, this.fetchOption);
                    const json = await response.json();
                    if (json.code === 1) {
                        data = json.data.specList;
                        this.paintData(data);
                        this.specData = data;
                    }
                } catch (e) {
                    data = mockData.specList;
                    this.paintData(data);
                }
            },
            build: function () {
                const handleModalOpen = (obj) => {
                    const targetId = obj.dataset.layerTarget;
                    if (targetId === `#${this.obj[0].id}`) {
                        const targetModal = this.obj[0].parentNode.querySelector(targetId);
                        targetModal.style.display = 'block';
                        document.body.style.overflow = 'hidden';
                        setTimeout(() => {
                            this.modalWrapper.style.opacity = 1;
                            this.buildSwiper();
                            if (!this.specData) {
                                this.fetchSpecVehicleData();
                            }
                        }, 50);
                    }
                };

                const handleCloseModal = () => {
                    this.modalWrapper.style.opacity = 0;
                    this.obj[0].style.display = 'none';
                    document.body.style.overflow = '';
                };

                this.closeBtn.addEventListener('click', handleCloseModal);
                this.dimmArea.addEventListener('click', handleCloseModal);

                Array.from(this.openModalBtn).forEach((btn) => {
                    btn.addEventListener('click', () => handleModalOpen(btn));
                });

                // [웹접근성] 팝업 esc로 종료
                this.modalWrapper.addEventListener('keydown', function(e) {
                    if(e.key === 'Escape') {
                        handleCloseModal();
                    };
                });

                let activePanelIdx = 0;

                const handlePanelCollapse = (index) => {
                    const tabs = this.tabs.querySelectorAll('.cp-modal-with-spec__tab');
                    const panels = this.accordian.querySelectorAll('.cp-modal-with-spec__accordian-li');
                    tabs[activePanelIdx]?.classList.remove('active');
                    panels[activePanelIdx]?.classList.remove('active');
                    const tabHeight = this.tabs.offsetHeight;
                    if (index !== activePanelIdx) {
                        const panelTop = panels[index].offsetTop;
                        tabs[index].classList.add('active');
                        panels[index].classList.add('active');
                        // tbd...
                        // setTimeout(() => {
                        //     this.contentBody.scrollTo({
                        //         top: panelTop - tabHeight,
                        //         left: 0,
                        //         behavior: 'smooth'
                        //     })
                        // }, 1000);
                        activePanelIdx = index;
                    } else {
                        activePanelIdx = -1;
                    }
                }

                const handleClickTab = (e) => {
                    const tabIndex = e.target.dataset.tabIndex;
                    handlePanelCollapse(tabIndex);

                    //[웹접근성] 탭 클릭시 아코디언 / 탭 타이틀 aria-label 변경
                    this.obj.find('.cp-modal-with-spec__accordian-btn').each((idx, btn) => {
                        const btnText = $(btn).prev('.el-title').text();
                        if($(btn).parents('li').hasClass('active')) {
                            $(btn).attr('aria-label', btnText + ' : 클릭해서 닫기');
                        } else {
                            $(btn).attr('aria-label', btnText + ' : 클릭해서 열기');
                            $(btn).parents('li').removeAttr('aria-label');
                        }
                    });
                    const tabTit = this.obj.find('.cp-modal-with-spec__tab');

                    tabTit.each((idx, tit) => {
                        const titText = $(tit).text();
                        if($(tit).hasClass('active')) {
                            $(tit).attr('aria-label', titText + ' : 내용 열림') ;
                        } else {
                            $(tit).removeAttr('aria-label') ;
                        }
                    });
                }

                const handleClickAccordian = (e) => {
                    if (e.target.nodeName === 'BUTTON') {
                        const accorList = e.target.closest('.cp-modal-with-spec__accordian-li');
                        const accorTit = accorList.querySelector('.el-title').textContent;
                        const panelIndex = e.target.dataset.panelIndex;
                        handlePanelCollapse(panelIndex);

                        //[웹접근성] 아코디언 버튼 aria-label 동적 변경
                        const allButtons = this.obj[0].querySelectorAll('.cp-modal-with-spec__accordian-li button');
                        allButtons.forEach(button => {
                            const otherTit = button.closest('.cp-modal-with-spec__accordian-li').querySelector('.el-title');
                            if (button !== e.target) {
                                button.setAttribute('aria-label', otherTit.textContent + ' : 클릭해서 열기');
                            }
                        });
                        if (accorList.classList.contains('active')) {
                            e.target.setAttribute('aria-label', accorTit + ' : 클릭해서 닫기');
                        } else {
                            e.target.setAttribute('aria-label', accorTit + ' : 클릭해서 열기');
                        }
                    } else {
                        return;
                    }
                }

                this.tabs.addEventListener('click', handleClickTab);
                this.accordian.addEventListener('click', handleClickAccordian);

                // [웹접근성] tab keydown 이벤트 추가
                this.tabs.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.keyCode === 13) {
                        const tabIndex = e.target.dataset.tabIndex;
                        const event = new MouseEvent('click', {
                            bubbles: true,
                            cancelable: true,
                        });
                        e.target.dispatchEvent(event);
                    }
                });

                // [웹접근성] 팝업 외부 tab 포커싱 방지
                const modalTabFocus = (e) => {
                    const focusableEl = this.modalWrapper.querySelectorAll('button, a, input, select, textarea, [tabindex]:not([tabindex="-1"])')
                    const firstFocusableEl = focusableEl[0];
                    const lastFocusableEl = focusableEl[focusableEl.length - 1];

                    if(e.key === 'Tab') {
                        if(document.activeElement === lastFocusableEl && !e.shiftKey) {
                            firstFocusableEl.focus();
                            e.preventDefault();
                        } else if (document.activeElement === firstFocusableEl && e.shiftKey) {
                            lastFocusableEl.focus();
                            e.preventDefault();
                        }
                    }
                }

                this.modalWrapper.addEventListener('keydown', modalTabFocus);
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
}(this, function () {
    'use strict';

    var Component = (function (isUndefined) {
        var win = window,
            $ = win.jQuery,
            Util = win.G2.util;
        function Component(args) {
            var defParams = {
                obj: '.image-carousel-banner-v2 .cp-modal-with-spec'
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
                    new win.g2.cpModalWithSpec.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));
