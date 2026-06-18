<!D<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>คำนวณปริมาตร ☁️</title>
    <style>
        body { font-family: sans-serif; background: #faf7ff; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; border-radius: 20px; padding: 25px; width: 280px; text-align: center; border: 2px solid #ebdfff; }
        h2 { color: #8a63d2; font-size: 1.2rem; margin: 0 0 5px; }
        .info { font-size: 0.8rem; color: #b19cd9; margin-bottom: 20px; }
        input { width: 100%; padding: 10px; margin: 8px 0; border: 2px solid #f3edff; border-radius: 12px; box-sizing: border-box; text-align: center; }
        input[type="submit"] { background: #e8ddff; color: #6543a9; font-weight: bold; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="box">
        <h2>แปลงลิตรเป็นลูกบาศก์เมตร ✨</h2>
        <div class="info">ภาวิณี BIT.2/4 เลขที่ 28</div>
        <form action="result.php" method="post">
            <input type="number" name="liter" placeholder="กรอกจำนวนลิตร 💧" required>
            <input type="submit" value="คำนวณ">
        </form>
    </div>
</body>
</html>