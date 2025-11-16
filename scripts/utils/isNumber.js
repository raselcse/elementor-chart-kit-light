export const isNumber = value => {
  if (
    value === null || typeof value === 'undefined'
  ) {
    return false;
  }

  if (
    typeof value === 'number' ||
    typeof value === 'string'
  ) {


    const normalizedValue = value.toString().replace(/,/g, '');

    if (
      isNaN(parseFloat(normalizedValue)) ||
      isNaN(Number(normalizedValue))
    ) {
      return false;
    }

    return true;
    
  }

  return false;

}