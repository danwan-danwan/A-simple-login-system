<?php
require_once "fengzhuang.php";
$x = '';
$uploadOk = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_FILES["myfile"]["name"];
    $tmp_name = $_FILES["myfile"]["tmp_name"];
    $size = $_FILES["myfile"]["size"];
    $maxsize = 20 * 1024 * 1024;

    if ($size > $maxsize) {
        $x = "图片大小不能超过20MB";
    } else {
        $info = @getimagesize($tmp_name);
        if (!$info) {
            $x = "只能上传图片文件";
        } else {
            if (!is_dir("upload")) {
                mkdir("upload", 0755, true);
            }
            if (move_uploaded_file($tmp_name, "upload/" . $name)) {
                $x = "文件上传成功";
                $uploadOk = true;
            } else {
                $x = "上传出错，请重试";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>文件上传</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* 星空背景 */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(102, 126, 234, 0.3), transparent 40%),
                radial-gradient(circle at 60% 70%, rgba(118, 75, 162, 0.3), transparent 40%),
                radial-gradient(circle at 80% 20%, rgba(240, 147, 251, 0.3), transparent 40%);
            animation: starPulse 15s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes starPulse {
            0%, 100% { transform: scale(1) rotate(0deg); opacity: 1; }
            50% { transform: scale(1.1) rotate(5deg); opacity: 0.8; }
        }

        /* 流星效果 */
        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 10% 15%, rgba(255, 255, 255, 0.15), transparent 20%),
                radial-gradient(circle at 30% 45%, rgba(255, 255, 255, 0.12), transparent 25%),
                radial-gradient(circle at 50% 25%, rgba(255, 255, 255, 0.18), transparent 30%),
                radial-gradient(circle at 70% 65%, rgba(255, 255, 255, 0.14), transparent 25%),
                radial-gradient(circle at 90% 35%, rgba(255, 255, 255, 0.16), transparent 20%);
            animation: meteorShower 20s ease-in-out infinite;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes meteorShower {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
        }

        .auth-container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 
                0 20px 60px rgba(102, 126, 234, 0.3),
                inset 0 2px 0 rgba(255, 255, 255, 0.2),
                0 0 100px rgba(118, 75, 162, 0.2),
                0 0 150px rgba(240, 147, 251, 0.15);
            padding: 50px 45px;
            width: 100%;
            max-width: 480px;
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
                #667eea, #764ba2, #f093fb, #667eea);
            background-size: 300% 300%;
            border-radius: 30px;
            z-index: -1;
            animation: purpleGradient 8s ease infinite;
            opacity: 0.6;
        }

        @keyframes purpleGradient {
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
            margin-bottom: 18px;
            font-size: 30px;
            font-weight: 700;
            text-shadow: 
                0 0 15px rgba(102, 126, 234, 0.6),
                0 0 30px rgba(118, 75, 162, 0.8),
                0 0 45px rgba(240, 147, 251, 0.4);
            letter-spacing: 2px;
            animation: titleGlow 3s ease-in-out infinite alternate;
        }

        @keyframes titleGlow {
            from {
                text-shadow: 
                    0 0 15px rgba(102, 126, 234, 0.6),
                    0 0 30px rgba(118, 75, 162, 0.8),
                    0 0 45px rgba(240, 147, 251, 0.4);
            }
            to {
                text-shadow: 
                    0 0 25px rgba(102, 126, 234, 0.9),
                    0 0 40px rgba(118, 75, 162, 1),
                    0 0 60px rgba(240, 147, 251, 0.6),
                    0 0 80px rgba(240, 147, 251, 0.4);
            }
        }

        .sub-info {
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            margin-bottom: 30px;
            line-height: 1.7;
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
            background: rgba(102, 126, 234, 0.2);
            backdrop-filter: blur(10px);
            color: #667eea;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border-left: 4px solid #667eea;
            animation: successSlide 0.6s ease-out;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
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

        /* 自定义文件上传按钮 */
        .file-upload-wrapper {
            margin-bottom: 22px;
        }

        .file-upload-label {
            display: block;
            background: rgba(255, 255, 255, 0.1);
            border: 2px dashed rgba(255, 255, 255, 0.4);
            border-radius: 16px;
            padding: 35px 25px;
            text-align: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            color: rgba(255, 255, 255, 0.8);
            font-size: 15px;
            position: relative;
            overflow: hidden;
        }

        .file-upload-label::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s;
        }

        .file-upload-label:hover {
            border-color: rgba(102, 126, 234, 0.8);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 
                0 0 20px rgba(102, 126, 234, 0.3),
                0 0 40px rgba(118, 75, 162, 0.2);
            transform: translateY(-2px);
        }

        .file-upload-label:hover::before {
            left: 100%;
        }

        .file-upload-label span {
            display: block;
            font-weight: 700;
            color: #fff;
            margin-bottom: 8px;
            font-size: 18px;
            text-shadow: 0 0 10px rgba(102, 126, 234, 0.5);
        }

        input[type="file"] {
            display: none; /* 隐藏原生的文件选择框 */
        }

        .file-name {
            margin-top: 12px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.6);
            word-break: break-all;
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
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            letter-spacing: 1px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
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
                0 18px 45px rgba(102, 126, 234, 0.4),
                0 0 35px rgba(118, 75, 162, 0.5),
                0 0 50px rgba(240, 147, 251, 0.3);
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
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            transition: width 0.3s ease;
        }

        .back-link:hover {
            color: #fff;
            text-shadow: 0 0 15px rgba(102, 126, 234, 0.8);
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
            .file-upload-label {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>
<div class="auth-container">
    <h2>文件上传</h2>
    <div class="sub-info">
        <p>仅支持图片文件（JPG, PNG, GIF等）</p>
        <p>文件大小不超过 20MB</p>
    </div>

    <?php if (!empty($x)): ?>
        <?php if ($uploadOk): ?>
            <div class="success-message"><?php echo test_input($x); ?></div>
        <?php else: ?>
            <div class="error-message"><?php echo test_input($x); ?></div>
        <?php endif; ?>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data" id="uploadForm">
        <div class="file-upload-wrapper">
            <label for="fileInput" class="file-upload-label" id="fileLabel">
                <span>📁 点击选择图片</span>
                或拖拽文件到此处
            </label>
            <input type="file" name="myfile" id="fileInput" accept="image/*" required>
            <div class="file-name" id="fileName"></div>
        </div>
        <button type="submit">上传文件</button>
    </form>

    <a href="admin.php" class="back-link">← 返回管理后台</a>
</div>

<script>
    document.getElementById('fileInput').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name || '';
        document.getElementById('fileName').textContent = fileName ? '已选择：' + fileName : '';
        document.getElementById('fileLabel').style.borderColor = fileName ? '#667eea' : '#ccc';
    });
    const label = document.getElementById('fileLabel');
    label.addEventListener('dragover', (e) => {
        e.preventDefault();
        label.style.borderColor = '#764ba2';
    });
    label.addEventListener('dragleave', () => {
        label.style.borderColor = '#ccc';
    });
    label.addEventListener('drop', (e) => {
        e.preventDefault();
        label.style.borderColor = '#ccc';
        const files = e.dataTransfer.files;
        if (files.length) {
            document.getElementById('fileInput').files = files;
            document.getElementById('fileName').textContent = '已选择：' + files[0].name;
            label.style.borderColor = '#667eea';
        }
    });
</script>
</body>
</html>