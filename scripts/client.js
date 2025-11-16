import { columnChartProcess } from './chartProcess/columnChart';
import { pieChartProcess } from './chartProcess/pieChart';
import { treemapChartProcess } from './chartProcess/treemapChart';
import { setStorage } from './utils/sessionStorage';


window.addEventListener('load', () => {

    columnChartProcess('.l6NcX0Lc_column_chart_container');
    columnChartProcess('.l6NcX0Lc_bar_chart_container');
    columnChartProcess('.l6NcX0Lc_line_chart_container');
    columnChartProcess('.l6NcX0Lc_area_chart_container');
    columnChartProcess('.l6NcX0Lc_radar_chart_container');
    columnChartProcess('.l6NcX0Lc_scatter_chart_container');
    columnChartProcess('.l6NcX0Lc_slope_chart_container');
    columnChartProcess('.l6NcX0Lc_funnel_chart_container');
    columnChartProcess('.l6NcX0Lc_mixed_chart_container');
    treemapChartProcess('.l6NcX0Lc_treemap_chart_container');
    treemapChartProcess('.l6NcX0Lc_heatmap_chart_container');
    pieChartProcess('.l6NcX0Lc_pie_chart_container');
    pieChartProcess('.l6NcX0Lc_donut_chart_container');
    pieChartProcess('.l6NcX0Lc_polararea_chart_container');
    pieChartProcess('.l6NcX0Lc_radialbar_chart_container');
    pieChartProcess('.l6NcX0Lc_boxplot_chart_container');
    pieChartProcess('.l6NcX0Lc_candlestick_chart_container');


    window.addEventListener('elementor/frontend/init', () => {

        if(!window.elementor) return null;

        if(elementorFrontend && elementorFrontend.isEditMode()) {

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_column.default', () => {
                columnChartProcess('.l6NcX0Lc_column_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_bar.default', () => {
                columnChartProcess('.l6NcX0Lc_bar_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_line.default', () => {
                columnChartProcess('.l6NcX0Lc_line_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_area.default', () => {
                columnChartProcess('.l6NcX0Lc_area_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_radar.default', () => {
                columnChartProcess('.l6NcX0Lc_radar_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_scatter.default', () => {
                columnChartProcess('.l6NcX0Lc_scatter_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_slope.default', () => {
                columnChartProcess('.l6NcX0Lc_slope_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_funnel.default', () => {
                columnChartProcess('.l6NcX0Lc_funnel_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_mixed.default', () => {
                columnChartProcess('.l6NcX0Lc_mixed_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_treemap.default', () => {
                treemapChartProcess('.l6NcX0Lc_treemap_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_heatmap.default', () => {
                treemapChartProcess('.l6NcX0Lc_heatmap_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_pie.default', () => {
                pieChartProcess('.l6NcX0Lc_pie_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_donut.default', () => {
                pieChartProcess('.l6NcX0Lc_donut_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_polararea.default', () => {
                pieChartProcess('.l6NcX0Lc_polararea_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_radialbar.default', () => {
                pieChartProcess('.l6NcX0Lc_radialbar_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_boxplot.default', () => {
                pieChartProcess('.l6NcX0Lc_boxplot_chart_container');
            });

            elementorFrontend.hooks.addAction('frontend/element_ready/c5tgk1pxi7_chart_candlestick.default', () => {
                pieChartProcess('.l6NcX0Lc_candlestick_chart_container');
            });


        }

    });

});



const handleVisibilityChilds = (panel, model) => {

    const initialSettings = model.get('settings');

    if(!initialSettings || !initialSettings.attributes) return null;

    const panelDom = panel.el;
    const builder = panelDom.querySelector('#elementor-controls');
    const childContainer = builder.querySelector('.elementor-control-child_options');

    if(!childContainer) return null;

    childContainer.style.position = 'relative';

    let wrapper = childContainer.querySelector(".wrapper_hide");
    if (!wrapper) {
        wrapper = document.createElement("p");
        wrapper.className = "wrapper_hide";
        childContainer.appendChild(wrapper);
    }

    if(initialSettings.attributes.chart_data_type !== 'custom') {
        wrapper.style.display = 'block';
        wrapper.style.position = 'absolute';
        wrapper.style.height = '100%';
        wrapper.style.width = '100%';
        wrapper.style.top = '0%';
        wrapper.style.left = '0%';
        wrapper.style.zIndex = 999;
        wrapper.style.cursor = 'not-allowed';
    }
    else {
        // if(childBuilder) childBuilder.style.display = 'block';
        // if(childContainer) childContainer.style.display = 'block';
        wrapper.style.display = 'none';
    }

}

const hideDataRealtedChildFields = (panel, model, chartType) => {

    if(!chartType || chartType === 'pie') return null;

    const initialSettings = model.get('settings');
    if(!initialSettings || !initialSettings.attributes) return null;
    const chartDataType = initialSettings.attributes.chart_data_type;

    const panelDom = panel.el;
    const builder = panelDom.querySelector('#elementor-controls');
    const childContainer = builder.querySelector('.elementor-control-child_options');

    if(!childContainer) return null;

    childContainer.style.position = 'relative';

    let wrapper = childContainer.querySelector(".wrapper_hide");
    if (!wrapper) {
        wrapper = document.createElement("p");
        wrapper.className = "wrapper_hide";
        childContainer.appendChild(wrapper);
    }
    wrapper.style.display = 'none';

    // loop through all childs
    const childListContainer = childContainer.querySelector('.elementor-repeater-fields-wrapper');
    
    const childList = childListContainer.querySelectorAll('.elementor-repeater-fields');

    childList.forEach(childItem => {
        
        const inputYAxis = childItem.querySelector('.elementor-control-y_axis_values');
        const inputGoogleSheet = childItem.querySelector('.elementor-control-google_sheet_y_axis_column_no');
        const inputCSVName = childItem.querySelector('.elementor-control-csv_y_axis_column_name');
        const inputCSVNum = childItem.querySelector('.elementor-control-csv_y_axis_column_no');
        const inputRest = childItem.querySelector('.elementor-control-rest_api_y_axis_property');
        const inputDb = childItem.querySelector('.elementor-control-db_y_axis_column');

        if(chartDataType === 'custom') {
            if(inputYAxis) inputYAxis.style.display = 'block';
            if(inputGoogleSheet) inputGoogleSheet.style.display = 'none';
            if(inputCSVName) inputCSVName.style.display = 'none';
            if(inputCSVNum) inputCSVNum.style.display = 'none';
            if(inputRest) inputRest.style.display = 'none';
            if(inputDb) inputDb.style.display = 'none';
        }
        else if(chartDataType === 'google_sheet') {
            if(inputGoogleSheet) inputGoogleSheet.style.display = 'block';
            if(inputYAxis) inputYAxis.style.display = 'none';
            if(inputCSVName) inputCSVName.style.display = 'none';
            if(inputCSVNum) inputCSVNum.style.display = 'none';
            if(inputRest) inputRest.style.display = 'none';
            if(inputDb) inputDb.style.display = 'none';
        }
        else if(chartDataType === 'rest_api') {
            if(inputRest) inputRest.style.display = 'block';
            if(inputGoogleSheet) inputGoogleSheet.style.display = 'none';
            if(inputYAxis) inputYAxis.style.display = 'none';
            if(inputCSVName) inputCSVName.style.display = 'none';
            if(inputCSVNum) inputCSVNum.style.display = 'none';
            if(inputDb) inputDb.style.display = 'none';
        }
        else if(chartDataType === 'database') {
            if(inputDb) inputDb.style.display = 'block';
            if(inputRest) inputRest.style.display = 'none';
            if(inputGoogleSheet) inputGoogleSheet.style.display = 'none';
            if(inputYAxis) inputYAxis.style.display = 'none';
            if(inputCSVName) inputCSVName.style.display = 'none';
            if(inputCSVNum) inputCSVNum.style.display = 'none';
        }
        else if(chartDataType === 'csv') {
            if(inputDb) inputDb.style.display = 'none';
            if(inputRest) inputRest.style.display = 'none';
            if(inputGoogleSheet) inputGoogleSheet.style.display = 'none';
            if(inputYAxis) inputYAxis.style.display = 'none';

            if(initialSettings.attributes.data_settings_csv_disable_header === 'yes') {
                if(inputCSVName) inputCSVName.style.display = 'none';
                if(inputCSVNum) inputCSVNum.style.display = 'block';
            }
            else {
                if(inputCSVName) inputCSVName.style.display = 'block';
                if(inputCSVNum) inputCSVNum.style.display = 'none';
            }

        }

    })


}

const adminPanelInitializer = (panel, model, chartType) => {

    if(!chartType || chartType === 'pie') return null;

    const initialSettings = model.get('settings');

    setStorage({
        props: {
            x_axis_values: initialSettings.attributes.x_axis_values || '',
            dbTable: initialSettings.attributes.data_settings_db_table || ''
        }
    });

    hideDataRealtedChildFields(panel, model, chartType);

}


// set session data
window.addEventListener('load', function() {

    
    window.addEventListener('elementor/frontend/init', () => { // adminPanelInitializer(panel, model)

        if(!window.elementor) return null;

        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_column',(panel, model) => {
            adminPanelInitializer(panel, model, 'column');
            panel.$el.on('mousemove', '.elementor-control', event => {
                hideDataRealtedChildFields(panel, model, 'column');
            });
        });
        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_bar',(panel, model) => {
            adminPanelInitializer(panel, model, 'column');
            panel.$el.on('mousemove', '.elementor-control', event => {
                hideDataRealtedChildFields(panel, model, 'column');
            });
        });
        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_line',(panel, model) => {
            adminPanelInitializer(panel, model, 'column');
            panel.$el.on('mousemove', '.elementor-control', event => {
                hideDataRealtedChildFields(panel, model, 'column');
            });
        });
        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_area',(panel, model) => {
            adminPanelInitializer(panel, model, 'column');
            panel.$el.on('mousemove', '.elementor-control', event => {
                hideDataRealtedChildFields(panel, model, 'column');
            });
        });
        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_radar',(panel, model) => {
            adminPanelInitializer(panel, model, 'column');
            panel.$el.on('mousemove', '.elementor-control', event => {
                hideDataRealtedChildFields(panel, model, 'column');
            });
        });
        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_slope',(panel, model) => {
            adminPanelInitializer(panel, model, 'column');
            panel.$el.on('mousemove', '.elementor-control', event => {
                hideDataRealtedChildFields(panel, model, 'column');
            });
        });
        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_scatter',(panel, model) => {
            adminPanelInitializer(panel, model, 'column');
            panel.$el.on('mousemove', '.elementor-control', event => {
                hideDataRealtedChildFields(panel, model, 'column');
            });
        });
        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_funnel',(panel, model) => {
            adminPanelInitializer(panel, model, 'column');
            panel.$el.on('mousemove', '.elementor-control', event => {
                hideDataRealtedChildFields(panel, model, 'column');
            });
        });
        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_treemap',(panel, model) => {
            adminPanelInitializer(panel, model, 'column');
            panel.$el.on('mousemove', '.elementor-control', event => {
                hideDataRealtedChildFields(panel, model, 'column');
            });
        });
        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_heatmap',(panel, model) => {
            adminPanelInitializer(panel, model, 'column');
            panel.$el.on('mousemove', '.elementor-control', event => {
                hideDataRealtedChildFields(panel, model, 'column');
            });
        });



        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_pie',(panel, model) => {
            handleVisibilityChilds(panel, model);
            panel.$el.on('mousemove', '.elementor-control', event => {
                handleVisibilityChilds(panel, model);
            });
        });

        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_donut',(panel, model) => {
            handleVisibilityChilds(panel, model);
            panel.$el.on('mousemove', '.elementor-control', event => {
                handleVisibilityChilds(panel, model);
            });
        });


        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_polararea',(panel, model) => {
            handleVisibilityChilds(panel, model);
            panel.$el.on('mousemove', '.elementor-control', event => {
                handleVisibilityChilds(panel, model);
            });
        });


        elementor.hooks.addAction('panel/open_editor/widget/c5tgk1pxi7_chart_radialbar',(panel, model) => {
            handleVisibilityChilds(panel, model);
            panel.$el.on('mousemove', '.elementor-control', event => {
                handleVisibilityChilds(panel, model);
            });
        });

    });


});




// const _handleVisibilityChilds = () => {

//     const initialSettings = model.get('settings');
//     if(!initialSettings || !initialSettings.attributes) return null;

//     const panelDom = panel.el;
//     const builder = panelDom.querySelector('#elementor-controls');
//     // const childBuilder = builder.querySelector('.elementor-control-childs_settings');
//     const childContainer = builder.querySelector('.elementor-control-child_options');

//     console.log(childContainer);
//     return null;

//     // childBuilder.style.position = 'relative';
//     // let wrapper = childBuilder.querySelector(".wrapper_hide");
//     // if (!wrapper) {
//     //     wrapper = document.createElement("p");
//     //     wrapper.className = "wrapper_hide";
//     //     childBuilder.appendChild(wrapper);
//     // }

//     if(initialSettings.attributes.chart_data_type !== 'custom') {
//         if(childBuilder) childBuilder.style.display = 'none';
//         if(childContainer) childContainer.style.display = 'none';

//         // wrapper.style.display = 'block';
//         // wrapper.style.position = 'absolute';
//         // wrapper.style.height = '100%';
//         // wrapper.style.width = '100%';
//         // wrapper.style.top = '0%';
//         // wrapper.style.left = '0%';
//         // wrapper.style.zIndex = 999;
//         // wrapper.style.cursor = 'not-allowed';
//     }
//     else {
//         if(childBuilder) childBuilder.style.display = 'block';
//         if(childContainer) childContainer.style.display = 'block';
//         // wrapper.style.display = 'none';
//     }

// }







