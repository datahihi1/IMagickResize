<?php
/**
 * Imagick Processor API
 * PHP 8.x + ext-imagick (ImageMagick)
 * Endpoint: api/process.php
 */

declare(strict_types=1);

// ── Cấu hình
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('OUTPUT_DIR', __DIR__ . '/../output/');
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50 MB
define('ALLOWED_TYPES', ['image/jpeg','image/png','image/webp','image/gif','image/bmp','image/tiff','image/avif']);
define('MAX_DIMENSION', 10000); // px tối đa

// ── CORS & JSON header
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ── Tạo thư mục nếu chưa có
foreach ([UPLOAD_DIR, OUTPUT_DIR] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// ── Router
$action = $_GET['action'] ?? 'status';

try {
    match ($action) {
        'status'  => handleStatus(),
        'process' => handleProcess(),
        'results' => handleResults(),
        'delete'  => handleDelete(),
        default   => jsonError('Hành động không hợp lệ', 400),
    };
} catch (Throwable $e) {
    jsonError($e->getMessage(), 500);
}

// ═══════════════════════════════════════════
// ── Kiểm tra trạng thái server
// ═══════════════════════════════════════════
function handleStatus(): void
{
    if (!extension_loaded('imagick')) {
        jsonError('Extension Imagick chưa được cài đặt. Chạy: apt install php-imagick', 500);
    }

    $imagick = new Imagick();
    $formats = $imagick->queryFormats();

    jsonSuccess([
        'ok'              => true,
        'php_version'     => PHP_VERSION,
        'imagick_version' => Imagick::getVersion()['versionString'] ?? 'unknown',
        'supported_fmt'   => array_values(array_filter($formats, fn($f) => in_array($f, ['JPEG','PNG','WEBP','AVIF','TIFF','GIF','BMP']))),
        'upload_dir'      => is_writable(UPLOAD_DIR) ? 'writable' : 'readonly',
        'output_dir'      => is_writable(OUTPUT_DIR) ? 'writable' : 'readonly',
        'memory_limit'    => ini_get('memory_limit'),
        'max_upload'      => ini_get('upload_max_filesize'),
    ]);
}

// ═══════════════════════════════════════════
// ── Xử lý ảnh
// ═══════════════════════════════════════════
function handleProcess(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        jsonError('Phương thức không hợp lệ', 405);
    }

    // ── Validate file upload
    if (empty($_FILES['image'])) {
        jsonError('Không tìm thấy file ảnh', 400);
    }

    $file = $_FILES['image'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        jsonError('Lỗi upload: ' . uploadErrorMessage($file['error']), 400);
    }

    if ($file['size'] > MAX_FILE_SIZE) {
        jsonError('File quá lớn. Tối đa 50MB.', 413);
    }

    // ── Kiểm tra MIME thực tế (không tin vào browser)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);

    if (!in_array($mimeType, ALLOWED_TYPES, true)) {
        jsonError("Định dạng không hỗ trợ: {$mimeType}", 415);
    }

    // ── Parse config
    $rawConfig = $_POST['config'] ?? '{}';
    $cfg = json_decode($rawConfig, true) ?: [];

    $config = [
        'width'      => clampInt($cfg['width'] ?? 1920, 1, MAX_DIMENSION),
        'height'     => clampInt($cfg['height'] ?? 1080, 1, MAX_DIMENSION),
        'quality'    => clampInt($cfg['quality'] ?? 90, 1, 100),
        'format'     => sanitizeFormat($cfg['format'] ?? 'jpg'),
        'resize_mode'=> $cfg['resize_mode'] ?? 'fit',
        'gravity'    => $cfg['gravity'] ?? 'Center',

        // Sharpen
        'sharpen'     => (bool)($cfg['sharpen'] ?? false),
        'sharp_radius'=> (float)($cfg['sharp_radius'] ?? 0),
        'sharp_sigma' => (float)($cfg['sharp_sigma'] ?? 0.5),
        'sharp_amount'=> (float)($cfg['sharp_amount'] ?? 0.7),
        'sharp_thresh'=> (float)($cfg['sharp_thresh'] ?? 0.02),

        // Color adjustments
        'brightness'  => clampInt($cfg['brightness'] ?? 0, -100, 100),
        'contrast'    => clampInt($cfg['contrast'] ?? 0, -100, 100),
        'saturation'  => clampInt($cfg['saturation'] ?? 0, -100, 100),
        'hue'         => clampInt($cfg['hue'] ?? 0, -180, 180),
        'gamma'       => clampFloat($cfg['gamma'] ?? 1.0, 0.1, 3.0),

        // Rotate / Flip
        'rotate'      => (int)($cfg['rotate'] ?? 0),
        'flip'        => $cfg['flip'] ?? '',

        // Filter
        'filter'      => $cfg['filter'] ?? '',

        // Watermark text
        'watermark'   => (bool)($cfg['watermark'] ?? false),
        'wm_text'     => substr(strip_tags($cfg['wm_text'] ?? ''), 0, 200),
        'wm_pos'      => $cfg['wm_pos'] ?? 'SouthEast',
        'wm_size'     => clampInt($cfg['wm_size'] ?? 24, 8, 200),
        'wm_color'    => validateColor($cfg['wm_color'] ?? '#ffffff'),
        'wm_opacity'  => clampInt($cfg['wm_opacity'] ?? 50, 5, 100),
        'wm_angle'    => clampInt($cfg['wm_angle'] ?? 0, -360, 360),
        'wm_font'     => sanitizeFont($cfg['wm_font'] ?? 'Arial'),
    ];

    // ── Lưu file tạm
    $tmpPath = UPLOAD_DIR . uniqid('img_', true) . '_' . basename($file['name']);
    if (!move_uploaded_file($file['tmp_name'], $tmpPath)) {
        jsonError('Không thể lưu file upload', 500);
    }

    try {
        $result = processImage($tmpPath, $config, $file['name']);
        jsonSuccess($result);
    } finally {
        @unlink($tmpPath); // Xoá file tạm
    }
}

