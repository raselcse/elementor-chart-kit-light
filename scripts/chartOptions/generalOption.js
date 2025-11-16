export const sizeOption = ({settings, responsiveOpt}) => {

  let opt = {
    width: settings.chart.width.l || "100%",
    height: (settings.chart.height.l && Number(settings.chart.height.l) > 0) ? Number(settings.chart.height.l) : "auto",
  };

  responsiveOpt.m.chart = {
    width: settings.chart.width.m || opt.width,
    height: (settings.chart.height.m && Number(settings.chart.height.m) > 0) ? Number(settings.chart.height.m) : "auto",
  };

  responsiveOpt.s.chart = {
    width: settings.chart.width.s || opt.width,
    height: (settings.chart.height.s && Number(settings.chart.height.s) > 0) ? Number(settings.chart.height.s) : "auto",
  }

  return opt;

}


export const animationOption = (settings) => ({
  enabled: settings.animation.enable_animation,
  easing: settings.animation.timing_function_type,
  speed: settings.animation.animation_speed,
  animateGradually: settings.animation.enable_gradually_animation
    ? {
        enabled: true,
        speed: settings.animation.enable_dynamic_animation,
      }
    : {
        enabled: false,
      },

  dynamicAnimation: settings.animation.enableDynamic
    ? {
        enabled: true,
        speed: settings.animation.dynamic_animation_speed,
      }
    : {
        enabled: false,
      },
});

export const toolbarOption = settings => {

  let opt = {
    show: true,
    offsetX: 0,
    offsetY: 0,
    tools: {
      download: settings.toolbar.toolbar_download,
      selection: settings.toolbar.toolbar_selection,
      zoom: settings.toolbar.use_toolbar_zoom,
      zoomin: settings.toolbar.toolbar_zoom_in,
      zoomout: settings.toolbar.toolbar_zoom_out,
      pan: settings.toolbar.toolbar_pen,
      reset: settings.toolbar.toolbar_reset  ? true: false | '<img src="/static/icons/reset.png" width="20">',
      customIcons: []
    },
    export: {
      csv: {
        filename: undefined,
        columnDelimiter: ',',
        headerCategory: 'category',
        headerValue: 'value',
        dateFormatter(timestamp) {
          return new Date(timestamp).toDateString()
        }
      },
      svg: {
        filename: undefined,
      },
      png: {
        filename: undefined,
      }
    },
    autoSelected: 'zoom' 
  };

  if(!settings.toolbar.use_toolbar) {
    opt = {
      show: false,
    }
  }

  return opt;
};

export const titleOption = ({settings, responsiveOpt}) => {

  // console.log(settings.title)

  let opt = {
    text: settings.title.title_text,
    align: settings.title.title_align.l,
    margin: settings.title.title_margin,
    offsetX: settings.title.title_offset_x,
    offsetY: settings.title.title_offset_y,
    // floating: settings.title.__,
    style: {
      fontSize: `${settings.title.title_font_size.l}px`,
      fontWeight: settings.title.title_font_weight.l,
      // fontFamily:  undefined,
      color: settings.title.title_color || undefined,
    },
  };

  responsiveOpt.m.title = {
    align: settings.title.title_align.m || opt.align,
    style: {
      fontSize: `${settings.title.title_font_size.m}px`,
      fontWeight: settings.title.title_font_weight.m,
    }
  };

  responsiveOpt.s.title = {
    align: settings.title.title_align.s || opt.align,
    style: {
      fontSize: `${settings.title.title_font_size.s}px`,
      fontWeight: settings.title.title_font_weight.s,
    }
  };

  if (!settings.title.use_title) {
    opt = {
      text: undefined,
    };
  }

  return opt;
};

