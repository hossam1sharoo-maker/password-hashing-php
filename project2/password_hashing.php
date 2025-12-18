<?php
session_start();

// عملت متغير عشان احفظ كلمة المرور الي بدخلها المستخدم
$password = "";
//عملت المتغير هاد عشان احفظ التجزئة 
$hashed_password = "";
// متغير لعرض النتيجة اما صح او غلط
$result = "";

// دالةعشان اجزىء كلمة المرور
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// دالة مشان تشوف  اذا كلمة المرور الي انا دخلتها متطابقة للتجزئة 
function verify_password($password, $hash) {
    //اذا لا false واذا اهه ترجع true
    return password_verify($password, $hash);
}

//  ال post عشان تحققلي اذا الفورم انبعت ولا لا 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // زر التجزئة
    if (isset($_POST['hash'])) {
        //هان بدي اخود كلمة المرور من حقل الادخال 
        $password = $_POST['password'];
        // ال session بتخزن كلمة المرور الاصلية  
        $_SESSION['original_password'] = $password;
        // عملت تجزئة لكلمة المرور 
        $hashed_password = hash_password($password);
        $_SESSION['hashed_password'] = $hashed_password;
    }

    // زر التحقق
    if (isset($_POST['verify'])) {
        // المستخدم يدخل التجزئة في نفس الحقل
        $entered_hash = $_POST['password'];

        if (
            isset($_SESSION['original_password']) &&
            verify_password($_SESSION['original_password'], $entered_hash)
        ) {
            $result = "  كلمة المرور الأصلية هي: <b>" . $_SESSION['original_password'] . "</b>";
        } else {
            $result = " التجزئة غير مطابقة";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>PHP Password Hashing - Assignment 2</title>

<style>
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, sans-serif;
}

body {
    margin: 0;
    height: 100vh;
    background: linear-gradient(135deg, #4b4a4c48, #5c565cff);
    display: flex;
    justify-content: center;
    align-items: center;
}

.box {
    background: #ffffff;
    padding: 35px 30px;
    width: 430px;
    border-radius: 16px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.25);
    text-align: center;
    animation: fadeIn 0.8s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

h2 {
    margin-bottom: 25px;
    color: #110f11ff;
    font-size: 22px;
}

input[type="text"] {
    width: 100%;
    padding: 14px;
    margin-bottom: 15px;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 15px;
    outline: none;
    transition: 0.3s;
}

input[type="text"]:focus {
    border-color: #2622267e;
    box-shadow: 0 0 6px rgba(28, 26, 28, 0.3);
}

.buttons {
    display: flex;
    justify-content: space-between;
}

button {
    width: 48%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button[name="hash"] {
    background: #110f11ff;
    color: #fff;
}

button[name="verify"] {
    background: #110f11ff;
    color: #fff;
}

button:hover {
    transform: translateY(-2px);
    opacity: 0.9;
}

.result {
    margin-top: 18px;
    padding: 14px;
    border-radius: 10px;
    background: #f5f5f5;
    font-size: 14px;
    word-break: break-all;
    border-left: 5px solid #110f11ff;
    text-align: left;
}
</style>
</head>

<body>

<div class="box">
    <h2>PHP Password Hashing</h2>

    <form method="post">

        <input type="text" name="password"
               placeholder="ادخل كلمة المرور أو التجزئة"
               value="<?php echo htmlspecialchars($password); ?>"
               required>

        <div class="buttons">
            <button type="submit" name="hash">تجزئة</button>
            <button type="submit" name="verify">تحقق</button>
        </div>

    </form>

    <?php if (!empty($hashed_password)) : ?>
        <div class="result">
            <b> التجزئة:</b><br>
            <?php echo $hashed_password; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($result)) : ?>
        <div class="result">
            <?php echo $result; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
