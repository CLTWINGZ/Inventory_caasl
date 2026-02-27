<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aviation Themed Sidebar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="shortcut icon" type="image/x-icon" href="./favicon .ico">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e8f0f2;
        }

        .sidebar {
            width: 80px;
            height: 100vh;
            background-color: #003366;
            position: fixed;
            top: 0;
            left: 0;
            transition: width 0.3s ease;
            overflow: hidden;
            white-space: nowrap;
            z-index: 1000;
        }

        .sidebar:hover {
            width: 250px;
        }

        .sidebar .list-group-item {
            background-color: transparent;
            border: none;
            color: #ffffff;
            text-align: center;
            padding: 20px 10px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .sidebar .list-group-item:hover {
            background-color: #00509e;
        }

        .sidebar .material-symbols-outlined {
            font-variation-settings:
                'FILL' 0,
                'wght' 600,
                'GRAD' 0,
                'opsz' 24;
            font-size: 2rem;
            margin-bottom: 5px;
        }

        .sidebar a {
            color: #ffffff;
            text-decoration: none;
            display: block;
        }

        .sidebar a span {
            display: block;
        }

        .sidebar .list-group-item div {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .sidebar .brand {
            text-align: center;
            margin: 20px 0;
            transition: opacity 0.3s ease;
        }

        .sidebar:hover .brand img {
            opacity: 1;
        }

        .sidebar .brand img {
            width: 50px;
            height: 50px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar:hover .brand img {
            width: 150px;
            height: 125px;
            opacity: 1;
        }

        .sidebar span.text {
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar:hover span.text {
            display: block;
            opacity: 1;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="brand">
            <img src="favicon .ico" alt="Brand Logo">
        </div>
        <ul class="list-group list-group-flush">
            <li class="list-group-item">
                <a href="indoor_details.php">
                    <div>
                        <span class="material-symbols-outlined">door_front</span>
                        <span class="text">Indoor</span>
                    </div>
                </a>
            </li>
            <li class="list-group-item">
                <a href="outdoor_caasl_details.php">
                    <div>
                        <span class="material-symbols-outlined">door_open</span>
                        <span class="text">Outdoor</span>
                    </div>
                </a>
            </li>
            <li class="list-group-item">
                <a href="outdoor_gatepass_details.php">
                    <div>
                        <span class="material-symbols-outlined">gate</span>
                        <span class="text">Gate Pass</span>
                    </div>
                </a>
            </li>
            <li class="list-group-item">
                <a href="reparing_details.php">
                    <div>
                        <span class="material-symbols-outlined">manufacturing</span>
                        <span class="text">Repairing</span>
                    </div>
                </a>
            </li>
            <li class="list-group-item">
                <a href="complete_repairing_details.php">
                    <div>
                        <span class="material-symbols-outlined">verified</span>
                        <span class="text">Complete Repairing</span>
                    </div>
                </a>
            </li>
            <li class="list-group-item">
                <a href="cannot_use_details.php">
                    <div>
                        <span class="material-symbols-outlined">delete_forever</span>
                        <span class="text">Cannot Use</span>
                    </div>
                </a>
            </li>
        </ul>
    </div>
</body>

</html>
