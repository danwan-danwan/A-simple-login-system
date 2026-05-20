<?php
session_start();
require_once "pdo_connect.php";
require("fengzhuang.php");

if (!isset($_SESSION["admin"]) || $_SESSION["admin"] != 1) {
    header("Location: login.php");
    exit;
}

$login_name = $_SESSION["username"];
$stmt = $pdo->prepare("SELECT id FROM users WHERE name = ?");
$stmt->execute([$login_name]);
$login_user = $stmt->fetch();
$login_id = $login_user['id'];

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = test_input($_POST['username'] ?? '');
    $email    = test_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 0;

    if (empty($username) || empty($email) || empty($password)) {
        $msg = "所有字段不能为空！";
    } else {
        $hash_pass = password_hash($password, PASSWORD_DEFAULT);
        $roleStr = ($role == 1) ? 'admin' : 'user';
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$username, $email, $hash_pass, $roleStr])) {
            $msg = "用户添加成功！";
        } else {
            $msg = "用户添加失败！";
        }
    }
}

if (isset($_GET['del_id'])) {
    $del_id = (int)$_GET['del_id'];
    if ($del_id != $login_id) {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$del_id]);
        header("Location: admin.php");
        exit;
    } else {
        $msg = "不能删除当前登录的管理员！";
    }
}

