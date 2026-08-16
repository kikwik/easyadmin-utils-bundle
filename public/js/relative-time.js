document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('time[datetime]').forEach((timeElement) => {
        const tooltip = new bootstrap.Tooltip(timeElement);

        timeElement.addEventListener('mouseenter', () => {
            const datetime = timeElement.getAttribute('datetime');

            if (!datetime) {
                return;
            }

            const date = new Date(datetime);

            if (Number.isNaN(date.getTime())) {
                return;
            }

            const title = formatRelativeDate(date);

            timeElement.setAttribute('title', title);
            timeElement.setAttribute('data-bs-original-title', title);

            tooltip.update();
        });
    });
});

function formatRelativeDate(date) {
    const now = new Date();
    const targetDate = new Date(date);

    const millisecondsPerMinute = 1000 * 60;
    const millisecondsPerHour = millisecondsPerMinute * 60;
    const millisecondsPerDay = millisecondsPerHour * 24;

    const diff = targetDate - now;
    const absDiff = Math.abs(diff);

    if (absDiff < millisecondsPerMinute) {
        return 'adesso';
    }

    if (absDiff < millisecondsPerHour) {
        const minutes = Math.round(absDiff / millisecondsPerMinute);
        const text = `${minutes} minut${minutes === 1 ? 'o' : 'i'}`;

        return diff > 0 ? `tra ${text}` : `${text} fa`;
    }

    if (absDiff < millisecondsPerDay) {
        const hours = Math.round(absDiff / millisecondsPerHour);
        const text = `${hours} or${hours === 1 ? 'a' : 'e'}`;

        return diff > 0 ? `tra ${text}` : `${text} fa`;
    }

    const today = new Date(now);
    today.setHours(0, 0, 0, 0);

    const targetDay = new Date(targetDate);
    targetDay.setHours(0, 0, 0, 0);

    const days = Math.round((targetDay - today) / millisecondsPerDay);

    if (days === 0) {
        return 'oggi';
    }

    if (days === 1) {
        return 'domani';
    }

    if (days === -1) {
        return 'ieri';
    }

    if (Math.abs(days) < 30) {
        if (days > 0) {
            return `tra ${days} giorni`;
        }

        return `${Math.abs(days)} giorni fa`;
    }

    const totalMonths = getFullMonthsDifference(now, targetDate);
    const absMonths = Math.abs(totalMonths);

    if (absMonths < 12) {
        const text = `${absMonths} mes${absMonths === 1 ? 'e' : 'i'}`;

        return totalMonths > 0 ? `tra ${text}` : `${text} fa`;
    }

    const years = Math.floor(absMonths / 12);
    const months = absMonths % 12;

    const yearsText = `${years} ann${years === 1 ? 'o' : 'i'}`;
    const monthsText = months > 0
        ? ` e ${months} mes${months === 1 ? 'e' : 'i'}`
        : '';

    const text = `${yearsText}${monthsText}`;

    return totalMonths > 0 ? `tra ${text}` : `${text} fa`;
}

function getFullMonthsDifference(fromDate, toDate) {
    const sign = toDate >= fromDate ? 1 : -1;
    const start = sign > 0 ? fromDate : toDate;
    const end = sign > 0 ? toDate : fromDate;

    let months = (end.getFullYear() - start.getFullYear()) * 12;
    months += end.getMonth() - start.getMonth();

    const adjustedDate = new Date(start);
    adjustedDate.setMonth(start.getMonth() + months);

    if (adjustedDate > end) {
        months -= 1;
    }

    return months * sign;
}