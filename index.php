<?php

require_once __DIR__ . "/db.php";

$sql = "SELECT * FROM CAR WHERE status = 'Active'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error: " . mysqli_error($conn));
}

function getCarImage(string $make): string
{
    $key = strtolower(trim($make));
    if ($key === "toyota") {
        return "toyota.jpeg";
    } elseif ($key === "mercedes") {
        return "mercedes.jpg";
    } elseif ($key === "bmw") {
        return "bmw.jpeg";
    } elseif ($key === "kia") {
        return "KIA.jpeg";
    }
    return "";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Navigation Bar -->
    <nav>
        <h2>Car Rental</h2>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#cars">Cars</a></li>
            <li><a href="#booking">Booking</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <!-- Home Section -->
    <section id="home" class="home">
        <h1>Find Your Perfect Car</h1>
        <p>
            Rent your favorite car easily and enjoy a comfortable and safe journey.
        </p>
        <a href="#cars" class="btn">View Cars</a>
    </section>

    <!-- Cars Section -->
    <section id="cars" class="cars">
        <h2>Our Available Cars</h2>
        <p class="section-description">
            Choose the perfect car for your next journey.
        </p>

        <div class="cars-container">

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($car = mysqli_fetch_assoc($result)) { ?>
                    <?php $image = getCarImage($car['make']); ?>

                    <div class="car-card">

                        <?php if ($image !== "") { ?>
                            <img
                                src="images/<?php echo htmlspecialchars($image); ?>"
                                alt="<?php echo htmlspecialchars($car['make'] . " " . $car['model']); ?>"
                                class="car-image">
                        <?php } ?>

                        <h3><?php echo htmlspecialchars($car['make'] . " " . $car['model']); ?></h3>
                        <p>Year: <?php echo htmlspecialchars((string) $car['year']); ?></p>
                        <p>Category: <?php echo htmlspecialchars($car['category']); ?></p>
                        <p>Transmission: <?php echo htmlspecialchars($car['transmission']); ?></p>
                        <p>Seats: <?php echo htmlspecialchars((string) $car['seats']); ?></p>
                        <h4><?php echo htmlspecialchars((string) $car['daily_rate']); ?> $ / Day</h4>

                        <a
                            href="booking.php?car_id=<?php echo urlencode((string) $car['car_id']); ?>"
                            class="btn">
                            Book Now
                        </a>

                    </div>

                <?php } ?>

            <?php } else { ?>
                <p>No cars are currently available.</p>
            <?php } ?>

        </div>
    </section>

    <!-- Booking Section -->
    <section id="booking" class="booking">
        <h2>Book Your Car</h2>
        <p>Choose a car and click Book Now to start your reservation.</p>
        <a href="cars.php" class="btn">Choose a Car</a>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <h2>About Us</h2>
        <p>
            Car Rental System provides an easy and reliable way to rent cars
            for your trips and daily needs.
        </p>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <h2>Contact Us</h2>
        <p>Email: carrental@example.com</p>
        <p>Phone: +20 100 000 0000</p>
    </section>

    <!-- Footer -->
    <footer>
        <p>
            Copyright &copy; 2026 Car Rental System. All Rights Reserved.
        </p>
    </footer>

    <?php mysqli_free_result($result); ?>

    <script src="script.js"></script>

</body>

</html>