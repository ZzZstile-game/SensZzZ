<?php
// گرفتن اطلاعات فرم
$name = $_POST['name'];
$phone = $_POST['phone'];

// تنظیمات ایمیل
$to = "amirali6281387@gmail.com"; // ایمیل مقصد
$subject = "📥 سفارش سنسی جدید از سایت";
$message = "نام کاربر: $name\nشماره تماس: $phone";
$headers = "From: noreply@zzzstile.ir";

// ارسال ایمیل
mail($to, $subject, $message, $headers);

// انتقال به صفحه پرداخت
header("Location: https://daramet.com/ZzZstile");
exit;
?>