// ═══════════════════════════════════════════
// ── Core: Xử lý ảnh với Imagick
// ═══════════════════════════════════════════
function processImage(string $inputPath, array $cfg, string $originalName): array
{
    $img = new Imagick($inputPath);

    // Tự động xoay theo EXIF
    if (method_exists($img, 'autoOrient')) {
        $img->autoOrient();
    } elseif (method_exists($img, 'autoOrientImage')) {
        $img->autoOrientImage();
    } else {
        $orientation = $img->getImageOrientation();
        switch ($orientation) {
            case Imagick::ORIENTATION_TOPRIGHT:
                $img->flopImage();
                break;
            case Imagick::ORIENTATION_BOTTOMRIGHT:
                $img->rotateImage(new ImagickPixel('none'), 180);
                break;
            case Imagick::ORIENTATION_BOTTOMLEFT:
                $img->flopImage();
                $img->rotateImage(new ImagickPixel('none'), 180);
                break;
            case Imagick::ORIENTATION_LEFTTOP:
                $img->flopImage();
                $img->rotateImage(new ImagickPixel('none'), -90);
                break;
            case Imagick::ORIENTATION_RIGHTTOP:
                $img->rotateImage(new ImagickPixel('none'), 90);
                break;
            case Imagick::ORIENTATION_RIGHTBOTTOM:
                $img->flopImage();
                $img->rotateImage(new ImagickPixel('none'), 90);
                break;
            case Imagick::ORIENTATION_LEFTBOTTOM:
                $img->rotateImage(new ImagickPixel('none'), -90);
                break;
        }
        $img->setImageOrientation(Imagick::ORIENTATION_TOPLEFT);
    }

    // ── 1. Xoay / Lật
    if ($cfg['rotate'] !== 0) {
        $bg = new ImagickPixel('none');
        $img->rotateImage($bg, $cfg['rotate']);
    }
    if ($cfg['flip'] === 'horizontal') {
        $img->flopImage();
    } elseif ($cfg['flip'] === 'vertical') {
        $img->flipImage();
    } elseif ($cfg['flip'] === 'both') {
        $img->flopImage();
        $img->flipImage();
    }

    // ── 2. Resize theo mode
    [$origW, $origH] = [$img->getImageWidth(), $img->getImageHeight()];
    $targetW = $cfg['width'];
    $targetH = $cfg['height'];

    switch ($cfg['resize_mode']) {
        case 'exact':
            // Kích thước cố định (có thể méo)
            $img->resizeImage($targetW, $targetH, Imagick::FILTER_LANCZOS, 1, false);
            break;

        case 'fill':
            // Fill và crop
            $img->cropThumbnailImage($targetW, $targetH);
            break;

        case 'width_only':
            $ratio = $targetW / $origW;
            $img->resizeImage($targetW, (int)round($origH * $ratio), Imagick::FILTER_LANCZOS, 1);
            break;

        case 'height_only':
            $ratio = $targetH / $origH;
            $img->resizeImage((int)round($origW * $ratio), $targetH, Imagick::FILTER_LANCZOS, 1);
            break;

        case 'thumbnail':
            // Thumbnail vuông có crop trung tâm
            $img->cropThumbnailImage($targetW, $targetW);
            break;

        case 'fit':
        default:
            // Giữ tỉ lệ, fit trong khung
            $img->resizeImage($targetW, $targetH, Imagick::FILTER_LANCZOS, 1, true);
            break;
    }

    // ── 3. Điều chỉnh màu sắc
    if ($cfg['brightness'] !== 0 || $cfg['contrast'] !== 0) {
        // Imagick brightness: 0=black, 100=original, 200=white
        // Contrast: -50 to +50
        $bright = 100 + $cfg['brightness'];
        $contrast = $cfg['contrast'] / 2;
        $img->brightnessContrastImage($bright, $contrast);
    }

    if ($cfg['saturation'] !== 0 || $cfg['hue'] !== 0) {
        // modifyImage: hue 0-200 (100=no change), sat 0-200, lum 0-200
        $hue = 100 + $cfg['hue'] / 1.8;
        $sat = 100 + $cfg['saturation'];
        $img->modulateImage(100, $sat, $hue);
    }

    if ($cfg['gamma'] !== 1.0) {
        $img->gammaImage($cfg['gamma']);
    }

    // ── 4. Bộ lọc đặc biệt
    switch ($cfg['filter']) {
        case 'grayscale':
            $img->setImageColorspace(Imagick::COLORSPACE_GRAY);
            break;

        case 'sepia':
            $img->setImageColorspace(Imagick::COLORSPACE_GRAY);
            $img->sepiaToneImage(80);
            break;

        case 'negative':
            $img->negateImage(false);
            break;

        case 'vintage':
            $img->modulateImage(100, 80, 100);
            $img->sepiaToneImage(20);
            break;

        case 'cinematic':
            // Lift blacks, crush highlights
            $img->brightnessContrastImage(90, 15);
            $img->modulateImage(100, 85, 100);
            break;

        case 'cool':
            $img->colorizeImage(new ImagickPixel('#0066ff'), new ImagickPixel('rgb(100,100,100)'));
            break;

        case 'warm':
            $img->colorizeImage(new ImagickPixel('#ff6600'), new ImagickPixel('rgb(100,100,100)'));
            break;

        case 'fade':
            $img->brightnessContrastImage(110, -20);
            $img->modulateImage(100, 75, 100);
            break;
    }

    // ── 5. Làm nét (Sharpen)
    if ($cfg['sharpen']) {
        $img->unsharpMaskImage(
            $cfg['sharp_radius'],
            $cfg['sharp_sigma'],
            $cfg['sharp_amount'],
            $cfg['sharp_thresh']
        );
    }

    // ── 6. Watermark text
    if ($cfg['watermark'] && !empty($cfg['wm_text'])) {
        applyTextWatermark($img, $cfg);
    }

    // ── 7. Thiết lập định dạng xuất
    $ext = $cfg['format'];
    $img->setImageFormat(strtoupper($ext === 'jpg' ? 'JPEG' : $ext));

    if (in_array($ext, ['jpg', 'jpeg', 'webp', 'avif'])) {
        $img->setImageCompressionQuality($cfg['quality']);
    }

    // ── 8. Strip metadata (giảm dung lượng)
    $img->stripImage();

    // ── 9. Lưu file
    $baseName = pathinfo($originalName, PATHINFO_FILENAME);
    $baseName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $baseName);
    $outName  = $baseName . '_' . $img->getImageWidth() . 'x' . $img->getImageHeight() . '.' . $ext;
    $outPath  = OUTPUT_DIR . $outName;

    // Write output then capture final info before destroying the Imagick object
    $img->writeImage($outPath);

    // Capture dimensions while image object is still available
    $outWidth  = $img->getImageWidth();
    $outHeight = $img->getImageHeight();

    // Clean up Imagick
    $img->destroy();

    $fileSize = filesize($outPath);

    return [
        'ok'        => true,
        'filename'  => $outName,
        'url'       => 'output/' . $outName,
        'file_size' => formatBytes($fileSize),
        'dimensions'=> $outWidth . '×' . $outHeight,
        'format'    => strtoupper($ext),
    ];
}

