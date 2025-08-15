<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to My Landing Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #000 0%, #ff69b4 100%);
            text-align: center;
            padding-top: 50px;
            min-height: 100vh;
        }
        .container {
            background: rgba(255,255,255,0.95);
            padding: 30px;
            margin: auto;
            width: 50%;
            box-shadow: 0 0 20px rgba(255,105,180,0.3);
            border-radius: 16px;
        }
        h1 {
            color: #ff69b4;
        }
        p {
            color: #222;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo "Hello Beautiful"; ?></h1>
        <p>Welcome to my PHP landing page!</p>
    </div>
</body>
</html>