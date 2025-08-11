<!-- Cookie notice banner -->
<div class="cookie-notice">
    <!-- Inform the user about the use of cookies -->
    <p>We use cookies to ensure you get the best experience on our website. <a href="/legal">Learn more</a></p>
    <!-- Button to accept cookies -->
    <button id="accept-cookies">Accept</button>
</div>

<!-- CSS to style the cookie notice -->
<style>
.cookie-notice {
    position: fixed;
    bottom: 50px; /* Adjust this value if needed to position above the footer */
    background: #f1f1f1;
    width: 100%;
    padding: 10px;
    text-align: center;
    z-index: 1000; /* High z-index to ensure it appears above other elements */
}
</style>

<!-- JavaScript to handle cookie acceptance -->
<script>
document.getElementById('accept-cookies').addEventListener('click', function() {
    // Hide the cookie notice when the accept button is clicked
    document.querySelector('.cookie-notice').style.display = 'none';
});
</script>
