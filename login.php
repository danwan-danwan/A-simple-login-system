<?php
session_start();
include("pdo_connect.php");
require("fengzhuang.php");

if(!empty($_SESSION["username"])){
    header("location: hyy.php");
    exit();
}
$cname = $_COOKIE["username"] ?? "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = test_input($_POST["username"] ?? "");
    $password = test_input($_POST["password"] ?? "");
    $remember = $_POST["remember"] ?? "";

    if (empty($username) || empty($password)) {
        $error = "用户名或密码不能为空";
        goto END;
    }

    $sql = "SELECT * FROM users WHERE name=:name";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
            "name" => $username,
    ]);
    $user = $stmt->fetch();
    if (!$user) {
        $error = "账号不存在";
        goto END;
    }
    $x = password_verify($password, $user['password']);
    if (!$x) {
        $error = "密码错误";
        goto END;
    }

    if (!empty($remember)) {
        setcookie("username", $username, time() + 3600,'/');
    }else{
        setcookie("username", '', time() - 3600,'/');
    }

    if ($user['role'] == 'admin'){
        $_SESSION["admin"] = '1';
        $_SESSION["username"] = $username;
        header("location: hyy.php");
        exit();
    }else{
        $_SESSION["username"] = $username;
        header("location: hyy.php");
        exit();
    }
    END:
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* 粒子背景动画 */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.3), transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(252, 70, 107, 0.3), transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(0, 242, 254, 0.3), transparent 50%);
            animation: backgroundMove 20s ease infinite;
            z-index: 0;
        }

        @keyframes backgroundMove {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.1) rotate(5deg); }
        }

        /* 浮动粒子效果 */
        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(2px 2px at 100px 50px, rgba(255,255,255,0.8), transparent),
                radial-gradient(2px 2px at 200px 150px, rgba(255,255,255,0.6), transparent),
                radial-gradient(3px 3px at 300px 250px, rgba(255,255,255,0.7), transparent),
                radial-gradient(2px 2px at 400px 100px, rgba(255,255,255,0.5), transparent),
                radial-gradient(3px 3px at 500px 300px, rgba(255,255,255,0.6), transparent),
                radial-gradient(2px 2px at 50px 200px, rgba(255,255,255,0.7), transparent),
                radial-gradient(3px 3px at 150px 350px, rgba(255,255,255,0.5), transparent),
                radial-gradient(2px 2px at 250px 400px, rgba(255,255,255,0.6), transparent),
                radial-gradient(2px 2px at 350px 50px, rgba(255,255,255,0.8), transparent),
                radial-gradient(3px 3px at 450px 200px, rgba(255,255,255,0.7), transparent);
            background-repeat: repeat;
            background-size: 550px 450px;
            animation: particleFloat 30s linear infinite;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes particleFloat {
            0% { transform: translateY(0px); }
            100% { transform: translateY(-450px); }
        }

        .login-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 
                0 8px 32px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.2),
                0 0 60px rgba(138, 43, 226, 0.3);
            padding: 50px 45px;
            width: 100%;
            max-width: 440px;
            animation: fadeInScale 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            z-index: 1;
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, 
                #ff6b6b, #feca57, #48dbfb, #ff9ff3, #54a0ff, #5f27cd);
            background-size: 400% 400%;
            border-radius: 26px;
            z-index: -1;
            animation: gradientBorder 6s ease infinite;
            opacity: 0.7;
        }

        @keyframes gradientBorder {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes fadeInScale {
            from { 
                opacity: 0; 
                transform: translateY(-30px) scale(0.9);
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1);
            }
        }

        h1 {
            text-align: center;
            color: #fff;
            margin-bottom: 35px;
            font-size: 32px;
            font-weight: 700;
            text-shadow: 
                0 0 10px rgba(255, 255, 255, 0.5),
                0 0 20px rgba(138, 43, 226, 0.8),
                0 0 30px rgba(138, 43, 226, 0.6);
            letter-spacing: 2px;
            animation: titleGlow 2s ease-in-out infinite alternate;
        }

        @keyframes titleGlow {
            from {
                text-shadow: 
                    0 0 10px rgba(255, 255, 255, 0.5),
                    0 0 20px rgba(138, 43, 226, 0.8),
                    0 0 30px rgba(138, 43, 226, 0.6);
            }
            to {
                text-shadow: 
                    0 0 20px rgba(255, 255, 255, 0.8),
                    0 0 30px rgba(138, 43, 226, 1),
                    0 0 40px rgba(138, 43, 226, 0.8),
                    0 0 50px rgba(138, 43, 226, 0.6);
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
            border-left: 4px solid #ff6b6b;
            animation: shake 0.5s cubic-bezier(0.36, 0.07, 0.19, 0.97);
            box-shadow: 0 4px 15px rgba(255, 82, 82, 0.3);
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-8px); }
            20%, 40%, 60%, 80% { transform: translateX(8px); }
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
        input[type="password"] {
            width: 100%;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            font-size: 16px;
            color: #fff;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
        }

        input[type="text"]::placeholder,
        input[type="password"]::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(138, 43, 226, 0.8);
            box-shadow: 
                0 0 0 4px rgba(138, 43, 226, 0.2),
                0 0 20px rgba(138, 43, 226, 0.4),
                inset 0 0 20px rgba(138, 43, 226, 0.1);
            transform: translateY(-2px);
        }

        .remember-group {
            display: flex;
            align-items: center;
            margin-bottom: 22px;
        }

        .remember-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            accent-color: #8a2be2;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .remember-group input[type="checkbox"]:hover {
            transform: scale(1.2);
        }

        .remember-group label {
            margin-bottom: 0;
            cursor: pointer;
            user-select: none;
            color: rgba(255, 255, 255, 0.8);
        }

        button[type="submit"] {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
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
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        button[type="submit"]::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        button[type="submit"]:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 
                0 15px 35px rgba(102, 126, 234, 0.5),
                0 0 30px rgba(138, 43, 226, 0.6);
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
            justify-content: space-between;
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
            background: linear-gradient(90deg, #667eea, #764ba2);
            transition: width 0.3s ease;
        }

        .links a:hover {
            color: #fff;
            text-shadow: 0 0 10px rgba(138, 43, 226, 0.8);
        }

        .links a:hover::after {
            width: 100%;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 35px 25px;
            }
            .links {
                flex-direction: column;
                align-items: center;
                gap: 12px;
            }
            h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
<div class="login-container">
    <h1>用户登录</h1>

    <?php if (!empty($error)): ?>
        <div class="error-message"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="username">账号</label>
            <input type="text" id="username" name="username" placeholder="请输入您的账号" value="<?php echo test_input($cname); ?>">
        </div>

        <div class="remember-group">
            <input type="checkbox" name="remember" id="remember" <?php echo !empty($cname) ? "checked" : ""; ?>>
            <label for="remember">记住用户名</label>
        </div>

        <div class="form-group">
            <label for="password">密码</label>
            <input type="password" id="password" name="password" placeholder="请输入您的密码">
        </div>

        <button type="submit">登 录</button>
    </form>

    <div class="links">
        <a href="forget.php">忘记密码？</a>
        <a href="register.php">没有账号？去注册</a>
    </div>
</div>
</body>
</html>