export const dataLableOptionNY = ({settings, dataLableColors = [], responsiveOpt}) => {

  let opt = {

    enabled:  settings.dataLable.data_label_enable,
    // enabledOnSeries: undefined,
    textAnchor: settings.dataLable.data_label_position,
    // distributed: false,
    offsetX: settings.dataLable.data_label_offset_x.l,
    offsetY: settings.dataLable.data_label_offset_y.l,
    style: {
        fontSize: `${settings.dataLable.data_label_font_size.l}px`,
        fontWeight: settings.dataLable.data_label_font_weight,
        colors: dataLableColors,
    },
    background: {
      enabled: settings.dataLable.data_label_background_enable,
      foreColor: settings.dataLable.data_label_background_font_color, // red // font
      padding: settings.dataLable.data_label_background_padding.l,
      borderRadius: settings.dataLable.data_label_background_border_radius.l,
      borderWidth: settings.dataLable.data_label_background_border_width.l,
      borderColor: settings.dataLable.data_label_background_border_color,
      opacity: settings.dataLable.data_label_background_opacity,
    },

  };

  if(settings.dataLable.data_label_prefix || settings.dataLable.data_label_postfix) {
    opt.formatter = function(val) {
      return `${settings.dataLable.data_label_prefix} ${val} ${settings.dataLable.data_label_postfix}`;
    };
  }

  responsiveOpt.m.dataLabels = {
    offsetX: settings.dataLable.data_label_offset_x.m,
    offsetY: settings.dataLable.data_label_offset_y.m,
    style: {
      fontSize: `${settings.dataLable.data_label_font_size.m}px`,
    },
    background: {
      padding: settings.dataLable.data_label_background_padding.m,
      borderRadius: settings.dataLable.data_label_background_border_radius.m,
      borderWidth: settings.dataLable.data_label_background_border_width.m,
    }
  };

  responsiveOpt.s.dataLabels = {
    offsetX: settings.dataLable.data_label_offset_x.s,
    offsetY: settings.dataLable.data_label_offset_y.s,
    style: {
      fontSize: `${settings.dataLable.data_label_font_size.s}px`,
    },
    background: {
      padding: settings.dataLable.data_label_background_padding.s,
      borderRadius: settings.dataLable.data_label_background_border_radius.s,
      borderWidth: settings.dataLable.data_label_background_border_width.s,
    }
  };

  return opt;
};

export const columnDataLableOption = (settings, dataLableColors = []) => {
  let opt = {
    enabled:
      settings.dataLable.use_data_label ||
      (settings.column.use_stacked_columns &&
        settings.column.stacked_column_100),
    offsetY: settings.dataLable.data_label_offset_y,
    style: {
      fontSize: `${settings.dataLable.data_label_font_size}px`,
      colors: dataLableColors,
      fontWeight: settings.dataLable.data_label_font_weight
    },
    // ...(!settings.column.stacked_column_100 && {
    //   formatter: function(val) {
    //     return `${settings.dataLable.data_label_prefix} ${val} ${settings.dataLable.data_label_postfix}`;
    //   },
    // }),
  };

  if (!settings.column.stacked_column_100) {
    // opt.formatter = function(val) {
    //   return `${settings.dataLable.data_label_prefix} ${val} ${settings.dataLable.data_label_postfix}`;
    // };

    opt.formatter = function(val, opt) {
      let txt = val;

      if (settings.dataLable.data_label_within_xy) {
        txt = opt.w.globals.labels[opt.dataPointIndex] + ":  " + val;
      }

      return `${settings.dataLable.data_label_prefix} ${txt} ${settings.dataLable.data_label_postfix}`;
    };
  }

  return opt;
};

export const markerOptionNY = ({settings, markerShapeList, markerSizeList, widthList = [], markerColorList}) => {

  if((!settings.marker || !settings.marker.marker_enabled) && settings.chartIndividual !== 'scatter') {
    return { 
      size: 0, 
      // colors: 'transparent', 
      colors: undefined,
      // strokeWidth: widthList,
      hover: {
        size: 0
      } 
    }
  }

  let opt = {
    size: markerSizeList,
    // size: [6, 12],
    colors: markerColorList,
    // colors: settings.marker.marker_color ? settings.marker.marker_color: undefined,
    // strokeColors: '#fff',
    // strokeWidth: 2,
    // strokeOpacity: 0.9,
    // strokeDashArray: 0,
    fillOpacity: settings.marker.marker_opacity,
    discrete: [],
    shape: markerShapeList,
    offsetX: settings.marker.marker_offset_x,
    offsetY: settings.marker.marker_offset_y,
    onClick: undefined,
    onDblClick: undefined,
    showNullDataPoints: true,
    hover: {
      size: settings.marker.marker_hover_size,
      // sizeOffset: 3
    }
  }

  if(settings.chartIndividual === 'scatter') {
    opt.strokeWidth = widthList;
  }
  else {
    opt.strokeWidth = [];
  }

  return opt;

}