// ═══════════════════════════════════════════
// ── Watermark
// ═══════════════════════════════════════════
function applyTextWatermark(Imagick $img, array $cfg): void
{
    $draw = new ImagickDraw();
    $draw->setFont($cfg['wm_font']);
    $draw->setFontSize($cfg['wm_size']);

    // Màu chữ với opacity
    $opacity = $cfg['wm_opacity'] / 100;
    $hex = ltrim($cfg['wm_color'], '#');
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    $draw->setFillColor(new ImagickPixel("rgba($r,$g,$b,$opacity)"));

    // Bóng nhẹ
    $draw->setTextUnderColor(new ImagickPixel('rgba(0,0,0,0.3)'));

    $imgW = $img->getImageWidth();
    $imgH = $img->getImageHeight();
    $margin = max(10, (int)($imgW * 0.02));

    $pos = $cfg['wm_pos'];
    if ($pos === 'tile') {
        // Lặp watermark toàn ảnh
        for ($y = $margin; $y < $imgH; $y += $cfg['wm_size'] * 3) {
            for ($x = $margin; $x < $imgW; $x += strlen($cfg['wm_text']) * $cfg['wm_size'] * 0.7) {
                $img->annotateImage($draw, $x, $y, $cfg['wm_angle'], $cfg['wm_text']);
            }
        }
    } else {
        [$x, $y] = calcWatermarkPos($imgW, $imgH, $cfg['wm_size'], $pos, $margin);
        $img->annotateImage($draw, $x, $y, $cfg['wm_angle'], $cfg['wm_text']);
    }
}

