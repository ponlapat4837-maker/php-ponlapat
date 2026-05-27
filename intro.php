<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แนะนำตัว พลพัต บุญมาก</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f7fbff; color:#222; margin:0; padding:20px }
        .card { max-width:720px; margin:36px auto; background:#fff; padding:24px; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,0.06) }
        h1 { color:#1b4f72; margin:0 0 8px }
        p { margin:8px 0 }
        ul { margin:8px 0 0 20px }
    </style>
</head>
<body>
    <?php
        $name = 'พลพัต บุญมาก';
        $role = 'นักพัฒนาและผู้เรียนรู้';
        $intro = 'สวัสดีครับ ผมสนใจการเขียนโปรแกรมและการสร้างเว็บแอปพลิเคชันด้วย PHP, HTML และ JavaScript.';
        $skills = ['PHP','HTML','CSS','JavaScript','MySQL'];
    ?>

    <div class="card">
        <h1>สวัสดีครับ ผม <?php echo $name; ?></h1>
        <p><strong><?php echo $role; ?></strong></p>
        <p><?php echo $intro; ?></p>

        <h3>ทักษะ</h3>
        <ul>
            <?php foreach ($skills as $s): ?>
                <li><?php echo $s; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
<h1>ฉันชื่อว่า <?php echo "พลพัต บุญมาก"; ?></h1>