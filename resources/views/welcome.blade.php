<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Hello App') }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;

            display: flex;
            justify-content: center;
            align-items: center;

            height: 100vh;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h1 {
            margin-bottom: 10px;
        }

        p {
            color: #666;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;

            background: #3490dc;
            color: white;

            text-decoration: none;
            border-radius: 6px;
        }

        a:hover {
            background: #2779bd;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Welcome to Hello App</h1>

        <p>Your Laravel application is running successfully.</p>

        <a href="/login">Login</a>
    </div>

</body>
</html>