export const xAxisOption = ({settings, xAxisList = [], responsiveOpt}) => {

  let opt = {

    // type: settings.dataSettings.x_axis_date_type_enable ? 'datetime' : undefined, // 'category',
    type: settings.dataSettings.x_axis_date_type_enable ? 'datetime' : 'category',
    // type: settings.dataSettings && settings.dataSettings.x_axis_date_type_enable ? 'datetime' : 'category',
    // categories: ['a', 'b', 'c'],

    tickPlacement: settings.x_axis.x_axis_tick_placement === 'none'? undefined : settings.x_axis.x_axis_tick_placement, 
    // tickPlacement: settings.x_axis.x_axis_tick_placement, 
    position: settings.x_axis.x_axis_position,
    // min: settings.x_axis.x_axis_min,
    // max: settings.x_axis.x_axis_max,
    // stepSize: settings.x_axis.x_axis_step_size,
    // stepSize: undefined,
    stepSize: settings.x_axis.x_axis_enable_custom_step ? settings.x_axis.x_axis_step_size : undefined,
    decimalsInFloat: settings.x_axis.x_axis_decimals_front.l,
    offsetY: settings.x_axis.x_axis_offset_y.l,
    offsetX: settings.x_axis.x_axis_offset_x.l,

    labels: {
      show: settings.x_axis.x_axis_label_show,
      rotate: settings.x_axis.x_axis_label_rotate.l,
      rotateAlways: settings.x_axis.x_axis_lable_always_rotate,
      hideOverlappingLabels: settings.x_axis.x_axis_label_hide_overlapp,
      showDuplicates: settings.x_axis.x_axis_label_show_duplicate,
      trim: settings.x_axis.x_axis_label_trim_enabled,
      offsetX: settings.x_axis.x_axis_lable_offset_x,
      offsetY: settings.x_axis.x_axis_label_offset_y,
      style: {
        colors: settings.x_axis.x_axis_label_font_color,
        fontSize: settings.x_axis.x_axis_label_font_size.l,
        fontWeight: settings.x_axis.x_axis_label_font_weight.l,
      },
    },

    title: {
      text: settings.x_axis.x_axis_title_text,
      style: {
        fontSize: settings.x_axis.x_axis_title_font_size.l,
        fontWeight: settings.x_axis.x_axis_title_font_weight.l,
      },
    },

    axisBorder: {
      show: settings.x_axis.x_axis_border_show,
      color: settings.x_axis.x_axis_border_color,
    },

    axisTicks: {
      show: settings.x_axis.x_axis_ticks_show,
      borderType: settings.x_axis.x_axis_ticks_border_type,
      color: settings.x_axis.x_axis_ticks_color,
      height: settings.x_axis.x_axis_ticks_height.l,
    },

    // crosshairs: {
    //   show: settings.x_axis.x_axis_tooltip_show,
    //   fill: {
    //     type: "gradient",
    //     gradient: {
    //       colorFrom: "#D8E3F0",
    //       colorTo: "#BED1E6",
    //       stops: [0, 100],
    //       opacityFrom: 0.4,
    //       opacityTo: 0.5,
    //     },
    //   },
    // },
    // tooltip. When hover over a column, then it shows up
    tooltip: {
      enabled: settings.x_axis.x_axis_tooltip_show,
      style: {
        fontSize: settings.x_axis.x_axis_tooltip_font_size,
      },
    },
  };

  if (!settings.x_axis.x_axis_title_show) {
    opt.title = {
      text: undefined,
    };
  }

  // if(!settings.dataSettings.x_axis_date_type_enable) {
  //   opt.categories = xAxisList;
  // }
  // else {
  //   opt.categories = [];
  // }

  responsiveOpt.m.xaxis = {
    decimalsInFloat: settings.x_axis.x_axis_decimals_front.m,
    offsetY: settings.x_axis.x_axis_offset_y.m,
    offsetX: settings.x_axis.x_axis_offset_x.m,
    labels: {
      rotate: settings.x_axis.x_axis_label_rotate.m,
      style: {
        fontSize: settings.x_axis.x_axis_label_font_size.m,
        fontWeight: settings.x_axis.x_axis_label_font_weight.m,
      }
    },
    axisTicks: {
      height: settings.x_axis.x_axis_ticks_height.m,
    },
    title: {
      style: {
        fontSize: settings.x_axis.x_axis_title_font_size.m,
        fontWeight: settings.x_axis.x_axis_title_font_weight.m,
      }
    }
  };

  responsiveOpt.s.xaxis = {
    decimalsInFloat: settings.x_axis.x_axis_decimals_front.s,
    offsetY: settings.x_axis.x_axis_offset_y.s,
    offsetX: settings.x_axis.x_axis_offset_x.s,
    labels: {
      rotate: settings.x_axis.x_axis_label_rotate.s,
      style: {
        fontSize: settings.x_axis.x_axis_label_font_size.s,
        fontWeight: settings.x_axis.x_axis_label_font_weight.s,
      }
    },
    axisTicks: {
      height: settings.x_axis.x_axis_ticks_height.s,
    },
    title: {
      style: {
        fontSize: settings.x_axis.x_axis_title_font_size.s,
        fontWeight: settings.x_axis.x_axis_title_font_weight.s,
      }
    }
  };

  return opt;
};

