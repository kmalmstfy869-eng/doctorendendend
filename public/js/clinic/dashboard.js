(function () {
    var cfg = window.ClinicDashboardConfig || {};
    var url = cfg.queueDataUrl;
    var timer = null;
    var busy = false;
    var stats = { TotalBooking: 'stat-total-booking', TotalBookingOnline: 'stat-booking-online', TotalBookingClinic: 'stat-booking-clinic', waitingPatients: 'stat-waiting', completedPatients: 'stat-completed', cancelledPatients: 'stat-cancelled', slotsAvailable: 'stat-slots-available', slotsBlocked: 'stat-slots-blocked' };
    var lists = { scheduleHtml: 'schedule-list', queueHtml: 'queue-list', recentBookingsHtml: 'recent-bookings-list' };
    function refresh() {
        if (!url || busy) { return; }
        busy = true;
        fetch(url, { credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (d) {
                if (!d) { return; }
                Object.keys(stats).forEach(function (k) { var el = document.getElementById(stats[k]); if (el && d[k] !== undefined) { el.textContent = String(d[k]); } });
                Object.keys(lists).forEach(function (k) { var el = document.getElementById(lists[k]); if (el && typeof d[k] === 'string') { el.innerHTML = d[k]; } });
            })
            .catch(function () {})
            .then(function () { busy = false; });
    }
    function start() { if (!timer && url) { timer = setInterval(refresh, 60000); } }
    function stop() { clearInterval(timer); timer = null; }
    document.addEventListener('visibilitychange', function () { if (document.hidden) { stop(); } else { refresh(); start(); } });
    start();
})();
