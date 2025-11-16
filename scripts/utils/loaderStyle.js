export const loaderStyle = ({ loaderDiv, settings }) => {

    if(settings.chart.fetch_spinner_hide) {
        loaderDiv.style.display = "none";
        return null;
    }

    const loader = loaderDiv.querySelector('.dck-cl6m3-loader');

    if(!loader) return null;

    loaderDiv.style.display = "flex";

    loader.style.height = settings.chart.fetch_spinner_size;
    loader.style.width = settings.chart.fetch_spinner_size;
    loader.style.borderTop = `${settings.chart.fetch_spinner_border_width}px solid ${settings.chart.fetch_spinner_color_top}`;
    loader.style.borderRightWidth = `${settings.chart.fetch_spinner_border_width}px`;

}