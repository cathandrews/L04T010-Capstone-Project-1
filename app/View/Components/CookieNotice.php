<div id="cookieNotice" style="position: fixed; bottom: 0; left: 0; right: 0; background: #f1f1f1; padding: 10px; text-align: center;">
    <p>We use cookies to ensure you get the best experience on our website.</p>
    <button id="acceptCookies" style="background: #000; color: #fff; border: none; padding: 5px 10px;">Accept</button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cookieNotice = document.getElementById('cookieNotice');
        const acceptCookies = document.getElementById('acceptCookies');

        if (!sessionStorage.getItem('cookiesAccepted')) {
            cookieNotice.style.display = 'block';
        }

        acceptCookies.addEventListener('click', function() {
            sessionStorage.setItem('cookiesAccepted', 'true');
            cookieNotice.style.display = 'none';
        });
    });
</script>
