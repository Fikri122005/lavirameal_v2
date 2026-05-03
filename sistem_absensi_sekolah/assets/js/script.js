// Basic UI helpers for Absensi Sekolah
document.addEventListener('DOMContentLoaded', function () {
    // Auto-dismiss success alerts after 4 seconds
    document.querySelectorAll('.alert-success').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.4s ease';
            el.style.opacity = 0;
            setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, 450);
        }, 4000);
    });

    // Simple mobile toggle for sidebar if needed
    var toggle = document.querySelector('[data-toggle-sidebar]');
    if (toggle) {
        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector('.app-sidebar').classList.toggle('visible');
        });
    }
});

// Forgot password modal and AJAX
document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('btn-forgot');
    var modal = document.getElementById('forgot-modal');
    var close = document.getElementById('forgot-close');
    var cancel = document.getElementById('forgot-cancel');
    var form = document.getElementById('forgot-form');
    var msg = document.getElementById('forgot-msg');

    function openModal() {
        if (!modal) return;
        modal.style.display = 'block';
        modal.setAttribute('aria-hidden', 'false');
        var input = modal.querySelector('input');
        if (input) input.focus();
    }
    function closeModal() {
        if (!modal) return;
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
        msg.innerHTML = '';
        if (form) form.reset();
    }

    if (btn) btn.addEventListener('click', openModal);
    if (close) close.addEventListener('click', closeModal);
    if (cancel) cancel.addEventListener('click', closeModal);

    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var id = document.getElementById('forgot-identifier').value.trim();
            if (!id) {
                msg.innerHTML = '<div class="alert alert-error">Masukkan username atau email.</div>';
                return;
            }
            // send POST to forgot_password.php
            fetch(window.location.origin + window.location.pathname.replace(/\/[^\/]*$/, '/') + 'forgot_password.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'identifier=' + encodeURIComponent(id)
            }).then(function (res) {
                return res.text();
            }).then(function (html) {
                // Try to extract any .alert from returned HTML
                var tmp = document.createElement('div');
                tmp.innerHTML = html;
                var alert = tmp.querySelector('.alert');
                if (alert) {
                    msg.innerHTML = '';
                    msg.appendChild(alert);
                } else {
                    msg.innerHTML = '<div class="alert alert-success">Jika akun ditemukan, tautan reset telah dibuat.</div>';
                }
            }).catch(function (err) {
                msg.innerHTML = '<div class="alert alert-error">Terjadi kesalahan jaringan.</div>';
            });
        });
    }
});