export const xAxisOption_wrong = (settings) => {
  let opt = {
    // show: settings.x_axis.x_axis_enable,
    // showAlways: settings.x_axis.x_axis_show_always,
    // opposite: settings.x_axis.x_axis_opposite,
    // reversed: settings.x_axis.x_axis_reversed,

    labels: {
      show: settings.x_axis.x_axis_label_show, // need
      align: settings.x_axis.x_axis_label_align || "right",

      style: {
        colors: settings.x_axis.x_axis_label_color || [], // need
        fontSize: settings.x_axis.x_axis_label_font_size, // need
        //fontFamily: 'Helvetica, Arial, sans-serif',
        fontWeight: settings.x_axis.x_axis_label_font_weight || 400, // need
        //cssClass: 'apexcharts-yaxis-label',
      },
      offsetX: 0,
      offsetY: 0,
      rotate: 0, // need
      // formatter: (value) => { return val },
    },

    axisBorder: {
      show: settings.x_axis.x_axis_border_show,
      color: settings.x_axis.x_axis_border_color,
      offsetX: 0,
      offsetY: 0,
    },

    axisTicks: {
      show: settings.x_axis.x_axis_ticks_show,
      borderType: settings.x_axis.x_axis_ticks_border_type || "dotted", // need
      color: settings.x_axis.x_axis_ticks_color || "#78909C",
      width: settings.x_axis.x_axis_ticks_width || 6,
      offsetX: 0,
      offsetY: 0,
    },

    title: {
      text: settings.x_axis.x_axis_title_show || undefined, // need
      rotate: settings.x_axis.x_axis_title_rotate || -90,
      offsetX: 0,
      offsetY: 0,
      style: {
        color: settings.x_axis.x_axis_title_font_color || undefined, // need
        fontSize: settings.x_axis.x_axis_title_font_size, // need
        //fontFamily: 'Helvetica, Arial, sans-serif',
        fontWeight: settings.x_axis.x_axis_title_font_weight || 600, // need
        //cssClass: 'apexcharts-yaxis-title',
      },
    },

    crosshairs: {
      show: settings.x_axis.x_axis_crosshairs_show,
      position: settings.x_axis.x_axis_crosshairs_position_type || "front", // need 'front',  // need
      stroke: {
        color: settings.x_axis.x_axis_crosshairs_stroke_color || "#78909C", // need
        width: settings.x_axis.x_axis_crosshairs_stroke_width || 4,
        dashArray: settings.x_axis.x_axis_crosshairs_stroke_dash_array || 0,
      },
    },
  };

  return opt;
};

