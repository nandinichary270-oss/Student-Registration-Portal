
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

$name = clean($_POST["student_name"] ?? "");
$dob = clean($_POST["dob"] ?? "");
$gender = clean($_POST["gender"] ?? "");
$email = clean($_POST["email"] ?? "");
$phone = clean($_POST["phone"] ?? "");
$course = clean($_POST["course"] ?? "");
$semester = clean($_POST["semester"] ?? "");
$college = clean($_POST["college"] ?? "");
$parent = clean($_POST["father_name"] ?? "");
$parent_phone = clean($_POST["parent_phone"] ?? "");
$address = clean($_POST["address"] ?? "");
$city = clean($_POST["city"] ?? "");
$state = clean($_POST["state"] ?? "");
$pincode = clean($_POST["pincode"] ?? "");

$errors = [];

if ($name === "" || $dob === "" || $gender === "" ||
    $email === "" || $phone === "" || $course === "" ||
    $semester === "" || $college === "" || $parent === "" ||
    $parent_phone === "" || $address === "" || $city === "" ||
    $state === "" || $pincode === "") {
    $errors[] = "Please complete all required fields.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Student mobile number must contain 10 digits.";
}

if (!preg_match("/^[0-9]{10}$/", $parent_phone)) {
    $errors[] = "Parent mobile number must contain 10 digits.";
}

if (!preg_match("/^[0-9]{6}$/", $pincode)) {
    $errors[] = "PIN code must contain 6 digits.";
}

if (!isset($_POST["terms"])) {
    $errors[] = "Please confirm your information.";
}

if (!empty($errors)) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Registration Error</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="form-panel" style="max-width:700px;margin:40px auto;background:white;border-radius:20px;">
            <h2>Registration Error</h2>
            <?php foreach ($errors as $error) { ?>
                <p style="color:#b64b75;margin:12px 0;">
                    <?php echo $error; ?>
                </p>
            <?php } ?>
            <p><a href="index.php">Go back to registration</a></p>
        </div>
    </body>
    </html>
    <?php
    exit();
}

$application_id = "STU" . date("Ymd") . rand(1000, 9999);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .result-card {
            max-width: 850px;
            margin: 45px auto;
            padding: 40px;
            background: white;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(83,60,125,0.12);
        }

        .success-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e7f8ee;
            color: #32a66b;
            font-size: 38px;
        }

        .result-heading {
            text-align: center;
            color: #684b91;
            font-family: 'Outfit', sans-serif;
            font-size: 32px;
        }

        .application-id {
            text-align: center;
            background: #f4edff;
            color: #8159b5;
            padding: 17px;
            margin: 25px 0;
            border-radius: 12px;
            font-weight: bold;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .detail {
            padding: 15px;
            background: #fcfaff;
            border: 1px solid #eee6f7;
            border-radius: 10px;
            overflow-wrap: anywhere;
        }

        .detail small {
            display: block;
            color: #998da8;
            margin-bottom: 7px;
        }

        .detail strong {
            color: #554568;
            font-size: 14px;
        }

        .result-actions {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        .result-actions button,
        .result-actions a {
            flex: 1;
            text-align: center;
            padding: 15px;
            border-radius: 10px;
            border: none;
            background: #9470ce;
            color: white;
            font-weight: bold;
            cursor: pointer;
            font-family: inherit;
        }

        @media(max-width:600px) {
            .details-grid {
                grid-template-columns: 1fr;
            }

            .result-card {
                margin: 15px;
                padding: 25px;
            }

            .result-actions {
                flex-direction: column;
            }
        }

        @media print {
            .result-actions {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="result-card">

    <div class="success-icon">✓</div>

    <h1 class="result-heading">Registration Successful!</h1>
    <p style="text-align:center;color:#9588a5;margin-top:10px;">
        Thank you for registering. Your details have been received.
    </p>

    <div class="application-id">
        Application ID: <?php echo $application_id; ?>
    </div>

    <h2>Personal Information</h2>

    <div class="details-grid">
        <div class="detail"><small>Full Name</small><strong><?php echo $name; ?></strong></div>
        <div class="detail"><small>Date of Birth</small><strong><?php echo $dob; ?></strong></div>
        <div class="detail"><small>Gender</small><strong><?php echo $gender; ?></strong></div>
        <div class="detail"><small>Email</small><strong><?php echo $email; ?></strong></div>
        <div class="detail"><small>Mobile Number</small><strong><?php echo $phone; ?></strong></div>
    </div>

    <h2>Academic Information</h2>

    <div class="details-grid">
        <div class="detail"><small>Course</small><strong><?php echo $course; ?></strong></div>
        <div class="detail"><small>Semester</small><strong><?php echo $semester; ?></strong></div>
        <div class="detail"><small>College</small><strong><?php echo $college; ?></strong></div>
    </div>

    <h2>Parent Information</h2>

    <div class="details-grid">
        <div class="detail"><small>Parent Name</small><strong><?php echo $parent; ?></strong></div>
        <div class="detail"><small>Parent Mobile</small><strong><?php echo $parent_phone; ?></strong></div>
    </div>

    <h2>Address Information</h2>

    <div class="details-grid">
        <div class="detail"><small>Address</small><strong><?php echo $address; ?></strong></div>
        <div class="detail"><small>City</small><strong><?php echo $city; ?></strong></div>
        <div class="detail"><small>State</small><strong><?php echo $state; ?></strong></div>
        <div class="detail"><small>PIN Code</small><strong><?php echo $pincode; ?></strong></div>
    </div>

    <div class="result-actions">
        <button onclick="window.print()">Print Application</button>
        <a href="index.php">New Registration</a>
    </div>

</div>

</body>
</html>
