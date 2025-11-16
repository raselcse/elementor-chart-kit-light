const STORAGE_KEY = 'Oc5tRgk1SpxTi7';

export const setStorage = ({props, chartType = null, isSingle = false}) => {

    
    if(isSingle) {
        let currentList = getStorage();
        currentList = {
            ...currentList,
            ...props
        }
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(currentList));
        return;
    }

    const dataList = {
        x_axis_values: props.x_axis_values? JSON.parse(props.x_axis_values): '',
        dbTable: props.dbTable || ''
    }

    sessionStorage.setItem(STORAGE_KEY, JSON.stringify(dataList));
}

export const getStorage = () => {

    const valueStr = sessionStorage.getItem(STORAGE_KEY);

    if(!valueStr) return {};

    return JSON.parse(valueStr);

}