export const yAxisOption = ({settings, responsiveOpt}) => {

  let opt = {
    show: settings.y_axis.y_axis_enable,
    showAlways: settings.y_axis.y_axis_show_always,
    opposite: settings.y_axis.y_axis_opposite,
    reversed: settings.y_axis.y_axis_reversed,

    // min: undefined,
    // max: undefined,

    min: settings.y_axis.y_axis_min || undefined,
    max: settings.y_axis.y_axis_max || undefined,
    stepSize: settings.y_axis.y_axis_step_size.l || undefined,

    // title: { // y_axis_title_show
    //   text: settings.y_axis.y_axis_title_text, // y_axis_title_text
    //   // rotate: settings.y_axis.y_axis_title_rotate, // y_axis_title_rotate

    //   style: {
    //     color: settings.y_axis.y_axis_title_font_color || undefined, // y_axis_title_font_color
    //     fontSize: settings.y_axis.y_axis_title_font_size, // y_axis_title_font_size
    //     fontWeight: settings.y_axis.y_axis_title_font_weight, // y_axis_title_font_weight
    //   },

    // },

    labels: {
      show: settings.y_axis.y_axis_label_show,
      align: settings.y_axis.y_axis_label_align,
      style: {
        colors: settings.y_axis.y_axis_label_font_color || undefined,
        fontSize: settings.y_axis.y_axis_label_font_size.l,
        fontWeight: settings.y_axis.y_axis_label_font_weight.l,
      },
      rotate: settings.y_axis.y_axis_label_rotate,
    },

    axisBorder: {
      show: settings.y_axis.y_axis_border_show,
      color: settings.y_axis.y_axis_border_font_color || undefined,
    },

    axisTicks: {
      show: settings.y_axis.y_axis_ticks_show,
      borderType: settings.y_axis.y_axis_ticks_border_type,
      color: settings.y_axis.y_axis_ticks_color || undefined,
      width: settings.y_axis.y_axis_ticks_width.l,
    },

    // tooltip: {
    //   enabled: settings.y_axis.y_axis_tooltip_show,
    //   // y: {
    //   //   formatter: function (val) {
    //   //     return "$ " + val + " thousands"
    //   //   }
    //   // }
    // },

    // crosshairs: {
    //   show: settings.y_axis.y_axis_crosshairs_show, // y_axis_crosshairs_show
    //   position: settings.y_axis.y_axis_crosshairs_position_type, // y_axis_crosshairs_position_type
    //   stroke: {
    //       color: settings.y_axis.y_axis_crosshairs_stroke_color || undefined, // y_axis_crosshairs_stroke_color
    //       width: settings.y_axis.y_axis_crosshairs_stroke_width, // y_axis_crosshairs_stroke_width
    //       dashArray: settings.y_axis.y_axis_crosshairs_stroke_dash_array, // y_axis_crosshairs_stroke_dash_array
    //   },
    // },
  };

  if (settings.y_axis.y_axis_title_show) {
    opt.title = {
      text: settings.y_axis.y_axis_title_text,
      rotate: settings.y_axis.y_axis_title_rotate,
      style: {
        color: settings.y_axis.y_axis_title_font_color || undefined,
        fontSize: settings.y_axis.y_axis_title_font_size.l,
        fontWeight: settings.y_axis.y_axis_title_font_weight,
      },
    };
  }


  responsiveOpt.m.yaxis = {
    stepSize: settings.y_axis.y_axis_step_size.m || undefined,
    axisBorder: opt.axisBorder,
    labels: {
      style: {
        fontSize: settings.y_axis.y_axis_label_font_size.m,
        // fontSize: 20,
        fontWeight: settings.y_axis.y_axis_label_font_weight.m,
      }
    },
    title: {
      style: {
        fontSize: settings.y_axis.y_axis_title_font_size.m,
      }
    },
    axisTicks: Object.assign(opt.axisTicks, {
      width: settings.y_axis.y_axis_ticks_width.m,
    })
    
  }

  responsiveOpt.s.yaxis = {
    stepSize: settings.y_axis.y_axis_step_size.s || undefined,
    axisBorder: opt.axisBorder,
    labels: {
      style: {
        fontSize: settings.y_axis.y_axis_label_font_size.s,
        // fontSize: 15,
        fontWeight: settings.y_axis.y_axis_label_font_weight.s,
      }
    },
    title: {
      style: {
        fontSize: settings.y_axis.y_axis_title_font_size.s,
      }
    },
    axisTicks: Object.assign(opt.axisTicks, {
      width: settings.y_axis.y_axis_ticks_width.s,
    })
  }

  return opt;
};


