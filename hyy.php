<?php
session_start();
require_once "pdo_connect.php";
require("fengzhuang.php");

if (empty($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION["username"];
$is_admin = isset($_SESSION["admin"]) && $_SESSION["admin"] == 1;
$stmt = $pdo->prepare("SELECT * FROM users WHERE name = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['old_passwd'])) {
    $old_passwd = trim($_POST['old_passwd']);
    $new_passwd = trim($_POST['new_passwd']);
    $confirm_passwd = trim($_POST['confirm_passwd']);

    if (!password_verify($old_passwd, $user['password'])) {
        $msg = "旧密码错误！";
    } elseif ($new_passwd !== $confirm_passwd) {
        $msg = "两次新密码不一致！";
    } elseif (strlen($new_passwd) < 6) {
        $msg = "密码长度不能少于6位！";
    } elseif (!preg_match('/[A-Za-z]/', $new_passwd) || !preg_match('/[0-9]/', $new_passwd)) {
        $msg = "密码必须包含字母和数字！";
    } else {
        $new_hash = password_hash($new_passwd, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password = ? WHERE name = ?")->execute([$new_hash, $username]);
        $msg = "密码修改成功！2秒后跳转到登录页";
        session_destroy();
        header("Refresh:2; url=login.php");
    }
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>会员中心</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #1e3c72 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* 波浪背景动画 */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(ellipse at 20% 30%, rgba(100, 181, 246, 0.15), transparent 50%),
                radial-gradient(ellipse at 80% 70%, rgba(33, 150, 243, 0.15), transparent 50%),
                radial-gradient(ellipse at 50% 50%, rgba(144, 202, 249, 0.1), transparent 50%);
            animation: waveMove 15s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes waveMove {
            0%, 100% { transform: scale(1) translate(0, 0); }
            25% { transform: scale(1.05) translate(10px, -10px); }
            50% { transform: scale(1.1) translate(0, 10px); }
            75% { transform: scale(1.05) translate(-10px, -10px); }
        }

        /* 浮动气泡 */
        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(255, 255, 255, 0.1), transparent 20%),
                radial-gradient(circle at 30% 60%, rgba(255, 255, 255, 0.08), transparent 25%),
                radial-gradient(circle at 50% 30%, rgba(255, 255, 255, 0.12), transparent 30%),
                radial-gradient(circle at 70% 80%, rgba(255, 255, 255, 0.1), transparent 20%),
                radial-gradient(circle at 90% 40%, rgba(255, 255, 255, 0.08), transparent 25%);
            animation: bubbleFloat 20s ease-in-out infinite;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes bubbleFloat {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-30px) scale(1.1); }
        }

        .member-container {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 
                0 15px 50px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.2),
                0 0 80px rgba(33, 150, 243, 0.2);
            padding: 50px 45px;
            width: 100%;
            max-width: 520px;
            animation: containerSlideIn 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            z-index: 1;
        }

        .member-container::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, 
                #64b5f6, #42a5f5, #1e88e5, #1976d2, #64b5f6);
            background-size: 300% 300%;
            border-radius: 26px;
            z-index: -1;
            animation: borderFlow 8s ease infinite;
            opacity: 0.6;
        }

        @keyframes borderFlow {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes containerSlideIn {
            from { 
                opacity: 0; 
                transform: translateY(-40px) scale(0.95);
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1);
            }
        }

        h1 {
            text-align: center;
            color: #fff;
            margin-bottom: 30px;
            font-size: 30px;
            font-weight: 700;
            text-shadow: 
                0 0 15px rgba(100, 181, 246, 0.6),
                0 0 30px rgba(33, 150, 243, 0.8),
                0 0 45px rgba(33, 150, 243, 0.4);
            letter-spacing: 2px;
            animation: titleWave 3s ease-in-out infinite;
        }

        @keyframes titleWave {
            0%, 100% {
                text-shadow: 
                    0 0 15px rgba(100, 181, 246, 0.6),
                    0 0 30px rgba(33, 150, 243, 0.8),
                    0 0 45px rgba(33, 150, 243, 0.4);
            }
            50% {
                text-shadow: 
                    0 0 25px rgba(100, 181, 246, 0.9),
                    0 0 40px rgba(33, 150, 243, 1),
                    0 0 60px rgba(33, 150, 243, 0.6),
                    0 0 80px rgba(33, 150, 243, 0.4);
            }
        }

        .error-message {
            background: rgba(244, 67, 54, 0.15);
            backdrop-filter: blur(10px);
            color: #ff6b6b;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border-left: 4px solid #f44336;
            animation: shake 0.6s cubic-bezier(0.36, 0.07, 0.19, 0.97);
            box-shadow: 0 5px 20px rgba(244, 67, 54, 0.25);
        }

        .success-message {
            background: rgba(76, 175, 80, 0.15);
            backdrop-filter: blur(10px);
            color: #4caf50;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border-left: 4px solid #4caf50;
            animation: successSlide 0.6s ease-out;
            box-shadow: 0 5px 20px rgba(76, 175, 80, 0.25);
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

        .nav-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 35px;
            justify-content: center;
        }

        .btn {
            display: inline-block;
            padding: 14px 28px;
            background: linear-gradient(135deg, rgba(100, 181, 246, 0.3), rgba(33, 150, 243, 0.3));
            color: #fff;
            border: 1px solid rgba(100, 181, 246, 0.5);
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            position: relative;
            overflow: hidden;
            letter-spacing: 1px;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.6s;
        }

        .btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 
                0 12px 35px rgba(33, 150, 243, 0.4),
                0 0 25px rgba(100, 181, 246, 0.5);
            background: linear-gradient(135deg, rgba(100, 181, 246, 0.4), rgba(33, 150, 243, 0.4));
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:active {
            transform: translateY(-1px) scale(1.02);
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.3);
        }

        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 12px 35px rgba(255, 255, 255, 0.2);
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

        input[type="password"] {
            width: 100%;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(100, 181, 246, 0.3);
            border-radius: 12px;
            font-size: 16px;
            color: #fff;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
        }

        input[type="password"]::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        input[type="password"]:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(100, 181, 246, 0.8);
            box-shadow: 
                0 0 0 4px rgba(100, 181, 246, 0.15),
                0 0 25px rgba(100, 181, 246, 0.3);
            transform: translateY(-2px);
        }

        button[type="submit"] {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #64b5f6 0%, #1e88e5 50%, #1976d2 100%);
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
            box-shadow: 0 10px 30px rgba(33, 150, 243, 0.3);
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
                0 18px 45px rgba(33, 150, 243, 0.4),
                0 0 35px rgba(100, 181, 246, 0.5);
            background-position: 100% 0;
        }

        button[type="submit"]:hover::before {
            left: 100%;
        }

        button[type="submit"]:active {
            transform: translateY(-1px) scale(0.98);
        }

        hr {
            border: none;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            margin: 30px 0;
        }

        @media (max-width: 480px) {
            .member-container {
                padding: 35px 25px;
            }
            .nav-buttons {
                flex-direction: column;
                align-items: stretch;
            }
            h1 {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>
<div class="member-container">
    <h1>欢迎你，<?php echo htmlspecialchars($user['name']); ?></h1>

    <?php if ($msg): ?>
        <?php if (strpos($msg, '成功') !== false): ?>
            <div class="success-message"><?php echo $msg; ?></div>
        <?php else: ?>
            <div class="error-message"><?php echo $msg; ?></div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="nav-buttons">
        <a href="msg_board.php" class="btn">进入留言板</a>
        <?php if (isset($_SESSION["admin"]) && $_SESSION["admin"] == '1'): ?>
            <a href="admin.php" class="btn">管理后台</a>
        <?php endif; ?>
        <a href="logout.php" class="btn btn-logout">退出登录</a>
    </div>

    <hr>

    <form method="post">
        <div class="form-group">
            <label>旧密码</label>
            <input type="password" name="old_passwd" placeholder="请输入旧密码" required>
        </div>
        <div class="form-group">
            <label>新密码</label>
            <input type="password" name="new_passwd" placeholder="6位以上，必须含字母+数字" required>
        </div>
        <div class="form-group">
            <label>确认新密码</label>
            <input type="password" name="confirm_passwd" placeholder="再次输入新密码" required>
        </div>
        <button type="submit">修改密码</button>
    </form>
</div>
</body>
</html>