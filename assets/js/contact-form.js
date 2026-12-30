/*-------------------------
    Ajax Contact / Quote Forms
    Works for every form with the class "js-ajax-form"
---------------------------*/
$(function () {

    $('.js-ajax-form').each(function () {
        var form = $(this);
        var formMessages = form.find('.form-messege');
        var button = form.find('button[type="submit"]');

        function show(type, text) {
            formMessages.removeClass('text-success text-danger')
                .addClass(type === 'success' ? 'text-success' : 'text-danger')
                .text(text);
        }

        form.on('submit', function (e) {
            e.preventDefault();

            // Client-side checks (the server validates again)
            var name = $.trim(form.find('[name="name"]').val() || '');
            var email = $.trim(form.find('[name="email"]').val() || '');
            var phoneField = form.find('[name="phone"]');
            var phone = $.trim(phoneField.val() || '');
            var message = $.trim(form.find('[name="message"]').val() || '');

            if (name.length < 2) { show('error', 'Please enter your name.'); return; }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { show('error', 'Please enter a valid email address.'); return; }
            if (phoneField.length && phone !== '' && phone.replace(/\D/g, '').length < 10) {
                show('error', 'Please enter a valid phone number (at least 10 digits).'); return;
            }
            if (message.length < 5) { show('error', 'Please write your message.'); return; }

            button.prop('disabled', true);
            show('success', 'Sending...');

            $.ajax({
                type: 'POST',
                url: form.attr('action'),
                data: form.serialize()
            })
                .done(function (response) {
                    show('success', response);
                    form.find('input[type="text"], input[type="email"], input[type="tel"], textarea').val('');
                    form.find('select').prop('selectedIndex', 0);
                })
                .fail(function (data) {
                    if (data.responseText) {
                        show('error', data.responseText);
                    } else {
                        show('error', 'Oops! An error occurred and your message could not be sent.');
                    }
                })
                .always(function () {
                    button.prop('disabled', false);
                });
        });
    });

});
