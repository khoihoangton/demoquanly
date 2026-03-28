<?php 
include 'db.php'; 
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
$userName = $_SESSION['user'];
$sql_paid = "SELECT SUM(so_tien) as total, COUNT(*) as count 
             FROM DONGTIEN 
             WHERE ho_ten = '$userName' AND trang_thai = 'Đã đóng'";
$res_paid = $conn->query($sql_paid);
$data_paid = $res_paid->fetch_assoc();
$tongDaDong = $data_paid['total'] ?? 0;
$soLanHợpLệ = $data_paid['count'] ?? 0;
$sql_debt = "SELECT so_tien, dot FROM DONGTIEN 
             WHERE ho_ten = '$userName' AND trang_thai = 'Chưa đóng'";
$res_debt = $conn->query($sql_debt);
$tongNo = 0;
$cacDotNo = [];
if($res_debt && $res_debt->num_rows > 0) {
    while($row_debt = $res_debt->fetch_assoc()) {
        $tongNo += $row_debt['so_tien'];
        $cacDotNo[] = "Đợt " . $row_debt['dot']; 
    }
}
$isNo = ($tongNo > 0);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Cá Nhân - <?php echo $userName; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { 
            --primary: #4361ee; --success: #10b981; --danger: #ef4444;
            --dark: #1e293b; --bg-body: #f1f3f6; --text-muted: #94a3b8;
        }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: var(--bg-body); margin: 0; padding-bottom: 50px; color: var(--dark);
        }
        .navbar { 
    background: var(--dark); 
    padding: 10px 30px;
    display: flex; 
    justify-content: space-between; 
    align-items: center;
    position: sticky; 
    top: 0; 
    z-index: 1000; 
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.navbar-brand { 
    color: white; 
    font-weight: 800; 
    text-decoration: none; 
    font-size: 18px; 
    letter-spacing: 0.5px; 
}
.nav-right { 
    display: flex; 
    align-items: center; 
    gap: 25px; 
}
.nav-links { 
    display: flex; 
    gap: 10px; 
}
.nav-links a { 
    color: #94a3b8; 
    text-decoration: none; 
    font-size: 12px; 
    font-weight: 700; 
    text-transform: uppercase; 
    padding-bottom: 5px;    
    transition: 0.3s;
    border-bottom: 2px solid transparent; 
}
.nav-links a.active { 
    color: white; 
    border-bottom: 2px solid white; 
}
.container { 
    max-width: 650px; 
    margin: 40px auto; 
    padding: 0 20px; 
}
        .banner { 
            padding: 25px; border-radius: 25px; margin-bottom: 25px; 
            display: flex; align-items: center; gap: 20px; color: white; 
        }
        .bg-danger-gradient { 
            background: linear-gradient(135deg, #ef4444, #b91c1c); 
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.25); 
        }
        .bg-success-gradient { 
            background: linear-gradient(135deg, #10b981, #059669); 
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.2); 
        }
        .card { 
            background: white; border-radius: 30px; padding: 35px 20px;
            text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            margin-bottom: 25px; border: 1px solid rgba(255,255,255,0.8);
            position: relative; overflow: hidden;
        }
        .card::before {
            content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 5px;
            background: var(--primary);
        }
        .avatar {
            width: 75px; height: 75px; background: #f0f4ff; color: var(--primary);
            border-radius: 22px; display: flex; align-items: center; justify-content: center;
            font-size: 32px; font-weight: 800; margin: 0 auto 15px;
            transform: rotate(-3deg); border: 3px solid white; box-shadow: 0 8px 15px rgba(0,0,0,0.05);
        }
        .stats-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 25px; }
        .stat-box { 
            background: white; padding: 22px; border-radius: 22px; 
            text-align: center; box-shadow: 0 10px 20px rgba(0,0,0,0.02);
            border-bottom: 4px solid #eee;
        }
        .label-sm { font-size: 10px; font-weight: 800; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        .value-lg { font-size: 19px; font-weight: 800; margin-top: 5px; }
        .badge-debt {
            background: rgba(255,255,255,0.2); padding: 4px 10px; border-radius: 8px;
            font-size: 11px; font-weight: 700; display: inline-block; margin-top: 5px;
        }
        @media (max-width: 500px) {
            .nav-links { display: none; }
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<nav class="navbar">
    <a href="user.php" class="navbar-brand">CÁ NHÂN</a>
    <div class="nav-right">
        <div class="nav-links">
            <a href="user.php" class="active">MENU</a>
            <a href="danhsach_user.php" >DANH SÁCH</a>
            <a href="quanlythu_user.php">THU QUỸ</a>
            <a href="chi_user.php">CHI QUỸ</a>
            <a href="userck.php" >THANH TOÁN</a>
            <a href="lich_user.php" >LỊCH TRÌNH</a>
        </div>
        <a href="logout.php" style="color:var(--danger); font-size:18px;"><i class="fa-solid fa-power-off"></i></a>
    </div>
</nav>
<div class="container">
    <?php if ($isNo): ?>
        <div class="banner bg-danger-gradient">
            <i class="fa-solid fa-hand-holding-dollar fa-3x"></i>
            <div>
                <div style="font-weight:800; font-size:19px;">BẠN CÒN NỢ: <?php echo number_format($tongNo, 0, ',', '.'); ?>đ</div>
                <div style="font-size:12px; opacity:0.9; margin-top:5px; line-height:1.4;">
                    Vui lòng nộp: <?php echo implode(', ', $cacDotNo); ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="banner bg-success-gradient">
            <i class="fa-solid fa-circle-check fa-3x"></i>
            <div>
                <div style="font-weight:800; font-size:19px;">ĐÃ HOÀN TẤT QUỸ</div>
                <div style="font-size:12px; opacity:0.9; margin-top:3px;">Cảm ơn bạn đã đóng góp đầy đủ!</div>
            </div>
        </div>
    <?php endif; ?>
    <div class="card">
        <div class="avatar"><?php echo strtoupper(substr($userName, 0, 1)); ?></div>
        <h2 style="margin:0; font-weight: 800; letter-spacing: -0.5px;"><?php echo $userName; ?></h2>
        <span style="font-size: 11px; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin-top: 5px; display: block;">Thành viên chính thức</span>
    </div>
    <div class="stats-grid">
        <div class="stat-box" style="border-color: var(--success);">
            <div class="label-sm">Tiền đã nộp</div>
            <div class="value-lg" style="color: var(--success);"><?php echo number_format($tongDaDong, 0, ',', '.'); ?>đ</div>
        </div>
        <div class="stat-box" style="border-color: var(--danger);">
            <div class="label-sm">Tổng tiền nợ</div>
            <div class="value-lg" style="color: var(--danger);"><?php echo number_format($tongNo, 0, ',', '.'); ?>đ</div>
        </div>
    </div>
    <div style="background: white; border-radius: 25px; padding: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 5px;">
            <span style="font-size: 13px; font-weight: 700; color: var(--text-muted);">Số đợt đã hoàn thành</span>
            <span style="font-size: 14px; font-weight: 800; color: var(--dark);"><?php echo $soLanHợpLệ; ?> đợt</span>
        </div>
        <div style="height: 1px; background: #f1f5f9; margin: 10px 0;"></div>
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 5px;">
            <span style="font-size: 13px; font-weight: 700; color: var(--text-muted);">Cập nhật lần cuối</span>
            <span style="font-size: 13px; font-weight: 800; color: var(--primary);"><?php echo date('H:i d/m/Y'); ?></span>
        </div>
    </div>
</div>
<script>
    console.log("%c LOGIC BẢNG DONGTIEN ", "background: #ef4444; color: white; font-weight: bold;");
    console.log("User: <?php echo $userName; ?>");
    console.log("Tiền nợ: <?php echo $tongNo; ?>");
    console.log("Đợt nợ: ", <?php echo json_encode($cacDotNo); ?>);
</script>
</body>
</html>