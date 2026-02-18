{* HitPayRedirectStandalone.tpl *}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Success</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #d4fc79, #96e6a1);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        .checkmark {
            font-size: 100px;
            color: #4CAF50;
        }
        h1 {
            color: #333;
            margin-top: 20px;
        }
        p {
            font-size: 18px;
            color: #555;
        }
        .btn {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 25px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            font-size: 16px;
            border-radius: 8px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div class="container" style="width:70%">
        <div class="checkmark">✔</div>
        <h1>Thank You!</h1>
        <p>Payment Success</p>
        <a href="{$GO_BACK_URL}" class="btn">Go Back to Invoice</a>
    </div>
</body>
</html>
