<!DOCTYPE html>
<html lang="en">
<style>
    body {
        font-family: "Segoe UI", Arial;
        margin: 0;
        padding: 0;
        background: #1d1f2e;
        /* พื้นหลังเข้มเรียบ */
        display: flex;
        justify-content: center;
        padding-top: 40px;
        color: #7CFF7C;
        /* ฟอนต์สีเขียวตัดพื้น */
    }

    /* กล่องกลาง */
    .container {
        width: 90%;
        max-width: 600px;
        background: #242637;
        /* สีพื้นเรียบ ไม่ไล่เฉด */
        padding: 35px 30px;
        border-radius: 12px;
        color: #7CFF7C;
        box-shadow: 0 0 40px rgba(0, 0, 0, 0.35);
    }

    /* label */
    label {
        font-weight: bold;
        display: block;
        margin-bottom: 6px;
        color: #7CFF7C;
    }

    /* input */
    input {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 6px;
        border: 1px solid #7CFF7C;
        background: #1e2030;
        color: #7CFF7C;
    }

    /* ปุ่ม */
    button {
        width: 100%;
        padding: 12px;
        background: #2e8232;
        /* เขียวเข้ม */
        color: #d9ffd9;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.2s;
    }

    button:hover {
        background: #39a139;
        /* เขียวสว่างขึ้น */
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