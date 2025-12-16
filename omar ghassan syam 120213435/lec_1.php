<?PHP

$ciphering = "AES-256-CBC";
$encryption_key = openssl_random_pseudo_bytes(32);
$iv_length = openssl_cipher_iv_length($ciphering);
$iv = openssl_random_pseudo_bytes($iv_length);
$inputText = "";
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputText = $_POST['text_input'] ?? '';

    if (isset($_POST['encrypt_btn'])) {
        $encrypted = openssl_encrypt($inputText, $ciphering, $encryption_key, 0, $iv);
        $result = $encrypted; 

    } elseif (isset($_POST['decrypt_btn'])) {
        $decrypted = openssl_decrypt($inputText, $ciphering, $encryption_key, 0, $iv);
        $result = $decrypted;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تشفير وفك تشفير البيانات</title>
    <style>
        body {background-color: rgba(69, 219, 239, 1); padding: 50px; }
        h2 { text-align: center; color: rgba(0, 0, 0, 1); }
        label { font-weight: bold; margin-top: 10px; display: block; }
        textarea { width: 100%; height: 100px; padding: 10px; margin-top: 5px; border: 1px solid rgb(230, 107, 40); border-radius: 4px;}
        .buttons { margin-top: 20px; text-align: center; }
        input[type="submit"] { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; margin: 0 10px; color: white; }
        .btn-encrypt { background-color: rgba(0, 29, 175, 1); }
        .btn-decrypt { background-color: rgba(255, 63, 63, 1); }
        .result-box { margin-top: 20px; padding: 15px; background:rgba(255, 255, 255, 1); border-radius: 4px; border: 1px solid rgb(150, 100, 200);word-wrap: break-word; }
    </style>
</head>
<body>
<div class="container">
    <h2> تشفير البيانات </h2>
    
    <form method="post" action="">
        <textarea name="text_input" id="text_input" placeholder=" ادخل النص الذي تريد تشفيره هنا"><?php echo htmlspecialchars($inputText); ?></textarea>
        
        <div class="buttons">
            <input type="submit" name="encrypt_btn" value="تشفير" class="btn-encrypt">
            
            <input type="submit" name="decrypt_btn" value="فك تشفير" class="btn-decrypt">
        </div>
    </form>

    <?php if ($result): ?>
        <div class="result-box">
            <strong>النتيجة:</strong><br>
            <?php echo htmlspecialchars($result); ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
