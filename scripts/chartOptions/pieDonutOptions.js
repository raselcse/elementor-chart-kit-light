import {
  toolbarOption,
  // columnDataLableOption,
  legendOptions,
  strokeOptions,
  titleOption,
  dataLableOptionNY,
  dropShadowOptions,
  chartDesignOptions,
  yAxisOption,
  xAxisOption,
  animationOption,
  sizeOption,
  noDataOption
} from "./generalOption";
import { paginationBtnHandler } from "../utils/paginateBtnHandler";

const defaultImg =
  "https://plus.unsplash.com/premium_photo-1669748157617-a3a83cc8ea23?fm=jpg&q=60&w=800&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8c2VhJTIwYmVhY2h8ZW58MHx8MHx8fDA%3D";

export const getPieDonutChartFormat = ({
  settings,
  seriesList,
  externalData = null,
  currentPage = 1,
  prevBtn = null,
  prevBtnRef = null,
  nextBtn = null,
  nextBtnRef = null,
  pageNum = null,
  pageNumRef = null,
}) => {
  let responsiveOpt = {
    m: {},
    s: {},
  };

  const dataSrcType = settings.dataSettings.chart_data_type;
  // const chartType = chartIndividual;
  const chartIndividual = settings.chartIndividual;
  const chartApex = settings.chartApex;
  const paginationLimit = settings.dataSettings.data_settings_pagination_limit;
  let externalAxisLength = 0;
  let externalDataLength = 0;

  // check for error
  if (dataSrcType !== "custom" && !externalData) {
    return null;
  }

  // paginate externalData
  if (
    dataSrcType !== "custom" &&
    externalData &&
    settings.dataSettings.data_settings_pagination_enable
  ) {
    const start = (currentPage - 1) * paginationLimit;
    const end = currentPage * paginationLimit;

    let paginateData = {};

    Object.keys(externalData).forEach((dataKey, idx) => {
      const currentData = externalData[dataKey];

      if (idx === 0) externalDataLength = currentData.length;

      paginateData[dataKey] = currentData.slice(start, end);

      // check total data, for disable the nextBtn
      if (idx === 0) {
        externalAxisLength = paginateData[dataKey].length;
      }
    });

    externalData = paginateData;
  }

  // disable paginate buttons
  paginationBtnHandler({
    dataSrcType,
    settings,
    currentPage,
    externalDataLength,
    paginateDataLength: externalAxisLength,
    paginationLimit,
    prevBtn,
    prevBtnRef,
    nextBtn,
    nextBtnRef,
    pageNum,
    pageNumRef,
  });

  let valueLabels = [];
  let valueSeries = [];
  let fillTypeList = [];
  let colorList = [];
  let patternList = [];
  let imgSrcList = [];
  let dataLableColors = [];
  let boxPlotSeries = [];
  let strokeColorList = [];
  let opacityFromList = [];
  let opacityToList = [];
  let gradientToColorList = [];

  // ========================== data series from custom data types ==========================
  if (dataSrcType === "custom") {
    seriesList.forEach((el) => {
      // ============== data series from boxPlot
      if (["boxPlot", "candlestick"].includes(chartIndividual)) {
        const { data } = el;

        if (chartIndividual === "boxPlot") {
          boxPlotSeries.push({
            x: data.x_axis_item,
            y: [
              data.y_axis_item_1,
              data.y_axis_item_2,
              data.y_axis_item_3,
              data.y_axis_item_4,
              data.y_axis_item_5,
            ],
          });
        } else if (chartIndividual === "candlestick") {
          boxPlotSeries.push({
            x: new Date(data.x_axis_item).getTime(),
            y: [
              data.y_axis_item_1,
              data.y_axis_item_2,
              data.y_axis_item_3,
              data.y_axis_item_4,
            ],
          });

          // boxPlotSeries.push({
          //   x: 1538780400000,
          //   y: [6632.01, 6643.59, 6620, 6630.11],
          // })
        }

        if (fillTypeList.length < 1)
          fillTypeList = [settings.chartDesign.chart_design_fill_type];
        if (patternList.length < 1)
          patternList = [settings.chartDesign.chart_design_pattern];
        if (imgSrcList.length < 1)
          imgSrcList = [
            settings.chartDesign.chart_design_image
              ? settings.chartDesign.chart_design_image
              : defaultImg,
          ];
        if (dataLableColors.length < 1)
          dataLableColors.push(settings.dataLable.data_label_font_color);
      }
      // ========================== data series from pie/donut/others
      else {
        const { data, design } = el;

        fillTypeList.push(design.item_design_fill_type);
        valueLabels.push(data.x_axis_item);
        valueSeries.push(Number(data.y_axis_item));

        colorList.push(
          design.item_design_color
            ? design.item_design_color
            : settings.chartDesign.chart_design_fill_default_color
        );
        patternList.push(design.item_design_pattern);
        imgSrcList.push(
          design.item_design_image ? design.item_design_image : defaultImg
        );

        dataLableColors.push(
          design.item_design_font_color
            ? design.item_design_font_color
            : settings.dataLable.data_label_font_color
        );

        strokeColorList.push(
          design.item_design_stroke_color
            ? design.item_design_stroke_color
            : settings.stroke.stroke_color
        );

        opacityFromList.push(design.item_design_gradient_opacity_from);
        opacityToList.push(design.item_design_gradient_opacity_to);
        gradientToColorList.push(design.item_design_gradient_to_color);
      }
    });
  }
  // ========================== data series from custom data types ==========================
  else if (
    ["google_sheet", "csv", "database", "rest_api"].includes(dataSrcType)
  ) {

    if(settings.chartIndividual !== 'pie') return null;

    if (["boxPlot", "candlestick"].includes(chartIndividual)) {
    } else {
      let xDatas = [];
      let yDatas = [];

      if (dataSrcType === "google_sheet") {
        xDatas =
          externalData[settings.dataSettings.google_sheet_x_axis_column_no];
        yDatas =
          externalData[settings.dataSettings.google_sheet_y_axis_column_no];
      } else if (dataSrcType === "csv") {
        xDatas =
          externalData[settings.dataSettings.data_settings_csv_x_axis_name];
        yDatas =
          externalData[settings.dataSettings.data_settings_csv_y_axis_name];

        if (settings.dataSettings.data_settings_csv_disable_header) {
          xDatas =
            externalData[settings.dataSettings.data_settings_csv_x_axis_no];
          yDatas =
            externalData[settings.dataSettings.data_settings_csv_y_axis_no];
        }
      } else if (dataSrcType === "database") {
        if (settings.dataSettings.data_settings_db_x_axis_column.column) {
          xDatas =
            externalData[
              settings.dataSettings.data_settings_db_x_axis_column.column
            ];
        }

        if (settings.dataSettings.data_settings_db_y_axis_column.column) {
          yDatas =
            externalData[
              settings.dataSettings.data_settings_db_y_axis_column.column
            ];
        }
      } else if (dataSrcType === "rest_api") {
        xDatas = externalData[settings.dataSettings.rest_api_x_axis_property];
        yDatas = externalData[settings.dataSettings.rest_api_y_axis_property];
      }

      if (xDatas && yDatas) {
        valueLabels = xDatas;
        valueSeries = yDatas;
      }

      // removes empty string from x axis
      const valueLabelsWithOutZero = valueLabels.filter((el) => el);
      const valueSeriesWithOutZero = valueSeries.filter(
        (el, idx) => valueLabels[idx] !== ""
      );
      valueLabels = valueLabelsWithOutZero;
      valueSeries = valueSeriesWithOutZero;

      // remove all zeors
      if (settings.chart.pie_donut_chart_hide_zeros) {
        const valueSeriesWithOutZero = valueSeries.filter((el) => el !== 0);
        const valueLabelsWithOutZero = valueLabels.filter(
          (el, idx) => valueSeries[idx] !== 0
        );

        valueLabels = valueLabelsWithOutZero;
        valueSeries = valueSeriesWithOutZero;
      }


      strokeColorList.push(settings.stroke.stroke_color);

      dataLableColors.push(settings.dataLable.data_label_font_color);

    }
  }

  // // change the colorList
  // if(settings.chartDesign.chart_design_theme_enable && settings.chartDesign.chart_design_theme_use_theme_color) {
  //   colorList = undefined;
  // }
  // change the colorList
  if (
    settings.chartDesign.chart_design_theme_enable &&
    (settings.chartDesign.chart_design_theme_use_theme_color ||
      settings.chartDesign.chart_design_theme_monochrome_enable)
  ) {
    colorList = undefined;
  } else {
    colorList = [...colorList];
  }

  const size = sizeOption({ settings, responsiveOpt });
  // let animations = animationOption(settings);
  let animation = animationOption(settings);
  let toolbar = toolbarOption(settings);
  let title = titleOption({ settings, responsiveOpt });
  let dataLabels = dataLableOptionNY({
    settings,
    dataLableColors,
    responsiveOpt,
  });
  let legend = legendOptions({ settings, responsiveOpt });
  let stroke = strokeOptions({ settings, strokeColorList, responsiveOpt });
  let dropShadow = dropShadowOptions(settings);
  let { fill, theme } = chartDesignOptions({
    settings,
    fillTypeList,
    colorList,
    patternList,
    imgSrcList,
    opacityFromList,
    opacityToList,
    gradientToColorList,
  });
  let noData = noDataOption({settings, responsiveOpt});

  if(dataSrcType !== "custom" && settings.chartIndividual !== 'pie') return null;

  // if dataSrcType is not custom, then disabale the fill
  if (dataSrcType !== "custom") {
    fill = {};
    if(settings.chartIndividual !== 'pie') return null;
  }

  let options = {};

  if (["boxPlot", "candlestick"].includes(chartIndividual)) {

    let yaxis = yAxisOption({settings, responsiveOpt});
    let xaxis = xAxisOption({settings, responsiveOpt});

    if (chartIndividual === "candlestick") {
      xaxis.type = "datetime";
    }

    options = {
      chart: {
        type: chartApex,
        animations: animation,
        height: size.height,
        width: size.width,
        toolbar,
        dropShadow,
        background:
          settings.chartDesign.chart_design_background_color || undefined,
      },
      title,
      legend,
      stroke,
      dataLabels,
      theme,
      xaxis,
      yaxis,
      fill,
      colors: colorList,
      noData
    };
  } 
  else {
    options = {
      labels: valueLabels,
      chart: {
        type: chartApex,
        animations: animation,
        height: size.height,
        width: size.width,
        toolbar,
        dropShadow,
        background:
          settings.chartDesign.chart_design_background_color || undefined,
      },

      title,
      legend,
      stroke,
      dataLabels,
      theme,
      fill,
      colors: colorList,
      noData
    };

    if(dataSrcType !== "custom" && settings.chartIndividual !== 'pie') return null;

  }

  // if (settings.itemDesign.item_design_fill_type === "pattern") {
  //   options.fill.pattern = {
  //     style: patternList,
  //   };
  // } else if (settings.itemDesign.item_design_fill_type === "image") {
  //   options.fill.image = {
  //     src: imgSrcList,
  //     width: settings.itemDesign.item_design_fill_img_width,
  //     imagedHeight: settings.itemDesign.item_design_fill_img_height,
  //   };
  // }

  // if (settings.itemDesign.item_design_enable_custom_color) {
  //   options.colors = colorList;
  // }

  // ****************************************
  // // if theme is enabled, then remove colors
  // if (settings.theme.theme_enable) {
  //   options.colors = [];
  //   // options.fill = {};
  // }

  // options for plotOptions
  if (["pie", "donut"].includes(chartIndividual)) {
    options.plotOptions = {
      pie: {
        startAngle: settings.plotOption.plot_option_start_angle,
        endAngle: settings.plotOption.plot_option_end_angle,
        offsetX: settings.plotOption.plot_option_offset_x,
        offsetY: settings.plotOption.plot_option_offset_y,
        donut: {
          // size: "100%",
          background: "transparent",
          labels: {
            show: settings.plotOption.plot_option_label_enable,
            name: {
              show: settings.plotOption.plot_option_label_name_enable,
              fontSize: `${settings.plotOption.plot_option_label_name_font_size.l}px`,
              fontWeight:
                settings.plotOption.plot_option_label_name_font_weight,
              color:
                settings.plotOption.plot_option_label_name_font_color ||
                undefined,
              offsetY: settings.plotOption.plot_option_label_name_offset_y.l,
            },
            value: {
              show: settings.plotOption.plot_option_label_value_enable,
              fontSize: `${settings.plotOption.plot_option_label_value_font_size.l}px`,
              fontWeight:
                settings.plotOption.plot_option_label_value_font_weight,
              color:
                settings.plotOption.plot_option_label_value_font_color ||
                undefined,
              offsetY: settings.plotOption.plot_option_label_value_offset_y.l,
            },
            total: {
              show: settings.plotOption.plot_option_label_total_enable,
              showAlways: settings.plotOption.plot_option_label_total_enable,
              label:
                settings.plotOption.plot_option_label_total_title || "Total",
              fontSize: `${settings.plotOption.plot_option_label_total_font_size.l}px`,
              fontWeight:
                settings.plotOption.plot_option_label_total_font_weight,
              color: settings.plotOption.plot_option_label_total_font_color,
            },
          },
        },
      },
    };

    responsiveOpt.m.plotOptions = {
      pie: {
        donut: {
          labels: {
            name: {
              fontSize: `${settings.plotOption.plot_option_label_name_font_size.m}px`,
              offsetY: settings.plotOption.plot_option_label_name_offset_y.m,
            },
            value: {
              fontSize: `${settings.plotOption.plot_option_label_value_font_size.m}px`,
              offsetY: settings.plotOption.plot_option_label_value_offset_y.m,
            },
            total: {
              fontSize: `${settings.plotOption.plot_option_label_total_font_size.m}px`,
            }
          }
        }
      }
    }

    responsiveOpt.s.plotOptions = {
      pie: {
        donut: {
          labels: {
            name: {
              fontSize: `${settings.plotOption.plot_option_label_name_font_size.s}px`,
              offsetY: settings.plotOption.plot_option_label_name_offset_y.s,
            },
            value: {
              fontSize: `${settings.plotOption.plot_option_label_value_font_size.s}px`,
              offsetY: settings.plotOption.plot_option_label_value_offset_y.s,
            },
            total: {
              fontSize: `${settings.plotOption.plot_option_label_total_font_size.s}px`,
            }
          }
        }
      }
    }


  } 
  else if (chartIndividual === "polarArea") {
    if (!settings.plotOption.plot_option_enable) {
      options.plotOptions = {};
    } 
    else {
      options.plotOptions = {
        polarArea: {
          rings: {
            strokeWidth: settings.plotOption.plot_option_ring_width.l,
            strokeColor: settings.plotOption.plot_option_ring_color,
          },
          spokes: {
            strokeWidth: settings.plotOption.plot_option_spoke_width,
            connectorColors: settings.plotOption.plot_option_spoke_color,
          },
        },
      };

      responsiveOpt.m.plotOptions = {
        polarArea: {
          rings: {
            strokeWidth: settings.plotOption.plot_option_ring_width.m,
          }
        }
      }

      responsiveOpt.s.plotOptions = {
        polarArea: {
          rings: {
            strokeWidth: settings.plotOption.plot_option_ring_width.s,
          }
        }
      }

    }
  } 
  else if (chartIndividual === "radialBar") {
    options.plotOptions = {
      radialBar: {
        inverseOrder: settings.plotOption.plot_option_inverse_order_enable,
        startAngle: settings.plotOption.plot_option_start_angle,
        endAngle: settings.plotOption.plot_option_end_angle,
        offsetX: settings.plotOption.plot_option_offset_x,
        offsetY: settings.plotOption.plot_option_offset_y,
        hollow: settings.plotOption.plot_option_hollow_enable
          ? {
              margin: settings.plotOption.plot_option_hollow_margin,
              size: settings.plotOption.plot_option_hollow_size,
              background: settings.plotOption.plot_option_hollow_background
                ? settings.plotOption.plot_option_hollow_background
                : "transparent",
              image:
                settings.plotOption.plot_option_hollow_image_src || undefined,
              imageWidth: settings.plotOption.plot_option_hollow_image_width,
              imageHeight: settings.plotOption.plot_option_hollow_image_height,
              imageOffsetX:
                settings.plotOption.plot_option_hollow_image_offset_x,
              imageOffsetY:
                settings.plotOption.plot_option_hollow_image_offset_y,
              imageClipped:
                settings.plotOption.plot_option_hollow_image_clip_enable,
              position: settings.plotOption.plot_option_hollow_position,
            }
          : {},
        track: {
          show: settings.plotOption.plot_option_track_enable,
          startAngle: undefined,
          endAngle: undefined,
          background: settings.plotOption.plot_option_track_background,
          strokeWidth: settings.plotOption.plot_option_track_stroke_width,
          opacity: settings.plotOption.plot_option_track_stroke_opacity,
          margin: settings.plotOption.plot_option_track_margin,
        },
        dataLabels: {
          show: settings.plotOption.plot_option_label_enable,
          name: {
            show: settings.plotOption.plot_option_label_name_enable,
            fontSize: `${settings.plotOption.plot_option_label_name_font_size.l}px`,
            fontWeight: settings.plotOption.plot_option_label_name_font_weight,
            color:
              settings.plotOption.plot_option_label_name_font_color ||
              undefined,
            offsetY: settings.plotOption.plot_option_label_name_offset_y.l,
          },
          value: {
            show: settings.plotOption.plot_option_label_value_enable,
            fontSize: `${settings.plotOption.plot_option_label_value_font_size.l}px`,
            fontWeight: settings.plotOption.plot_option_label_value_font_weight,
            color:
              settings.plotOption.plot_option_label_value_font_color ||
              undefined,
            offsetY: settings.plotOption.plot_option_label_value_offset_y.l,
          },
          total: {
            show: settings.plotOption.plot_option_label_total_enable,
            label: settings.plotOption.plot_option_label_total_title || "Total",
            color: settings.plotOption.plot_option_label_total_font_color,
            fontSize: `${settings.plotOption.plot_option_label_total_font_size.l}px`,
            fontWeight: settings.plotOption.plot_option_label_total_font_weight,
          },
        },
        // barLabels: {
        //   enabled: false,
        //   offsetX: 0,
        //   offsetY: 0,
        //   useSeriesColors: true,
        //   fontFamily: undefined,
        //   fontWeight: 600,
        //   fontSize: "16px",
        //   formatter: (val) => {
        //     return val;
        //   },
        //   onClick: undefined,
        // },
      },
    };

    if(dataSrcType !== "custom" && settings.chartIndividual !== 'pie') return null;

    responsiveOpt.m.plotOptions = {
      radialBar: {
        dataLabels: {
          name: {
            fontSize: `${settings.plotOption.plot_option_label_name_font_size.m}px`,
            offsetY: settings.plotOption.plot_option_label_name_offset_y.m,
          },
          value: {
            fontSize: `${settings.plotOption.plot_option_label_value_font_size.m}px`,
            offsetY: settings.plotOption.plot_option_label_value_offset_y.m,
          },
          total: {
            fontSize: `${settings.plotOption.plot_option_label_total_font_size.m}px`,
          }
        }
      }
    }

    responsiveOpt.s.plotOptions = {
      radialBar: {
        dataLabels: {
          name: {
            fontSize: `${settings.plotOption.plot_option_label_name_font_size.s}px`,
            offsetY: settings.plotOption.plot_option_label_name_offset_y.s,
          },
          value: {
            fontSize: `${settings.plotOption.plot_option_label_value_font_size.s}px`,
            offsetY: settings.plotOption.plot_option_label_value_offset_y.s,
          },
          total: {
            fontSize: `${settings.plotOption.plot_option_label_total_font_size.s}px`,
          }
        }
      }
    }

  } 
  else if (chartIndividual === "boxPlot") {
    options.plotOptions = {
      bar: {
        horizontal: settings.chartDesign.chart_design_horizontal_enable,
        barHeight: settings.chartDesign.chart_design_bar_height,
      },
      boxPlot: {
        colors: {
          upper:
            settings.chartDesign.chart_design_plot_option_color_upper ||
            "#00E396",
          lower:
            settings.chartDesign.chart_design_plot_option_color_lower ||
            "#008FFB",
        },
      },
    };
  } else if (chartIndividual === "candlestick") {
    options.plotOptions = {
      candlestick: {
        colors: {
          upward:
            settings.chartDesign.chart_design_plot_option_color_upper ||
            "#00E396",
          downward:
            settings.chartDesign.chart_design_plot_option_color_lower ||
            "#008FFB",
        },
        wick: {
          useFillColor:
            settings.chartDesign.chart_design_plot_wick_color_enable,
        },
      },
    };
  }

  let series = valueSeries;
  if (["boxPlot", "candlestick"].includes(chartIndividual)) {
    series = [{ data: boxPlotSeries }];
  }

  if (!["pie"].includes(chartIndividual)) {  
    if(dataSrcType !== "custom") return null;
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
    series,
    options,
  };
};

