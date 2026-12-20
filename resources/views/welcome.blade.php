<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>แบบฟอร์มสอบถาม</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f4f1ea;
            --card: #ffffff;
            --ink: #1f2430;
            --muted: #6b7280;
            --line: #e3ded3;
            --accent: #2f6f5e;
            --accent-dark: #24574a;
        }
        * { box-sizing: border-box; margin: 0; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
            background: var(--bg);
            color: var(--ink);
            font-family: "Prompt", "Segoe UI", system-ui, sans-serif;
            font-weight: 300;
        }
        .card {
            width: 100%;
            max-width: 480px;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 40px 36px;
            box-shadow: 0 12px 32px rgba(31, 36, 48, .08);
        }
        h1 { font-size: 1.75rem; font-weight: 600; }
        .lead { margin-top: 6px; color: var(--muted); }
        form { margin-top: 28px; display: grid; gap: 18px; }
        label { display: block; font-weight: 500; margin-bottom: 6px; }
        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fbfaf7;
            font: inherit;
            color: inherit;
            transition: border-color .15s, box-shadow .15s;
        }
        textarea { min-height: 120px; resize: vertical; }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(47, 111, 94, .18);
        }
        button {
            margin-top: 4px;
            padding: 14px;
            border: 0;
            border-radius: 10px;
            background: var(--accent);
            color: #fff;
            font: inherit;
            font-weight: 500;
            cursor: pointer;
            transition: background .15s;
        }
        button:hover, button:focus-visible { background: var(--accent-dark); outline: none; }
        fieldset { border: 0; padding: 0; margin: 0; }
        legend { font-weight: 500; margin-bottom: 8px; padding: 0; }
        .choices { display: flex; flex-wrap: wrap; gap: 10px 18px; }
        .choices label, .consent { display: flex; align-items: center; gap: 8px; font-weight: 300; margin: 0; cursor: pointer; }
        .choices input, .consent input { width: auto; accent-color: var(--accent); }
        input[type="color"] { height: 48px; padding: 4px; cursor: pointer; }
        .actions { display: flex; gap: 12px; }
        .actions button { flex: 1; }
        button[type="reset"] { background: transparent; color: var(--ink); border: 1px solid var(--line); }
        button[type="reset"]:hover, button[type="reset"]:focus-visible { background: #f1eee6; }
    </style>
</head>
<body>
    <main class="card">
        <h1>แบบฟอร์มสอบถาม</h1>
        <p class="lead">กรอกข้อมูลด้านล่าง แล้วเราจะติดต่อกลับ</p>

        <form method="get" action="/">
            <div>
                <label for="fullname">ชื่อ-นามสกุล</label>
                <input id="fullname" name="fullname" type="text" placeholder="เช่น สมชาย ใจดี" required>
            </div>
            <div>
                <label for="birthdate">วันเดือนปีเกิด</label>
                <input id="birthdate" name="birthdate" type="date" required>
            </div>
            <div>
                <label for="age">อายุ</label>
                <input id="age" name="age" type="number" min="1" max="120" placeholder="ปี" required>
            </div>
            <fieldset>
                <legend>เพศ</legend>
                <div class="choices">
                    <label><input type="radio" name="gender" value="male" required> ชาย</label>
                    <label><input type="radio" name="gender" value="female"> หญิง</label>
                </div>
            </fieldset>
            <div>
                <label for="color">สีที่ชอบ</label>
                <input id="color" name="color" type="color" value="#2f6f5e">
            </div>
            <fieldset>
                <legend>แนวหนังที่ชอบ (เลือกได้หลายแนว)</legend>
                <div class="choices">
                    <label><input type="checkbox" name="genres[]" value="action"> แอ็กชัน</label>
                    <label><input type="checkbox" name="genres[]" value="comedy"> ตลก</label>
                    <label><input type="checkbox" name="genres[]" value="horror"> สยองขวัญ</label>
                    <label><input type="checkbox" name="genres[]" value="romance"> โรแมนติก</label>
                    <label><input type="checkbox" name="genres[]" value="scifi"> ไซไฟ</label>
                    <label><input type="checkbox" name="genres[]" value="animation"> การ์ตูน</label>
                </div>
            </fieldset>
            <label class="consent">
                <input type="checkbox" name="consent" required>
                ยินยอมให้เก็บข้อมูลตามแบบฟอร์มนี้
            </label>
            <div class="actions">
                <button type="reset">รีเซ็ต</button>
                <button type="submit">ส่งข้อมูล</button>
            </div>
        </form>
    </main>
</body>
</html>
