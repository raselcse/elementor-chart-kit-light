import {
  toolbarOption,
  dataLableOptionNY,
  yAxisOption,
  markerOptionNY,
  dropShadowOptions,
  xAxisOption,
  legendOptions,
  strokeOptions,
  titleOption,
  chartDesignOptions,
  animationOption, 
  sizeOption,
  noDataOption
} from "./generalOption";
import { paginationBtnHandler } from "../utils/paginateBtnHandler";

const defaultImg =
  "https://plus.unsplash.com/premium_photo-1669748157617-a3a83cc8ea23?fm=jpg&q=60&w=800&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8c2VhJTIwYmVhY2h8ZW58MHx8MHx8fDA%3D";

export const getColumnBarChartFormat = ({
  xAxisList,
  settings,
  seriesArr,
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
  // const chartType = settings.type;
  // const chartGroup = settings.chartGroup;
  const chartIndividual = settings.chartIndividual;
  const chartApex = settings.chartApex;
  let xDataList = [];
  let externalDataLength = 0;

  const paginationLimit = settings.dataSettings.data_settings_pagination_limit;


  // check for error
  if (dataSrcType !== "custom" && !externalData) {
    return null;
  }

  if (
    dataSrcType !== "custom" &&
    settings.dataSettings.data_settings_pagination_enable
  ) {
    // paginate externalData
    const start = (currentPage - 1) * paginationLimit;
    const end = currentPage * paginationLimit;

    let paginateData = {};

    Object.keys(externalData).forEach((dataKey, idx) => {
      const currentData = externalData[dataKey];

      if (idx === 0) externalDataLength = currentData.length;

      paginateData[dataKey] = currentData.slice(start, end);
    });

    externalData = paginateData;
  }

  // prepare x axis data list
  if (dataSrcType === "custom") {
    xDataList = xAxisList;
    // remove empty x values
    xDataList = xDataList.filter((el) => el);
  } else if (dataSrcType === "google_sheet") {
    const xSheetDtList =
      externalData[settings.dataSettings.google_sheet_x_axis_column_no];
    if (xSheetDtList) xDataList = xSheetDtList;
  } else if (dataSrcType === "csv") {
    const xSheetDtList = settings.dataSettings.data_settings_csv_disable_header
      ? externalData[settings.dataSettings.data_settings_csv_x_axis_no]
      : externalData[settings.dataSettings.data_settings_csv_x_axis_name];
    if (xSheetDtList) xDataList = xSheetDtList;
  } else if (dataSrcType === "database") {
    if (settings.dataSettings.data_settings_db_x_axis_column.column) {
      const xSheetDtList =
        externalData[
          settings.dataSettings.data_settings_db_x_axis_column.column
        ];
      if (xSheetDtList) xDataList = xSheetDtList;
    }
  } else if (dataSrcType === "rest_api") {
    const xSheetDtList =
      externalData[settings.dataSettings.rest_api_x_axis_property];
    if (xSheetDtList) xDataList = xSheetDtList;
  }

  // disable paginate buttons
  paginationBtnHandler({
    dataSrcType,
    settings,
    externalDataLength,
    currentPage,
    paginateDataLength: xDataList.length,
    paginationLimit,
    prevBtn,
    prevBtnRef,
    nextBtn,
    nextBtnRef,
    pageNum,
    pageNumRef,
  });

  let fillTypeList = [];
  let colorList = [];
  let patternList = [];
  let imgSrcList = [];
  let dataLableColors = [];
  let strokeColorList = [];
  let strokeWidthList = [];
  let strokeCurveList = [];
  let markerSizeList = [];
  let markerShapeList = [];
  let markerColorList = [];
  let opacityFromList = [];
  let opacityToList = [];
  let gradientToColorList = [];
  // let xAxisListObj = {}; // make sure unique xaxis for line chart

  // ======================= prepare data series =======================
  const seriesList = [];

  seriesArr.forEach((item) => {
    const { data, design, expected } = item;

    let dataSeries = [];

    // ============ prepare dataSeries for custom type data ============
    if (dataSrcType === "custom") {
      let yAxisList = data.y_axis_values;

      let expectedList = {};
      if (expected) expectedList = expected.expected_values;

      if (settings.dataSettings.date_system_enabled) {
        if (settings.dataSettings.x_axis_date_type_enable) {
          yAxisList = data.y_axis_values.date;
          if (expected) expectedList = expected.expected_values.date;
        } else {
          yAxisList = data.y_axis_values.text;
          if (expected) expectedList = expected.expected_values.text;
        }
      }

      // make sure yAxisList is not undefined
      if (!yAxisList) yAxisList = {};
      if (!expectedList) expectedList = {};

      xDataList.forEach((xItem) => {
        // check for invalid/missing y axis data
        if (!yAxisList.hasOwnProperty(xItem)) {
          // if (settings.column.column_item_hide_zeros) return;

          dataSeries.push({
            x: xItem,
            y: ['scatter', 'slope'].includes(chartIndividual) ? null : 0,
            // y: 0,
          });
          return;
        }

        const yItem = yAxisList[xItem];

        let currentAxisItem = {
          x: xItem,
          y: yItem,
        };

        /*
          // add expected value
          if (["column", "bar"].includes(chartIndividual)) {
            if (
              expected.expected_value_enable &&
              expectedList.hasOwnProperty(xItem)
            ) {
              let exptedItem = {};

              if (chartIndividual === "column") {
                exptedItem = {
                  name: expected.expected_value_title,
                  value: expectedList[xItem] || 0,
                  strokeHeight: expected.expected_stroke_height,
                  strokeColor: expected.expected_value_color,
                };

                if (expected.expected_stroke_type === "round") {
                  exptedItem.strokeLineCap = "round";
                  exptedItem.strokeWidth = 0;
                } else if (expected.expected_stroke_type === "dashed") {
                  exptedItem.strokeDashArray = 5;
                }
              } else if (chartIndividual === "bar") {
                exptedItem = {
                  name: expected.expected_value_title,
                  value: expectedList[xItem] || 0,
                  strokeWidth: expected.expected_stroke_width,
                  strokeColor: expected.expected_value_color,
                };

                if (expected.expected_stroke_type === "round") {
                  exptedItem.strokeLineCap = "round";
                  exptedItem.strokeHeight = 0;
                } else if (expected.expected_stroke_type === "dashed") {
                  exptedItem.strokeDashArray = 5;
                }
              }

              currentAxisItem.goals = [exptedItem];
            }
          }
        */

        dataSeries = [...dataSeries, currentAxisItem];
      });
    }
    // ============ prepare dataSeries for google sheet ============
    else if (
      ["google_sheet", "csv", "database", "rest_api"].includes(dataSrcType)
    ) {
      let yAixsValues = null;

      if (dataSrcType === "google_sheet") {
        yAixsValues = externalData[data.google_sheet_y_axis_column_no];
      }
      if (dataSrcType === "csv") {
        yAixsValues = settings.dataSettings.data_settings_csv_disable_header
          ? externalData[data.csv_y_axis_column_no]
          : externalData[data.csv_y_axis_column_name];
      }
      if (dataSrcType === "database") {
        if (data.db_y_axis_column.column) {
          yAixsValues = externalData[data.db_y_axis_column.column];
        }
      }
      if (dataSrcType === "rest_api") {
        yAixsValues = externalData[data.rest_api_y_axis_property];
      }

      if(settings.chartIndividual !== 'line') yAixsValues = {};


      if (!yAixsValues) return;

      let xAxisListObj = {}; // make sure unique xaxis for line chart

      xDataList.forEach((xItem, idx) => {
        if (!xItem) return;

        xItem = `${xItem}`;

        // check for xItem is already added ( on line chart )
        if (["line"].includes(chartIndividual)) {
          // if xItem is already added
          if (xAxisListObj.hasOwnProperty(xItem)) return;
          xAxisListObj[xItem] = 1;
        }

        let yItem = yAixsValues[idx];

        // check for invalid/missing y axis data
        if (yItem === null) {
          yItem = 0;

          // if (settings.column.column_item_hide_zeros) return;
          // dataSeries.push({
          //   x: xItem,
          //   y: 0,
          // });
          // return;
        }

        let currentAxisItem = {
          x: xItem,
          y: yItem,
        };

        dataSeries = [...dataSeries, currentAxisItem];
      });
    }

    fillTypeList.push(design.item_design_fill_type);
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
    strokeWidthList.push(design.item_design_stroke_width);
    strokeCurveList.push(design.item_design_stroke_curve_type);

    markerShapeList.push(design.item_design_marker_shape);
    markerSizeList.push(design.item_design_marker_size);

    markerColorList.push(
      design.item_design_marker_color
        ? design.item_design_marker_color
        : design.item_design_color
        ? design.item_design_color
        : "#000"
    );

    opacityFromList.push(design.item_design_gradient_opacity_from);
    opacityToList.push(design.item_design_gradient_opacity_to);
    gradientToColorList.push(design.item_design_gradient_to_color);

    let currentChartChild = {
      name: data.child_item_label || "Unnamed",
      data: dataSeries,
      // color: item.color ? item.color : null,
      // dataLabelColor: item.dataLabelColor,
    };

    if (chartIndividual === "mixed") {
      currentChartChild.type = data.item_chart_type;
    }

    // if (design.item_design_stroke_width !== undefined) {
    //   currentChartChild.width = design.item_design_stroke_width;
    // }

    // if (item.color) {
    //   currentChartChild.color = item.color;
    // }

    if (dataSeries.length > 0) {
      seriesList.push(currentChartChild);
    }
  });

  // dataLableColors = seriesList.map((el) => el.dataLabelColor ?
  //   el.dataLabelColor: settings.dataLable.data_label_font_color ? settings.dataLable.data_label_font_color: ''
  // );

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

  // let animations = animationOption(settings);
  const size = sizeOption({settings, responsiveOpt});
  let toolbar = toolbarOption(settings);
  let title = titleOption({settings, responsiveOpt});
  let animation = animationOption(settings);
  let dataLabels = dataLableOptionNY({settings, dataLableColors, responsiveOpt});
  let yaxis = yAxisOption({settings, responsiveOpt});
  let xaxis = xAxisOption({settings, responsiveOpt});
  let legend = legendOptions({settings, responsiveOpt});
  let stroke = strokeOptions({
    settings,
    strokeColorList,
    strokeCurveList,
    strokeWidthList,
    responsiveOpt
  });
  let markers = markerOptionNY({
    settings,
    markerShapeList,
    markerSizeList,
    markerColorList,
  });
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

  if(dataSrcType !== "custom" && settings.chartIndividual !== 'line') return null;


  // change storke option for line chart
  if (["line", "slope", "scatter", "mixed"].includes(chartIndividual)) {
    stroke = {
      show: true,
      curve: strokeCurveList,
      lineCap: "butt",
      width: strokeWidthList,
      dashArray: 0,
    };

    markers.colors = undefined;
  }
  else {
    if(dataSrcType !== "custom") return null;
  }

  // disable markers
  if (
    !["line", "slope", "scatter", "area", "radar", "mixed"].includes(chartIndividual)
  ) {
    markers = {};
  }

  // disable x,y axis
  if (["funnel", "radar"].includes(chartIndividual)) {
    xaxis = {
      show: false,
    };
    yaxis = {
      show: false,
    };
  }

  let chartOption = {
    type: chartApex,
    animations: animation,
    height: size.height,
    width:  size.width,
    dropShadow,
    background: settings.chartDesign.chart_design_background_color || undefined,
    toolbar
  };

  if (["column", "bar"].includes(chartIndividual)) {
    chartOption = {
      type: "bar",
      animations: animation,
      height: size.height,
      width:  size.width,
      dropShadow,
      background:
        settings.chartDesign.chart_design_background_color || undefined,
      toolbar,
      stacked: settings.column.use_stacked_columns,
      stackType:
        settings.column.use_stacked_columns &&
        settings.column.stacked_column_100
          ? "100%"
          : null
    };
    // if(dataSrcType !== "custom") return null;
  }
  let options = {
    chart: chartOption,
    title,
    dataLabels,
    xaxis,
    yaxis: yaxis,
    legend,
    stroke,
    fill,
    theme,
    colors: colorList,
    markers,
    noData
  };

  if (chartIndividual === "column") {
    options.plotOptions = {
      bar: {
        horizontal: false,
        columnWidth: settings.column.column_item_width.l,
        borderRadius: settings.column.column_radius.l,
        borderRadiusApplication: settings.column.column_radius_application,
        borderRadiusWhenStacked:
          settings.column.stacked_column_radius_application,

        dataLabels: {
          position: settings.dataLable.data_label_position_column,
        },
      },
    };

    responsiveOpt.m.plotOptions = {
      bar: {
        columnWidth: settings.column.column_item_width.m ||  settings.column.column_item_width.l,
        borderRadius: settings.column.column_radius.m,
      }
    }

    responsiveOpt.s.plotOptions = {
      bar: {
        columnWidth: settings.column.column_item_width.s ||  settings.column.column_item_width.l,
        borderRadius: settings.column.column_radius.s,
      }
    }

  } 
  else if (chartIndividual === "bar") {
    options.plotOptions = {
      bar: {
        horizontal: true,
        barHeight: settings.column.bar_item_height.l,
        borderRadius: settings.column.column_radius.l,
        borderRadiusApplication: settings.column.column_radius_application,
        borderRadiusWhenStacked:
          settings.column.stacked_column_radius_application,
        // hideZeroBarsWhenGrouped: settings.column.column_item_hide_zeros,
        dataLabels: {
          position: settings.dataLable.data_label_position_column,
        },
      },
    };

    responsiveOpt.m.plotOptions = {
      bar: {
        barHeight: settings.column.bar_item_height.m ||  settings.column.bar_item_height.l,
        borderRadius: settings.column.column_radius.m,
      }
    }

    responsiveOpt.s.plotOptions = {
      bar: {
        barHeight: settings.column.bar_item_height.s ||  settings.column.bar_item_height.l,
        borderRadius: settings.column.column_radius.s,
      }
    }

  } 
  else if (chartIndividual === "funnel") {
    options.plotOptions = {
      bar: {
        horizontal: true,
        isFunnel: true,
        barHeight: settings.column.bar_item_height.l,
        borderRadius: settings.column.column_radius.l,
        // borderRadiusApplication: settings.column.column_radius_application,
        borderRadiusApplication: 'around',
        dataLabels: {
          position: settings.dataLable.data_label_position_column,
        },
      },
    };

    responsiveOpt.m.plotOptions = {
      bar: {
        barHeight: settings.column.bar_item_height.m,
        borderRadius: settings.column.column_radius.m,
      }
    }

    responsiveOpt.s.plotOptions = {
      bar: {
        barHeight: settings.column.bar_item_height.s,
        borderRadius: settings.column.column_radius.s,
      }
    }

  } 
  else if (chartIndividual === "radar") {
    options.plotOptions = {
      radar: {
        size: settings.plotOption.plot_option_polygon_size || undefined,
        offsetX: settings.plotOption.plot_option_polygon_offset_x,
        offsetY: settings.plotOption.plot_option_polygon_offset_y,
        polygons: {
          strokeColors: settings.plotOption.plot_option_polygon_stroke_color,
          strokeWidth: settings.plotOption.plot_option_polygon_stroke_width,
          connectorColors:
            settings.plotOption.plot_option_polygon_connector_color,

          fill: {
            colors: [
              settings.plotOption.plot_option_polygon_fill_1_color,
              settings.plotOption.plot_option_polygon_fill_2_color,
            ],
          },
        },
      },
    };
  }
  else if (chartIndividual === "slope") {

    options.plotOptions = {
      line: {
        isSlopeChart: true,
      },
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

  // if(seriesList.length < 1) {
  //   return null;
  // }

  return {
    series: seriesList,
    options,
  };

};

export const prepareSheetInputData = ({ seriesArr, settings }) => {

  let columns = [
    { no: settings.dataSettings.google_sheet_x_axis_column_no, type: "string" },
  ];

  seriesArr.forEach((el) => {
    columns.push({ no: el.data.google_sheet_y_axis_column_no, type: "number" });
  });

  if(settings.chartIndividual !== 'line') return [];

  return columns;
};

export const prepareRestInputData = ({ seriesArr, settings }) => {
  let columns = [
    { no: settings.dataSettings.rest_api_x_axis_property, type: "string" },
  ];

  seriesArr.forEach((el) => {
    columns.push({ no: el.data.rest_api_y_axis_property, type: "number" });
  });

  if(settings.chartIndividual !== 'line') return [];

  return columns;
};

export const prepareCSVInputData = ({ seriesArr, settings }) => {
  let columns = [
    {
      no: settings.dataSettings.data_settings_csv_disable_header
        ? settings.dataSettings.data_settings_csv_x_axis_no
        : settings.dataSettings.data_settings_csv_x_axis_name,
      type: "string",
    },
  ];

  seriesArr.forEach((el) => {
    columns.push({
      no: settings.dataSettings.data_settings_csv_disable_header
        ? el.data.csv_y_axis_column_no
        : el.data.csv_y_axis_column_name,
      type: "number",
    });
  });

  if(settings.chartIndividual !== 'line') return [];

  return columns;
};

export const prepareDBInputData = ({ seriesArr, settings }) => {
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

  seriesArr.forEach((el) => {
    const yAxis = el.data.db_y_axis_column;
    if (
      yAxis.table &&
      settings.dataSettings.data_settings_db_table === yAxis.table &&
      yAxis.column
    ) {
      columns.push({
        no: yAxis.column,
        type: "number",
      });
    }
  });

  if(settings.chartIndividual !== 'line') return [];

  return columns;
};
