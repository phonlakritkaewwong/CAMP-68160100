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
    </style>
</head>
<body>
    <main class="card">
        <h1>แบบฟอร์มสอบถาม</h1>
        <p class="lead">กรอกข้อมูลด้านล่าง แล้วเราจะติดต่อกลับ</p>

        <form method="get" action="/">
            <div>
                <label for="name">ชื่อ-นามสกุล</label>
                <input id="name" name="name" type="text" placeholder="เช่น สมชาย ใจดี" required>
            </div>
            <div>
                <label for="email">อีเมล</label>
                <input id="email" name="email" type="email" placeholder="you@example.com" required>
            </div>
            <div>
                <label for="topic">หัวข้อ</label>
                <select id="topic" name="topic">
                    <option>สอบถามทั่วไป</option>
                    <option>สอบถามเรื่องงาน</option>
                    <option>แจ้งปัญหา</option>
                </select>
            </div>
            <div>
                <label for="message">ข้อความ</label>
                <textarea id="message" name="message" placeholder="พิมพ์คำถามของคุณ" required></textarea>
            </div>
            <button type="submit">ส่งคำถาม</button>
        </form>
    </main>
</body>
</html>
