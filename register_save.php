<?php
include 'db.php';
// Start output buffering to prevent stray output (e.g., accidental '1') from appearing on the final page
if (!ob_get_level())
    ob_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit("ไม่สามารถเข้าถึงหน้านี้ได้");
}

// รับค่าและ sanitize
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$date_of_birth = $_POST['date_of_birth'] ?? '';
$gender = $_POST['gender'] ?? '';
$category_id = intval($_POST['category_id'] ?? 0);
$shirt_size = trim($_POST['shirt_size'] ?? '');
$shipping_id = intval($_POST['shipping_id'] ?? 0);

if (
    $first_name === '' || $last_name === '' ||
    $date_of_birth === '' || $gender === '' ||
    $category_id <= 0 || $shirt_size === '' ||
    $shipping_id <= 0
) {
    exit("<div class='error'>กรุณากรอกข้อมูลให้ครบและถูกต้อง</div>");
}

try {
    // Ensure reference tables exist and have default rows (idempotent)
    $conn->query("CREATE TABLE IF NOT EXISTS shipping_option (
        shipping_id INT PRIMARY KEY,
        shipping_name VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    $conn->query("INSERT INTO shipping_option (shipping_id, shipping_name) VALUES (1, 'EMS'), (2, 'รับหน้างาน') ON DUPLICATE KEY UPDATE shipping_name=VALUES(shipping_name);");

    $conn->query("CREATE TABLE IF NOT EXISTS category (
        category_id INT PRIMARY KEY,
        category_name VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    $conn->query("INSERT INTO category (category_id, category_name) VALUES (1, 'Mini Marathon'), (2, 'Half Marathon') ON DUPLICATE KEY UPDATE category_name=VALUES(category_name);");

    // ตรวจสอบ shipping_id — ถ้าตารางหรือแถวหาย ให้สร้างค่าเริ่มต้นอัตโนมัติ
    $stmt = $conn->prepare("SELECT 1 FROM shipping_option WHERE shipping_id = ?");
    if (!$stmt) {
        // Table might not exist (errno 1146) OR column missing (errno 1054). Handle both by creating/altering and seeding defaults.
        if ($conn->errno === 1146) {
            $create = "CREATE TABLE IF NOT EXISTS shipping_option (
                shipping_id INT PRIMARY KEY,
                shipping_name VARCHAR(100) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            if (!$conn->query($create))
                throw new Exception('ไม่สามารถสร้างตาราง shipping_option: ' . $conn->error);
            $seed_sql = "INSERT INTO shipping_option (shipping_id, shipping_name) VALUES (1, 'EMS'), (2, 'รับหน้างาน') ON DUPLICATE KEY UPDATE shipping_name=VALUES(shipping_name)";
            if (!$conn->query($seed_sql)) {
                if ($conn->errno === 1054) {
                    // Missing column -> try to add it then retry
                    $alter = "ALTER TABLE shipping_option ADD COLUMN IF NOT EXISTS shipping_name VARCHAR(100) NOT NULL DEFAULT ''";
                    if (!$conn->query($alter)) {
                        // Fallback for older MySQL: try without IF NOT EXISTS and ignore duplicate column error
                        $res = $conn->query("ALTER TABLE shipping_option ADD COLUMN shipping_name VARCHAR(100) NOT NULL DEFAULT ''");
                        if (!$res && $conn->errno !== 1060)
                            throw new Exception('ไม่สามารถเพิ่มคอลัมน์ shipping_name: ' . $conn->error);
                    }
                    if (!$conn->query($seed_sql))
                        throw new Exception('ไม่สามารถเพิ่มค่าเริ่มต้น shipping_option หลังเพิ่มคอลัมน์: ' . $conn->error);
                } else {
                    throw new Exception('ไม่สามารถเพิ่มค่าเริ่มต้น shipping_option: ' . $conn->error);
                }
            }
            $stmt = $conn->prepare("SELECT 1 FROM shipping_option WHERE shipping_id = ?");
            if (!$stmt)
                throw new Exception('Prepare failed (shipping_option recheck): ' . $conn->error);
        } elseif ($conn->errno === 1054) {
            // Unknown column -> add expected column and seed defaults
            // Use ADD COLUMN IF NOT EXISTS where supported
            $alter = "ALTER TABLE shipping_option ADD COLUMN IF NOT EXISTS shipping_name VARCHAR(100) NOT NULL DEFAULT ''";
            if (!$conn->query($alter)) {
                // Fallback for older MySQL versions: try without IF NOT EXISTS and ignore duplicate column error (1060)
                $res = $conn->query("ALTER TABLE shipping_option ADD COLUMN shipping_name VARCHAR(100) NOT NULL DEFAULT ''");
                if (!$res && $conn->errno !== 1060)
                    throw new Exception('ไม่สามารถเพิ่มคอลัมน์ shipping_name: ' . $conn->error);
            }
            $conn->query("INSERT INTO shipping_option (shipping_id, shipping_name) VALUES (1, 'EMS'), (2, 'รับหน้างาน') ON DUPLICATE KEY UPDATE shipping_name=VALUES(shipping_name)");
            $stmt = $conn->prepare("SELECT 1 FROM shipping_option WHERE shipping_id = ?");
            if (!$stmt)
                throw new Exception('Prepare failed (shipping_option recheck after alter): ' . $conn->error);
        } else {
            throw new Exception('Prepare failed (shipping_option check): ' . $conn->error);
        }
    }
    $stmt->bind_param('i', $shipping_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 0) {
        // Close current stmt before running other queries to avoid "Commands out of sync"
        $stmt->free_result();
        $stmt->close();

        // If table exists but empty, seed defaults and recheck
        $res = $conn->query("SELECT COUNT(*) AS cnt FROM shipping_option");
        if ($res) {
            $row = $res->fetch_assoc();
            if (intval($row['cnt']) === 0) {
                $seed_sql = "INSERT INTO shipping_option (shipping_id, shipping_name) VALUES (1, 'EMS'), (2, 'รับหน้างาน')";
                if (!$conn->query($seed_sql)) {
                    if ($conn->errno === 1054) {
                        $alter = "ALTER TABLE shipping_option ADD COLUMN IF NOT EXISTS shipping_name VARCHAR(100) NOT NULL DEFAULT ''";
                        if (!$conn->query($alter)) {
                            $res2 = $conn->query("ALTER TABLE shipping_option ADD COLUMN shipping_name VARCHAR(100) NOT NULL DEFAULT ''");
                            if (!$res2 && $conn->errno !== 1060)
                                throw new Exception('ไม่สามารถเพิ่มคอลัมน์ shipping_name: ' . $conn->error);
                        }
                        if (!$conn->query($seed_sql))
                            throw new Exception('ไม่สามารถเพิ่มค่าเริ่มต้น shipping_option หลังเพิ่มคอลัมน์: ' . $conn->error);
                    } else {
                        throw new Exception('ไม่สามารถเพิ่มค่าเริ่มต้น shipping_option: ' . $conn->error);
                    }
                }
                // re-prepare and recheck
                $stmt = $conn->prepare("SELECT 1 FROM shipping_option WHERE shipping_id = ?");
                if (!$stmt)
                    throw new Exception('Prepare failed (shipping_option recheck): ' . $conn->error);
                $stmt->bind_param('i', $shipping_id);
                $stmt->execute();
                $stmt->store_result();
            } else {
                // re-prepare and recheck
                $stmt = $conn->prepare("SELECT 1 FROM shipping_option WHERE shipping_id = ?");
                if (!$stmt)
                    throw new Exception('Prepare failed (shipping_option recheck): ' . $conn->error);
                $stmt->bind_param('i', $shipping_id);
                $stmt->execute();
                $stmt->store_result();
            }
        } else {
            throw new Exception('ไม่สามารถตรวจสอบ shipping_option: ' . $conn->error);
        }
    }
    if ($stmt->num_rows === 0) {
        throw new Exception('รหัสการจัดส่งไม่ถูกต้อง กรุณาเลือกวิธีการจัดส่งที่มีอยู่');
    }
    $stmt->close();

    // ตรวจสอบ category_id — สร้างตารางและค่าเริ่มต้นถ้าจำเป็น (handle missing column)
    $stmt = $conn->prepare("SELECT 1 FROM category WHERE category_id = ?");
    if (!$stmt) {
        if ($conn->errno === 1146) {
            $create = "CREATE TABLE IF NOT EXISTS category (
                category_id INT PRIMARY KEY,
                category_name VARCHAR(100) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            if (!$conn->query($create))
                throw new Exception('ไม่สามารถสร้างตาราง category: ' . $conn->error);
            $seed_sql = "INSERT INTO category (category_id, category_name) VALUES (1, 'Mini Marathon'), (2, 'Half Marathon') ON DUPLICATE KEY UPDATE category_name=VALUES(category_name)";
            if (!$conn->query($seed_sql)) {
                if ($conn->errno === 1054) {
                    $alter = "ALTER TABLE category ADD COLUMN IF NOT EXISTS category_name VARCHAR(100) NOT NULL DEFAULT ''";
                    if (!$conn->query($alter)) {
                        $res = $conn->query("ALTER TABLE category ADD COLUMN category_name VARCHAR(100) NOT NULL DEFAULT ''");
                        if (!$res && $conn->errno !== 1060)
                            throw new Exception('ไม่สามารถเพิ่มคอลัมน์ category_name: ' . $conn->error);
                    }
                    if (!$conn->query($seed_sql))
                        throw new Exception('ไม่สามารถเพิ่มค่าเริ่มต้น category หลังเพิ่มคอลัมน์: ' . $conn->error);
                } else {
                    throw new Exception('ไม่สามารถเพิ่มค่าเริ่มต้น category: ' . $conn->error);
                }
            }
            $stmt = $conn->prepare("SELECT 1 FROM category WHERE category_id = ?");
            if (!$stmt)
                throw new Exception('Prepare failed (category recheck): ' . $conn->error);
        } elseif ($conn->errno === 1054) {
            $alter = "ALTER TABLE category ADD COLUMN IF NOT EXISTS category_name VARCHAR(100) NOT NULL DEFAULT ''";
            if (!$conn->query($alter)) {
                $res = $conn->query("ALTER TABLE category ADD COLUMN category_name VARCHAR(100) NOT NULL DEFAULT ''");
                if (!$res && $conn->errno !== 1060)
                    throw new Exception('ไม่สามารถเพิ่มคอลัมน์ category_name: ' . $conn->error);
            }
            $conn->query("INSERT INTO category (category_id, category_name) VALUES (1, 'Mini Marathon'), (2, 'Half Marathon') ON DUPLICATE KEY UPDATE category_name=VALUES(category_name)");
            $stmt = $conn->prepare("SELECT 1 FROM category WHERE category_id = ?");
            if (!$stmt)
                throw new Exception('Prepare failed (category recheck after alter): ' . $conn->error);
        } else {
            throw new Exception('Prepare failed (category check): ' . $conn->error);
        }
    }
    $stmt->bind_param('i', $category_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 0) {
        // Close current stmt before running other queries to avoid "Commands out of sync"
        $stmt->free_result();
        $stmt->close();

        // seed defaults if table empty
        $res = $conn->query("SELECT COUNT(*) AS cnt FROM category");
        if ($res) {
            $row = $res->fetch_assoc();
            if (intval($row['cnt']) === 0) {
                $seed_sql = "INSERT INTO category (category_id, category_name) VALUES (1, 'Mini Marathon'), (2, 'Half Marathon')";
                if (!$conn->query($seed_sql)) {
                    if ($conn->errno === 1054) {
                        $alter = "ALTER TABLE category ADD COLUMN IF NOT EXISTS category_name VARCHAR(100) NOT NULL DEFAULT ''";
                        if (!$conn->query($alter)) {
                            $res2 = $conn->query("ALTER TABLE category ADD COLUMN category_name VARCHAR(100) NOT NULL DEFAULT ''");
                            if (!$res2 && $conn->errno !== 1060)
                                throw new Exception('ไม่สามารถเพิ่มคอลัมน์ category_name: ' . $conn->error);
                        }
                        if (!$conn->query($seed_sql))
                            throw new Exception('ไม่สามารถเพิ่มค่าเริ่มต้น category หลังเพิ่มคอลัมน์: ' . $conn->error);
                    } else {
                        throw new Exception('ไม่สามารถเพิ่มค่าเริ่มต้น category: ' . $conn->error);
                    }
                }
                // re-prepare and recheck
                $stmt = $conn->prepare("SELECT 1 FROM category WHERE category_id = ?");
                if (!$stmt)
                    throw new Exception('Prepare failed (category recheck): ' . $conn->error);
                $stmt->bind_param('i', $category_id);
                $stmt->execute();
                $stmt->store_result();
            } else {
                // re-prepare and recheck
                $stmt = $conn->prepare("SELECT 1 FROM category WHERE category_id = ?");
                if (!$stmt)
                    throw new Exception('Prepare failed (category recheck): ' . $conn->error);
                $stmt->bind_param('i', $category_id);
                $stmt->execute();
                $stmt->store_result();
            }
        } else {
            throw new Exception('ไม่สามารถตรวจสอบ category: ' . $conn->error);
        }
    }
    if ($stmt->num_rows === 0) {
        throw new Exception('รหัสประเภทการแข่งขันไม่ถูกต้อง');
    }
    $stmt->close();

    // เริ่ม transaction
    $conn->begin_transaction();

    // บันทึก runner ด้วย prepared statement
    $stmt = $conn->prepare("INSERT INTO runner (first_name, last_name, date_of_birth, gender) VALUES (?, ?, ?, ?)");
    if (!$stmt)
        throw new Exception('Prepare failed (insert runner): ' . $conn->error);
    $stmt->bind_param('ssss', $first_name, $last_name, $date_of_birth, $gender);
    if (!$stmt->execute())
        throw new Exception('Execute failed (insert runner): ' . $stmt->error);
    $runner_id = $conn->insert_id;
    $stmt->close();

    // บันทึก registration ด้วย prepared statement
    $stmt = $conn->prepare("INSERT INTO registration (runner_id, category_id, shipping_id, shirt_size, status) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt)
        throw new Exception('Prepare failed (insert registration): ' . $conn->error);
    $status = 'Pending';
    $stmt->bind_param('iiiss', $runner_id, $category_id, $shipping_id, $shirt_size, $status);
    if (!$stmt->execute())
        throw new Exception('Execute failed (insert registration): ' . $stmt->error);
    $stmt->close();

    $conn->commit();

    // Clear any stray output and show a full page success message centered and styled
    if (ob_get_length())
        ob_clean();
    // Inline fallback CSS to guarantee visibility even if external CSS fails
    echo "<!doctype html><html><head><meta charset=\"utf-8\"><meta name=\"viewport\" content=\"width=device-width,initial-scale=1\"><title>สมัครสำเร็จ</title>";
    echo "<style>body{margin:0;font-family:Arial,Helvetica,sans-serif;background:linear-gradient(135deg,#0d47a1,#1976d2);} .message-overlay{position:fixed;inset:0;display:flex;align-items:center;justify-content:center} .message-card{background:#fff;padding:24px;border-radius:12px;max-width:520px;width:92%;box-shadow:0 20px 40px rgba(0,0,0,.25);text-align:center} .msg-icon{font-size:48px;margin-bottom:10px} .msg-actions{display:flex;gap:10px;justify-content:center;margin-top:14px}.btn{background:#fbc02d;padding:10px 16px;border-radius:8px;text-decoration:none;color:#111;font-weight:700}.btn-secondary{background:transparent;border:2px solid rgba(13,71,161,.12);padding:10px 16px;border-radius:8px;color:#0d47a1;text-decoration:none}.debug-banner{position:fixed;left:12px;top:12px;background:rgba(255,255,255,0.9);padding:6px 10px;border-radius:8px;color:#0d47a1;font-weight:700;z-index:99999}</style>";
    // small debug banner to verify HTML loaded
    echo "<div class=\"debug-banner\">SUCCESS</div>";
    echo "<body>";
    echo "<div class=\"message-overlay\"><div class=\"message-card success\">";
    echo "<div class=\"msg-icon\">🎉</div>";
    echo "<h2>สมัครงานวิ่งสำเร็จ</h2>";
    echo "<p class=\"muted\">ขอบคุณ! ข้อมูลของคุณถูกบันทึกเรียบร้อยแล้ว</p>";
    echo "<div class=\"msg-actions\"><a class=\"btn\" href=\"register.php\">สมัครอีกคน</a> <a class=\"btn-secondary\" href=\"register.php\">กลับสู่หน้าหลัก</a></div>";
    echo "</div></div></body></html>";

    // Flush and end buffering then exit to ensure page is delivered cleanly
    if (ob_get_length()) {
        @ob_flush();
        @flush();
        @ob_end_flush();
    }
    exit();

} catch (Exception $e) {
    // ยกเลิก transaction ถ้าเปิดอยู่
    if ($conn->connect_errno === 0) {
        @$conn->rollback();
    }

    // ข้อความแจ้งเตือนที่ชัดเจน
    $msg = $e->getMessage();

    // ถ้าเป็นปัญหาเรื่องตารางหายหรือคอลัมน์หาย ให้แนะนำการรัน seed
    if (stripos($msg, 'unknown table') !== false || stripos($msg, "doesn't exist") !== false) {
        $msg .= ' — หากตารางยังไม่ถูกสร้าง ให้รันไฟล์ seed.sql ในโฟลเดอร์โปรเจคเพื่อเพิ่มข้อมูลอ้างอิง (shipping_option, category)';
    }

    $safeMsg = htmlspecialchars($msg);
    if (ob_get_length())
        ob_clean();
    echo "<!doctype html><html><head><meta charset=\"utf-8\"><meta name=\"viewport\" content=\"width=device-width,initial-scale=1\"><title>เกิดข้อผิดพลาด</title>";
    echo "<style>body{margin:0;font-family:Arial,Helvetica,sans-serif;background:linear-gradient(135deg,#0d47a1,#1976d2);} .message-overlay{position:fixed;inset:0;display:flex;align-items:center;justify-content:center} .message-card{background:#fff;padding:24px;border-radius:12px;max-width:520px;width:92%;box-shadow:0 20px 40px rgba(0,0,0,.25);text-align:center} .msg-icon{font-size:46px;margin-bottom:10px} .msg-actions{display:flex;gap:10px;justify-content:center;margin-top:14px}.btn-secondary{background:transparent;border:2px solid rgba(13,71,161,.12);padding:10px 16px;border-radius:8px;color:#0d47a1;text-decoration:none;font-weight:700}.debug-banner{position:fixed;left:12px;top:12px;background:rgba(255,255,255,0.9);padding:6px 10px;border-radius:8px;color:#0d47a1;font-weight:700;z-index:99999}</style>";
    // small debug banner to verify HTML loaded
    echo "<div class=\"debug-banner\">ERROR</div>";
    echo "<body>";
    echo "<div class=\"message-overlay\"><div class=\"message-card error\">";
    echo "<div class=\"msg-icon\">⚠️</div>";
    echo "<h2>เกิดข้อผิดพลาด</h2>";
    echo "<p class=\"muted\">" . $safeMsg . "</p>";
    echo "<div class=\"msg-actions\"><a class=\"btn-secondary\" href=\"register.php\">กลับไปหน้าแบบฟอร์ม</a></div>";
    echo "</div></div></body></html>";

    if (ob_get_length()) {
        @ob_flush();
        @flush();
        @ob_end_flush();
    }
    exit();
}

$conn->close();
?>