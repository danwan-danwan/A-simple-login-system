<?php
include "cheek.php";
require_once "fengzhuang.php";
require_once "pdo_connect.php";

$errors = "";
$success = "";

$sname = $_SESSION["username"];
$isadmin = isset($_SESSION['admin']) && $_SESSION['admin'] == 1;

if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    if ($delete_id > 0) {
        if ($isadmin) {
            $sql = "DELETE FROM messages WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $delete_id]);
            $success = "删除成功";
        } else {
            $sql = "DELETE FROM messages WHERE id = :id AND name = :name";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $delete_id, ':name' => $sname]);
            if ($stmt->rowCount() > 0) {
                $success = "删除成功";
            } else {
                $errors = "你不能删除别人的留言";
            }
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_SESSION["username"];
    $content = test_input($_POST["content"] ?? "");

    if (empty($name)) {
        $errors = "用户名不能为空";
    } elseif (empty($content)) {
        $errors = "留言内容不能为空";
    } else {
        $sql = "INSERT INTO messages (name, content, create_time) VALUES (:name, :content, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
                ':name' => $name,
                ':content' => $content
        ]);
        $success = "留言提交成功！";
    }
}

$sql = "SELECT * FROM messages ORDER BY id DESC";
$stmt = $pdo->query($sql);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>数据库留言板</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2d1b69 0%, #11998e 50%, #38ef7d 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* 彩虹渐变背景 */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 20%, rgba(255, 107, 107, 0.2), transparent 40%),
                radial-gradient(circle at 40% 60%, rgba(78, 205, 196, 0.2), transparent 40%),
                radial-gradient(circle at 60% 40%, rgba(69, 183, 209, 0.2), transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(255, 230, 109, 0.2), transparent 40%);
            animation: rainbowPulse 12s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes rainbowPulse {
            0%, 100% { transform: scale(1) rotate(0deg); opacity: 1; }
            50% { transform: scale(1.1) rotate(5deg); opacity: 0.8; }
        }

        /* 流光效果 */
        body::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent 30%,
                rgba(255, 255, 255, 0.1) 50%,
                transparent 70%
            );
            animation: lightFlow 15s linear infinite;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes lightFlow {
            0% { transform: translate(-30%, -30%) rotate(0deg); }
            100% { transform: translate(30%, 30%) rotate(360deg); }
        }

        .msgboard-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 
                0 20px 60px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.2),
                0 0 100px rgba(56, 239, 125, 0.15),
                0 0 150px rgba(17, 153, 142, 0.1);
            padding: 50px;
            width: 100%;
            max-width: 850px;
            animation: containerZoomIn 0.9s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            z-index: 1;
        }

        .msgboard-container::before {
            content: '';
            position: absolute;
            top: -3px;
            left: -3px;
            right: -3px;
            bottom: -3px;
            background: linear-gradient(45deg, 
                #ff6b6b, #feca57, #48dbfb, #ff9ff3, #54a0ff, #5f27cd, #ff6b6b);
            background-size: 400% 400%;
            border-radius: 30px;
            z-index: -1;
            animation: rainbowBorder 8s ease infinite;
            opacity: 0.5;
        }

        @keyframes rainbowBorder {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes containerZoomIn {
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
            font-size: 34px;
            font-weight: 700;
            text-shadow: 
                0 0 20px rgba(56, 239, 125, 0.6),
                0 0 40px rgba(17, 153, 142, 0.8),
                0 0 60px rgba(56, 239, 125, 0.4);
            letter-spacing: 3px;
            animation: titleGlow 3s ease-in-out infinite alternate;
        }

        @keyframes titleGlow {
            from {
                text-shadow: 
                    0 0 20px rgba(56, 239, 125, 0.6),
                    0 0 40px rgba(17, 153, 142, 0.8),
                    0 0 60px rgba(56, 239, 125, 0.4);
            }
            to {
                text-shadow: 
                    0 0 30px rgba(56, 239, 125, 0.9),
                    0 0 50px rgba(17, 153, 142, 1),
                    0 0 70px rgba(56, 239, 125, 0.6),
                    0 0 90px rgba(56, 239, 125, 0.4);
            }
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
            background: rgba(56, 239, 125, 0.15);
            backdrop-filter: blur(10px);
            color: #38ef7d;
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border-left: 4px solid #38ef7d;
            animation: successSlide 0.6s ease-out;
            box-shadow: 0 5px 20px rgba(56, 239, 125, 0.3);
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

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        textarea {
            width: 100%;
            padding: 16px 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 14px;
            font-size: 16px;
            font-family: inherit;
            color: #fff;
            resize: vertical;
            outline: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        textarea::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        textarea:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(56, 239, 125, 0.8);
            box-shadow: 
                0 0 0 4px rgba(56, 239, 125, 0.15),
                0 0 30px rgba(56, 239, 125, 0.3);
            transform: translateY(-2px);
        }

        .btn-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 14px 30px;
            background: linear-gradient(135deg, rgba(56, 239, 125, 0.3), rgba(17, 153, 142, 0.3));
            color: #fff;
            border: 1px solid rgba(56, 239, 125, 0.5);
            border-radius: 12px;
            font-size: 15px;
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
                0 12px 35px rgba(56, 239, 125, 0.4),
                0 0 25px rgba(56, 239, 125, 0.5);
            background: linear-gradient(135deg, rgba(56, 239, 125, 0.4), rgba(17, 153, 142, 0.4));
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:active {
            transform: translateY(-1px) scale(1.02);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 12px 35px rgba(255, 255, 255, 0.2);
        }

        .btn-delete {
            background: rgba(255, 82, 82, 0.2);
            color: #ff5252;
            border: 1px solid rgba(255, 82, 82, 0.5);
            padding: 8px 16px;
            font-size: 13px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            background: rgba(255, 82, 82, 0.4);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 5px 20px rgba(255, 82, 82, 0.5);
        }

        .message-list {
            margin-top: 15px;
        }

        .message-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            padding: 20px 25px;
            border-radius: 16px;
            margin-bottom: 18px;
            border-left: 4px solid rgba(56, 239, 125, 0.8);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: cardSlideIn 0.5s ease-out;
        }

        @keyframes cardSlideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .message-card:hover {
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 
                0 8px 25px rgba(0, 0, 0, 0.2),
                0 0 20px rgba(56, 239, 125, 0.2);
            transform: translateX(5px) scale(1.01);
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .message-user {
            font-weight: 700;
            color: #fff;
            margin-right: 12px;
            font-size: 16px;
            text-shadow: 0 0 10px rgba(56, 239, 125, 0.5);
        }

        .message-time {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.6);
        }

        .message-content {
            color: rgba(255, 255, 255, 0.9);
            font-size: 15px;
            line-height: 1.7;
            word-break: break-word;
        }

        .empty-message {
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
            padding: 40px;
            font-size: 17px;
        }

        h3 {
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 18px;
            font-size: 20px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        @media (max-width: 600px) {
            .msgboard-container {
                padding: 35px 25px;
            }
            .btn-group {
                flex-direction: column;
                align-items: stretch;
            }
            .btn {
                width: 100%;
            }
            .message-header {
                flex-direction: column;
                align-items: flex-start;
            }
            h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
<div class="msgboard-container">
    <h1>留言板（数据库版）</h1>

    <?php if ($success): ?>
        <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="error-message"><?php echo htmlspecialchars($errors); ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="content">留言内容：</label>
            <textarea name="content" id="content" rows="6" placeholder="请输入您的留言..."></textarea>
        </div>
        <div class="btn-group">
            <button type="submit" class="btn">提交留言</button>
            <button type="button" class="btn btn-secondary" onclick="location.href='hyy.php'">返回上一页</button>
        </div>
    </form>

    <h3 style="margin-bottom: 15px; color: #333;">留言列表：</h3>
    <div class="message-list">
        <?php if (count($messages) == 0): ?>
            <div class="empty-message">暂无留言</div>
        <?php else: ?>
            <?php foreach ($messages as $msg): ?>
                <div class="message-card">
                    <div class="message-header">
                        <span>
                            <span class="message-user"><?php echo htmlspecialchars($msg['name']); ?></span>
                            <span class="message-time"><?php echo htmlspecialchars($msg['create_time']); ?></span>
                        </span>
                        <?php if ($isadmin || $sname === $msg['name']): ?>
                            <a href="?delete_id=<?php echo $msg['id']; ?>"
                               class="btn-delete"
                               onclick="return confirm('确定要删除这条留言吗？')">
                                删除
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="message-content">
                        <?php echo nl2br(htmlspecialchars($msg['content'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</body>
</html>