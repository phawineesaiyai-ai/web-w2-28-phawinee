<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ผลลัพธ์ 🍰</title>
    <style>
        body { font-family: sans-serif; background: #faf7ff; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; border-radius: 20px; padding: 25px; width: 280px; text-align: center; border: 2px solid #ebdfff; }
        h2 { color: #8a63d2; font-size: 1.2rem; margin-top: 0; }
        .res { background: #f6f0ff; padding: 15px; border-radius: 12px; margin-bottom: 15px; text-align: left; color: #6543a9; font-size: 0.95rem; line-height: 1.5; }
        a { display: block; text-decoration: none; background: #f5f5f5; color: #777; padding: 8px; border-radius: 12px; font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="box">
        <h2>ผลการคำนวณ 🦄</h2>
        <div class="res">
            🦄 ลิตร : <?php echo isset($_POST['liter']) ? floatval($_POST['liter']) : 0; ?><br>
            ☁️ ลูกบาศก์เมตร : <?php echo (isset($_POST['liter']) ? floatval($_POST['liter']) : 0) / 1000; ?>
        </div>
        <a href="index.php">กลับหน้าแรก</a>
    </div>
</body>
</html>