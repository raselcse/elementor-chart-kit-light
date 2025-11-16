import ApexCharts from "apexcharts";
import { getColumnBarChartFormat, prepareSheetInputData, prepareCSVInputData, prepareDBInputData, prepareRestInputData } from "../chartOptions/columnBarOptions";
import { fetchGoogleSheet } from '../utils/fetchGoogleSheet';
import { fetchCSV } from "../utils/fetchCSV";
import { fetchRestApi } from "../utils/fetchRestApi";
import { processDOmDb } from '../utils/fetchDbData';
import { loaderStyle } from '../utils/loaderStyle';


export const columnChartProcess = (selectorCls) => {

  const chartContainers = document.querySelectorAll(selectorCls);

  chartContainers.forEach(async (container) => {

    let currentPage = 1;

    const settingsDiv = container.querySelector(".l6NcX0Lc_settings_data");
    const seriesDOM = container.querySelector(".l6NcX0Lc_series_data");
    const chartDiv = container.querySelector(".l6NcX0Lc_chart_root");
    const paginateDiv = container.querySelector(".l6NcX0Lc_chart_paginate");
    const loaderDiv = container.querySelector('.l6NcX0Lc_loader_div');
    const errorDiv = container.querySelector('.l6NcX0Lc_error_div');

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

    if(settings.chartIndividual !== 'line') {
      settings.dataSettings.chart_data_type = 'custom';
    }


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


    if (settings.dataSettings.chart_data_type !== "custom" && settings.chartIndividual === 'line') {

      try {

        loaderStyle({ loaderDiv, settings });

        if (settings.dataSettings.chart_data_type === "google_sheet") {

          const columns = prepareSheetInputData({ settings, seriesArr });

          externalData = await fetchGoogleSheet({ columns, url: settings.dataSettings.google_sheet_id });

        }
        else if (settings.dataSettings.chart_data_type === "csv") {
          const columns = prepareCSVInputData({ settings, seriesArr });
          externalData = await fetchCSV({ 
            columns, 
            url: settings.dataSettings.data_settings_csv_url, 
            hasHeader: !settings.dataSettings.data_settings_csv_disable_header,
            separator: settings.dataSettings.data_settings_csv_separator
          });
        }
        else if (settings.dataSettings.chart_data_type === "database") {
          const externalDom = container.querySelector(".l6NcX0Lc_external_data");
          const columns = prepareDBInputData({ settings, seriesArr });
          externalData = processDOmDb({ columns, dom: externalDom });
        }
        else if (settings.dataSettings.chart_data_type === "rest_api") {
          const columns = prepareRestInputData({ settings, seriesArr });
          externalData = await fetchRestApi({ columns, settings });
        }

      }
      catch(err) {

      }
      finally {

        loaderDiv.style.display = "none";

        if(!externalData) {
          errorDiv.style.setProperty('display', 'flex');
          paginateDiv.style.setProperty('display', 'none');
        }
        else {
          if(settings.dataSettings.data_settings_pagination_enable) {
            paginateDiv.style.setProperty('display', 'flex');
          }
        }

      }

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

    if(prevBtn) {
      prevBtn.addEventListener('click', () => {
       if(currentPage === 1) return null;
        currentPage = currentPage - 1;
        renderChart({xAxisList, settings, seriesArr, externalData, chartDiv, currentPage, prevBtn, nextBtn});
        return;
      })
    }

    if(nextBtn) {
      nextBtn.addEventListener('click', () => {
        currentPage++;
        renderChart({xAxisList, settings, seriesArr, externalData, chartDiv, currentPage, prevBtn, nextBtn});
        return;
      })
    }

    // renderChart({xAxisList, settings, seriesArr, externalData, chartDiv, currentPage, prevBtn, nextBtn});
    renderChart({xAxisList, settings, seriesArr, externalData, chartDiv, currentPage, prevBtn, nextBtn});

  });

};

const renderChart = ({ xAxisList, settings, seriesArr, externalData, chartDiv, currentPage, prevBtn, nextBtn }) => {

  chartDiv.innerHTML = '';
  
  const chartData = getColumnBarChartFormat({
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