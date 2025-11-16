var postSelectControl = elementor.modules.controls.BaseData.extend({

    onReady: function() {

        // this.control_select = this.el.querySelector('.post-select');
        this.save_input = this.el.querySelector('.post-select-save-value');

        const contentDiv = this.el.querySelector('.field_l1X0P_contentDiv');

        const xInput = contentDiv.querySelector('.input_l1X0P');
        const insertBtn = contentDiv.querySelector('.btn_l1X0P');


        this.renderSavedValues();


        insertBtn.addEventListener('click', e => {

            e.preventDefault();

            const xValue = xInput.value;

            if(!xValue) return null;

            let currentValue = this.getCurrentValue();

            const newValue = [...currentValue, xValue];

            this.setValue(JSON.stringify(newValue));

            this.renderSavedValues(newValue);

            xInput.value = '';

        })

        // this.control_select.value = 'abc 123';


        // this.control_select.addEventListener('change', () => {
        //     this.saveValue();
        // });

        // this.control_select.addEventListener('change', () => {
        //     // this.setValue('test val')
        //     this.saveValue();
        // })

    },

    initSelect2: function() {
        var self = this;
        new Select2(this.control_select, {
            ajax: {
                url: elementor.config.ajaxurl + '?action=get_posts',
                dataType: 'json',
                processResults: function(data) {
                    return {
                        results: data
                    };
                }
            }
        });
    },

    saveValue: function() {
        this.setValue(this.control_select.value);
    },

    // onBeforeDestroy: function() {
    //     this.saveValue();
    // },

    getCurrentValue: function() {
        let value = [];
        const valueContainer = this.el.querySelector('.field_l1X0P_value');
        if(valueContainer) {
            const contentHtml = valueContainer.innerHTML;
            if(contentHtml) {
                const currentValue = JSON.parse(contentHtml);
                if(currentValue) {
                    value = currentValue;
                }
            }
        }
        return value;
    },

    renderSavedValues: function(currentValue = null) {

        const renderDiv = this.el.querySelector('.renderDiv_l1X0P');

        if(!currentValue) {
            currentValue = this.getCurrentValue();
        }

        let html = '';

        currentValue.forEach(el => {

            html = `${html} <p class="xItem_l1X0P" > ${el} </p> `;

        })

        // html = `<div> ${html} </div>`;

        renderDiv.innerHTML = html;

    }

});

elementor.addControlView( 'wpc-post-select', postSelectControl );
