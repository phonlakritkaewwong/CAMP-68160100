<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>แบบฟอร์มสอบถาม</title>
    <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">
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
