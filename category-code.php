<?php
session_start();

$error = '';

if(isset($_POST['code'])){

    if($_POST['code'] == '12345'){

        $_SESSION['deals_access'] = true;

        header("Location: shop-fullwidth.php?id=115");
        exit;
    }

    $error = 'الكود غير صحيح';
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>الصفقات </title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    margin:0;
    background:#f5f5f5;
    font-family:tahoma;
}

.code-page{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.code-box{
    width:420px;
    background:#fff;
    padding:40px;
    border-radius:20px;
    box-shadow:0 10px 40px rgba(0,0,0,.15);
    text-align:center;
}

.code-icon{
    width:80px;
    height:80px;
    background:#efff00;
    color:#fff;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:auto;
    font-size:35px;
}

.code-title{
    margin-top:20px;
    font-size:24px;
    font-weight:bold;
}

.code-text{
    color:#666;
    margin-top:10px;
    margin-bottom:25px;
}

.code-input{
    width:100%;
    height:55px;
    border:1px solid #ddd;
    border-radius:12px;
    text-align:center;
    font-size:22px;
}

.code-btn{
    width:100%;
    height:55px;
    margin-top:15px;
    border:none;
    background:#efff00;
    color:#000;
    border-radius:12px;
    font-size:18px;
    cursor:pointer;
}

.code-btn:hover{
    background:#064940;
}

.error{
    color:red;
    margin-top:15px;
}

</style>
</head>
<body>

<div class="code-page">

    <div class="code-box">

        <div class="code-icon">
            <i class="fa fa-lock"></i>
        </div>

        <div class="code-title">
            الصفقات 
        </div>

        <div class="code-text">
            أدخل رمز الدخول لعرض المنتجات الخاصة
        </div>

        <form method="post">

            <input
                type="password"
                name="code"
                class="code-input"
                placeholder="أدخل الكود">

            <button type="submit" class="code-btn">
                دخول
            </button>

        </form>

        <?php if($error){ ?>
            <div class="error">
                <?php echo $error; ?>
            </div>
        <?php } ?>

    </div>

</div>

</body>
</html>