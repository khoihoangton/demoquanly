<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'db.php'; 
$error_msg = "";
if (isset($_POST['login'])) {
    usleep(500000); 
    $u = $conn->real_escape_string($_POST['username']);
    $p = $conn->real_escape_string($_POST['password']);
    $sql = "SELECT * FROM MK WHERE username = '$u' AND password = '$p'";
    $res = $conn->query($sql);
    if ($res && $res->num_rows > 0) {
        $user = $res->fetch_assoc();
        $_SESSION['user'] = $user['username'];
        if ($user['username'] == 'admin') {
            header("Location: admin.php");
            exit();
        } elseif ($user['username'] == 'GV') {
            header("Location: gv.php"); 
            exit();
        } else {
            header("Location: user.php"); 
            exit();
        }
    } else {
        $error_msg = "<div class='error'><i class='fa-solid fa-triangle-exclamation'></i> Sai tên đăng nhập hoặc mật khẩu!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Đăng nhập hệ thống</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { 
            --primary: #4361ee; --primary-hover: #3a56d4; --danger: #ef4444; 
            --dark: #1e293b; --bg-body: #f8fafc; --text-muted: #64748b;
        }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(135deg, #e0e7ff 0%, #f8fafc 100%);
            display: flex; justify-content: center; align-items: center; 
            min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box;
        }
        .login-box { 
            background: white; padding: 40px 30px; border-radius: 24px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.08); width: 100%; max-width: 400px; 
            box-sizing: border-box; position: relative; overflow: hidden;
        }
        .login-box::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 6px;
            background: linear-gradient(90deg, var(--primary), #8b5cf6);
        }
        .login-header { text-align: center; margin-bottom: 30px; }
        .login-icon { 
            width: 60px; height: 60px; background: #eef2ff; color: var(--primary); 
            border-radius: 18px; display: flex; justify-content: center; align-items: center; 
            font-size: 28px; margin: 0 auto 15px auto; 
        }
        .login-header h2 { margin: 0; color: var(--dark); font-size: 24px; font-weight: 800; letter-spacing: -0.5px; }
        .login-header p { margin: 5px 0 0 0; color: var(--text-muted); font-size: 14px; font-weight: 600; }
        .input-group { margin-bottom: 20px; position: relative; }
        .input-group i { 
            position: absolute; left: 15px; top: 50%; transform: translateY(-50%); 
            color: #94a3b8; font-size: 16px; transition: 0.3s;
        }
        .input-group input { 
            width: 100%; padding: 15px 15px 15px 45px; border: 1px solid #e2e8f0; 
            border-radius: 14px; font-family: inherit; font-size: 14px; font-weight: 600;
            background: #f8fafc; box-sizing: border-box; transition: 0.3s; color: var(--dark);
        }
        .input-group input::placeholder { color: #94a3b8; font-weight: 400; }
        .input-group input:focus { outline: none; border-color: var(--primary); background: white; box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1); }
        .input-group input:focus + i { color: var(--primary); }
        .btn-submit { 
            width: 100%; padding: 15px; background: var(--primary); color: white; 
            border: none; border-radius: 14px; font-weight: 800; font-size: 15px; 
            cursor: pointer; transition: 0.3s; font-family: inherit;
            display: flex; justify-content: center; align-items: center; gap: 8px;
        }
        .btn-submit:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2); }
        .error { 
            background: #fef2f2; color: var(--danger); font-size: 13px; font-weight: 700; 
            text-align: center; padding: 12px; border-radius: 12px; margin-bottom: 20px; 
            border: 1px dashed #fca5a5;
        }
        .note { 
            text-align: center; font-size: 12px; color: var(--text-muted); 
            margin-top: 25px; font-weight: 600; line-height: 1.6;
            background: #f1f5f9; padding: 10px; border-radius: 10px;
        }
        .note span { color: var(--dark); font-weight: 800; }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="login-header">
            <div class="login-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <h2>ĐĂNG NHẬP</h2>
            <p>Hệ Thống Quản lý Quỹ lớp</p>
        </div>
        <?php echo $error_msg; ?>
        <form method="POST" onsubmit="return showLoading();">
            <input type="hidden" name="login" value="1">
            <div class="input-group">
                <input type="text" name="username" placeholder="Tên đăng nhập" required>
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Mật khẩu" required>
                <i class="fa-solid fa-lock"></i>
            </div>
            <button type="submit" id="loginBtn" class="btn-submit">
                ĐĂNG NHẬP <i class="fa-solid fa-arrow-right-to-bracket"></i>
            </button>
        </form>
        <div class="note">
            <i class="fa-solid fa-circle-info"></i> NẾU QUÊN MK XIN LIÊN HỆ ADMIN
        </div>
    </div>
    <script>
        function showLoading() {
            var btn = document.getElementById('loginBtn');
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> ĐANG XỬ LÝ...';
            btn.style.opacity = '0.7';
            btn.style.pointerEvents = 'none';
            return true; 
        }
    </script>
</body>
</html>