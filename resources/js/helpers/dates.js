import dayjs from 'dayjs'

Date.prototype.addHours = function(h) {
  this.setTime(this.getTime() + (h*60*60*1000));
  return this;
}

export const formatDate = (date) => {
    if(!date) {
        return ''
    }

    return dayjs(date).format('MM/DD/YYYY')
}

export const formatDateRange = (dates) => {
    const day1 = dates[0]?.getDate();
    const month1 = dates[0]?.getMonth() + 1;
    const year1 = dates[0]?.getFullYear();
  
    const day2 = dates[1]?.getDate();
    const month2 = dates[1]?.getMonth() + 1;
    const year2 = dates[1]?.getFullYear();
  
    return `${day1}/${month1}/${year1}${dates[1] ? ` - ${day2}/${month2}/${year2}` : ''}`;
}
  
export const formatDateForUrl = (date) => {
      let newDate = new Date(date).toLocaleString('en-US', { timeZone: 'Asia/Manila' })
      return newDate
  }

export const formatDateTZ = (date) => {   
    if(!date)
        return '';

    let newDate = new Date(date).addHours(8).toLocaleDateString('en-US')
    return newDate;
  }

export const formatDateTimeTZ = (date) => {
    if(!date)
        return '';

    let newDate = new Date(date).addHours(8).toLocaleString('en-US')
    return newDate;
  }

export const formatDateTime = (date) => {
    if(!date) {
        return ''
    }
    const day = date.getDate();
    const month = date.getMonth() + 1;
    const year = date.getFullYear();
    const hour = date.getHours();
    const minute = date.getMinutes()

    return `${day}/${month}/${year} ${hour}:${minute}`;
}

export const formatDateForUrlParameter = (date) => {
    if(!date) {
        return ''
    }

    return dayjs(date).format('YYYY-MM-DD')
}