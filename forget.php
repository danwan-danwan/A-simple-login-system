<?php
require_once("pdo_connect.php");
$msg = "";
$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $new_pwd = trim($_POST["new_pwd"] ?? '');
    $stmt = $pdo->prepare("SELECT * FROM users WHERE name = ? AND email = ?");
    $stmt->execute([$username, $email]);
    $user = $stmt->fetch();

    if (!$user) {
        $msg = "用户名与邮箱不匹配，请检查输入！";
        $status = "error";
    } else {
        if (strlen($new_pwd) < 6) {
            $msg = "密码长度不能少于6位！";
            $status = "error";
        } elseif (!preg_match('/[A-Za-z]/', $new_pwd) || !preg_match('/[0-9]/', $new_pwd)) {
            $msg = "密码需同时包含字母和数字！";
            $status = "error";
        } else {
            $pwd_hash = password_hash($new_pwd, PASSWORD_DEFAULT);
            $update = $pdo->prepare("UPDATE users SET password = ? WHERE name = ? AND email = ?");
            $update->execute([$pwd_hash, $username, $email]);

            $msg = "密码重置成功！即将跳转登录页";
            $status = "success";
            header("Refresh:3; url=login.php");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>忘记密码</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #feada6 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* 柔和光晕背景 */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 25% 25%, rgba(255, 182, 193, 0.3), transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(255, 218, 185, 0.3), transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(255, 192, 203, 0.2), transparent 50%);
            animation: softPulse 15s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes softPulse {
            0%, 100% { transform: scale(1) rotate(0deg); opacity: 1; }
            50% { transform: scale(1.05) rotate(3deg); opacity: 0.9; }
        }

        /* 漂浮花瓣效果 */
        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 10% 15%, rgba(255, 255, 255, 0.15), transparent 20%),
                radial-gradient(circle at 25% 45%, rgba(255, 255, 255, 0.12), transparent 25%),
                radial-gradient(circle at 45% 25%, rgba(255, 255, 255, 0.18), transparent 30%),
                radial-gradient(circle at 65% 65%, rgba(255, 255, 255, 0.14), transparent 25%),
                radial-gradient(circle at 85% 35%, rgba(255, 255, 255, 0.16), transparent 20%);
            animation: petalFloat 25s ease-in-out infinite;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes petalFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(5deg); }
            66% { transform: translateY(10px) rotate(-5deg); }
        }

        .auth-container {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 
                0 20px 60px rgba(255, 182, 193, 0.3),
                inset 0 2px 0 rgba(255, 255, 255, 0.3),
                0 0 100px rgba(255, 192, 203, 0.2);
            padding: 50px 45px;
            width: 100%;
            max-width: 440px;
            animation: containerFloatIn 1s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            z-index: 1;
        }

        .auth-container::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, 
                #ffb6c1, #ffc0cb, #ff69b4, #ffb6c1);
            background-size: 200% 200%;
            border-radius: 30px;
            z-index: -1;
            animation: pinkGradient 8s ease infinite;
            opacity: 0.6;
        }

        @keyframes pinkGradient {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes containerFloatIn {
            from { 
                opacity: 0; 
                transform: translateY(-40px) scale(0.95);
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1);
            }
        }

        h2 {
            text-align: center;
            color: #fff;
            margin-bottom: 35px;
            font-size: 32px;
            font-weight: 700;
            text-shadow: 
                0 0 15px rgba(255, 182, 193, 0.6),
                0 0 30px rgba(255, 105, 180, 0.8),
                0 0 45px rgba(255, 105, 180, 0.4);
            letter-spacing: 2px;
            animation: titleBreath 3s ease-in-out infinite;
        }

        @keyframes titleBreath {
            0%, 100% {
                text-shadow: 
                    0 0 15px rgba(255, 182, 193, 0.6),
                    0 0 30px rgba(255, 105, 180, 0.8),
                    0 0 45px rgba(255, 105, 180, 0.4);
            }
            50% {
                text-shadow: 
                    0 0 25px rgba(255, 182, 193, 0.9),
                    0 0 40px rgba(255, 105, 180, 1),
                    0 0 60px rgba(255, 105, 180, 0.6),
                    0 0 80px rgba(255, 105, 180, 0.4);
            }
        }

        .error-message {
            background: rgba(255, 82, 82, 0.2);
            backdrop-filter: blur(10px);
            color: #ff6b6b;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border-left: 4px solid #ff5252;
            animation: shake 0.6s cubic-bezier(0.36, 0.07, 0.19, 0.97);
            box-shadow: 0 5px 20px rgba(255, 82, 82, 0.3);
        }

        .success-message {
            background: rgba(255, 182, 193, 0.2);
            backdrop-filter: blur(10px);
            color: #ff69b4;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border-left: 4px solid #ff69b4;
            animation: successSlide 0.6s ease-out;
            box-shadow: 0 5px 20px rgba(255, 182, 193, 0.3);
        }

        @keyframes successSlide {
            from { 
                opacity: 0; 
                transform: translateX(-25px);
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
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            font-size: 16px;
            color: #fff;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
        }

        input[type="text"]::placeholder,
        input[type="email"]::placeholder,
        input[type="password"]::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 182, 193, 0.8);
            box-shadow: 
                0 0 0 4px rgba(255, 182, 193, 0.2),
                0 0 25px rgba(255, 182, 193, 0.3);
            transform: translateY(-2px);
        }

        button[type="submit"] {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #ffb6c1 0%, #ff69b4 50%, #ffc0cb 100%);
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
            box-shadow: 0 10px 30px rgba(255, 105, 180, 0.3);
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
                0 18px 45px rgba(255, 105, 180, 0.4),
                0 0 35px rgba(255, 182, 193, 0.5);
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
            background: linear-gradient(90deg, #ffb6c1, #ff69b4);
            transition: width 0.3s ease;
        }

        .links a:hover {
            color: #fff;
            text-shadow: 0 0 15px rgba(255, 105, 180, 0.8);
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
    <h2>找回密码</h2>

    <?php if ($status === 'error'): ?>
        <div class="error-message"><?php echo htmlspecialchars($msg); ?></div>
    <?php elseif ($status === 'success'): ?>
        <div class="success-message"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label for="username">用户名</label>
            <input type="text" id="username" name="username" placeholder="请输入注册时的用户名" required>
        </div>
        <div class="form-group">
            <label for="email">绑定邮箱</label>
            <input type="email" id="email" name="email" placeholder="请输入注册时的邮箱" required>
        </div>
        <div class="form-group">
            <label for="new_pwd">新密码</label>
            <input type="password" id="new_pwd" name="new_pwd" placeholder="至少6位，包含字母和数字" required>
        </div>
        <button type="submit">重置密码</button>
    </form>

    <div class="links">
        <a href="login.php">返回登录</a>
    </div>
</div>
</body>
</html>