import { getStorage } from '../utils/sessionStorage';

const dbClmControl = elementor.modules.controls.BaseData.extend({

    dbSchema: null,
    columlnList: null,
    currentTableName: null,
    currentValue: null,
    selectDiv: null,

    onReady: async function() {

        const root = this.el.querySelector('.c5tgk1pxi7_control_dbClm_root');
        if(!root) return null;

        if(!this.dbSchema) {
            await this.setDbSchema();
        }

        if(!this.dbSchema) return null;

        const valueDom = this.el.querySelector('.c5tgk1pxi7_control_dbClm_value');
        const selectDiv = this.el.querySelector('.c5tgk1pxi7_control_contentDiv_actionDiv_select');

        if(selectDiv) {
            this.selectDiv = selectDiv;
            selectDiv.addEventListener('change', e => {
                const value = e.target.value;
                if(!value || !this.currentTableName) return null;

                // this.currentValue = value;
                // this.setValue(value); 

                const currentValue = {
                    table: this.currentTableName,
                    column: value
                }
                this.currentValue = currentValue;
                this.setValue(JSON.stringify(currentValue));
            })
        }

        if(valueDom) {
            const currentValue = valueDom.textContent.trim();
            // if(currentValue) {
            //     this.currentValue = currentValue;
            //     this.selectDiv.value = this.currentValue;
            // }
            if(currentValue) {
                try {
                    const currentValObj = JSON.parse(currentValue);
                    if(currentValObj) {
                        this.currentValue = currentValObj;
                    }
                }
                catch{

                }
            }
        }

        this.setCurrentValues();
        root.addEventListener('click', () => this.setCurrentValues());

    },


    setDbSchema: async function() {

        try {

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

            this.dbSchema = {...resData};

        }
        catch(err) {
            this.dbSchema = null;
        }

    },

    setCurrentValues: function() {

        const sessionValue = getStorage();

        if(!this.dbSchema || !sessionValue || !sessionValue.dbTable) {
            this.currentTableName = null;
            return null;
        }

        if(this.currentTableName === sessionValue.dbTable) {
            return null;
        }

        this.currentTableName = sessionValue.dbTable;


        if(this.dbSchema.hasOwnProperty(this.currentTableName)) {
            this.columlnList = [...this.dbSchema[this.currentTableName]];
        }

        this.renderColumns();

    },

    renderColumns: function() {

        if(!this.selectDiv) return null;

        let html = '<option value="" > Select a column </option>';

        if(!this.columlnList) {
            this.selectDiv.innerHTML = html;
            return null;
        }

        this.columlnList.forEach(column => {
            html = `${html} <option value="${column}" > ${column} </option>`;
        });

        this.selectDiv.innerHTML = html;

        const optionList = this.selectDiv.querySelectorAll('option');


        optionList.forEach(el => {
            const value = el.getAttribute('value');
            if(this.currentValue && this.currentValue.table === this.currentTableName && this.currentValue.column === value) {
                el.selected = true;
            }
        })

    },

});

elementor.addControlView('c5tgk1pxi7_select_db_clm', dbClmControl );