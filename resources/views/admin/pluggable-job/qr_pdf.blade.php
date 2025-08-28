<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>QR Code PDF</title>
    <style>
        body {
            text-align: center;
            font-family: sans-serif;
        }
        img {
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <h2>QR Code for Job #{{ $job->id }}</h2>

    <img src="{{ public_path('storage/' . $job->qr_svg_path) }}" width="300" alt="QR Code">
</body>
</html>
