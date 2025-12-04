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
            background: #14161f; /* ดำอมเทาเข้ม */
            display: flex;
            justify-content: center;
            padding-top: 50px;
            color: #7CFF7C;
        }

        .container {
            width: 90%;
            max-width: 600px;
            background: #1e1f29;
            padding: 40px 34px;
            border-radius: 14px;
            color: #7CFF7C;
            border: 1px solid rgba(124,255,124,0.25); /* ขอบเขียวนุ่ม */
            box-shadow: 
                0 0 18px rgba(0, 0, 0, 0.5),
                0 0 25px rgba(0,255,100,0.05); /* เรืองแสงอ่อน ๆ */
            animation: fadeIn 0.8s ease-in-out;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #97ff97;
            letter-spacing: 1px;
            font-size: 26px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 8px;
            color: #7CFF7C;
            font-size: 15px;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 18px;
            border-radius: 8px;
            border: 1px solid #58ff7a;
            background: #10131d; 
            color: #afffaf;
            font-size: 15px;
            transition: 0.25s;
        }

        input:focus {
            outline: none;
            border-color: #00ff66;
            box-shadow: 0 0 10px rgba(0,255,100,0.3);
        }

        button {
            width: 100%;
            padding: 13px;
            background: #2e8232;
            color: #d9ffd9;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            cursor: pointer;
            transition: 0.25s;
            font-weight: bold;
        }

        button:hover {
            background: #39a139;
            box-shadow: 0 0 12px rgba(0,255,120,0.3);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>



<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="get" action="welcome_get.php">
        Name: <input type="text" name="name"><br>
        Email: <input type="text" name="email"><br>
        <input type="submit" value="Submit">
    </form>
</body>

</html>