export const legendOptions = ({settings, responsiveOpt}) => {

  let opt = {
    show: settings.legend.enable_legend,
    // showForSingleSeries: false,
    // showForNullSeries: true,
    // showForZeroSeries: true,
    position: settings.legend.legend_position,
    horizontalAlign: settings.legend.legend_horizontal_align,
    // floating: true,
    fontSize: `${settings.legend.legend_font_size.l}px`,
    offsetX: settings.legend.legend_offset_x,
    offsetY: settings.legend.legend_offset_y,
    // fontFamily: "Helvetica, Arial",
    // fontWeight: 400,
    inverseOrder: settings.legend.legend_inverse_order,
    labels: {
      colors: settings.legend.legend_level_color || null,
      useSeriesColors: settings.legend.use_series_color_for_legend,
    },
    markers: {
      size: settings.legend.legend_marker_size.l,
      shape: settings.legend.legend_marker_shape,
      // strokeWidth: 10,
      // fillColors: undefined,
      // radius: 2,
      // customHTML: undefined,
      // onClick: undefined,
      offsetX: settings.legend.legend_marker_offset_x,
      offsetY: settings.legend.legend_marker_offset_y,
    },
    itemMargin: {
      horizontal: settings.legend.legend_item_margin_x,
      vertical: settings.legend.legend_item_margin_y.l,
    },
    // onItemClick: {
    //   toggleDataSeries: true,
    // },
    // onItemHover: {
    //   highlightDataSeries: true,
    // },
  }

  responsiveOpt.m.legend = {
    fontSize: `${settings.legend.legend_font_size.m}px`,
    markers: {
      size: settings.legend.legend_marker_size.m,
    },
    itemMargin: {
      vertical: settings.legend.legend_item_margin_y.m,
    }
  };

  responsiveOpt.s.legend = {
    fontSize: `${settings.legend.legend_font_size.s}px`,
    markers: {
      size: settings.legend.legend_marker_size.s,
    },
    itemMargin: {
      vertical: settings.legend.legend_item_margin_y.s,
    }
  };

  return opt;

};


export const strokeOptions = ({settings, strokeColorList = [], strokeCurveList = [], strokeWidthList = [], responsiveOpt }) => {

  let opt = {
    show: settings.stroke.show_stroke,
    // curve: settings.stroke.stroke_curve_type,
    curve: strokeCurveList,
    lineCap: settings.stroke.stroke_line_cap_type,
    colors: strokeColorList,
    width: settings.stroke.stroke_width.l,
    dashArray: settings.stroke.stroke_dash_array,
  }

  if(['line', 'area'].includes(settings.chartIndividual)) {
    opt.width = strokeWidthList;
  }
  else {
    opt.width = settings.stroke.stroke_width.l;
  }

  responsiveOpt.m.stroke = {
    width: settings.stroke.stroke_width.m,
  };

  responsiveOpt.s.stroke = {
    width: settings.stroke.stroke_width.s,
  }

  return opt;

};


// export const strokeOptions = (settings, colorList = [], curveList = [] ) => {

//   let opt = {
//     show: settings.stroke.show_stroke,
//     // curve: settings.stroke.stroke_curve_type,
//     curve: curveList,
//     lineCap: settings.stroke.stroke_line_cap_type,
//     colors: colorList,
//     width: settings.stroke.stroke_width,
//     dashArray: settings.stroke.stroke_dash_array,
//   }

//   // if(['line', 'area'].includes(settings.chartIndividual)) {
//   //   opt.width = strokeWidthList;
//   // }
//   // else {
//   //   opt.width = settings.stroke.stroke_width;
//   // }

