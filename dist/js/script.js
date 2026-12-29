var _loaderTimer = null;

function start_loader() {
    if (document.getElementById('preloader')) {
        return;
    }
    var preloader = document.createElement('div');
    preloader.id = 'preloader';
    preloader.innerHTML = '<div class="loader-holder"><div></div><div></div><div></div><div></div></div>';
    document.body.appendChild(preloader);

    clearTimeout(_loaderTimer);
    _loaderTimer = setTimeout(function () {
        end_loader();
    }, 15000);
}

function end_loader() {
    clearTimeout(_loaderTimer);
    var $el = $('#preloader');
    if ($el.length) {
        $el.fadeOut('fast', function () {
            $el.remove();
        });
    }
}

// Vanilla JS auto-hide fallback for any preloader present on initial load
(function () {
    function clearInitialPreloader() {
        var el = document.getElementById('preloader');
        if (el && el.parentNode) {
            el.parentNode.removeChild(el);
        }
    }
    document.addEventListener('DOMContentLoaded', clearInitialPreloader);
    window.addEventListener('load', clearInitialPreloader);
    setTimeout(clearInitialPreloader, 4000);
})();

window.alert_toast = function ($msg, $bg, $pos) {
    $msg = $msg || '';
    $bg = $bg || 'success';
    var Toast = Swal.mixin({
        toast: true,
        position: $pos || 'top-end',
        showConfirmButton: false,
        timer: 4500
    });
    Toast.fire({
        icon: $bg,
        title: $msg
    });
};

$(document).ready(function () {
    // Admin Login
    $('#login-frm').submit(function (e) {
        e.preventDefault();
        start_loader();
        $('.err_msg').remove();
        $.ajax({
            url: _base_url_ + 'classes/Login.php?f=login',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            error: function () {
                $('#login-frm').prepend("<div class='alert alert-danger err_msg'><i class='fa fa-exclamation-triangle'></i> Unable to reach server. Please try again.</div>");
                end_loader();
            },
            success: function (resp) {
                if (resp && resp.status === 'success') {
                    location.replace(_base_url_ + 'admin/');
                    return;
                }
                var _frm = $('#login-frm');
                _frm.prepend("<div class='alert alert-danger err_msg'><i class='fa fa-exclamation-triangle'></i> Incorrect username or password.</div>");
                _frm.find('input').addClass('is-invalid');
                $('[name="username"]').focus();
                end_loader();
            }
        });
    });

    // Registrar Login
    $('#r-login').submit(function (e) {
        e.preventDefault();
        start_loader();
        $('.err_msg').remove();
        $.ajax({
            url: _base_url_ + 'classes/Login.php?f=rlogin',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            error: function () {
                $('#msg').prepend("<div class='alert alert-danger err_msg'><i class='fa fa-exclamation-triangle'></i> Unable to reach server. Please try again.</div>");
                end_loader();
            },
            success: function (resp) {
                if (resp && resp.status === 'success') {
                    location.replace(_base_url_ + 'registrar/');
                    return;
                }
                $('#msg').prepend("<div class='alert alert-danger err_msg'><i class='fa fa-exclamation-triangle'></i> Incorrect username or password.</div>");
                $('#r-login').find('input').addClass('is-invalid');
                $('[name="username"]').focus();
                end_loader();
            }
        });
    });

    // System Info
    $('#system-frm').submit(function (e) {
        e.preventDefault();
        start_loader();
        $('.err_msg').remove();
        $.ajax({
            url: _base_url_ + 'classes/SystemSettings.php?f=update_settings',
            data: new FormData(this),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            error: function () {
                $('#msg').html('<div class="alert alert-danger err_msg">An error occurred while saving settings.</div>');
                end_loader();
            },
            success: function (resp) {
                if (String(resp).trim() === '1') {
                    location.reload();
                } else {
                    $('#msg').html('<div class="alert alert-danger err_msg">An error occurred while saving settings.</div>');
                    end_loader();
                }
            }
        });
    });
});
