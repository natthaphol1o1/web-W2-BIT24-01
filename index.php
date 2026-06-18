<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แปลงหน่วย เซนติเมตร เป็น นิ้ว</title>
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
        }
        h1 {
            font-size: 16px;
            color: #888;
            text-align: center;
            margin: 0 0 4px;
        }
        h2 {
            font-size: 20px;
            color: #333;
            text-align: center;
            margin: 0 0 24px;
        }
        label {
            display: block;
            font-weight: 600;
            color: #555;
            margin-bottom: 6px;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            margin-bottom: 20px;
        }
        input[type="number"]:focus {
            outline: none;
            border-color: #6a5acd;
        }
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #6a5acd;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #5645b5;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>งานที่ 2 ณัฐพล BIT.2/4 เลขที่ 01🐓</h1>
        <h2>แปลงหน่วย เซนติเมตร → นิ้ว</h2>

        <!-- สูตร: นิ้ว = เซนติเมตร ÷ 2.54 -->
        <form action="result.php" method="post">
            <label for="cm">ความยาว (เซนติเมตร)</label>
            <input type="number" step="any" name="cm" id="cm" required>

            <input type="submit" value="แปลงหน่วย">
        </form>
    </div>
</body>
</html>