// 获取所有用户
$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理员后台</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 30%, #16213e 70%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* 科技感网格背景 */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
            z-index: 0;
        }

        @keyframes gridMove {
            0% { transform: perspective(500px) rotateX(60deg) translateY(0); }
            100% { transform: perspective(500px) rotateX(60deg) translateY(50px); }
        }

        /* 光晕效果 */
        body::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 30%, rgba(0, 255, 255, 0.1), transparent 40%),
                        radial-gradient(circle at 70% 70%, rgba(255, 0, 128, 0.1), transparent 40%);
            animation: haloRotate 30s linear infinite;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes haloRotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .admin-container {
            background: rgba(20, 20, 35, 0.85);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border-radius: 24px;
            border: 1px solid rgba(0, 255, 255, 0.2);
            box-shadow: 
                0 20px 60px rgba(0, 0, 0, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.1),
                0 0 100px rgba(0, 255, 255, 0.15),
                0 0 150px rgba(255, 0, 128, 0.1);
            padding: 50px;
            width: 100%;
            max-width: 1000px;
            animation: containerFadeIn 1s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            z-index: 1;
        }

        .admin-container::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, 
                #00ffff, #ff0080, #7928ca, #00d4ff, #ff0080, #00ffff);
            background-size: 400% 400%;
            border-radius: 26px;
            z-index: -1;
            animation: borderGradient 10s ease infinite;
            opacity: 0.5;
        }

        @keyframes borderGradient {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes containerFadeIn {
            from { 
                opacity: 0; 
                transform: translateY(-50px) scale(0.95);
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
            font-size: 36px;
            font-weight: 700;
            text-shadow: 
                0 0 20px rgba(0, 255, 255, 0.8),
                0 0 40px rgba(0, 255, 255, 0.6),
                0 0 60px rgba(0, 255, 255, 0.4);
            letter-spacing: 3px;
            animation: titleNeon 2s ease-in-out infinite alternate;
        }

        @keyframes titleNeon {
            from {
                text-shadow: 
                    0 0 20px rgba(0, 255, 255, 0.8),
                    0 0 40px rgba(0, 255, 255, 0.6),
                    0 0 60px rgba(0, 255, 255, 0.4);
            }
            to {
                text-shadow: 
                    0 0 30px rgba(0, 255, 255, 1),
                    0 0 50px rgba(0, 255, 255, 0.8),
                    0 0 70px rgba(0, 255, 255, 0.6),
                    0 0 90px rgba(0, 255, 255, 0.4);
            }
        }

        .nav-links {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 28px;
            background: linear-gradient(135deg, rgba(0, 255, 255, 0.2), rgba(255, 0, 128, 0.2));
            color: #00ffff;
            border: 1px solid rgba(0, 255, 255, 0.5);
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
            background: linear-gradient(90deg, transparent, rgba(0, 255, 255, 0.4), transparent);
            transition: left 0.5s;
        }

        .btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 
                0 10px 30px rgba(0, 255, 255, 0.4),
                0 0 20px rgba(0, 255, 255, 0.6);
            background: linear-gradient(135deg, rgba(0, 255, 255, 0.3), rgba(255, 0, 128, 0.3));
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.3);
        }

        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.2);
        }

        .btn-delete {
            background: rgba(255, 82, 82, 0.2);
            color: #ff5252;
            border: 1px solid rgba(255, 82, 82, 0.5);
            padding: 8px 16px;
            font-size: 13px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            background: rgba(255, 82, 82, 0.4);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 5px 20px rgba(255, 82, 82, 0.5);
        }

        .btn-edit {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.5);
            padding: 8px 16px;
            font-size: 13px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-edit:hover {
            background: rgba(255, 193, 7, 0.4);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 5px 20px rgba(255, 193, 7, 0.5);
        }

        .error-message {
            background: rgba(255, 82, 82, 0.15);
            backdrop-filter: blur(10px);
            color: #ff6b6b;
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border-left: 4px solid #ff5252;
            animation: shake 0.6s cubic-bezier(0.36, 0.07, 0.19, 0.97);
            box-shadow: 0 5px 20px rgba(255, 82, 82, 0.3);
        }

        .success-message {
            background: rgba(0, 255, 136, 0.15);
            backdrop-filter: blur(10px);
            color: #00ff88;
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border-left: 4px solid #00ff88;
            animation: successSlide 0.6s ease-out;
            box-shadow: 0 5px 20px rgba(0, 255, 136, 0.3);
        }

        @keyframes successSlide {
            from { 
                opacity: 0; 
                transform: translateX(-30px);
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

        form {
            margin-bottom: 35px;
        }

        .add-user-form {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: end;
        }

        .form-group {
            flex: 1 1 180px;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 8px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group select {
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.08);
            border: 2px solid rgba(0, 255, 255, 0.2);
            border-radius: 10px;
            font-size: 14px;
            color: #fff;
            outline: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .form-group input:focus,
        .form-group select:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(0, 255, 255, 0.8);
            box-shadow: 
                0 0 0 4px rgba(0, 255, 255, 0.15),
                0 0 20px rgba(0, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .form-group select option {
            background: #1a1a2e;
            color: #fff;
        }

        .form-group button {
            padding: 12px 28px;
            background: linear-gradient(135deg, rgba(0, 255, 255, 0.3), rgba(255, 0, 128, 0.3));
            color: #00ffff;
            border: 1px solid rgba(0, 255, 255, 0.5);
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            letter-spacing: 1px;
        }

        .form-group button:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 
                0 10px 30px rgba(0, 255, 255, 0.4),
                0 0 20px rgba(0, 255, 255, 0.6);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            overflow: hidden;
        }

        th {
            background: rgba(0, 255, 255, 0.15);
            color: #00ffff;
            padding: 16px 12px;
            text-align: left;
            font-weight: 700;
            border-bottom: 2px solid rgba(0, 255, 255, 0.3);
            letter-spacing: 1px;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.9);
        }

        tr {
            transition: all 0.3s ease;
        }

        tr:hover {
            background: rgba(0, 255, 255, 0.08);
            transform: scale(1.01);
        }

        .action-links {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        @media (max-width: 768px) {
            .add-user-form {
                flex-direction: column;
            }

            .admin-container {
                padding: 30px 20px;
            }

            table {
                font-size: 13px;
            }

            th, td {
                padding: 10px 8px;
            }

            h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
<div class="admin-container">
    <h1>管理员用户列表</h1>

    <?php if (!empty($msg)): ?>
        <?php if (strpos($msg, '成功') !== false): ?>
            <div class="success-message"><?php echo htmlspecialchars($msg); ?></div>
        <?php else: ?>
            <div class="error-message"><?php echo htmlspecialchars($msg); ?></div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="nav-links">
        <a href="wjsc.php" class="btn">文件上传</a>
        <a href="logout.php" class="btn btn-logout">退出登录</a>
    </div>

    <form method="post" class="add-user-form">
        <div class="form-group">
            <label>用户名</label>
            <input type="text" name="username" placeholder="用户名" required>
        </div>
        <div class="form-group">
            <label>邮箱</label>
            <input type="email" name="email" placeholder="邮箱" required>
        </div>
        <div class="form-group">
            <label>密码</label>
            <input type="password" name="password" placeholder="密码" required>
        </div>
        <div class="form-group">
            <label>角色</label>
            <select name="role">
                <option value="0">普通用户</option>
                <option value="1">管理员</option>
            </select>
        </div>
        <div class="form-group">
            <button type="submit" name="add_user">添加用户</button>
        </div>
    </form>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>用户名</th>
            <th>邮箱</th>
            <th>角色</th>
            <th>密码（加密）</th>
            <th>操作</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $row): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo ($row['role'] == 'admin' || $row['role'] == 1) ? '管理员' : '普通用户'; ?></td>
                <td><?php echo substr($row['password'], 0, 20) . '...'; ?></td>
                <td>
                    <div class="action-links">
                        <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn-edit">修改权限</a>
                        <a href="?del_id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('确定删除吗？')">删除</a>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>