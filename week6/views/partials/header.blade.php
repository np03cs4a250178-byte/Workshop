<header>
    <h1>Human Stories and Ideas</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="about-us.php">About Us</a>

        @if($username)
            <span>{{ $username }}</span>
            <a href="loginout.php">Logout</a>
        @else
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        @endif
    </nav>
</header>