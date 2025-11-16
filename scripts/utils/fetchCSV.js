import PapaParse from 'papaparse';
import { isNumber } from './isNumber';
/*
    url: string
    columns: { type: number|string|date, no: number }[]
*/

// Function to fetch and parse CSV data
export const fetchCSV = async ({ columns, url, hasHeader = true, separator = ',' }) => {
  try {

    if(!url && window.FcEkVr5S_var && window.FcEkVr5S_var.plugin_url) {
      url = `${window.FcEkVr5S_var.plugin_url}public/files/default_data.csv`;
    }

    if(!columns || !url) throw new Error('err');

    // Fetch the CSV data from Google Sheets
    const response = await fetch(url);
    if(!response.ok) {
      throw new Error('failed to get google sheet data');
    }
    const textData = await response.text();

    const rowArr = await new Promise((resolve, reject) => {
      PapaParse.parse(textData, {
        delimiter: separator,
        header: hasHeader,
        skipEmptyLines: false,
        complete: (results) => resolve(results.data),
        error: (error) => reject(error),
      });
    });

    if(!rowArr) throw new Error('failed');

    let docObj = {};

    rowArr.forEach(rowData => {

        // to prevent same column mulitple times
        let completedClm = {};

        columns.forEach(clm => {

            const clmNumber = clm.no;

            // if header is not provied, and clmNumber is < 1
            if(!hasHeader && (!isNumber(clmNumber) || !Number.isInteger(Number(clmNumber)) || clmNumber < 1) ) return;

            // check if this column already inserted
            if(completedClm.hasOwnProperty(clmNumber)) return null;

            completedClm[clmNumber] = 1;

            let columnValue = null;

            // use key (header)
            if(hasHeader) {
              columnValue = rowData[clmNumber] ? rowData[clmNumber] : '';
            }
            // use index of array
            else {
              columnValue = rowData[clmNumber-1] ? rowData[clmNumber-1] : '';
            }

            // change the value, to it's type
            let convertedValue = columnValue;

            if(clm.type === 'number') {
                if(isNumber(columnValue)) {
                    convertedValue = Number(columnValue);
                }
                else {
                  if(clm.default !== undefined) {
                    convertedValue = clm.default;
                  }
                  else {
                    convertedValue = null;
                  }
                }
            }

            const currentDocData = docObj[clmNumber] ?  docObj[clmNumber]: [];

            currentDocData.push(convertedValue);

            docObj[clmNumber] = currentDocData;

        });

    });

    return docObj;

  } 
  catch (error) {
    return null;
  }
}