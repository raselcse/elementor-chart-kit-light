import iro from '@jaames/iro';
import { setStorage } from '../utils/sessionStorage';
import { isNumber } from '../utils/isNumber';


const colorRangeControl = elementor.modules.controls.BaseData.extend({

    CURRENT_VALUE: null,

    onReady: function() {

        const _this = this;
        let selectedColor = null;

        const contentDiv = this.el.querySelector('.c5tgk1pxi7_control_contentDiv');

        if(!contentDiv) return null;

        const colorInputDiv = contentDiv.querySelector('.c5tgk1pxi7_colorScale_colorPicker');
        const groupNameInput = contentDiv.querySelector('.c5tgk1pxi7_colorScale_groupName');
        const numFromInput = contentDiv.querySelector('.c5tgk1pxi7_colorScale_from');
        const numToInput = contentDiv.querySelector('.c5tgk1pxi7_colorScale_to');
        const insertBtn = contentDiv.querySelector('.c5tgk1pxi7_control_contentDiv_actionDiv_btn');

        this.renderSavedValues();

        const colorPicker = new iro.ColorPicker(colorInputDiv, {
            width: 100
        });

        colorPicker.on('color:change', color => {
            selectedColor = color.hexString;
        });


        insertBtn.addEventListener('click', () => {

            const numFrom = numFromInput.value;
            const numTo = numToInput.value;
            const title = groupNameInput.value.trim();

            if(
                !title || !numFrom || !numTo || !selectedColor || !isNumber(numFrom) || !isNumber(numTo) ||
                (Number(numFrom) >= Number(numTo)) || (title.length >= 100)
            ) return null;

            let current = this.getCurrentValue();

            const randomNum = Math.round(Math.random() * (9999 - 1000) + 1000);
        
            current = {
              ...current,
              [`${title}${randomNum}`]: {
                from: Number(numFrom),
                to: Number(numTo),
                name: title,
                color: selectedColor,
              },
            };

            this.updateValue(_this, current);
            this.renderSavedValues(current);

            groupNameInput.value = '';
            numFromInput.value = '';
            numToInput.value = '';
            selectedColor = null;

        })

    },

    updateValue: (_this, value) => {

        const valueStr = JSON.stringify(value);

        _this.setValue(valueStr);
        _this.CURRENT_VALUE = value;
    },

    // saveValue: function(value) {
    //     this.setValue(value);
    // },


    getCurrentValue: function() {

        if(this.CURRENT_VALUE) return this.CURRENT_VALUE;

        let value = {};
        const valueContainer = this.el.querySelector('.c5tgk1pxi7_control_colorRange_value');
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

        const renderDiv = this.el.querySelector('.c5tgk1pxi7_colorScale_contentDiv_renderDiv');

        if(!currentValue) {
            currentValue = this.getCurrentValue();
        }

        let html = '';

        Object.keys(currentValue).forEach((keyVal) => {

            const el = currentValue[keyVal];

            html = `${html} <div class="c5tgk1pxi7_colorScale_contentDiv_renderDiv_item"> 

                <p class="c5tgk1pxi7_colorScale_contentDiv_renderDiv_item_title"> ${el.name} </p>
                <p class="c5tgk1pxi7_colorScale_contentDiv_renderDiv_item_numRange"> ( ${el.from} , ${el.to} ) </p>

                <p className={classes.c5tgk1pxi7_colorScale_contentDiv_renderDiv_item_ColorDiv}>
                    <span class="c5tgk1pxi7_colorScale_contentDiv_renderDiv_item_ColorSpan"
                        style="background-color: ${el.color}"
                    ></span>
                </p>
                
                <p class="c5tgk1pxi7_colorScale_contentDiv_renderDiv_item_iconDiv">
                    <span class="c5tgk1pxi7_control_contentDiv_renderDiv_icon_container" icon-type="remove" idx="${keyVal}" >
                    <svg class="c5tgk1pxi7_control_contentDiv_renderDiv_icon" 
                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M23.954 21.03l-9.184-9.095 9.092-9.174-2.832-2.807-9.09 9.179-9.176-9.088-2.81 2.81 9.186 9.105-9.095 9.184 2.81 2.81 9.112-9.192 9.18 9.1z"/></svg>
                    </span>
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

                const idx = iconSpan.getAttribute('idx');
    
                const currentList = this.getCurrentValue();

                let prevList = {};
    
                Object.keys(currentList).forEach(el => {
                    if(el === idx) return null;
                    prevList = {
                        ...prevList,
                        [el]: currentList[el]
                    };
                })

                this.updateValue(this, prevList);
                this.renderSavedValues(prevList);

            })
        })

    }

});

elementor.addControlView( 'c5tgk1pxi7_color_range', colorRangeControl );