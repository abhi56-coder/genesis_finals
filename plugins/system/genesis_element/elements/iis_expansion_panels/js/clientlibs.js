(function (global, factory) {
    global = global;
    global.g2 = global.g2 || {};
    global.g2.cpExpansionPanels = global.g2.cpExpansionPanels || {};
    global.g2.cpExpansionPanels.Component = factory();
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
                accordionWrap: '.cp-expansion-panels__accordion',
                accordionOpts : {
                    accordionList : '.cp-expansion-panels__accordion-list',
                    accordionItem : '.cp-expansion-panels__accordion-item',
                    btn : '.cp-expansion-panels__accordion-btn',
                    panel : '.cp-expansion-panels__accordion-panel',
                },
                accordionItems : '',
                accordionBtn : '.cp-expansion-panels__accordion-btn',
                customEvent : '.Component' + (new Date()).getTime() + Math.random()
            };
            this.opts = Util.def(defParams, (args || {}));
            if (!(this.obj = $(this.opts.obj)).length) return;
            this.init();
        }
        Component.prototype = {
            init : function () {
                this.setElements();
                this.bindEvents();
            },
            setElements : function () {
                this.accordionWrap = this.obj.find(this.opts.accordionWrap);
                this.accordionItems = this.obj.find(this.opts.accordionOpts.accordionItem);
                this.accordionPanel = this.obj.find(this.opts.accordionOpts.panel);
                this.accordionBtn = this.accordionItems.find(this.opts.accordionBtn);

                //[웹접근성] 아코디언 open/close 동적 텍스트 변경
                Array.prototype.forEach.call(this.accordionItems, function(el){
                    const accorBtn = el.querySelector('.cp-expansion-panels__accordion-btn');
                    const btnText = accorBtn.querySelector('.cp-expansion-panels__accordion-title').textContent;

                    console.log('btntext', btnText);
                    if(el.classList.contains('is-active')) {
                        accorBtn.setAttribute('aria-label', btnText + ' : 클릭해서 내용 닫기');
                    } else {
                        accorBtn.setAttribute('aria-label', btnText + ' : 클릭해서 내용 열기');
                    }
                })
            },
            changeEvents : function (event) {
                var events = [],
                    eventNames = event.split(' ');
                for (var key in eventNames) {
                    events.push(eventNames[key] + this.opts.customEvent);
                }
                return events.join(' ');
            },
            bindEvents: function () {
                var _this = this;
                if (this.accordionWrap.hasClass('expand-all')) {
                    Array.from(this.accordionItems).forEach((item) => {
                        item.classList.add('is-active');
                    });
                } else {
                    for (var i = 0; i < this.accordionBtn.length; i++) {
                        this.accordionBtn[i].addEventListener('click', function (e) {
                            _this.handleButtonClick(e);
                        });
                    }
                }
            },
            handleButtonClick: function (e) {
                e.preventDefault();

                var targetButton = e.currentTarget;
                var index = Array.prototype.indexOf.call(this.accordionBtn, targetButton);
                let currentType = targetButton.getAttribute('aria-expanded')
	            const btnText = targetButton.querySelector('.cp-expansion-panels__accordion-title').textContent; //[웹접근성] 아코디언 open/close 동적 텍스트 변경
	            let newType = (currentType === 'true') ? 'false' : 'true';
	            let textType = (currentType === 'true') ? btnText + ' : 클릭해서 내용 열기' : btnText + ' : 클릭해서 내용 닫기'; //[웹접근성] 아코디언 open/close 동적 텍스트 변경
	            targetButton.setAttribute('aria-expanded', newType);
	            targetButton.setAttribute('aria-label', textType); //[웹접근성] 아코디언 open/close 동적 텍스트 변경

	            const isActive = this.accordionItems[index].classList.toggle('is-active');
                this.accordionPanel[index].style.display = isActive ? 'block' : 'none';

                if (isActive) {
                    for (let i = 0; i < this.accordionPanel.length; i++) {
                        if (i !== index) {
                            this.accordionItems[i].classList.remove('is-active');
                            this.accordionPanel[i].style.display = 'none';
                            this.accordionBtn[i].setAttribute('aria-expanded', 'false');

                             // 다른 버튼들의 aria-label을 변경 (열기 텍스트로)
                            const otherBtnText = this.accordionBtn[i].querySelector('.cp-expansion-panels__accordion-title').textContent;
                            this.accordionBtn[i].setAttribute('aria-label', otherBtnText + ' : 클릭해서 내용 열기');
                        }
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
                obj : '.cp-expansion-panels'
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
                    new win.g2.cpExpansionPanels.Component(this.obj.eq(i));
                }
            }
        };
        return new Component();
    })();
    return Component;

}));
