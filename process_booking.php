
<?php

require_once __DIR__ . "/db.php";

$success_message = "";
$error_message = "";

$total_amount = 0.00;
$days = 0;
$car_name = "";
$customer_name = "";
$phone = "";
$start_date = "";
$end_date = "";
$daily_rate = 0.00;

$default_status = "Reserved";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get data from booking form
    $car_id = filter_input(INPUT_POST, "car_id", FILTER_VALIDATE_INT);

    $customer_name = trim($_POST["customer_name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    $start_date = trim($_POST["pickup_date"] ?? "");
    $end_date = trim($_POST["return_date"] ?? "");

    // Validate dates
    $d1 = DateTime::createFromFormat("Y-m-d", $start_date);
    $d2 = DateTime::createFromFormat("Y-m-d", $end_date);

    if (
        !$car_id ||
        $customer_name === "" ||
        $phone === "" ||
        !$d1 ||
        !$d2 ||
        $d1->format("Y-m-d") !== $start_date ||
        $d2->format("Y-m-d") !== $end_date ||
        $d2 < $d1
    ) {

        $error_message = "Check your booking inputs and dates.";

    } else {

        // Check if car is available
        $stmt = mysqli_prepare(
            $conn,
            "SELECT make, model, daily_rate
             FROM CAR
             WHERE car_id = ? AND status = 'Active'"
        );

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "i", $car_id);
            mysqli_stmt_execute($stmt);

            mysqli_stmt_bind_result(
                $stmt,
                $make,
                $model,
                $rate
            );

            if (mysqli_stmt_fetch($stmt)) {

                mysqli_stmt_close($stmt);

                $car_name = $make . " " . $model;

                $daily_rate = (float) $rate;

                // Calculate rental days
                $days = max(1, (int) $d1->diff($d2)->days);

                // Calculate total amount
                $total_amount = round(
                    $days * $daily_rate,
                    2
                );

                // Default database values
                $cust_id = 1;
                $p_off = 1;
                $r_off = 1;
                $late = 0.00;

                // Insert reservation
                $ins = mysqli_prepare(
                    $conn,
                    "INSERT INTO RESERVATION (
                        customer_id,
                        customer_name,
                        phone,
                        car_id,
                        pickup_office,
                        return_office,
                        start_date,
                        end_date,
                        actual_return,
                        daily_rate,
                        total_amount,
                        late_fee,
                        status
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, NULL, ?, ?, ?, ?)"
                );

                if ($ins) {

                    // Bind parameters
                    mysqli_stmt_bind_param(
                        $ins,
                        "issiiissddds",
                        $cust_id,
                        $customer_name,
                        $phone,
                        $car_id,
                        $p_off,
                        $r_off,
                        $start_date,
                        $end_date,
                        $daily_rate,
                        $total_amount,
                        $late,
                        $default_status
                    );

                    // Execute query
                    if (mysqli_stmt_execute($ins)) {

                        $success_message =
                            "Your booking has been confirmed successfully!";

                    } else {

                        $error_message =
                            "Failed to save booking: " .
                            mysqli_stmt_error($ins);

                    }

                    mysqli_stmt_close($ins);

                } else {

                    $error_message =
                        "Database error while preparing booking.";

                }

            } else {

                mysqli_stmt_close($stmt);

                $error_message = "Car not available.";

            }

        } else {

            $error_message =
                "Database error while checking car.";

        }
    }

} else {

    $error_message = "Invalid request method.";

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Booking Confirmation</title>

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

        <h2>Booking Status</h2>

        <?php if ($success_message !== "") { ?>

            <div class="booking-form">

                <p>
                    <strong>
                        <?php echo htmlspecialchars($success_message); ?>
                    </strong>
                </p>

                <p>
                    Customer Name:
                    <?php echo htmlspecialchars($customer_name); ?>
                </p>

                <p>
                    Phone:
                    <?php echo htmlspecialchars($phone); ?>
                </p>

                <p>
                    Car:
                    <?php echo htmlspecialchars($car_name); ?>
                </p>

                <p>
                    Start Date:
                    <?php echo htmlspecialchars($start_date); ?>
                </p>

                <p>
                    End Date:
                    <?php echo htmlspecialchars($end_date); ?>
                </p>

                <p>
                    Rental Days:
                    <?php echo $days; ?>
                </p>

                <p>
                    Daily Rate:
                    $<?php echo number_format($daily_rate, 2); ?>
                </p>

                <p>
                    Total Amount:
                    $<?php echo number_format($total_amount, 2); ?>
                </p>

                <p>
                    Status:
                    <?php echo htmlspecialchars($default_status); ?>
                </p>

                <br>

                <a href="index.php" class="btn">
                    Back to Home
                </a>

            </div>

        <?php } else { ?>

            <div class="booking-form">

                <p>
                    <?php
                    echo htmlspecialchars(
                        $error_message ?: "Invalid request."
                    );
                    ?>
                </p>

                <br>

                <a href="cars.php" class="btn">
                    Back to Cars
                </a>

            </div>

        <?php } ?>

    </section>

</body>

</html>
