<?php
/**
 * DMB Brand Manager – API lưu dữ liệu trên hosting PHP (không cần cơ sở dữ liệu).
 *
 * - Dữ liệu lưu trong thư mục data/ (file .php có dòng chặn đầu nên không ai tải trực tiếp được).
 * - Hình ảnh lưu trong thư mục uploads/.
 * - Mật khẩu được tạo ngay lần đầu mở trang (lưu dạng mã hóa trong data/secret.php).
 *   Quên mật khẩu: xóa file data/secret.php rồi mở lại trang để đặt mật khẩu mới.
 *
 * Yêu cầu: PHP 7.2 trở lên. Thư mục data/ và uploads/ phải ghi được.
 */

const MAX_UPLOAD_MB = 10;      // dung lượng tối đa mỗi hình
const MAX_STATE_MB  = 40;      // dung lượng tối đa của toàn bộ dữ liệu (không tính hình)
const KEEP_BACKUPS  = 30;      // số bản lưu cũ giữ lại trong data/backups/

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('X-Content-Type-Options: nosniff');

$ROOT    = __DIR__;
$DATA    = $ROOT . '/data';
$UPLOADS = $ROOT . '/uploads';
$GUARD   = "<?php http_response_code(404); exit; ?>\n";

function out($arr, $code = 200) { http_response_code($code); echo json_encode($arr, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); exit; }
function fail($code, $msg) { out(['ok' => false, 'error' => $msg], $code); }
function read_guarded($file) {
    if (!is_file($file)) return null;
    $raw = file_get_contents($file);
    $p = strpos($raw, "\n");
    return $p === false ? null : substr($raw, $p + 1);
}
function write_guarded($file, $body) {
    global $GUARD;
    $tmp = $file . '.tmp' . bin2hex(random_bytes(4));
    if (file_put_contents($tmp, $GUARD . $body, LOCK_EX) === false) return false;
    return rename($tmp, $file);
}
function ensure_dirs() {
    global $DATA, $UPLOADS;
    foreach ([$DATA, $DATA . '/backups', $UPLOADS] as $d) {
        if (!is_dir($d) && !@mkdir($d, 0755, true)) fail(500, 'Không tạo được thư mục ' . basename($d) . '. Hãy tạo thư mục và cấp quyền ghi (755 hoặc 775).');
        if (!is_writable($d)) fail(500, 'Thư mục ' . basename($d) . ' chưa có quyền ghi. Hãy đặt quyền 755 hoặc 775.');
    }
    if (!is_file($DATA . '/index.html')) @file_put_contents($DATA . '/index.html', '');
}
function secret() {
    global $DATA;
    $j = read_guarded($DATA . '/secret.php');
    return $j ? json_decode($j, true) : null;
}
function key_in() { return isset($_SERVER['HTTP_X_DMB_KEY']) ? (string)$_SERVER['HTTP_X_DMB_KEY'] : ''; }
function can_edit($s) { $k = key_in(); return $s && $k !== '' && password_verify($k, $s['edit']); }
function can_view($s) {
    if (!$s) return false;
    if (empty($s['view'])) return true;
    $k = key_in();
    return $k !== '' && (password_verify($k, $s['view']) || password_verify($k, $s['edit']));
}
function state_meta() {
    global $DATA;
    $j = read_guarded($DATA . '/meta.php');
    return $j ? json_decode($j, true) : ['rev' => 0, 'savedAt' => null];
}

$a = isset($_GET['a']) ? $_GET['a'] : '';
ensure_dirs();
$s = secret();

