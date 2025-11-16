export const paginationBtnHandler = ({
 dataSrcType,
  settings,
  externalDataLength,
  currentPage,
  paginateDataLength,
  paginationLimit,
  prevBtn,
  prevBtnRef,
  nextBtn,
  nextBtnRef,
  pageNum,
  pageNumRef,
}) => {

  if (dataSrcType === "custom" || !settings.dataSettings.data_settings_pagination_enable ) return null;

  if(!externalDataLength) externalDataLength = 0;

  // page number div
  if(settings.dataSettings.data_settings_pagination_show_current_page) {
    if(pageNum) {
      pageNum.style.display = 'block';
      pageNum.innerText = `${currentPage}/${Math.ceil(externalDataLength/paginationLimit)}`;
    }
    if(pageNumRef && pageNumRef.current) {
      pageNumRef.current.style.display = 'block';
      pageNumRef.current.innerText = `${currentPage}/${Math.ceil(externalDataLength/paginationLimit)}`;
    }
  }
  else {
    if(pageNum) {
      pageNum.style.display = 'none';
    }
    if(pageNumRef && pageNumRef.current) {
      pageNumRef.current.style.display = 'none';
    }
  }


  // handle prev button
  if (currentPage <= 1) {
    if (prevBtnRef && prevBtnRef.current) {
      prevBtnRef.current.disabled = true;
    }
    if (prevBtn) {
      prevBtn.disabled = true;
    }
  } 
  else {
    if (prevBtnRef && prevBtnRef.current) {
      prevBtnRef.current.disabled = false;
    }

    if (prevBtn) {
      prevBtn.disabled = false;
    }
  }

  // handle next button
  // filter items is less than the limit
  if (
    ( externalDataLength <= currentPage * paginationLimit ) ||
    (currentPage <= 1 && externalDataLength <= paginateDataLength) ||
    (paginateDataLength < paginationLimit)
  ) {
    if (nextBtn) {
      nextBtn.classList.add("dckchartpaginatebtn-disabled");
      nextBtn.disabled = true;
    }

    if (nextBtnRef && nextBtnRef.current) {
      nextBtnRef.current.disabled = true;
    }
  } 
  else {
    if (nextBtn) {
      nextBtn.classList.remove("dckchartpaginatebtn-disabled");
      nextBtn.disabled = false;
    }

    if (nextBtnRef && nextBtnRef.current) {
      nextBtnRef.current.disabled = false;
    }
  }

};
