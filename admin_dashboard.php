<?php 
include('db_config.php'); 


// 1. ตรวจสอบสิทธิ์แอดมิน
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { 
    header("Location: login.php"); 
    exit(); 
}

// 2. ดึงข้อมูลสรุปยอด
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as total FROM bookings"))['total'];
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as total FROM bookings WHERE status='รอดำเนินการ' OR status='ค้างชำระ'"))['total'];
$process_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as total FROM bookings WHERE status='กำลังแต่งรูป'"))['total'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as total FROM users WHERE role='user'"))['total'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - แบกข้าว Studio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;700&display=swap" rel="stylesheet">
    
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/locales/th.js'></script>

    <style>
        body { background-color: #f0f4f8; font-family: 'Sarabun', sans-serif; }
        .hero-admin { background: linear-gradient(135deg, #0056b3, #00a2ff); color: white; padding: 40px 0; border-radius: 0 0 30px 30px; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .card-stat { background: white; border: none; border-radius: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); transition: 0.3s; }
        .card-stat:hover { transform: translateY(-5px); }
        .nav-tabs { border: none; background: white; padding: 10px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .nav-link { color: #555; border: none !important; border-radius: 10px !important; font-weight: bold; margin: 0 5px; }
        .nav-link.active { background-color: #007bff !important; color: white !important; }
        .table-custom { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.05); }
        #calendar { background-color: white; padding: 20px; border-radius: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); }
        .fc-event { cursor: pointer; border: none !important; padding: 2px 5px; }
        .form-control, .form-select { border-radius: 12px; padding: 10px 15px; border: 1px solid #eee; }
    </style>
</head>
<body>

<div class="hero-admin text-center shadow">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="text-start d-flex align-items-center">
            <img src="uploads_admin/<?php echo $_SESSION['profile_img']; ?>" class="rounded-circle border border-2 border-white me-3 shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
            <div>
                <h2 class="fw-bold mb-0 text-white">ระบบจัดการ แบกข้าว Studio</h2>
                <p class="mb-0 opacity-75 text-white">ยินดีต้อนรับคุณ <?php echo $_SESSION['fullname']; ?></p>
            </div>
        </div>
        
        <div class="d-flex align-items-center gap-2">
            <?php if (isset($_SESSION['username']) && $_SESSION['username'] == 'Admin07'): ?>
                <a href="admin_staff_list.php" class="btn btn-outline-light rounded-pill px-3 fw-bold border-0 bg-white text-dark shadow-sm btn-sm">
                    <i class="bi bi-person-lines-fill"></i> รายชื่อทีมงาน
                </a>
                <a href="admin_register.php" class="btn btn-dark rounded-pill px-3 fw-bold shadow-sm border-0 btn-sm">
                    <i class="bi bi-person-plus-fill"></i> เพิ่มทีมงาน
                </a>
            <?php endif; ?>

            <a href="logout.php" class="btn btn-danger rounded-pill px-3 fw-bold shadow-sm btn-sm">ออกจากระบบ</a>
            
            <a href="admin_setting.php" class="btn btn-primary rounded-circle shadow-sm d-flex align-items-center justify-content-center" 
               style="width: 40px; height: 40px;" title="ตั้งค่าโปรไฟล์">
                <i class="bi bi-gear-fill"></i>
            </a>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4 mb-5 text-center">
        <div class="col-6 col-md-3"><div class="card-stat p-4 shadow-sm"><i class="bi bi-journal-text fs-1 text-primary mb-2"></i><h2 class="fw-bold mb-0"><?php echo $total_orders; ?></h2><small class="text-secondary">ออร์เดอร์ทั้งหมด</small></div></div>
        <div class="col-6 col-md-3"><div class="card-stat p-4 shadow-sm"><i class="bi bi-exclamation-circle fs-1 text-danger mb-2"></i><h2 class="fw-bold mb-0"><?php echo $pending_orders; ?></h2><small class="text-secondary">ค้างชำระ/รอตรวจ</small></div></div>
        <div class="col-6 col-md-3"><div class="card-stat p-4 shadow-sm"><i class="bi bi-brush fs-1 text-info mb-2"></i><h2 class="fw-bold mb-0"><?php echo $process_orders; ?></h2><small class="text-secondary">กำลังแต่งรูป</small></div></div>
        <div class="col-6 col-md-3"><div class="card-stat p-4 shadow-sm"><i class="bi bi-people fs-1 text-success mb-2"></i><h2 class="fw-bold mb-0"><?php echo $total_users; ?></h2><small class="text-secondary">สมาชิก</small></div></div>
    </div>

    <div class="d-flex flex-column align-items-center mb-4">
        <ul class="nav nav-tabs justify-content-center" id="adminTab">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab1"><i class="bi bi-list-check"></i> ออร์เดอร์</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab_add_order"><i class="bi bi-plus-circle-fill"></i> รับออร์เดอร์</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab_calendar"><i class="bi bi-calendar3"></i> ตารางงาน</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab2"><i class="bi bi-people"></i> สมาชิก</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab3"><i class="bi bi-images"></i> โปรไฟล์เว็บ</button></li>
        </ul>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="tab1">
            <div class="table-custom p-3 bg-white text-center shadow-sm">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr><th>ลูกค้า</th><th>รายการ/วันที่</th><th>สถานะ</th><th>สลิป</th><th>ลิ้งค์ส่งงาน</th><th>จัดการ</th></tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res = mysqli_query($conn, "SELECT bookings.*, users.fullname, users.phone, users.address FROM bookings JOIN users ON bookings.user_id = users.id ORDER BY id DESC");
                        $bookings_data = [];
                        while($row = mysqli_fetch_assoc($res)): 
                            $bookings_data[] = $row;
                            $st = (!empty($row['status'])) ? $row['status'] : 'ค้างชำระ';
                        ?>
                        <tr>
                            <td><a href="#" class="fw-bold text-decoration-none" data-bs-toggle="modal" data-bs-target="#m<?php echo $row['id']; ?>"><?php echo $row['fullname']; ?></a></td>
                            <td><small class="fw-bold d-block"><?php echo $row['package_name']; ?></small><small class="text-muted"><?php echo ($row['booking_date'] != '0000-00-00') ? $row['booking_date'] : date('d/m/Y', strtotime($row['created_at'])); ?></small></td>
                            <td><span class="badge rounded-pill bg-<?php echo ($st == 'ค้างชำระ') ? 'danger' : (($st == 'เสร็จสิ้น') ? 'success' : 'warning text-dark'); ?> px-3"><?php echo $st; ?></span></td>
                            <td><?php if(!empty($row['slip_image'])): ?><a href="uploads_slip/<?php echo $row['slip_image']; ?>" target="_blank" class="btn btn-sm btn-outline-info rounded-pill">ดูภาพ</a><?php else: ?>-<?php endif; ?></td>
                            <td>
                                <form action="update_status.php" method="POST" class="d-flex gap-1">
                                    <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                    <input type="text" name="download_link" class="form-control form-control-sm rounded-pill" value="<?php echo $row['download_link']; ?>" placeholder="แปะลิ้งค์">
                                    <button type="submit" name="btn_link" class="btn btn-sm btn-primary rounded-pill">บันทึก</button>
                                </form>
                            </td>
                            <td>
                                <div class="d-flex gap-1 justify-content-center">
                                    <form action="update_status.php" method="POST" class="d-flex gap-1">
                                        <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                        <select name="status" class="form-select form-select-sm rounded-pill" style="width: 100px;">
                                            <option value="รอดำเนินการ" <?php if($st=='รอดำเนินการ') echo 'selected'; ?>>รอตรวจ</option>
                                            <option value="เสร็จสิ้น" <?php if($st=='เสร็จสิ้น') echo 'selected'; ?>>สำเร็จ</option>
                                        </select>
                                        <button type="submit" name="btn_status" class="btn btn-sm btn-warning rounded-pill">ยืนยัน</button>
                                    </form>
                                    <a href="delete_booking.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger rounded-circle" onclick="return confirm('ลบรายการนี้?')"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="tab_add_order">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="table-custom p-4 p-md-5 bg-white shadow-sm">
                        <h4 class="fw-bold text-primary mb-4 text-center border-bottom pb-3">ลงทะเบียนออร์เดอร์ใหม่</h4>
                        <form action="admin_add_order_db.php" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6"><label class="fw-bold small">ชื่อลูกค้า</label><input type="text" name="customer_name" class="form-control" required></div>
                                <div class="col-md-6"><label class="fw-bold small">เบอร์โทรศัพท์</label><input type="text" name="customer_phone" class="form-control" required></div>
                                <div class="col-md-6"><label class="fw-bold small">แพ็กเกจ</label>
                                    <select name="package_name" class="form-select">
                                        <option value="จองคิวถ่ายภาพนอกสถานที่">จองคิวถ่ายภาพนอกสถานที่</option>
                                        <option value="จองคิวถ่ายภาพในสตูดิโอ">จองคิวถ่ายภาพในสตูดิโอ</option>
                                        <option value="รูปภาพพร้อมกรอบ 200 บาท">รูปภาพพร้อมกรอบ 200 บาท</option>
                                    </select>
                                </div>
                                <div class="col-md-6"><label class="fw-bold small">วันที่นัดหมาย</label><input type="date" name="booking_date" class="form-control" required></div>
                                <div class="col-md-8"><label class="fw-bold small">สถานที่</label><input type="text" name="location" class="form-control"></div>
                                <div class="col-md-4"><label class="fw-bold small">เวลาเริ่มงาน</label><input type="time" name="booking_time" class="form-control"></div>
                                <div class="col-12"><label class="fw-bold small">หมายเหตุ</label><textarea name="note" class="form-control" rows="2"></textarea></div>
                                <div class="col-12"><label class="fw-bold small">สถานะเริ่มต้น</label><div class="d-flex gap-3"><div class="form-check"><input class="form-check-input" type="radio" name="status" value="ค้างชำระ" checked><label class="form-check-label">ค้างชำระ</label></div><div class="form-check"><input class="form-check-input" type="radio" name="status" value="ชำระเงินแล้ว"><label class="form-check-label">ชำระแล้ว</label></div></div></div>
                            </div>
                            <button type="submit" name="btn_admin_add" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow mt-4">บันทึกข้อมูลออร์เดอร์</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade text-center" id="tab_calendar">
            <div id='calendar' class="shadow-sm"></div>
        </div>

        <div class="tab-pane fade" id="tab2">
            <div class="table-custom p-3 bg-white shadow-sm text-center">
                <table class="table table-hover"><thead><tr><th>ชื่อ</th><th>เบอร์โทร</th><th>ที่อยู่</th></tr></thead>
                <tbody><?php $res_u = mysqli_query($conn, "SELECT * FROM users WHERE role='user'"); while($u = mysqli_fetch_assoc($res_u)): ?><tr><td class="fw-bold"><?php echo $u['fullname']; ?></td><td><?php echo $u['phone']; ?></td><td><?php echo $u['address']; ?></td></tr><?php endwhile; ?></tbody></table>
            </div>
        </div>

        <div class="tab-pane fade text-center" id="tab3">
            <div class="card-stat p-5 d-inline-block w-100 shadow-sm">
                <i class="bi bi-images display-4 text-primary mb-3"></i>
                <h4 class="fw-bold">จัดการพอร์ตโฟลิโอผลงาน</h4>
                <p class="text-muted small">ไปหน้า อัปโหลด/ลบ รูปภาพผลงานหน้าเว็บไซต์</p>
                <a href="admin_portfolio.php" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow">เข้าสู่หน้าจัดการผลงาน</a>
            </div>
        </div>
    </div>
</div>

<?php foreach($bookings_data as $row): ?>
<div class="modal fade" id="m<?php echo $row['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg p-3">
            <div class="modal-body text-start">
                <h5 class="fw-bold text-primary mb-3 border-bottom pb-2">รายละเอียดการจอง #<?php echo $row['id']; ?></h5>
                <p><b>ลูกค้า:</b> <?php echo !empty($row['customer_name']) ? $row['customer_name'] : $row['fullname']; ?></p>
                <p><b>เบอร์:</b> <?php echo !empty($row['customer_phone']) ? $row['customer_phone'] : $row['phone']; ?></p>
                <p><b>สถานที่:</b> <span class="text-info"><?php echo !empty($row['location']) ? $row['location'] : 'ไม่ได้ระบุ'; ?></span></p>
                <p><b>เวลา:</b> <span class="text-info"><?php echo !empty($row['booking_time']) ? date('H:i', strtotime($row['booking_time'])) : '-'; ?> น.</span></p>
                <p><b>หมายเหตุ:</b> <small class="text-muted"><?php echo !empty($row['note']) ? $row['note'] : $row['address']; ?></small></p>
                <button class="btn btn-dark w-100 rounded-pill mt-3" data-bs-dismiss="modal">ปิด</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'th',
        initialView: 'dayGridMonth',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,listMonth' },
        events: [
            <?php
            $res_cal = mysqli_query($conn, "SELECT id, customer_name, package_name, booking_date, booking_time, status FROM bookings WHERE booking_date != '0000-00-00'");
            while($c = mysqli_fetch_assoc($res_cal)):
                $color = ($c['status'] == 'ค้างชำระ') ? '#dc3545' : (($c['status'] == 'เสร็จสิ้น') ? '#198754' : '#007bff');
            ?>
            {
                id: '<?php echo $c['id']; ?>',
                title: '<?php echo $c['customer_name'] . " (" . $c['package_name'] . ")"; ?>',
                start: '<?php echo $c['booking_date'] . ($c['booking_time'] ? "T".$c['booking_time'] : ""); ?>',
                color: '<?php echo $color; ?>'
            },
            <?php endwhile; ?>
        ],
        eventClick: function(info) {
            var modal = new bootstrap.Modal(document.getElementById('m' + info.event.id));
            modal.show();
        }
    });

    document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(el => {
        el.addEventListener('shown.bs.tab', e => {
            if(e.target.getAttribute('data-bs-target') == '#tab_calendar') calendar.render();
        });
    });
});
</script>
</body>
</html>