//   return opt;

// };


export const dropShadowOptions = (settings) => ({
  enabled: settings.dropShadow.dropshadow_enabled,
  top: settings.dropShadow.dropshadow_position_top,
  left: settings.dropShadow.dropshadow_position_left,
  blur: settings.dropShadow.dropshadow_blur,
  color: settings.dropShadow.dropshadow_color,
  opacity: settings.dropShadow.dropshadow_opacity,
});

export const themeOptions = settings => {

  if(!settings.theme.theme_enable) return {
    mode: 'light', 
    palette: 'palette1', 
    monochrome: {
      enabled: false,
    },
  };

  return {
    mode: settings.theme.theme_mode, 
    palette: settings.theme.theme_palette,
    monochrome: {
      enabled: settings.theme.theme_monochrome_enable,
      color: settings.theme.theme_monochrome_color,
      shadeTo: settings.theme.theme_monochrome_shade,
      shadeIntensity: settings.theme.theme_monochrome_intensity,
    }
  }

};

export const chartDesignOptions = ({
  settings, fillTypeList = [], colorList = [], patternList = [], imgSrcList = [],
  opacityFromList = [], opacityToList = [], gradientToColorList = []
}) => {

  let fill = {

    type: fillTypeList,

    opacity: settings.chartDesign.chart_design_fill_opacity,

    // colors: colorList,

    pattern: {
      enabled: true,
      style: patternList,
    },

    image: {
      src: imgSrcList,
      width: settings.chartDesign.chart_design_fill_img_width,
      imagedHeight: settings.chartDesign.chart_design_fill_img_height,
    },

    gradient: {
      shadeIntensity: settings.chartDesign.chart_design_fill_gradient_shade_intensity,
      shade: settings.chartDesign.chart_design_fill_gradient_shade,
      type: settings.chartDesign.chart_design_fill_gradient_type,
      opacityFrom: opacityFromList,
      opacityTo: opacityToList,
      gradientToColors: gradientToColorList,
      stops: [
        settings.chartDesign.chart_design_fill_gradient_stops_1,
        settings.chartDesign.chart_design_fill_gradient_stops_2,
        settings.chartDesign.chart_design_fill_gradient_stops_3,
      ],
    }

  }

  let theme = {
    mode: settings.chartDesign.chart_design_theme_mode, 
    palette: settings.chartDesign.chart_design_theme_palette,
    monochrome: {
      enabled: settings.chartDesign.chart_design_theme_monochrome_enable,
      color: settings.chartDesign.chart_design_monochrome_color,
      shadeTo: settings.chartDesign.chart_design_theme_monochrome_shade,
      shadeIntensity: settings.chartDesign.chart_design_theme_monochrome_intensity,
    }
  };

  if(!settings.chartDesign.chart_design_theme_enable) {
    theme = {
      mode: 'light', 
      palette: 'palette1', 
      monochrome: {
        enabled: false,
      },
    };
  }
  else if(!settings.chartDesign.chart_design_theme_use_theme_color) {
    theme = {
      mode: settings.chartDesign.chart_design_theme_mode, 
      palette: settings.chartDesign.chart_design_theme_palette,
      monochrome: {
        enabled: false,
      },
    };
    // theme.monochrome = false;
  }


  return {fill, theme};

}


export const noDataOption = ({settings, responsiveOpt}) => {

  let opt = {
    text: settings.noData.nodata_text || '',
    align: settings.noData.nodata_align,
    verticalAlign: settings.noData.nodata_align_vertical,
    offsetX: settings.noData.nodata_offset_x,
    offsetY: settings.noData.nodata_offset_y,
    style: {
      color: settings.noData.nodata_color || undefined,
      fontSize: `${settings.noData.nodata_font_size.l}px`,
    }
  };

  responsiveOpt.m.noData = {
    style: {
      fontSize: `${settings.noData.nodata_font_size.m}px`,
    }
  };

  responsiveOpt.s.noData = {
    style: {
      fontSize: `${settings.noData.nodata_font_size.s}px`,
    }
  };

  return opt;

}