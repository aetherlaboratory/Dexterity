<?php
// File Name: php-snippets.php

// Date shortcode: [show_date]
add_shortcode('show_date', function() {
    return '<span class="dex-date">' . date('F j, Y') . '</span>';
});

// Live time shortcode: [show_time_live]
add_shortcode('show_time_live', function() {
    $id = 'live-time-' . uniqid();

    ob_start(); ?>

    <span id="<?php echo esc_attr($id); ?>" class="dex-time">
        <span class="live-hour"></span><span class="live-colon">:</span><span class="live-minute"></span> <span class="live-ampm"></span>
    </span>

    <style>
        #<?php echo esc_attr($id); ?> .live-colon {
            animation: dexBlinkColon 1s infinite;
        }

        @keyframes dexBlinkColon {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }
    </style>

    <script>
    (function() {
        const el = document.getElementById('<?php echo esc_js($id); ?>');
        if (!el) return;

        const hourEl = el.querySelector('.live-hour');
        const minuteEl = el.querySelector('.live-minute');
        const ampmEl = el.querySelector('.live-ampm');

        function updateLiveTime() {
            const now = new Date();

            let hours = now.getHours();
            let minutes = String(now.getMinutes()).padStart(2, '0');
            let ampm = hours >= 12 ? 'PM' : 'AM';

            hours = hours % 12 || 12;

            hourEl.textContent = hours;
            minuteEl.textContent = minutes;
            ampmEl.textContent = ampm;
        }

        updateLiveTime();
        setInterval(updateLiveTime, 60000);
    })();
    </script>

    <?php return ob_get_clean();
});