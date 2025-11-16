import { fetchGoogleSheet } from "./fetchGoogleSheet";
import { fetchCSV } from "./fetchCSV";
import { fetchDbData } from './fetchDbData';
import { fetchRestApi } from './fetchRestApi';
import { 
  prepareSheetInputData as prepareSheetInputDataPie, 
  prepareCSVInputData as prepareCSVInputDataPie,
  prepareDBInputData as prepareDBInputDataPie,
  prepareRestInputData as prepareRestInputDataPie,
} from "../charts/pieDonutOptions";
import { 
  prepareSheetInputData as prepareSheetInputDataColumn, 
  prepareCSVInputData as prepareCSVInputDataColumn,
  prepareDBInputData as prepareDBInputDataColumn,
  prepareRestInputData as prepareRestInputDataColumn
} from "../charts/columnBarOptions";

export const fetchExternalData = async ({ chartType, settings, seriesArr = [], columnStr }) => {

  if(settings.dataSettings.chart_data_type === 'custom') return null;

  let currentColumnStr = '';

  let columns = [];

  // =============================== set columnStr ===============================
  if (settings.dataSettings.chart_data_type === "google_sheet") {

    if (chartType === "pie") {
      columns = prepareSheetInputDataPie({ settings });
    } 
    else if (chartType === "column") {
      columns = prepareSheetInputDataColumn({ settings, seriesArr });
    }

    currentColumnStr = `gs_${settings.dataSettings.google_sheet_id}-${settings.dataSettings.google_sheet_x_axis_column_no}`;
  }
  else if (settings.dataSettings.chart_data_type === "csv") {

    if (chartType === "pie") {
      columns = prepareCSVInputDataPie({ settings });
    } 
    else if (chartType === "column") {
      columns = prepareCSVInputDataColumn({ settings, seriesArr });
    }

    currentColumnStr = `csv_${settings.dataSettings.data_settings_csv_url}-${settings.dataSettings.data_settings_csv_separator}-${settings.dataSettings.data_settings_csv_disable_header}-${settings.dataSettings.data_settings_csv_x_axis_name}-${settings.dataSettings.data_settings_csv_x_axis_no}-${settings.dataSettings.data_settings_csv_y_axis_name}-${settings.dataSettings.data_settings_csv_y_axis_no}`;

  }
  else if (settings.dataSettings.chart_data_type === "rest_api") {

    if (chartType === "pie") {
      columns = prepareRestInputDataPie({ settings });
    } 
    else if (chartType === "column") {
      columns = prepareRestInputDataColumn({ settings, seriesArr });
    }

    currentColumnStr = `ra_${settings.dataSettings.rest_api_url}`;
    currentColumnStr = `${currentColumnStr}-${settings.dataSettings.rest_api_nested_property_enable}`;
    currentColumnStr = `${currentColumnStr}-${settings.dataSettings.rest_api_nested_property_separator}`;
    currentColumnStr = `${currentColumnStr}-${settings.dataSettings.rest_api_data_is_on_property}`;
    currentColumnStr = `${currentColumnStr}-${settings.dataSettings.rest_api_data_property_name}`;
    currentColumnStr = `${currentColumnStr}-${settings.dataSettings.rest_api_x_axis_property}`;
    currentColumnStr = `${currentColumnStr}-${settings.dataSettings.rest_api_y_axis_property}`;

  }
  else if (settings.dataSettings.chart_data_type === "database") {

    if (chartType === "pie") {
      columns = prepareDBInputDataPie({ settings });
    } 
    else if (chartType === "column") {
      columns = prepareDBInputDataColumn({ settings, seriesArr });
    }

    currentColumnStr = `db_${settings.dataSettings.data_settings_db_table}`;
    currentColumnStr = `${currentColumnStr}-${settings.dataSettings.data_settings_db_x_axis_column}`;
    currentColumnStr = `${currentColumnStr}-${settings.dataSettings.data_settings_db_sort_column}`;
    currentColumnStr = `${currentColumnStr}-${settings.dataSettings.data_settings_db_sort_order}`;
    currentColumnStr = `${currentColumnStr}-${settings.dataSettings.data_settings_db_row_limitless_enable}`;
    currentColumnStr = `${currentColumnStr}-${settings.dataSettings.data_settings_db_row_limit}`;
    currentColumnStr = `${currentColumnStr}-${settings.dataSettings.data_settings_db_row_offset}`;
  }

  columns.forEach((el) => {
    currentColumnStr = `${currentColumnStr}-${el.no}`;
  });

  // if columns change
  if (currentColumnStr === columnStr) return null;

  // =============================== fetch data ===============================
  try {

    if (settings.dataSettings.chart_data_type === "google_sheet") {

      const sheetData = await fetchGoogleSheet({
        columns,
        url: settings.dataSettings.google_sheet_id,
      });

      if(!sheetData) {
        throw new Error('Failed to fetch sheet');
      }

      return {
        fetchStatus: 'success',
        externalDataStr: currentColumnStr,
        externalData: sheetData
      }

    }
    else if (settings.dataSettings.chart_data_type === "csv") {

      const csvData = await fetchCSV({
        columns, 
        url: settings.dataSettings.data_settings_csv_url, 
        hasHeader: !settings.dataSettings.data_settings_csv_disable_header,
        separator: settings.dataSettings.data_settings_csv_separator
      });

      if(!csvData) {
        throw new Error('Failed to fetch csv');
      }

      return {
        fetchStatus: 'success',
        externalDataStr: currentColumnStr,
        externalData: csvData
      }

    }
    else if (settings.dataSettings.chart_data_type === "rest_api") {

      const restData = await fetchRestApi({ columns, settings });

      if(!restData) {
        throw new Error('Failed to fetch csv');
      }

      return {
        fetchStatus: 'success',
        externalDataStr: currentColumnStr,
        externalData: restData
      }

    }
    else if (settings.dataSettings.chart_data_type === "database") {

      const dbData = await fetchDbData({ settings, columns });

      if(!dbData) {
        throw new Error('Failed to fetch database');
      }

      return {
        fetchStatus: 'success',
        externalDataStr: currentColumnStr,
        externalData: dbData
      }
      
    }

    return null;
  }
  catch (err) {

    return {
      fetchStatus: 'error',
      externalDataStr: currentColumnStr,
      externalData: null
    };

  }

};
