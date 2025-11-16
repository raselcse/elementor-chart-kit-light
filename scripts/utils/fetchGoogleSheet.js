import PapaParse from "papaparse";
import { isNumber } from "./isNumber";
/*
    sheetId: string
    columns: { type: number|string|date, no: number }[]
*/

// Function to fetch and parse CSV data
export const fetchGoogleSheet = async ({ columns, url }) => {
  try {

    let sheetId = '';

    const urlObj = new URL(url);
        
    const pathParts = urlObj.pathname.split('/');

    const sheetIndex = pathParts.indexOf('d') + 1;

    if (sheetIndex > 0 && pathParts[sheetIndex]) {
      sheetId = pathParts[sheetIndex];
    }

    if (!sheetId || !columns) throw new Error("err");

    const link = `https://docs.google.com/spreadsheets/d/${sheetId}/gviz/tq?tqx=out:csv`;

    // Fetch the CSV data from Google Sheets
    const response = await fetch(link);
    if (!response.ok) {
      throw new Error("failed to get google sheet data");
    }
    const textData = await response.text();
    // const rowArr = textData.split('\n');

    const rowArr = await new Promise((resolve, reject) => {
      PapaParse.parse(textData, {
        header: false,
        skipEmptyLines: false,
        complete: (results) => resolve(results.data),
        error: (error) => reject(error),
      });
    });

    let docObj = {};

    rowArr.forEach((rowData) => {
      // const rowData = el.split(',');

      // to prevent same column mulitple times
      let completedClm = {};

      columns.forEach((clm) => {

        const clmNumber = clm.no;

        if(!isNumber(clmNumber) || !Number.isInteger(Number(clmNumber)) || clmNumber < 1 ) return;

        if (clmNumber < 1) return;

        // check if this column already inserted
        if (completedClm.hasOwnProperty(clmNumber)) return null;

        completedClm[clmNumber] = 1;

        let columnValue = rowData[clmNumber - 1] ? rowData[clmNumber - 1] : "";

        // change the value, to it's type
        let convertedValue = columnValue;

        if (clm.type === "number") {
          if (isNumber(columnValue)) {
            convertedValue = Number(columnValue);
          } else {
            if (clm.default !== undefined) {
              convertedValue = clm.default;
            } else {
              convertedValue = null;
            }
          }
        }

        // get current doc
        const currentDocData = docObj[clmNumber] ? docObj[clmNumber] : [];

        currentDocData.push(convertedValue);

        docObj[clmNumber] = currentDocData;
      });
    });

    return docObj;
  } catch (error) {
    return null;
  }
};
