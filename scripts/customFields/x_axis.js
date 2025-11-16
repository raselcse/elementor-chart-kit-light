import { setStorage } from '../utils/sessionStorage';

const xAxisControl = elementor.modules.controls.BaseData.extend({

    CURRENT_VALUE: null,

    onReady: function() {

        const _this = this;

        const contentDiv = this.el.querySelector('.c5tgk1pxi7_control_contentDiv');

        if(!contentDiv) return null;

        const xInput = contentDiv.querySelector('.c5tgk1pxi7_control_contentDiv_actionDiv_input');
        const insertBtn = contentDiv.querySelector('.c5tgk1pxi7_control_contentDiv_actionDiv_btn');

        const valueChangeHander = () => {

            const xValue = xInput.value;

            if(!xValue) return null;

            let currentValue = this.getCurrentValue();

            const isAlreadyExist = currentValue.findIndex(el => el === xValue);

            if(isAlreadyExist !== -1){
                xInput.value = '';
                return null;
            }

            const newValue = [...currentValue, xValue];

            // this.CURRENT_VALUE = newValue;
            this.updateValue(_this, newValue);

            this.renderSavedValues(newValue);

            xInput.value = '';

        }


        this.renderSavedValues();


        insertBtn.addEventListener('click', e => {
            e.preventDefault();
            valueChangeHander();
        })

        xInput.addEventListener('keydown', e => {
            if(e.key === 'Enter') {
                e.preventDefault();
                valueChangeHander();
            }
        });


        // window.addEventListener('click', e => {
        //     const target = e.target;

        //     let iconSpan = null;


        //     if(target.classList.contains('c5tgk1pxi7_control_contentDiv_renderDiv_icon_container')) {
        //         iconSpan = target;
        //     }
        //     else if(target.classList.contains('c5tgk1pxi7_control_contentDiv_renderDiv_icon')) {
        //         iconSpan = target.parentNode;
        //     }

        //     if(!iconSpan) return null;

        //     const idx = Number(iconSpan.getAttribute('idx'));
        //     const action = iconSpan.getAttribute('icon-type');

        //     let prevList = this.getCurrentValue();

        //     if(action === 'remove') {
        //         prevList.splice(idx, 1);
        //     }
        //     else if(action === 'up') {
        //         if(idx === 0) return null;

        //         const targetItem = prevList[idx];
        //         prevList.splice(idx, 1);
        //         prevList.splice(idx-1, 0, targetItem);
        //     }
        //     else if(action === 'down') {
        //         if(idx >= prevList.length) return null;

        //         const targetItem = prevList[idx];
        //         prevList.splice(idx, 1);
        //         prevList.splice(idx+1, 0, targetItem);
        //     }

        //     this.updateValue(_this, prevList);
        //     this.renderSavedValues(prevList);

        // })

    },

    updateValue: (_this, value) => {

        const valueStr = JSON.stringify(value);

        setStorage({ props: { x_axis_values: valueStr } });
        _this.setValue(valueStr);
        _this.CURRENT_VALUE = value;
    },

    // saveValue: function(value) {
    //     this.setValue(value);
    // },


    getCurrentValue: function() {

        if(this.CURRENT_VALUE) return this.CURRENT_VALUE;

        let value = [];
        const valueContainer = this.el.querySelector('.c5tgk1pxi7_control_xAxis_value');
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

    renderSavedValues: function(currentValue = null) {

        const _this = this;

        const renderDiv = this.el.querySelector('.c5tgk1pxi7_control_contentDiv_renderDiv');

        if(!currentValue) {
            currentValue = this.getCurrentValue();
        }

        let html = '';

        currentValue.forEach((el, idx) => {

            let icons = '';

            if(idx > 0) {
                icons = `
                    <span class="c5tgk1pxi7_control_contentDiv_renderDiv_icon_container" icon-type="up" idx="${idx}" >
                        <svg class="c5tgk1pxi7_control_contentDiv_renderDiv_icon"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M0 16.67l2.829 2.83 9.175-9.339 9.167 9.339 2.829-2.83-11.996-12.17z"/></svg>
                    </span>
                `;
            }

            icons = `${icons}
                <span class="c5tgk1pxi7_control_contentDiv_renderDiv_icon_container" icon-type="remove" idx="${idx}" >
                    <svg class="c5tgk1pxi7_control_contentDiv_renderDiv_icon" 
                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M23.954 21.03l-9.184-9.095 9.092-9.174-2.832-2.807-9.09 9.179-9.176-9.088-2.81 2.81 9.186 9.105-9.095 9.184 2.81 2.81 9.112-9.192 9.18 9.1z"/></svg>
                </span>
            `;

            if(idx < currentValue.length-1) {
                icons = `${icons}
                    <span class="c5tgk1pxi7_control_contentDiv_renderDiv_icon_container" icon-type="down" idx="${idx}" >
                        <svg class="c5tgk1pxi7_control_contentDiv_renderDiv_icon" 
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M0 7.33l2.829-2.83 9.175 9.339 9.167-9.339 2.829 2.83-11.996 12.17z"/></svg>
                    </span>
                `;
            }

            html = `${html} <div class="c5tgk1pxi7_control_contentDiv_renderDiv_item" > 
                <span> ${el} </span>
                <p class="c5tgk1pxi7_control_contentDiv_renderDiv_item_iconList">
                    ${icons}
                </p>
            </div> `;

        })

        renderDiv.innerHTML = html;

        // hanlde events
        const iconList = renderDiv.querySelectorAll('.c5tgk1pxi7_control_contentDiv_renderDiv_icon_container');
        iconList.forEach(iconItem => {
            iconItem.addEventListener('click', e => {

                const target = e.target;

                let iconSpan = null;

                if(target.classList.contains('c5tgk1pxi7_control_contentDiv_renderDiv_icon_container')) {
                    iconSpan = target;
                }
                else if(target.parentNode.classList.contains('c5tgk1pxi7_control_contentDiv_renderDiv_icon_container')) {
                    iconSpan = target.parentNode;
                }
    
                if(!iconSpan) return null;

                const idx = Number(iconSpan.getAttribute('idx'));
                const action = iconSpan.getAttribute('icon-type');
    
                let prevList = this.getCurrentValue();
    
                if(action === 'remove') {
                    prevList.splice(idx, 1);
                }
                else if(action === 'up') {
                    if(idx === 0) return null;
    
                    const targetItem = prevList[idx];
                    prevList.splice(idx, 1);
                    prevList.splice(idx-1, 0, targetItem);
                }
                else if(action === 'down') {
                    if(idx >= prevList.length) return null;
    
                    const targetItem = prevList[idx];
                    prevList.splice(idx, 1);
                    prevList.splice(idx+1, 0, targetItem);
                }
    
                this.updateValue(_this, prevList);
                this.renderSavedValues(prevList);

            })
        })

    }

});

elementor.addControlView( 'c5tgk1pxi7_x_axis', xAxisControl );