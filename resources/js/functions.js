function getMeta(metaName) {
    const metas = document.getElementsByTagName('meta');

    for (let i = 0; i < metas.length; i++) {
        if (metas[i].getAttribute('name') === metaName) {
            return metas[i].getAttribute('content');
        }
    }

    return '';
}

function getDate() {
    var dateObj = new Date();
    var month = ((dateObj.getUTCMonth() + 1) > 10) ? (dateObj.getUTCMonth() + 1) : '0' + (dateObj.getUTCMonth() + 1); //months from 1-12
    var day = dateObj.getUTCDate();
    var year = dateObj.getUTCFullYear();

    // "2022-05-25"
    return year + "-" + month + "-" + day;
}

function timeInRange(t, range) {
    if (t && range.length) {

        var startTime = range[0];
        var endTime = range[1];
        var currentDate = new Date(`${t}`)

        let startDate = new Date(currentDate.getTime());
        startDate.setHours(startTime.split(":")[0]);
        startDate.setMinutes(startTime.split(":")[1]);
        startDate.setSeconds(startTime.split(":")[2]);

        let endDate = new Date(currentDate.getTime());
        endDate.setHours(endTime.split(":")[0]);
        endDate.setMinutes(endTime.split(":")[1]);
        endDate.setSeconds(endTime.split(":")[2]);

        if (currentDate.getHours() >= endDate.getHours() && currentDate.getHours() <= startDate.getHours()) {
            return true;
        }
        return false;

    } else {
        return false;
    }
}

export { getMeta, getDate, timeInRange }