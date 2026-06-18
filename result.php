<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลลัพธ์การแปลงหน่วย</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #6a5acd, #836fff);
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 32px;
            width: 340px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
        }
        h2 {
            color: #333;
            margin-top: 0;
        }
        .result {
            font-size: 16px;
            color: #666;
            margin: 4px 0;
        }
        .answer {
            font-size: 22px;
            font-weight: 700;
            color: #333;
            margin: 20px 0;
            padding: 16px;
            background: #f1eefb;
            border-radius: 10px;
        }
        a {
            display: inline-block;
            margin-top: 12px;
            color: #6a5acd;
            text-decoration: none;
            font-weight: 600;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>ผลลัพธ์การแปลงหน่วย</h2>

        <?php
            $cm = $_POST["cm"];
            $inch = $cm / 2.54;
            $inch = round($inch, 2);

            echo "<p class='result'>ความยาว = $cm เซนติเมตร</p>";
            echo "<div class='answer'>$cm cm = $inch นิ้ว</div>";
        ?>

        <a href="index.php">← กลับไปหน้าแรก</a>
    </div>
</body>
</html>