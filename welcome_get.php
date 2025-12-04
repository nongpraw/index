<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Styled Form</title>

    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: radial-gradient(circle at top, #23303d, #0b0d14);
            display: flex;
            justify-content: center;
            padding-top: 60px;
            color: #8fff8f;
        }

        .container {
            width: 90%;
            max-width: 550px;
            background: rgba(25, 30, 40, 0.9);
            padding: 35px 30px;
            border-radius: 14px;
            color: #8fff8f;
            border: 1px solid rgba(140, 255, 140, 0.4);
            backdrop-filter: blur(8px);
            box-shadow: 0 0 25px rgba(0, 255, 80, 0.15), 0 0 60px rgba(0, 255, 80, 0.1);
            animation: fadeIn 0.8s ease-in-out;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #a9ffa9;
            font-size: 26px;
            letter-spacing: 1px;
            text-shadow: 0 0 8px rgba(0,255,80,0.5);
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
            color: #98ffa8;
            font-size: 15px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 6px;
            border: 1px solid #4aff92;
            background: #11141c;
            color: #9effb0;
            font-size: 15px;
            transition: 0.25s;
        }

        input:focus {
            border-color: #00ff66;
            box-shadow: 0 0 10px rgba(0,255,80,0.4);
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2c8b3e;
            color: #d6ffd6;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            cursor: pointer;
            transition: 0.25s;
            font-weight: bold;
        }

        button:hover {
            background: #39b74c;
            box-shadow: 0 0 12px rgba(0,255,100,0.4);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    welcom: <?php echo $_POST['name']; ?><br>
    Your email address is: <?php echo $_POST['email']; ?>
</body>

</html>