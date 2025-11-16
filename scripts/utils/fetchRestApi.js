import { isNumber } from "./isNumber";

export const fetchRestApi = async ({ columns, settings }) => {
  try {

    const dataSettings = settings.dataSettings;

    let url = dataSettings.rest_api_url;

    if(!url) throw new Error("Invalid URL");

    // if (url.endsWith('?')) {
    //   url = url.slice(0, -1);
    // }

    // let queryString = dataSettings.rest_api_query_parameter || '';

    // if(queryString && queryString.startsWith('?')) {
    //   queryString = queryString.slice(1);
    // }

    // url = `${url}?${queryString}`;

    // Fetch the CSV data from Google Sheets
    const response = await fetch(url);
    if (!response.ok) {
      throw new Error("failed to get google sheet data");
    }
    let resData = await response.json();


    if(dataSettings.rest_api_data_is_on_property && dataSettings.rest_api_data_property_name) {

      if(!resData.hasOwnProperty([dataSettings.rest_api_data_property_name])) {
        throw new Error("Invalid Data");
      }

      resData = resData[dataSettings.rest_api_data_property_name];
    }

    if(!resData || !Array.isArray(resData)) {
      throw new Error("Invalid Data");
    }

    let docObj = {};

    resData.forEach((rowData) => {

      // to prevent same column mulitple times
      let completedClm = {};

      columns.forEach((clm) => {

        const prop = clm.no;

        if(!prop ) return;

        // check if this column already inserted
        if (completedClm.hasOwnProperty(prop)) return null;

        completedClm[prop] = 1;

        let propValue = rowData[prop] ? rowData[prop] : "";

        // check for nested properties
        if(
          dataSettings.rest_api_nested_property_enable && 
          dataSettings.rest_api_nested_property_separator
        ) {

          const propArr = prop.split(dataSettings.rest_api_nested_property_separator);
          
          if(propArr.length > 1) {

            let objValue = rowData;

            propArr.forEach(el => {
              objValue = objValue[el]
            });

            if(objValue && (typeof objValue === 'string' || typeof objValue === 'number' )) {
              propValue = objValue;
            }

          }

        }

        // change the value, to it's type
        let convertedValue = propValue;

        if (clm.type === "number") {
          if (isNumber(propValue)) {
            convertedValue = Number(propValue);
          } else {
            if (clm.default !== undefined) {
              convertedValue = clm.default;
            } else {
              convertedValue = null;
            }
          }
        }

        // get current doc
        const currentDocData = docObj[prop] ? docObj[prop] : [];

        currentDocData.push(convertedValue);

        docObj[prop] = currentDocData;
      });

    });

    return docObj;
  } 
  catch (error) {
    return null;
  }
};
