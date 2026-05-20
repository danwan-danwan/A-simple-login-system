<?php
session_start();
require_once "pdo_connect.php";
require("fengzhuang.php");

if (!isset($_SESSION["admin"]) || $_SESSION["admin"] != 1) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: admin.php");
    exit;
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'];
    $pdo->prepare("UPDATE users SET role = ? WHERE id = ?")->execute([$role, $id]);
    $msg = "权限修改成功！";
    $stmt->execute([$id]);
    $user = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>修改用户权限</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 50%, #ff9a9e 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* 温暖渐变背景 */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 30% 30%, rgba(255, 236, 210, 0.3), transparent 50%),
                radial-gradient(circle at 70% 70%, rgba(252, 182, 159, 0.3), transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(255, 154, 158, 0.2), transparent 50%);
            animation: warmPulse 15s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes warmPulse {
            0%, 100% { transform: scale(1) rotate(0deg); opacity: 1; }
            50% { transform: scale(1.08) rotate(2deg); opacity: 0.9; }
        }

        /* 柔和光点 */
        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 15% 20%, rgba(255, 255, 255, 0.2), transparent 25%),
                radial-gradient(circle at 35% 50%, rgba(255, 255, 255, 0.15), transparent 30%),
                radial-gradient(circle at 55% 30%, rgba(255, 255, 255, 0.18), transparent 25%),
                radial-gradient(circle at 75% 70%, rgba(255, 255, 255, 0.2), transparent 30%),
                radial-gradient(circle at 90% 40%, rgba(255, 255, 255, 0.15), transparent 25%);
            animation: sparkleFloat 20s ease-in-out infinite;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes sparkleFloat {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-15px) scale(1.05); }
        }

        .auth-container {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 
                0 20px 60px rgba(252, 182, 159, 0.3),
                inset 0 2px 0 rgba(255, 255, 255, 0.3),
                0 0 100px rgba(255, 154, 158, 0.2);
            padding: 50px 45px;
            width: 100%;
            max-width: 440px;
            animation: containerZoomIn 1s cubic-bezier(0.34, 1.56, 0.64, 1);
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
                #ffecd2, #fcb69f, #ff9a9e, #fecfef, #ffecd2);
            background-size: 300% 300%;
            border-radius: 30px;
            z-index: -1;
            animation: warmGradient 8s ease infinite;
            opacity: 0.6;
        }

        @keyframes warmGradient {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes containerZoomIn {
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
            margin-bottom: 30px;
            font-size: 30px;
            font-weight: 700;
            text-shadow: 
                0 0 15px rgba(252, 182, 159, 0.6),
                0 0 30px rgba(255, 154, 158, 0.8),
                0 0 45px rgba(255, 154, 158, 0.4);
            letter-spacing: 2px;
            animation: titleGlow 3s ease-in-out infinite alternate;
        }

        @keyframes titleGlow {
            from {
                text-shadow: 
                    0 0 15px rgba(252, 182, 159, 0.6),
                    0 0 30px rgba(255, 154, 158, 0.8),
                    0 0 45px rgba(255, 154, 158, 0.4);
            }
            to {
                text-shadow: 
                    0 0 25px rgba(252, 182, 159, 0.9),
                    0 0 40px rgba(255, 154, 158, 1),
                    0 0 60px rgba(255, 154, 158, 0.6),
                    0 0 80px rgba(255, 154, 158, 0.4);
            }
        }

        .user-info {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 28px;
            font-size: 15px;
            color: #fff;
            text-align: center;
            font-weight: 600;
            box-shadow: 0 5px 20px rgba(252, 182, 159, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .success-message {
            background: rgba(255, 154, 158, 0.2);
            backdrop-filter: blur(10px);
            color: #ff9a9e;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border-left: 4px solid #ff9a9e;
            animation: successSlide 0.6s ease-out;
            box-shadow: 0 5px 20px rgba(255, 154, 158, 0.3);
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

        select {
            width: 100%;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            font-size: 16px;
            color: #fff;
            outline: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1.5L6 6.5L11 1.5' stroke='%23fff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 40px;
            cursor: pointer;
        }

        select option {
            background: #fcb69f;
            color: #fff;
        }

        select:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(252, 182, 159, 0.8);
            box-shadow: 
                0 0 0 4px rgba(252, 182, 159, 0.2),
                0 0 25px rgba(252, 182, 159, 0.3);
            transform: translateY(-2px);
        }

        button[type="submit"] {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 50%, #ff9a9e 100%);
            background-size: 200% 200%;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            letter-spacing: 1px;
            box-shadow: 0 10px 30px rgba(255, 154, 158, 0.3);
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
                0 18px 45px rgba(255, 154, 158, 0.4),
                0 0 35px rgba(252, 182, 159, 0.5);
            background-position: 100% 0;
        }

        button[type="submit"]:hover::before {
            left: 100%;
        }

        button[type="submit"]:active {
            transform: translateY(-1px) scale(0.98);
        }

        .back-link {
            display: block;
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            position: relative;
            padding-bottom: 2px;
        }

        .back-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #ffecd2, #fcb69f);
            transition: width 0.3s ease;
        }

        .back-link:hover {
            color: #fff;
            text-shadow: 0 0 15px rgba(252, 182, 159, 0.8);
        }

        .back-link:hover::after {
            width: 100%;
        }

        @media (max-width: 480px) {
            .auth-container {
                padding: 35px 25px;
            }
            h2 {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>
<div class="auth-container">
    <h2>修改用户权限</h2>
    <div class="user-info">用户名：<?php echo htmlspecialchars($user['name']); ?></div>

    <?php if (!empty($msg)): ?>
        <div class="success-message"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label for="role">选择角色</label>
            <select name="role" id="role">
                <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>普通用户</option>
                <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>管理员</option>
            </select>
        </div>
        <button type="submit">保存</button>
    </form>
    <a href="admin.php" class="back-link">← 返回用户列表</a>
</div>
</body>
</html>