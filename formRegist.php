<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก - ระบบจัดการพนักงาน</title>
    <style>
        /* ตั้งค่าพื้นฐานและ Font */
        @import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;700&display=swap');

        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* กล่องฟอร์ม */
        .form-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 24px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-size: 14px;
            font-weight: bold;
        }

        /* ช่องกรอกข้อมูล */
        input[type="text"],
        input[type="password"],
        input[type="email"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        input:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 8px rgba(76, 175, 80, 0.2);
            outline: none;
        }

        /* ปุ่มกด */
        .btn-submit {
            width: 100%;
            background-color: #4CAF50;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .btn-submit:hover {
            background-color: #45a049;
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #888;
            font-size: 13px;
        }

        .btn-back:hover {
            color: #333;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>ลงทะเบียนสมาชิกใหม่</h2>
    
    <form action="add_mem.php" method="POST">
        <label>ชื่อ-นามสกุล</label>
        <input type="text" name="mem_name" placeholder="ภาษาไทยหรืออังกฤษ" required>

        <label>ชื่อผู้ใช้งาน (Username)</label>
        <input type="text" name="mem_username" placeholder="ใช้สำหรับเข้าสู่ระบบ" required>

        <label>รหัสผ่าน (Password)</label>
        <input type="password" name="mem_password" placeholder="อย่างน้อย 6 ตัวอักษร" required>

        <label>อีเมลติดต่อ</label>
        <input type="email" name="mem_email" placeholder="example@gmail.com" required>

        <button type="submit" name="submit" class="btn-submit">ลงทะเบียนสมาชิก</button>
        
        <a href="showMem.php" class="btn-back">กลับหน้าจัดการสมาชิก</a>
    </form>
</div>

</body>
</html>