export const prepareSheetInputData = ({ settings }) => {
  return [
    { no: settings.dataSettings.google_sheet_x_axis_column_no, type: "string" },
    {
      no: settings.dataSettings.google_sheet_y_axis_column_no,
      type: "number",
      default: 0,
    },
  ];
};

export const prepareCSVInputData = ({ settings }) => {
  let columns = [
    { no: settings.dataSettings.data_settings_csv_x_axis_name, type: "string" },
    {
      no: settings.dataSettings.data_settings_csv_y_axis_name,
      type: "number",
      default: 0,
    },
  ];

  if (settings.dataSettings.data_settings_csv_disable_header) {
    columns = [
      { no: settings.dataSettings.data_settings_csv_x_axis_no, type: "string" },
      {
        no: settings.dataSettings.data_settings_csv_y_axis_no,
        type: "number",
        default: 0,
      },
    ];
  }

  return columns;
};

export const prepareDBInputData = ({ settings }) => {
  let columns = [];

  const xAxis = settings.dataSettings.data_settings_db_x_axis_column;

  if (
    xAxis.table &&
    settings.dataSettings.data_settings_db_table === xAxis.table &&
    xAxis.column
  ) {
    columns.push({
      no: xAxis.column,
      type: "string",
    });
  }

  const yAxis = settings.dataSettings.data_settings_db_y_axis_column;

  if (
    yAxis.table &&
    settings.dataSettings.data_settings_db_table === yAxis.table &&
    yAxis.column
  ) {
    columns.push({
      no: yAxis.column,
      type: "number",
      default: 0,
    });
  }

  return columns;
};

export const prepareRestInputData = ({ settings }) => {
  let columns = [
    { no: settings.dataSettings.rest_api_x_axis_property, type: "string" },
    {
      no: settings.dataSettings.rest_api_y_axis_property,
      type: "number",
      default: 0,
    },
  ];

  return columns;
};
