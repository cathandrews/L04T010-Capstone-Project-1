<!-- Footer section -->
<footer>
    <!-- Links section -->
    <div class="links">
        <!-- Link to the search page -->
        <a href="{{ route('search') }}">Search</a>
        <!-- Link to the legal page -->
        <a href="{{ route('legal.index') }}">Legal</a>
    </div>
    <!-- Copyright section -->
    <div class="copyright">
        <!-- Display the current year and copyright information -->
        <p>&copy; {{ date('Y') }} Cool Tech. All rights reserved.</p>
    </div>
</footer>

<!-- CSS to style the footer -->
<style>
footer {
    background: #333; /* Dark background */
    color: #fff; /* White text */
    text-align: center; /* Center the text */
    padding: 20px;
    position: fixed; /* Fix the position at the bottom of the viewport */
    bottom: 0;
    width: 100%;
}
footer a {
    color: #fff; /* White text for links */
    margin: 0 10px; /* Add margin between links */
}
.copyright {
    margin-top: 10px; /* Add margin above the copyright text */
}
</style>
