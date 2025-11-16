import {
  animationOption,
  toolbarOption,
  dataLableOptionNY,
  legendOptions,
  strokeOptions,
  titleOption,
  dropShadowOptions,
  sizeOption,
  noDataOption
} from "./generalOption";

export const getTreeMapChartFormat = ({ 
  xAxisList, settings, seriesArr, externalData = null, currentPage = 1,
  prevBtn = null, prevBtnRef = null, nextBtn = null, nextBtnRef = null, pageNum = null, pageNumRef = null
}) => {

  let responsiveOpt = {
    m: {},
    s: {},
  };

  const dataSrcType = settings.dataSettings.chart_data_type;
  // const chartType = settings.type;
  const chartIndividual = settings.chartIndividual;
  const chartApex = settings.chartApex;
  let xDataList = [];
  let externalDataLength = 0;


  const paginationLimit = settings.dataSettings.data_settings_pagination_limit;


  // check for error
  if(dataSrcType !== 'custom') return null;

  // set the color range
  let color_scale_range = [];
  if(settings.color_scale_range.color_scale_range_enable && settings.color_scale_range.color_scale_range_list) {
    color_scale_range = Object.values(settings.color_scale_range.color_scale_range_list);
  }

  // paginate externalData
  if(dataSrcType !== 'custom' && settings.dataSettings.data_settings_pagination_enable) {

    const start = (currentPage - 1) * paginationLimit;
    const end = currentPage * paginationLimit;
    
    let paginateData = {};

    Object.keys(externalData).forEach((dataKey, idx) => {
      const currentData = externalData[dataKey];
      if(idx === 0) externalDataLength = currentData.length;
      paginateData[dataKey] = currentData.slice(start, end);
    });

    externalData = paginateData;

  }


  // prepare x axis data list
  if(dataSrcType === 'custom') {
    xDataList = xAxisList;
    // remove empty x values
    xDataList = xDataList.filter(el => el);
  }
  else {
    return null;
  }

  let strokeColorList = [];
  let dataLableColors = [];
  const seriesList = [];
  

  seriesArr.map((item) => {

    const { data, design } = item;

    let dataSeries = [];

    // ============ prepare dataSeries for custom type data ============
    if(dataSrcType === 'custom') {

      xAxisList.forEach((xItem) => {
  
        // skip unwanted values
        if (!data.y_axis_values.hasOwnProperty(xItem)) {
  
          if(chartIndividual === 'heatmap') {
            dataSeries.push({
              x: xItem,
              y: 0,
            });
            return;
          }
  
          return;
  
        }
  
        const yItem = data.y_axis_values[xItem];
  
        let currentAxisItem = {
          x: xItem,
          y: yItem,
        };
  
        dataSeries.push(currentAxisItem);
      });

    }
    else {
      return null;
    }

    strokeColorList.push(
      design.item_design_stroke_color ? design.item_design_stroke_color : settings.stroke.stroke_color
    );

    dataLableColors.push(
      design.item_design_font_color
        ? design.item_design_font_color
        : settings.dataLable.data_label_font_color
    );


    let currentChartChild = {
      name: data.child_item_label,
      data: dataSeries,
      color: design.item_design_color ? design.item_design_color : undefined,
      dataLabelColor: design.item_design_font_color ? design.item_design_font_color: undefined,
    };

    if(dataSeries.length > 0) {
      seriesList.push(currentChartChild);
    }


  });

  // // handle dataLable Colors
  // let dataLableColors = [];

  // dataLableColors = seriesList.map((el) => el.dataLabelColor ? 
  //   el.dataLabelColor: settings.dataLable.data_label_font_color ? settings.dataLable.data_label_font_color: ''
  // );



  // const colorList = seriesList.map((el) => el.color ? 
  //   el.color: settings.dataLable.data_label_font_color ? settings.dataLable.data_label_font_color: ''
  // );


  const size = sizeOption({settings, responsiveOpt});
  let animation = animationOption(settings);
  let toolbar = toolbarOption(settings);
  let title = titleOption({settings, responsiveOpt});
  let dataLabels = dataLableOptionNY({settings, dataLableColors, responsiveOpt});
  let legend = legendOptions({settings, responsiveOpt});
  let stroke = strokeOptions({settings, strokeColorList, responsiveOpt});
  let dropShadow = dropShadowOptions(settings);
  let noData = noDataOption({settings, responsiveOpt});

  // let theme = themeOptions(settings);

  // let yaxis = yAxisOption(settings);
  // let xaxis = xAxisOption(settings);

  let options = {
    chart: {
    type: chartApex,
    height: size.height,
    width: size.width,
    stacked: settings.column.use_stacked_columns,
    stackType:
        settings.column.use_stacked_columns &&
        settings.column.stacked_column_100
        ? "100%"
        : null,
     animations: animation,
    toolbar,
    // background: '#ccc',
    },

    title,
    dataLabels,
    legend,
    stroke,
    dropShadow,
    noData
    // theme,
    // yaxis,
    // xaxis,
    // colors: colorList,

  };

  // plotbox
  if(chartIndividual === 'heatmap') {
    options.plotOptions = {
      heatmap: {
        colorScale: {
          ranges: color_scale_range
        },
        radius: settings.plotOption.plot_option_radius,
        enableShades: settings.plotOption.plot_option_shade_enable,
        shadeIntensity: settings.plotOption.plot_option_shade_intensity,
        reverseNegativeShade: settings.plotOption.plot_option_shade_reverse_negative_enable,
        distributed: settings.plotOption.plot_option_distributed_enable,
        useFillColorAsStroke: settings.plotOption.plot_option_fill_color_as_stroke_enable,
        inverse: settings.plotOption.plot_option_inverse_enable,
      }
    }
  }
  else if(chartIndividual === 'treemap') {
    options.plotOptions = {
      treemap: {
        colorScale: {
          ranges: color_scale_range
        },
        enableShades: settings.plotOption.plot_option_shade_enable,
        shadeIntensity: settings.plotOption.plot_option_shade_intensity,
        reverseNegativeShade: settings.plotOption.plot_option_shade_reverse_negative_enable,
        distributed: settings.plotOption.plot_option_distributed_enable,
        useFillColorAsStroke: settings.plotOption.plot_option_fill_color_as_stroke_enable,
        inverse: settings.plotOption.plot_option_inverse_enable,
      }
    }
  }

  // responsive
  options.responsive = [
    {
      breakpoint: settings.chart.responsive_width_tab,
      options: responsiveOpt.m,
    },
    {
      breakpoint: settings.chart.responsive_width_mobile,
      options: responsiveOpt.s,
    },
  ];

  return {
    series: seriesList,
    options,
  };

};