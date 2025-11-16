import { isNumber } from './isNumber';
/*
    url: string
    columns: { type: number|string|date, no: number }[]
*/

export const processDOmDb = ({ columns, dom }) => {
  if(!dom) throw new Error('err');

  if(!dom.innerHTML) {
    return null;
  }

  const data = JSON.parse(dom.innerHTML);

  return processDbData({ columns, data});

}

export const processDbData = ({ columns, data }) => {
  try {

    const rowArr = data;

    if(!rowArr) {
        throw new Error('err');
    }

    let docObj = {};

    rowArr.forEach(rowData => {

        // to prevent same column mulitple times
        let completedClm = {};

        columns.forEach(clm => {

            const clmNumber = clm.no;

            // check if this column already inserted
            if(completedClm.hasOwnProperty(clmNumber)) return null;

            completedClm[clmNumber] = 1;

            let columnValue = null;

            if(rowData.hasOwnProperty(clmNumber)) {
                columnValue = rowData[clmNumber];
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


export const fetchDbData = async ({ settings, columns }) => {
  try {

    if(!window.BcEkVr5S_var) {
      throw new Error("Failed");
    }

    const BcEkVr5S_var = window.BcEkVr5S_var;

    if(!BcEkVr5S_var.nonce || !BcEkVr5S_var.site_url) {
      throw new Error("Failed");
    }

    if(columns.length < 1) {
      throw new Error('failed');
    }

    const reqBody = {
      table_name: settings.dataSettings.data_settings_db_table,
      column_list: columns.map(el => el.no),
      sorting_column: settings.dataSettings.data_settings_db_sort_column,
      sorting_desc: settings.dataSettings.data_settings_db_sort_order === 'desc',
      limit_enable: !settings.dataSettings.data_settings_db_row_limitless_enable,
      limit_num: settings.dataSettings.data_settings_db_row_limit,
      offset_num: settings.dataSettings.data_settings_db_row_offset,
    }

    const res = await fetch(`${BcEkVr5S_var.site_url}/wp-json/dckcl6m3/dbQuery`, {
      method: 'POST',
      headers: {
        "Content-Type": "application/json",
        'X-WP-Nonce': BcEkVr5S_var.nonce,
      },
      body: JSON.stringify(reqBody)
    });

    if(!res.ok) {
      throw new Error('Failed to fetch');
    }

    const resData = await res.json();


    return processDbData({ columns, data: resData });

  }
  catch(err) {
    return null;
  }
}

