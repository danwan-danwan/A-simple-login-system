<?php
$message = '';
$messageType = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'pdo_connect.php';

    $name = trim($_POST["name"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $passwd = trim($_POST["passwd"] ?? '');
    $repassword = trim($_POST["repassword"] ?? '');

    if (empty($name)) {
        $message = "用户名不能为空";
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "邮箱格式不正确！";
        $messageType = 'error';
    } elseif ($passwd !== $repassword) {
        $message = "两次输入的密码不一致！";
        $messageType = 'error';
    } elseif (strlen($passwd) < 6) {
        $message = "密码长度至少为6位";
        $messageType = 'error';
    } else {
        $passwordHash = password_hash($passwd, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        $stmt = $pdo->prepare($sql);

        $result = $stmt->execute([
                'name' => $name,
                'email' => $email,
                'password' => $passwordHash
        ]);

        if ($result) {
            $message = "注册成功！您的ID：" . $pdo->lastInsertId();
            $messageType = 'success';
        } else {
            $errorInfo = $stmt->errorInfo();
            $message = "注册失败：" . $errorInfo[2];
            $messageType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>注册</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* 动态星空背景 */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 15% 15%, rgba(78, 205, 196, 0.2), transparent 40%),
                radial-gradient(circle at 85% 85%, rgba(255, 107, 107, 0.2), transparent 40%),
                radial-gradient(circle at 50% 50%, rgba(69, 183, 209, 0.15), transparent 50%);
            animation: cosmicPulse 15s ease infinite;
            z-index: 0;
        }

        @keyframes cosmicPulse {
            0%, 100% { transform: scale(1) rotate(0deg); opacity: 1; }
            50% { transform: scale(1.15) rotate(3deg); opacity: 0.8; }
        }

        /* 闪烁星星效果 */
        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(1px 1px at 10% 10%, rgba(255,255,255,0.9), transparent),
                radial-gradient(1.5px 1.5px at 20% 30%, rgba(255,255,255,0.7), transparent),
                radial-gradient(1px 1px at 30% 20%, rgba(255,255,255,0.8), transparent),
                radial-gradient(2px 2px at 40% 60%, rgba(255,255,255,0.6), transparent),
                radial-gradient(1px 1px at 50% 40%, rgba(255,255,255,0.9), transparent),
                radial-gradient(1.5px 1.5px at 60% 80%, rgba(255,255,255,0.7), transparent),
                radial-gradient(1px 1px at 70% 50%, rgba(255,255,255,0.8), transparent),
                radial-gradient(2px 2px at 80% 70%, rgba(255,255,255,0.6), transparent),
                radial-gradient(1px 1px at 90% 90%, rgba(255,255,255,0.9), transparent),
                radial-gradient(1.5px 1.5px at 95% 15%, rgba(255,255,255,0.7), transparent);
            background-repeat: repeat;
            background-size: 500px 500px;
            animation: starTwinkle 8s ease-in-out infinite;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes starTwinkle {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .auth-container {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 
                0 12px 40px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.15),
                0 0 80px rgba(69, 183, 209, 0.2);
            padding: 50px 45px;
            width: 100%;
            max-width: 440px;
            animation: fadeInRotate 0.9s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            z-index: 1;
        }

        .auth-container::before {
            content: '';
            position: absolute;
            top: -3px;
            left: -3px;
            right: -3px;
            bottom: -3px;
            background: linear-gradient(45deg, 
                #4ecdc4, #44a08d, #093028, #237a57, #4ecdc4);
            background-size: 300% 300%;
            border-radius: 30px;
            z-index: -1;
            animation: gradientFlow 8s ease infinite;
            opacity: 0.6;
        }

        @keyframes gradientFlow {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes fadeInRotate {
            from { 
                opacity: 0; 
                transform: translateY(-40px) rotateX(10deg);
            }
            to { 
                opacity: 1; 
                transform: translateY(0) rotateX(0);
            }
        }

        h2 {
            text-align: center;
            color: #fff;
            margin-bottom: 35px;
            font-size: 32px;
            font-weight: 700;
            text-shadow: 
                0 0 15px rgba(78, 205, 196, 0.6),
                0 0 30px rgba(69, 183, 209, 0.8),
                0 0 45px rgba(69, 183, 209, 0.4);
            letter-spacing: 3px;
            animation: titlePulse 3s ease-in-out infinite;
        }

        @keyframes titlePulse {
            0%, 100% {
                text-shadow: 
                    0 0 15px rgba(78, 205, 196, 0.6),
                    0 0 30px rgba(69, 183, 209, 0.8),
                    0 0 45px rgba(69, 183, 209, 0.4);
            }
            50% {
                text-shadow: 
                    0 0 25px rgba(78, 205, 196, 0.9),
                    0 0 40px rgba(69, 183, 209, 1),
                    0 0 60px rgba(69, 183, 209, 0.6),
                    0 0 80px rgba(69, 183, 209, 0.4);
            }
        }

        .error-message {
            background: rgba(255, 82, 82, 0.15);
            backdrop-filter: blur(10px);
            color: #ff6b6b;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border-left: 4px solid #ff6b6b;
            animation: shake 0.6s cubic-bezier(0.36, 0.07, 0.19, 0.97);
            box-shadow: 0 4px 20px rgba(255, 82, 82, 0.25);
        }

        .success-message {
            background: rgba(78, 205, 196, 0.15);
            backdrop-filter: blur(10px);
            color: #4ecdc4;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border-left: 4px solid #4ecdc4;
            animation: successSlide 0.6s ease-out;
            box-shadow: 0 4px 20px rgba(78, 205, 196, 0.25);
        }

        @keyframes successSlide {
            from { 
                opacity: 0; 
                transform: translateX(-20px);
            }
            to { 
                opacity: 1; 
                transform: translateX(0);
            }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-10px); }
            20%, 40%, 60%, 80% { transform: translateX(10px); }
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.08);
            border: 2px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            font-size: 16px;
            color: #fff;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
        }

        input[type="text"]::placeholder,
        input[type="email"]::placeholder,
        input[type="password"]::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(78, 205, 196, 0.8);
            box-shadow: 
                0 0 0 4px rgba(78, 205, 196, 0.15),
                0 0 25px rgba(78, 205, 196, 0.3),
                inset 0 0 25px rgba(78, 205, 196, 0.05);
            transform: translateY(-2px);
        }

        button[type="submit"] {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 50%, #093028 100%);
            background-size: 200% 200%;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            margin-top: 12px;
            position: relative;
            overflow: hidden;
            letter-spacing: 1px;
            box-shadow: 0 10px 30px rgba(78, 205, 196, 0.3);
        }

        button[type="submit"]::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.6s;
        }

        button[type="submit"]:hover {
            transform: translateY(-4px) scale(1.03);
            box-shadow: 
                0 18px 40px rgba(78, 205, 196, 0.4),
                0 0 40px rgba(78, 205, 196, 0.5);
            background-position: 100% 0;
        }

        button[type="submit"]:hover::before {
            left: 100%;
        }

        button[type="submit"]:active {
            transform: translateY(-1px) scale(0.98);
        }

        .links {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            font-size: 14px;
        }

        .links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            padding-bottom: 2px;
        }

        .links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #4ecdc4, #44a08d);
            transition: width 0.3s ease;
        }

        .links a:hover {
            color: #4ecdc4;
            text-shadow: 0 0 15px rgba(78, 205, 196, 0.8);
        }

        .links a:hover::after {
            width: 100%;
        }

        @media (max-width: 480px) {
            .auth-container {
                padding: 35px 25px;
            }
            h2 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
<div class="auth-container">
    <h2>账号注册</h2>

    <?php if ($messageType === 'error'): ?>
        <div class="error-message"><?php echo $message; ?></div>
    <?php elseif ($messageType === 'success'): ?>
        <div class="success-message"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" id="fegFORM">
        <div class="form-group">
            <label for="name">用户名</label>
            <input type="text" placeholder="请设置用户名" name="name" id="name" required>
        </div>

        <div class="form-group">
            <label for="email">邮箱</label>
            <input type="email" placeholder="请输入邮箱" name="email" id="email" required>
        </div>

        <div class="form-group">
            <label for="passwd">密码</label>
            <input type="password" placeholder="请设置密码" name="passwd" id="passwd" required>
        </div>

        <div class="form-group">
            <label for="repassword">确认密码</label>
            <input type="password" placeholder="再次输入密码" name="repassword" id="repassword" required>
        </div>

        <button type="submit" id="regBtn">注册</button>
    </form>

    <div class="links">
        <a href="login.php">已有账号？返回登录</a>
    </div>
</div>
</body>
</html>