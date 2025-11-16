import { setStorage } from '../utils/sessionStorage';

const dbSelectControl = elementor.modules.controls.BaseData.extend({

    tableList: null,
    currentValue: null,
    selectDiv: null,

    onReady: async function() {

        const valueDom = this.el.querySelector('.c5tgk1pxi7_control_dbTable_value');
        const selectDiv = this.el.querySelector('.c5tgk1pxi7_control_contentDiv_actionDiv_select');

        if(selectDiv) {
            this.selectDiv = selectDiv;
            selectDiv.addEventListener('change', e => {
                const value = e.target.value;
                if(!value) return null;
                this.setValue(value);
                this.currentValue = value;
                setStorage({
                    props: {dbTable: value},
                    isSingle: true
                });
            })
        }

        if(valueDom) {
            this.currentValue = valueDom.textContent.trim();
            // this.selectDiv.value = this.currentValue;
        }


        try {

            if(!this.tableList) {

                const phpVars = this.el.querySelector('.c5tgk1pxi7_control_variables');
                const selectInput = this.el.querySelector('.c5tgk1pxi7_control_contentDiv_renderItem');
    
                if(!phpVars || !selectInput) throw new Error('failed');
    
                const nonce = phpVars.getAttribute('nonce');
                const siteUrl = phpVars.getAttribute('site-url');
    
                if(!nonce || !siteUrl) throw new Error('failed');
    
                const res = await fetch(`${siteUrl}/wp-json/c5tgk1pxi7/getDbSchema`, {
                    credentials: "same-origin",
                    headers: {
                      'X-WP-Nonce': nonce
                    }
                })
    
                if(!res.ok) {
                    throw new Error('Failed')
                }
    
                const resData = await res.json();

                this.tableList = Object.keys(resData);

            }

            this.renderTables();

        }
        catch(err) {

        }

    },

    renderTables: function() {

        if(!this.tableList || !this.selectDiv) return null;

        let html = '<option value="" > Select a table </option>';

        this.tableList.forEach(table => {
            html = `${html} <option value="${table}" > ${table} </option>`;
        });

        this.selectDiv.innerHTML = html;

        const optionList = this.selectDiv.querySelectorAll('option');

        optionList.forEach(el => {
            const value = el.getAttribute('value');
            if(value === this.currentValue) {
                el.selected = true;
            }
        })

    },


});

elementor.addControlView('c5tgk1pxi7_select_db_table', dbSelectControl );