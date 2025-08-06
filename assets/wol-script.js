jQuery(document).ready(function($){
    $('#wol-hazeri-register-form').on('submit', function(e){
        e.preventDefault();
        var name = $('#wol_name').val().trim();
        var mobile = $('#wol_mobile').val().trim();
        var valid = /^09\d{9}$/.test(mobile);
        if(!name || !valid) {
            $('#wol-form-message').text('لطفاً نام و شماره موبایل معتبر وارد کنید.');
            return;
        }
        $('#wol-form-message').text('در حال ثبت‌نام...');
        // TODO: AJAX call for registration
        setTimeout(function(){
            $('#wol-form-message').text('ثبت‌نام موفق! حالا گردونه را بچرخانید.');
            $('#wol-hazeri-register-form').hide();
            $('#wol-wheel-section').show();
        }, 1000);
    });
    $('#wol-spin-btn').on('click', function(){
        // TODO: AJAX call for spinning wheel
        $('#wol-prize-message').text('در حال چرخش گردونه...');
        setTimeout(function(){
            $('#wol-prize-message').text('شما برنده شدید!');
        }, 2000);
    });
});