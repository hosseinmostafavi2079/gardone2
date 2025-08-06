// اسکریپت گردونه شانس - ثبت‌نام و چرخش (AJAX)
jQuery(document).ready(function($){
    // نمایش فرم ثبت‌نام
    $('#wol-register-form').html(`
        <form id="wol-form">
            <input type="text" name="name" placeholder="نام و نام خانوادگی" required />
            <input type="text" name="mobile" placeholder="شماره موبایل" required pattern="^09\\d{9}$" maxlength="11" />
            <button type="submit">ثبت‌نام و چرخش گردونه</button>
        </form>
    `);
    // ارسال فرم با AJAX
    $(document).on('submit', '#wol-form', function(e){
        e.preventDefault();
        var data = {
            action: 'wol_register_participant',
            nonce: wol_ajax.nonce,
            name: $(this).find('[name=name]').val(),
            mobile: $(this).find('[name=mobile]').val()
        };
        $('#wol-result-message').removeClass('error').text('در حال ثبت‌نام...');
        $.post(wol_ajax.ajax_url, data, function(response){
            if(response.success){
                $('#wol-result-message').removeClass('error').text(response.data.message);
                // اینجا بعداً نمایش گردونه و فعال‌سازی چرخش اضافه می‌شود
            } else {
                $('#wol-result-message').addClass('error').text(response.data.message);
            }
        });
    });
});