switch ($a) {
case 'ping':
    out(['ok' => true, 'app' => 'DMB-brand', 'setup' => (bool)$s, 'canView' => can_view($s), 'canEdit' => can_edit($s),
         'needViewPassword' => $s ? !empty($s['view']) : false, 'php' => PHP_VERSION]);

case 'setup':
    if ($s) fail(403, 'Trang đã có mật khẩu. Muốn đặt lại, hãy xóa file data/secret.php trên hosting.');
    $in = json_decode(file_get_contents('php://input'), true);
    $edit = isset($in['edit']) ? (string)$in['edit'] : '';
    $view = isset($in['view']) ? (string)$in['view'] : '';
    if (strlen($edit) < 6) fail(400, 'Mật khẩu chỉnh sửa cần ít nhất 6 ký tự.');
    $sec = ['edit' => password_hash($edit, PASSWORD_DEFAULT), 'view' => $view !== '' ? password_hash($view, PASSWORD_DEFAULT) : '', 'created' => date('c')];
    if (!write_guarded($DATA . '/secret.php', json_encode($sec))) fail(500, 'Không ghi được data/secret.php.');
    out(['ok' => true]);

case 'rev':
    if (!can_view($s)) fail(401, 'Cần mật khẩu.');
    $m = state_meta();
    out(['ok' => true, 'rev' => (int)$m['rev'], 'savedAt' => $m['savedAt']]);

case 'load':
    if (!$s) fail(428, 'Chưa đặt mật khẩu.');
    if (!can_view($s)) fail(401, 'Cần mật khẩu để xem.');
    $m = state_meta();
    $st = read_guarded($DATA . '/state.php');
    echo '{"ok":true,"rev":' . (int)$m['rev'] . ',"savedAt":' . json_encode($m['savedAt']) . ',"state":' . ($st !== null && $st !== '' ? $st : 'null') . '}';
    exit;

case 'save':
    if (!can_edit($s)) fail(401, 'Sai mật khẩu chỉnh sửa.');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail(405, 'Cần POST.');
    $raw = file_get_contents('php://input');
    if (strlen($raw) > MAX_STATE_MB * 1048576) fail(413, 'Dữ liệu quá lớn.');
    $in = json_decode($raw, true);
    if (!is_array($in) || !isset($in['state']) || !is_array($in['state']) || !isset($in['state']['items'])) fail(400, 'Dữ liệu không đúng định dạng.');
    $lock = fopen($DATA . '/.lock', 'c');
    flock($lock, LOCK_EX);
    $m = state_meta();
    if (empty($in['force']) && (int)$in['baseRev'] !== (int)$m['rev']) { flock($lock, LOCK_UN); fail(409, 'Có bản mới hơn trên máy chủ.'); }
    if (is_file($DATA . '/state.php')) {
        @copy($DATA . '/state.php', $DATA . '/backups/state-' . date('Ymd-His') . '-r' . (int)$m['rev'] . '.php');
        $old = glob($DATA . '/backups/state-*.php');
        if ($old && count($old) > KEEP_BACKUPS) { sort($old); foreach (array_slice($old, 0, count($old) - KEEP_BACKUPS) as $f) @unlink($f); }
    }
    $body = json_encode($in['state'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($body === false || !write_guarded($DATA . '/state.php', $body)) { flock($lock, LOCK_UN); fail(500, 'Không ghi được dữ liệu. Kiểm tra quyền ghi thư mục data/.'); }
    $m = ['rev' => (int)$m['rev'] + 1, 'savedAt' => date('c')];
    write_guarded($DATA . '/meta.php', json_encode($m));
    flock($lock, LOCK_UN);
    out(['ok' => true, 'rev' => $m['rev'], 'savedAt' => $m['savedAt']]);

case 'upload':
    if (!can_edit($s)) fail(401, 'Sai mật khẩu chỉnh sửa.');
    if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) fail(400, 'Không nhận được file (có thể vượt giới hạn upload_max_filesize của hosting).');
    $f = $_FILES['file'];
    if ($f['size'] > MAX_UPLOAD_MB * 1048576) fail(413, 'Hình lớn hơn ' . MAX_UPLOAD_MB . ' MB.');
    $info = @getimagesize($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    if (!$info || !isset($ext[$info['mime']])) fail(415, 'Chỉ nhận hình JPG, PNG, GIF hoặc WEBP.');
    $sub = date('Y') . '/' . date('m');
    if (!is_dir($UPLOADS . '/' . $sub) && !@mkdir($UPLOADS . '/' . $sub, 0755, true)) fail(500, 'Không tạo được thư mục uploads/' . $sub . '.');
    $id = date('Ymd-His') . '-' . bin2hex(random_bytes(5));
    $name = $id . '.' . $ext[$info['mime']];
    if (!move_uploaded_file($f['tmp_name'], $UPLOADS . '/' . $sub . '/' . $name)) fail(500, 'Không lưu được hình. Kiểm tra quyền ghi thư mục uploads/.');
    out(['ok' => true, 'id' => $id, 'url' => 'uploads/' . $sub . '/' . $name]);

default:
    fail(400, 'Thiếu tham số a.');
}
