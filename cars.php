<?php

require_once __DIR__ . "/db.php";

$sql = "SELECT * FROM CAR WHERE status = 'Active'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Available Cars</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav>
        <h2>Car Rental</h2>

        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="cars.php">Cars</a></li>
        </ul>
    </nav>

    <section class="cars">

        <h2>Our Available Cars</h2>

        <p class="section-description">
            Choose your favorite car.
        </p>

        <div class="cars-container">

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($car = mysqli_fetch_assoc($result)) { ?>

                    <div class="car-card">

                        <h3>
                            <?php echo htmlspecialchars($car['make'] . " " . $car['model']); ?>
                        </h3>

                        <p>Year: <?php echo htmlspecialchars((string) $car['year']); ?></p>

                        <p>Category: <?php echo htmlspecialchars($car['category']); ?></p>

                        <p>Transmission: <?php echo htmlspecialchars($car['transmission']); ?></p>

                        <p>Seats: <?php echo htmlspecialchars((string) $car['seats']); ?></p>

                        <h4>
                            <?php echo htmlspecialchars((string) $car['daily_rate']); ?> $ / Day
                        </h4>

                        <a href="booking.php?car_id=<?php echo urlencode((string) $car['car_id']); ?>" class="btn">
                            Book Now
                        </a>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p>No cars are currently available.</p>

            <?php } ?>

        </div>

    </section>

    <?php mysqli_free_result($result); ?>

</body>

</html>