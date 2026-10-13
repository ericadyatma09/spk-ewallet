<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SPK E-Wallet')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #212529;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.08);
            margin-bottom: 20px;
        }

        input,
        select,
        button {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
        }

        button {
            cursor: pointer;
            background: #0f5132;
            color: white;
            border: 0;
            border-radius: 6px;
        }

        a {
            color: #0f5132;
        }

        .error {
            color: #b02a37;
            margin-bottom: 10px;
        }

        .success {
            background: #d1e7dd;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .rating-table {
            width: 100%;
            border-collapse: collapse;
        }

        .rating-table th,
        .rating-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        .rating-table th {
            background: #e9f5ee;
        }
    </style>
</head>

<body>

<div class="container">

    @yield('content')

</div>

</body>
</html>