function calcWatermarkPos(int $w, int $h, int $fontSize, string $gravity, int $margin): array
{
    return match ($gravity) {
        'NorthWest' => [$margin, $fontSize + $margin],
        'NorthEast' => [$w - $margin, $fontSize + $margin],
        'SouthWest' => [$margin, $h - $margin],
        'SouthEast' => [$w - $margin, $h - $margin],
        'Center'    => [(int)($w / 2), (int)($h / 2)],
        default     => [$w - $margin, $h - $margin],
    };
}

// ═══════════════════════════════════════════
// ── Lấy danh sách kết quả
// ═══════════════════════════════════════════
function handleResults(): void
{
    $files = [];
    foreach (glob(OUTPUT_DIR . '*') as $path) {
        if (!is_file($path)) continue;
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg','jpeg','png','webp','avif','tiff','gif','bmp'])) continue;

        $name = basename($path);
        $size = filesize($path);

        // Lấy dimension
        $dims = '';
        try {
            $img = new Imagick($path);
            $dims = $img->getImageWidth() . '×' . $img->getImageHeight();
            $img->destroy();
        } catch (Throwable) {}

        $files[] = [
            'name'  => $name,
            'url'   => 'output/' . $name,
            'size'  => formatBytes($size),
            'dims'  => $dims,
            'mtime' => filemtime($path),
        ];
    }

    // Sắp xếp mới nhất trước
    usort($files, fn($a, $b) => $b['mtime'] - $a['mtime']);

    jsonSuccess(['files' => array_values($files)]);
}

// ═══════════════════════════════════════════
// ── Xoá file kết quả
// ═══════════════════════════════════════════
function handleDelete(): void
{
    $name = basename($_GET['file'] ?? '');
    if (!$name) jsonError('Thiếu tên file', 400);

    $path = OUTPUT_DIR . $name;
    if (!file_exists($path)) jsonError('File không tồn tại', 404);

    // Ngăn path traversal
    if (realpath($path) !== realpath(OUTPUT_DIR) . DIRECTORY_SEPARATOR . $name) {
        jsonError('Truy cập không hợp lệ', 403);
    }

    @unlink($path);
    jsonSuccess(['deleted' => $name]);
}

// ═══════════════════════════════════════════
// ── Helper functions
// ═══════════════════════════════════════════
function jsonSuccess(array $data): never
{
    echo json_encode(array_merge(['ok' => true], $data), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function jsonError(string $msg, int $code = 400): never
{
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}

function clampInt(mixed $val, int $min, int $max): int
{
    return min($max, max($min, (int)$val));
}

function clampFloat(mixed $val, float $min, float $max): float
{
    return min($max, max($min, (float)$val));
}

function sanitizeFormat(string $fmt): string
{
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'tiff', 'gif', 'bmp'];
    $fmt = strtolower(trim($fmt));
    return in_array($fmt, $allowed, true) ? ($fmt === 'jpeg' ? 'jpg' : $fmt) : 'jpg';
}

function sanitizeFont(string $font): string
{
    $allowed = ['Arial', 'DejaVu-Sans', 'Liberation-Sans', 'Times-New-Roman', 'Courier-New', 'Helvetica'];
    return in_array($font, $allowed, true) ? $font : 'Arial';
}

function validateColor(string $color): string
{
    return preg_match('/^#[0-9a-fA-F]{6}$/', $color) ? $color : '#ffffff';
}

function formatBytes(int $bytes): string
{
    if ($bytes < 1024) return $bytes . ' B';
    if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
    return round($bytes / 1048576, 2) . ' MB';
}

function uploadErrorMessage(int $code): string
{
    return match ($code) {
        UPLOAD_ERR_INI_SIZE   => 'File vượt upload_max_filesize trong php.ini',
        UPLOAD_ERR_FORM_SIZE  => 'File vượt MAX_FILE_SIZE trong form',
        UPLOAD_ERR_PARTIAL    => 'File chỉ được upload một phần',
        UPLOAD_ERR_NO_FILE    => 'Không có file được gửi lên',
        UPLOAD_ERR_NO_TMP_DIR => 'Thiếu thư mục tạm',
        UPLOAD_ERR_CANT_WRITE => 'Không thể ghi file',
        UPLOAD_ERR_EXTENSION  => 'Extension PHP chặn upload',
        default               => "Lỗi không xác định (code: $code)",
    };
}