<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beauty & Glow Salon</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #faf7ff;
            color: #342044;
        }

        header {
            background: #4b2468;
            color: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            font-size: 26px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 22px;
            font-size: 15px;
        }

        .hero {
            min-height: 480px;
            display: flex;
            align-items: center;
            padding: 60px 8%;
            background: linear-gradient(90deg, #eee3f7, #faf7ff);
        }

        .hero-content {
            max-width: 550px;
        }

        .hero h1 {
            font-size: 48px;
            color: #4b2468;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .btn {
            display: inline-block;
            background: #6b3b87;
            color: white;
            padding: 14px 28px;
            border-radius: 30px;
            text-decoration: none;
        }

        .welcome {
            text-align: center;
            padding: 55px 20px;
        }

        .welcome h2 {
            color: #4b2468;
            font-size: 30px;
            margin-bottom: 15px;
        }

        footer {
            background: #4b2468;
            color: white;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

<header>
    <h2>Beauty & Glow</h2>

    <nav>
        <a href="index.php">Home</a>
        <a href="services.php">Services</a>
        <a href="packages.php">Packages</a>
        <a href="gallery.php">Gallery</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <h1>Enhance Your Natural Beauty</h1>

        <p>
            Welcome to Beauty & Glow Salon.
            Experience beauty, care and relaxation
            with our professional salon services.
        </p>

        <a href="booking.php" class="btn">Book Appointment</a>
    </div>
</section>

<section class="welcome">
    <h2>Welcome to Beauty & Glow</h2>

    <p>
        Your beauty, our passion.
        We make every moment special with our
        beauty and wellness services.
    </p>
</section>

<footer>
    <p>© 2026 Beauty & Glow Salon. All Rights Reserved.</p>
</footer>

</body>
</html>
