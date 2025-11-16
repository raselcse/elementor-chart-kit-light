import { isNumber } from "./isNumber";

export const bolFromOption = (props, key, compare = "on") => {
  return props.hasOwnProperty(key) && props[key] === compare ? true : false;
};

export const getTxtInput = (props, key, deft = "", defaultList = {}) => {
  return props.hasOwnProperty(key) && props[key] ? props[key] : defaultList.hasOwnProperty(key) ? defaultList[key] : deft;
};

// export const getIntInput = (props, key, deft = 0,  defaultList = {}) => {
//   return props.hasOwnProperty(key) && isNumber(props[key])
//     ? Number(parseInt(props[key]))
//     : defaultList.hasOwnProperty(key) ? defaultList[key] :deft;
// };

export const getIntInput = (props, key, deft = 0,  defaultList = {}) => {
  return props.hasOwnProperty(key) && isNumber(props[key])
    ? Number(parseFloat(props[key]))
    : defaultList.hasOwnProperty(key) ? defaultList[key] :deft;
};
