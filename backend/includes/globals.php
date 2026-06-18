<?php 
if (!defined('GLOBALS_LOADED')) {
    define('GLOBALS_LOADED', true);
    
    $where = "local";
    if($where == "local" ) {
        // Auto-detect local project folder (works for hasanayla, arevents_app, etc.)
        $projectDir = realpath(__DIR__ . '/../..');
        $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
        $relativePath = ($projectDir && $docRoot && strpos($projectDir, $docRoot) === 0)
            ? str_replace('\\', '/', substr($projectDir, strlen($docRoot)))
            : '/hasanayla';
        $localRoot = 'http://localhost' . $relativePath . '/';
        if (!defined("Root")) define("Root", $localRoot);
        if (!defined("PROJECT_ROOT")) define("PROJECT_ROOT", rtrim(str_replace('\\', '/', $projectDir), '/') . '/');
        if (!defined("server")) define("server","localhost");
        if (!defined("username")) define("username","root");
        if (!defined("password")) define("password", "");
        if (!defined("db_name")) define("db_name", "arevents_app");
    }
    else {
        if (!defined("Root")) define("Root", "http://fanyoun.leaders-pro.net/");
        if (!defined("PROJECT_ROOT")) define("PROJECT_ROOT", $_SERVER['DOCUMENT_ROOT'] . "/");
        if (!defined("server")) define("server","198.38.84.39");
        if (!defined("username")) define("username","leaders_fanyoun");
        if (!defined("password")) define("password", "aabbccdd_1234");
        if (!defined("db_name")) define("db_name", "leaders_fanyoun");
    }
    // IMG constant - dynamic based on environment
    // if($where == "local" ) {
        define('IMG', Root . 'backend/uploads/');
    // } else {
    //     define('IMG', Root . 'uploads/');
    // }

    // if (!defined('IMG')) define('IMG', 'https://arevents.mrballoon-jo.com/uploads/');
    
    if (!defined("SMTP_Host")) define("SMTP_Host", 'smtp.example.com');
    if (!defined("SMTP_Username")) define("SMTP_Username", 'username@example.com');
    if (!defined("SMTP_Password")) define("SMTP_Password", 'yourpassword');
    if (!defined("SMTP_From")) define("SMTP_From", 'username@example.com');

    // define("SMTP_Host", 'smtp.gmail.com');
    // define("SMTP_Username", 'aya.tweme96@gmail.com');
    // define("SMTP_Password", 'xbir qoxp bgxm pfyu');
    // define("SMTP_From", 'aya.tweme96@gmail.com');

    // UPLOAD should be a filesystem path, not a URL
    if (!defined("UPLOAD")) define("UPLOAD", PROJECT_ROOT . "backend/uploads/");
    if (!defined("IMAGES")) define("IMAGES", Root . "assets/images/");
    if (!defined("INCLUDES")) define("INCLUDES", Root . "backend/includes/");
    if (!defined("ACTIONS")) define("ACTIONS", Root . "backend/actions/");
    if (!defined("PDF")) define("PDF", Root . "pdf/");
    if (!defined("ASSETS")) define("ASSETS", Root . "assets/");
    if (!defined("COMPANIES")) define("COMPANIES", Root . "companies/");
    if (!defined("API_BASE")) define("API_BASE",Root . "backend/api/");

    if (!defined('PROJECT_NAME')) define ('PROJECT_NAME', 'arevents_app');
    if (!defined("from_mail")) define("from_mail","info@blueboxjo.net");
    if (!defined('company_Name')) define ('company_Name', 'arevents_app');
    if (!defined('Email_Address')) define ('Email_Address', '');
    if (!defined('Phone')) define ('Phone', '');
    if (!defined('header')) define ('header', 'Logo.png');
    if (!defined('LogoSmall')) define ('LogoSmall', 'LogoSmall.png');
    if (!defined('default_img')) define('default_img','user.png');

    if (!defined("general_error")) define("general_error","حدث خطأ لأسباب غير معروفة ، يرجى المحاولة مرة أخرى بعد 5 دقائق.");
    if (!defined("no_user")) define("no_user"," البريد الالكتروني أو كلمة المرور غير موجودة في النظام");
    if (!defined("exist_user")) define("exist_user","اسم المستخدم او البريد الاكتروني مستخدم من قبل");
    if (!defined("exist_phone")) define("exist_phone","رقم الهاتف مستخدم من قيل مستخدم اخر");
    if (!defined("exist_email")) define("exist_email","البريد الالكتروني مستخدم من قبل مستخدم أخر");
    if (!defined("exist_car")) define("exist_car","رقم المركبة مستخدم من قبل");
    if (!defined("exist_name")) define("exist_name"," الاسم مستخدم من قبل ");
    if (!defined("exist_field")) define("exist_field"," محتوى الحقل مستخدم من قبل  ");
    if (!defined("check_form")) define("check_form"," يرجى التحقق من ان رقم المركبة تابع للسائق   ");
    if (!defined("exist_ssid")) define("exist_ssid","الرقم الوطني مستخدم من قبل ");
    if (!defined("no_email_user")) define("no_email_user","البريد الالكتروني غير مستخدم في النظام" );
    if (!defined("email_send_fail")) define("email_send_fail", "فشل في إرسال البريد الإلكتروني. الرجاء المحاولة لاحقاً.");

    if (!defined("yes_email_user")) define("yes_email_user","تم إرسال كلمة السر الجديدة الى البريد الالكتروني الخاص بك" );
    if (!defined("send_email")) define("send_email", "تم ارسال الرسالة  الالكترونية");
    if (!defined("success_user")) define("success_user","تم إضافة المستخدم بنجاح");
    if (!defined("success_add")) define("success_add","تم الاضافة بنجاح");
    if (!defined("success_edit")) define("success_edit","تم التعديل بنجاح");
    if (!defined("success_delete")) define("success_delete","تم الحذف بنجاح");
    if (!defined("passwords_not_match")) define("passwords_not_match"," كلمتا السر غير متطابقتان ");
    if (!defined("wrong_password")) define("wrong_password","كلمة السر الحالية غير صحيحة");
    if (!defined("deactivate")) define("deactivate","تم ايقاف الحساب الخاص بك");
    
    if (function_exists('date_default_timezone_set')) {
        date_default_timezone_set('Asia/Amman');
    }
}