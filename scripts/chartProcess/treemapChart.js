import ApexCharts from "apexcharts";
import { getTreeMapChartFormat } from "../chartOptions/treeMapOptions";


export const treemapChartProcess = (selectorCls) => {

  const chartContainers = document.querySelectorAll(selectorCls);

  chartContainers.forEach(async (container) => {

    let currentPage = 1;

    const settingsDiv = container.querySelector(".l6NcX0Lc_settings_data");
    const seriesDOM = container.querySelector(".l6NcX0Lc_series_data");
    const chartDiv = container.querySelector(".l6NcX0Lc_chart_root");
    const paginateDiv = container.querySelector(".l6NcX0Lc_chart_paginate");

    if (!settingsDiv || !chartDiv || !paginateDiv) return null;

    let xAxisList = settingsDiv.getAttribute("data-xaxis") || "[]";
    xAxisList = JSON.parse(xAxisList);

    const settingsStr = settingsDiv.textContent.trim();

    let settings = null;

    try {
      settings = JSON.parse(settingsStr);
    } catch (err) {
      return null;
    }

    if (!settings) return null;

    settings.dataSettings.chart_data_type = 'custom';

    // =============== generate chart ========================

    let seriesArr = [];

    if (seriesDOM) {
      const dataStr = seriesDOM.textContent.trim();
      if(!dataStr) return;
      const passedData = JSON.parse(dataStr);
      if (passedData) {
        seriesArr = Object.values(passedData);
      }
    }

    let externalData = null;

    if (settings.dataSettings.chart_data_type !== "custom") {
      return null;
    }

    // =============== pagination chart ========================
    if(settings.dataSettings.chart_data_type !== 'custom' && settings.dataSettings.data_settings_pagination_enable) {
      paginateDiv.style.display = 'flex';
    }
    else {
      paginateDiv.style.display = 'none';
    }

    const prevBtn = paginateDiv.querySelector('.l6NcX0Lc_chart-paginate-prev-btn');
    const nextBtn = paginateDiv.querySelector('.l6NcX0Lc_chart-paginate-next-btn');

    // renderChart({xAxisList, settings, seriesArr, externalData, chartDiv, currentPage, prevBtn, nextBtn});
    renderChart({xAxisList, settings, seriesArr, externalData, chartDiv, currentPage, prevBtn, nextBtn});

  });

};

const renderChart = ({ xAxisList, settings, seriesArr, externalData, chartDiv, currentPage, prevBtn, nextBtn }) => {

  chartDiv.innerHTML = '';
  
  const chartData = getTreeMapChartFormat({
    xAxisList,
    settings,
    seriesArr,
    externalData,
    currentPage,
    prevBtn,
    nextBtn
  });

  if(!chartData) {
    return null;
  }

  let { series, options } = chartData;

  options.series = series;

  const chart = new ApexCharts(chartDiv, options);

  chart.render();
  
}