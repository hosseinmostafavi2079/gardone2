<?php
if (!defined('ABSPATH')) exit;

function wol_hazeri_shortcode() {
    ob_start();
    ?>
    <div id="wol-hazeri-container">
        <form id="wol-hazeri-register-form">
            <label for="wol_name">نام:</label>
            <input type="text" id="wol_name" name="wol_name" required>
            <label for="wol_mobile">شماره موبایل:</label>
            <input type="text" id="wol_mobile" name="wol_mobile" pattern="09[0-9]{9}" maxlength="11" required>
            <button type="submit">ثبت‌نام و شروع چرخش</button>
            <div id="wol-form-message"></div>
        </form>
        <div id="wol-wheel-section" style="display:none;">
            <canvas id="wol-wheel-canvas" width="400" height="400"></canvas>
            <button id="wol-spin-btn">چرخش گردونه</button>
            <div id="wol-prize-message"></div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('wheel_of_luck', 'wol_hazeri_shortcode');