// set session data
window.addEventListener('load', function() {

    window.addEventListener('elementor/frontend/init', () => {
        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_column', function(panel, model) {

            const initialSettings = model.get('settings');

            setStorage({
                props: {
                    x_axis_values: initialSettings.attributes.x_axis_values || '',
                    dbTable: initialSettings.attributes.data_settings_db_table || ''
                }
            });

        });
    });
});