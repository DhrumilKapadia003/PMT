<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forget Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        /* .container {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: 0 auto;
        } */
        h2 {
            color: #007bff;
            text-align: center;
        }
        p {
            font-weight: bold;
            /* margin-bottom: 1rem; */
            margin:0px 0px !important;
        }
        .form-group {
            display:flex;
            justify-content: space-around;
            align-items: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Forget Password</h2>

    <div class="form-group">
        <label for="password">Otp</label>
        <p>{{ $otp }}</p>
    </div>

    <p>Please Change the Password in Tug-Tow Application.</p>

    <p>Thank you</p>

</div>

</body>
</html>
