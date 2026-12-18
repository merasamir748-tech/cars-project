<?php

require_once __DIR__ . "/db.php";

$car_found = false;
$make = "";
$model = "";
$daily_rate = 0;
$error_message = "";
$car_id = 0;

if (isset($_GET['car_id']) && filter_var($_GET['car_id'], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])) {

    $car_id = (int) $_GET['car_id'];

    $sql = "SELECT make, model, daily_rate
            FROM CAR
            WHERE car_id = ? AND status = 'Active'";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $car_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $make, $model, $daily_rate);
        $car_found = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    } else {
        $error_message = "Database query error.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking</title>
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

    <section class="booking">

        <h2>Book Your Car</h2>

        <?php if ($error_message !== "") { ?>

            <p><?php echo htmlspecialchars($error_message); ?></p>

        <?php } elseif ($car_found) { ?>

            <h3>
                <?php echo htmlspecialchars($make . " " . $model); ?>
            </h3>

            <p>
                Daily Rate: $<?php echo htmlspecialchars((string) $daily_rate); ?>
            </p>

            <form action="process_booking.php" method="POST" class="booking-form">
                <input type="hidden" name="car_id" value="<?php echo htmlspecialchars((string) $car_id); ?>">

                <label for="customer_name">Full Name</label>
                <input type="text" id="customer_name" name="customer_name" required>

                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" required>

                <label for="pickup_date">Pickup Date</label>
                <input type="date" id="pickup_date" name="pickup_date" required>

                <label for="return_date">Return Date</label>
                <input type="date" id="return_date" name="return_date" required>

                <button type="submit" class="btn">Confirm Booking</button>
            </form>

        <?php } else { ?>

            <p>Car not found or not available.</p>

        <?php } ?>

    </section>

</body>

</html>