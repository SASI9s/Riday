<?php
session_start();
include("Datb.php"); 

$error_user = "";
$error_driver = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$parent_name = $_POST['parent_name'];
$username = $_POST['username'];
$phone = $_POST['phone'];
$district = $_POST['district'];
$driver_username = $_POST['driver_username'];
$password = $_POST['password'];

$check_user = mysqli_query($conn, "SELECT * FROM parents WHERE username='$username'");
if (mysqli_num_rows($check_user) > 0) {
 $error_user = "اسم المستخدم مستخدم من قبل";
}

$check_driver = mysqli_query($conn, "SELECT * FROM driver WHERE driver_username='$driver_username'");
if (mysqli_num_rows($check_driver) == 0) {
$error_driver = "هذا المستخدم غير موجود";
}

if (!$error_user && !$error_driver) {

$sql = "INSERT INTO parents (parent_name, username, phone, district, driver_username, password)
  VALUES ('$parent_name', '$username', '$phone', '$district', '$driver_username', '$password')";
if (mysqli_query($conn, $sql)) {
$parent_id = mysqli_insert_id($conn);
if (!empty($_POST['students'])) {
foreach ($_POST['students'] as $student_name) {
if (!empty($student_name)) {
mysqli_query($conn, "INSERT INTO students (parent_id, student_name)
VALUES ('$parent_id', '$student_name')");
}
}
  }
$_SESSION['parent_id'] = $parent_id;
$_SESSION['parent_name'] = $parent_name;
header("Location: Login.php");
exit();
} else {
echo "خطأ: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد</title>
    <link rel="stylesheet" href="parent.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="card">
    <h1>إنشاء حساب جديد</h1>

    <div class="user-type">
        <button type="button" onclick="window.location.href='driverLogIn.php'" class="driver"> سائق
            <img src="images/driver.png" alt="سائق">
        </button>

        <button type="button" class="parent active"> ولي الامر 
            <img src="images/parents.png" alt="ولي الامر">
        </button>
    </div>
    <form method="POST" action="">

        <div class="input-box">
            <i class="fa-solid fa-user-tie"></i>
            <input type="text" name="parent_name" placeholder="اسم ولي الامر" required>
        </div>
        <div class="input-box">
            <p style="color:red; font-size:14px; margin-top:5px;">
            <?php echo $error_user; ?>
        </p>

            <i class="fa-solid fa-circle-user"></i>
            <input type="text" name="username" placeholder="اسم المستخدم" required>
        </div>

        <div class="input-box">
            <i class="fa-solid fa-children"></i>
            <select id="studentsNum" name="students_Num" required>
                <option value="">عدد الأبناء</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
        </div>

        <div id="studentsNames"></div>

        <div class="input-box">
            <i class="fa-solid fa-phone"></i>
            <input type="text" name="phone" placeholder="رقم الجوال" required>
        </div>

        <div class="input-box">
            <i class="fa-solid fa-location-dot"></i>
            <input type="text" name="district" placeholder="اسم الحي" required>
        </div>

        <div class="input-box">
             <p style="color:red; font-size:14px; margin-top:5px;">
            <?php echo $error_driver; ?>
        </p>
            <i class="fa-solid fa-id-card"></i>
            <input type="text" name="driver_username" placeholder="اسم المستخدم (السائق)" required>
        </div>

        <div class="input-box">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" placeholder="كلمة المرور" required>
        </div>

        <button type="submit" class="create-btn">إنشاء حساب</button>

    </form>
</div>

<script>

window.onload = function() {

    const select = document.getElementById("studentsNum");
    const container = document.getElementById("studentsNames");
    select.addEventListener("change", function() {
        container.innerHTML = "";

        if (this.value === "") return;
        for (let i = 1; i <= parseInt(this.value); i++) {

            const box = document.createElement("div");
            box.className = "input-box";
            box.innerHTML = `
                <i class="fa-solid fa-child"></i>
                <input type="text" name="students[]" placeholder="${i}  اسم الطالب الثلاثي " required>
            `;
            container.appendChild(box);
        }
    });

}
</script>

</body>
</html>
