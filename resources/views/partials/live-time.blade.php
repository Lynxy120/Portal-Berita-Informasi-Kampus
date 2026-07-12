<script>
    (function () {
        var UNITS = [
            { unit: 'year', ms: 31536000000 },
            { unit: 'month', ms: 2628000000 },
            { unit: 'week', ms: 604800000 },
            { unit: 'day', ms: 86400000 },
            { unit: 'hour', ms: 3600000 },
            { unit: 'minute', ms: 60000 },
            { unit: 'second', ms: 1000 },
        ];

        var rtf = new Intl.RelativeTimeFormat(document.documentElement.lang || 'id', {
            numeric: 'auto',
            style: 'long',
        });

        function formatRelative(utcString) {
            var diff = Date.now() - new Date(utcString).getTime();
            for (var i = 0; i < UNITS.length; i++) {
                var absDiff = Math.abs(diff);
                if (absDiff >= UNITS[i].ms || i === UNITS.length - 1) {
                    var value = Math.round(diff / UNITS[i].ms);
                    return rtf.format(value, UNITS[i].unit);
                }
            }
            return '';
        }

        function tick() {
            var els = document.querySelectorAll('time[data-live-time]');
            for (var i = 0; i < els.length; i++) {
                var utc = els[i].getAttribute('data-live-time');
                if (utc) {
                    els[i].textContent = formatRelative(utc);
                }
            }
        }

        window.initLiveTimes = function () {
            tick();
            setInterval(tick, 30000);
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initLiveTimes);
        } else {
            initLiveTimes();
        }
    })();
</script>
