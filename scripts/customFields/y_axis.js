import { getStorage } from '../utils/sessionStorage';
import { isNumber } from '../utils/isNumber';

const yAxisControl = elementor.modules.controls.BaseData.extend({

    CURRENT_VALUE: null,
    xAxisList: [],
    selectedYItemKey: null,
    selectedX: null,
    selectedXIdx: null,
    msgContainer: null,

    onReady: function() {

        const _this = this;

        // // set values
        // if(elementor) {

        //     const currentPageView = elementor.getPanelView().getCurrentPageView();

        //     if (currentPageView && currentPageView.model) {
        //         const currentWidgetModel = currentPageView.model;
    
        //         const settings = currentWidgetModel.get('settings').attributes;
        
        //         if(settings.hasOwnProperty('x_axis_values') && settings.x_axis_values) {
        //             this.xAxisList = JSON.parse(settings.x_axis_values);
        //         }
        //     }
        // }
        this.msgContainer = this.el.querySelector('.c5tgk1pxi7_control_contentDiv_xAxisList_header');

        const contentDiv = this.el.querySelector('.c5tgk1pxi7_control_contentDiv');

        const yInput = contentDiv.querySelector('.c5tgk1pxi7_control_contentDiv_actionDiv_input');
        const insertBtn = contentDiv.querySelector('.c5tgk1pxi7_control_contentDiv_actionDiv_btn');

        this.setVariables();

        this.renderSavedValues();

        this.renderXAxisList();

        this.renderMsg();

        const valueAddHander = () => {

            const yValue = yInput.value;

            if(!yValue || !isNumber(yValue)) return null;

            if(!this.selectedX) return null;

            let currentValue = this.getSavedValue();

            const newValue = {
                ...currentValue,
                [this.selectedX]: Number(yValue)
            };

            this.CURRENT_VALUE = newValue;

            yInput.value = '';
            this.selectedX = null;

            this.renderSavedValues(newValue);
            this.renderXAxisList();
            this.renderMsg();

            this.updateValue(_this, newValue);
        }

        insertBtn.addEventListener('click', e => {
            e.preventDefault();
            valueAddHander();
        })

        yInput.addEventListener('keydown', e => {
            if(e.key === 'Enter') {
                e.preventDefault();
                valueAddHander();
            }
        })

        // window.addEventListener('click', e => {
        //     const target = e.target;

        //     console.log(target)

        //     return null;

        //     let iconSpan = null;


        //     if(target.classList.contains('c5tgk1pxi7_control_contentDiv_renderDiv_icon_container')) {
        //         iconSpan = target;
        //     }
        //     else if(target.classList.contains('c5tgk1pxi7_control_contentDiv_renderDiv_icon')) {
        //         iconSpan = target.parentNode;
        //     }

        //     if(!iconSpan) return null;

        //     const xValue = iconSpan.getAttribute('xvalue');

            

        //     const prevList = this.getSavedValue();

        //     let newList = {};

        //     Object.keys(prevList).forEach(el => {
        //       if (el !== xValue) {
        //         newList = {
        //           ...newList,
        //           [el]: prevList[el],
        //         };
        //       }
        //     });
        
        //     this.updateValue(_this, newList);

        //     this.renderSavedValues(newList);
        //     this.renderXAxisList();
        //     this.renderMsg();

        //     // const idx = Number(iconSpan.getAttribute('idx'));

        //     // let prevList = this.getCurrentValue();


        // })

    },

    updateValue: (_this, value) => {

        const valueStr = JSON.stringify(value);

        _this.setValue(valueStr);
        _this.CURRENT_VALUE = value;
        _this.selectedYItemKey = null;
        _this.selectedX = null;
        _this.selectedXIdx = null;
    },

    // saveValue: function(value) {
    //     this.setValue(value);
    // },

    // onBeforeDestroy: function() {
    //     this.saveValue();
    // },

    setVariables: function() {
        const storage = getStorage();
        if(!storage || !storage.hasOwnProperty('x_axis_values')) return null;
        const xValues = [...storage.x_axis_values];
        this.xAxisList = xValues;
    },

    getSavedValue: function() {

        if(this.CURRENT_VALUE) return this.CURRENT_VALUE;

        let value = {};
        const valueContainer = this.el.querySelector('.c5tgk1pxi7_control_yAxis_value');
        if(valueContainer) {
            const contentHtml = valueContainer.innerHTML;
            if(contentHtml) {
               try {
                    const currentValue = JSON.parse(contentHtml);
                    if(currentValue) {
                        value = currentValue;
                    }
               }
               catch(err) {

               }
            }
        }
        this.CURRENT_VALUE = value;
        return value;
    },

    xClickHandler: function(item) {
        let value = item.textContent;
        if(typeof value !== 'number' && !value) return null;
        value = `${value}`.trim();

        const idx = Number(item.getAttribute('idx'));

        this.selectedX = value;
        this.selectedXIdx = idx;
        // item.style.backgroundColor = '#2A2A2B';
        // item.style.color = '#fff';
        this.renderMsg();
    },

    renderXAxisList: function() {

        const xAxisListDom = this.el.querySelector('.c5tgk1pxi7_control_contentDiv_xAxisList');

        const savedValue = this.getSavedValue();

        let html = '';

        this.xAxisList.forEach((xItem, idx) => {

            if(savedValue && savedValue.hasOwnProperty(xItem)) return null;

            if(idx === this.selectedXIdx) {
                html = `${html} <p idx="${idx}" class="c5tgk1pxi7_control_contentDiv_xAxisList_item" style="background-color:#2A2A2B; color:#fff;" > ${xItem} </p> `;
            }
            else {
                html = `${html} <p idx="${idx}" class="c5tgk1pxi7_control_contentDiv_xAxisList_item" > ${xItem} </p> `;
            }

        })

        xAxisListDom.innerHTML = html;

        const items = xAxisListDom.querySelectorAll('.c5tgk1pxi7_control_contentDiv_xAxisList_item');
        items.forEach(item => {
            item.addEventListener('click', () =>{
                this.xClickHandler(item);
                this.renderXAxisList();
            });
        });

    },

    renderSavedValues: function(currentValue = null) {

        const _this = this;

        const renderDiv = this.el.querySelector('.c5tgk1pxi7_control_contentDiv_renderDiv');

        if(!currentValue) {
            currentValue = this.getSavedValue();
        }

        let html = '';

        Object.keys(currentValue).forEach((el, idx) => {

            if(this.selectedYItemKey === el) {

                html = ` ${html} 
                    <div class="c5tgk1pxi7_control_contentDiv_renderDiv_item" xvalue="${el}" >
                        <div class="c5tgk1pxi7_control_contentDiv_renderDiv_item_inputContainer"> 
                            <span> ${el} </span> 
                            <div style="display: flex; align-items: center; justify-content: flex-end;" >
                                <input
                                    value="${currentValue[el]}" type="number"
                                    class="c5tgk1pxi7_control_contentDiv_renderDiv_item_inputContainer_input"
                                />
                                <span class="c5tgk1pxi7_control_contentDiv_renderDiv_item_inputContainer_updateIcon">
                                    <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd"><path d="M21 6.285l-11.16 12.733-6.84-6.018 1.319-1.49 5.341 4.686 9.865-11.196 1.475 1.285z"/></svg>
                                </span>
                            </div>
                        </div>
                        <div class="c5tgk1pxi7_control_contentDiv_renderDiv_item_iconList">
                           <span class="c5tgk1pxi7_control_contentDiv_renderDiv_icon_container" icon-type="remove" xvalue="${el}" >
                                <svg class="c5tgk1pxi7_control_contentDiv_renderDiv_icon" 
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M23.954 21.03l-9.184-9.095 9.092-9.174-2.832-2.807-9.09 9.179-9.176-9.088-2.81 2.81 9.186 9.105-9.095 9.184 2.81 2.81 9.112-9.192 9.18 9.1z"/></svg>
                            </span>
                        </div>
                    </div>
                `;

            }
            else {
                html = ` ${html} 
                    <div class="c5tgk1pxi7_control_contentDiv_renderDiv_item" xvalue="${el}" >
                        <p> ${el} : ${currentValue[el]} </p>
                        <p class="c5tgk1pxi7_control_contentDiv_renderDiv_item_iconList">
                           <span class="c5tgk1pxi7_control_contentDiv_renderDiv_icon_container" icon-type="remove" xvalue="${el}" >
                                <svg class="c5tgk1pxi7_control_contentDiv_renderDiv_icon" 
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M23.954 21.03l-9.184-9.095 9.092-9.174-2.832-2.807-9.09 9.179-9.176-9.088-2.81 2.81 9.186 9.105-9.095 9.184 2.81 2.81 9.112-9.192 9.18 9.1z"/></svg>
                            </span>
                        </p>
                    </div>
                `;
            }

        })

        renderDiv.innerHTML = html;


        // item list
        const itemList = renderDiv.querySelectorAll('.c5tgk1pxi7_control_contentDiv_renderDiv_item');
       itemList.forEach(item => {
        
        item.addEventListener('click', e => {

            const target = e.target;

            let valItem = null;

            if (target.classList.contains("c5tgk1pxi7_control_contentDiv_renderDiv_item")) {
                valItem = target;
            } 
            else if (target.parentNode.classList.contains("c5tgk1pxi7_control_contentDiv_renderDiv_item")) {
                valItem = target.parentNode;
            }

            if(!valItem) return null;

            const valItemKey = valItem.getAttribute('xvalue');
            if(!valItemKey) return null;

            _this.selectedYItemKey = valItemKey;
            this.renderSavedValues();

        })

       })




        // handle delete items ( clicking cross items  )
        const crossList = renderDiv.querySelectorAll('.c5tgk1pxi7_control_contentDiv_renderDiv_icon_container');
        crossList.forEach(crossItem => {
            crossItem.addEventListener('click', e => {
                const target = e.target;
                
                let iconSpan = null;

                if (target.classList.contains("c5tgk1pxi7_control_contentDiv_renderDiv_icon_container")) {
                    iconSpan = target;
                } 
                else if (target.classList.contains("c5tgk1pxi7_control_contentDiv_renderDiv_icon")) {
                    iconSpan = target.parentNode;
                }

                if (!iconSpan) return null;

                const xValue = iconSpan.getAttribute('xvalue');

                const prevList = this.getSavedValue();

                let newList = {};

                Object.keys(prevList).forEach(el => {
                if (el !== xValue) {
                    newList = {
                    ...newList,
                    [el]: prevList[el],
                    };
                }
                });
            
                this.updateValue(_this, newList);

                this.renderSavedValues(newList);
                this.renderXAxisList();
                this.renderMsg();

            })
        })

        // update event hanlder
        const inputItem = renderDiv.querySelector('.c5tgk1pxi7_control_contentDiv_renderDiv_item_inputContainer_input');

        if(inputItem && this.selectedYItemKey) {

            const selectedYItemKey = this.selectedYItemKey;

            inputItem.addEventListener('keyup', e => {

                if(e.key !== 'Enter') return null;

                const valTxt = e.target.value;
                if(!isNumber(valTxt)) return null;
                const valNum = Number(valTxt);

                let newList = {
                    ...currentValue,
                    [this.selectedYItemKey]: valNum
                };

                this.updateValue(_this, newList);
                this.renderSavedValues(newList);
            });

            // inputItem.addEventListener('change', e => {
            //     const valTxt = e.target.value;
            //     if(!isNumber(valTxt)) return null;
            //     const valNum = Number(valTxt);

            //     let newList = {
            //         ...currentValue,
            //         [this.selectedYItemKey]: valNum
            //     };

            //     this.updateValue(_this, newList);
            //     this.selectedYItemKey = selectedYItemKey;
            //     this.renderSavedValues(newList);
            // })
        }

        const updateIcon = renderDiv.querySelector('.c5tgk1pxi7_control_contentDiv_renderDiv_item_inputContainer_updateIcon');
        if(updateIcon && inputItem && this.selectedYItemKey) {

            updateIcon.addEventListener('click', () => {
                const valTxt = inputItem.value;
                if(!isNumber(valTxt)) return null;
                const valNum = Number(valTxt);
    
                let newList = {
                    ...currentValue,
                    [this.selectedYItemKey]: valNum
                };
    
                this.updateValue(_this, newList);
                this.renderSavedValues(newList);
            });

        }

    },

    renderMsg: function() {

        const savedList = this.getSavedValue();

        const remainXList = this.xAxisList.filter(xItem => !savedList.hasOwnProperty(xItem));

        if(this.selectedX) {
            this.msgContainer.textContent = `Add the value of ${this.selectedX}`;
            return null;
        }

        if(remainXList.length === 0) {
            this.msgContainer.textContent = 'No more x values to select';
        }
        else if(!this.selectedX) {
            this.msgContainer.textContent = 'Select any x value';
        }
        else {
            this.msgContainer.textContent = '';
        }
    }

});

elementor.addControlView( 'c5tgk1pxi7_y_axis', yAxisControl );