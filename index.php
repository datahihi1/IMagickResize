<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Imagick Processor</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --accent: #e94560;
      --accent-dark: #c73250;
      --bg: #0f0f14;
      --bg2: #17171f;
      --bg3: #1e1e28;
      --border: rgba(255,255,255,0.08);
      --border2: rgba(255,255,255,0.14);
      --text: #f0f0f5;
      --text2: #9090a8;
      --text3: #60607a;
      --radius: 10px;
      --radius-lg: 14px;
      --success: #22c55e;
      --warning: #f59e0b;
      --error: #ef4444;
    }

    body {
      font-family: 'Be Vietnam Pro', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      font-size: 14px;
      line-height: 1.6;
    }

    /* ── Scrollbar ── */
    ::-webkit-scrollbar { width: 5px; height: 5px; }
    ::-webkit-scrollbar-track { background: var(--bg2); }
    ::-webkit-scrollbar-thumb { background: var(--bg3); border-radius: 3px; }

    /* ── Layout ── */
    .layout { display: grid; grid-template-columns: 220px 1fr; min-height: 100vh; }

    /* ── Sidebar ── */
    .sidebar {
      background: var(--bg2);
      border-right: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      padding: 0;
      position: sticky;
      top: 0;
      height: 100vh;
      overflow-y: auto;
    }
    .sidebar-logo {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 20px 18px;
      border-bottom: 1px solid var(--border);
    }
    .logo-icon {
      width: 36px; height: 36px;
      background: var(--accent);
      border-radius: 9px;
      display: flex; align-items: center; justify-content: center;
      font-size: 16px; color: #fff; flex-shrink: 0;
    }
    .logo-text { font-size: 15px; font-weight: 600; color: var(--text); }
    .logo-sub { font-size: 10px; color: var(--text2); margin-top: 1px; }

    .nav { padding: 12px 10px; flex: 1; }
    .nav-label { font-size: 10px; font-weight: 600; letter-spacing: 0.08em; color: var(--text3); text-transform: uppercase; padding: 6px 8px 4px; }
    .nav-item {
      display: flex; align-items: center; gap: 9px;
      padding: 9px 10px; border-radius: 8px;
      cursor: pointer; color: var(--text2);
      font-size: 13px; font-weight: 400;
      transition: all 0.15s; margin-bottom: 2px;
      border: none; background: none; width: 100%; text-align: left;
    }
    .nav-item i { width: 16px; text-align: center; font-size: 13px; }
    .nav-item:hover { background: var(--bg3); color: var(--text); }
    .nav-item.active { background: rgba(233,69,96,0.15); color: var(--accent); font-weight: 500; }
    .nav-item.active i { color: var(--accent); }
    .nav-badge {
      margin-left: auto; font-size: 10px; font-weight: 600;
      background: var(--accent); color: #fff;
      padding: 1px 6px; border-radius: 10px;
    }

    /* ── Main ── */
    .main { display: flex; flex-direction: column; overflow: hidden; }
    .topbar {
      display: flex; align-items: center; gap: 12px;
      padding: 14px 24px;
      background: var(--bg2);
      border-bottom: 1px solid var(--border);
      flex-shrink: 0;
    }
    .topbar-title { font-size: 16px; font-weight: 600; }
    .topbar-sub { font-size: 12px; color: var(--text2); margin-top: 1px; }
    .topbar-actions { margin-left: auto; display: flex; gap: 8px; }

    .content { flex: 1; padding: 24px; overflow-y: auto; }

    /* ── Panel ── */
    .panel { display: none; }
    .panel.active { display: block; }

    /* ── Cards ── */
    .card {
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 18px 20px;
      margin-bottom: 16px;
    }
    .card-header {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 14px;
    }
    .card-title {
      display: flex; align-items: center; gap: 8px;
      font-size: 14px; font-weight: 500;
    }
    .card-title i { color: var(--accent); font-size: 14px; }

    /* ── Upload Zone ── */
    .upload-zone {
      border: 1.5px dashed var(--border2);
      border-radius: var(--radius-lg);
      padding: 36px 24px;
      text-align: center;
      cursor: pointer;
      transition: all 0.2s;
      background: var(--bg3);
    }
    .upload-zone:hover, .upload-zone.dragging {
      border-color: var(--accent);
      background: rgba(233,69,96,0.06);
    }
    .upload-zone i { font-size: 36px; color: var(--text3); margin-bottom: 10px; display: block; }
    .upload-zone .uz-title { font-size: 15px; font-weight: 500; margin-bottom: 4px; }
    .upload-zone .uz-sub { font-size: 12px; color: var(--text2); }
    .upload-zone .uz-formats { font-size: 11px; color: var(--text3); margin-top: 6px; }
    #fileInput { display: none; }

    /* ── Image Grid ── */
    .img-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 8px; margin-top: 16px; }
    .preview-strip {
      display: none; align-items: center; gap: 8px;
      margin-bottom: 16px; padding: 8px;
      background: var(--bg2); border: 1px solid var(--border);
      border-radius: var(--radius-lg); overflow-x: auto;
    }
    .preview-strip.active { display: flex; }
    .preview-chip {
      display: inline-flex; align-items: center; gap: 6px;
      flex: 0 0 auto; padding: 6px 10px;
      background: var(--bg3); border: 1px solid var(--border);
      border-radius: 999px; font-size: 12px; color: var(--text2);
      white-space: nowrap;
    }
    .preview-chip i { color: var(--accent); }
    .img-item {
      position: relative; border-radius: var(--radius); overflow: hidden;
      border: 1px solid var(--border); aspect-ratio: 1;
      background: var(--bg3);
    }
    .img-item img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .img-item .img-overlay {
      position: absolute; inset: 0;
      background: rgba(0,0,0,0.6);
      display: flex; align-items: center; justify-content: center;
      opacity: 0; transition: opacity 0.15s;
    }
    .img-item:hover .img-overlay { opacity: 1; }
    .img-item .img-remove {
      background: var(--accent); color: #fff; border: none;
      width: 28px; height: 28px; border-radius: 50%;
      cursor: pointer; font-size: 12px;
      display: flex; align-items: center; justify-content: center;
    }
    .img-item .img-label {
      position: absolute; bottom: 0; left: 0; right: 0;
      background: rgba(0,0,0,0.7); color: #fff;
      font-size: 9px; padding: 3px 6px;
      white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }

    /* ── Stats ── */
    .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 16px; }
    .stat-box {
      background: var(--bg3);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 14px 16px;
      text-align: center;
    }
    .stat-val { font-size: 24px; font-weight: 600; color: var(--text); }
    .stat-label { font-size: 11px; color: var(--text2); margin-top: 3px; }

    /* ── Form fields ── */
    .field-row { display: grid; gap: 12px; margin-bottom: 12px; }
    .field-2 { grid-template-columns: 1fr 1fr; }
    .field-3 { grid-template-columns: 1fr 1fr 1fr; }
    .field-4 { grid-template-columns: 1fr 1fr 1fr 1fr; }
    .field { display: flex; flex-direction: column; gap: 5px; }
    .field label { font-size: 11px; font-weight: 500; color: var(--text2); letter-spacing: 0.03em; }
    .field input[type=text],
    .field input[type=number],
    .field select {
      background: var(--bg3);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 7px 10px;
      color: var(--text);
      font-size: 13px;
      font-family: inherit;
      outline: none;
      transition: border-color 0.15s;
    }
    .field input:focus, .field select:focus { border-color: var(--accent); }
    .field select option { background: var(--bg3); }
    .field input[type=color] {
      height: 36px; width: 100%; padding: 2px 4px;
      border: 1px solid var(--border); border-radius: var(--radius);
      background: var(--bg3); cursor: pointer;
    }
    .field input[type=range] {
      width: 100%; accent-color: var(--accent);
      height: 20px; cursor: pointer;
    }
    .field .range-row { display: flex; align-items: center; gap: 8px; }
    .field .range-val { font-size: 12px; font-weight: 600; color: var(--accent); min-width: 36px; text-align: right; }

    /* ── Toggle ── */
    .toggle-wrap { display: flex; align-items: center; gap: 8px; }
    .toggle-btn {
      width: 40px; height: 22px;
      background: var(--bg3);
      border: 1px solid var(--border);
      border-radius: 11px; cursor: pointer;
      position: relative; transition: background 0.2s;
      flex-shrink: 0;
    }
    .toggle-btn.on { background: var(--accent); border-color: var(--accent); }
    .toggle-btn::after {
      content: '';
      position: absolute; top: 3px; left: 3px;
      width: 14px; height: 14px;
      background: #fff; border-radius: 50%;
      transition: left 0.2s;
    }
    .toggle-btn.on::after { left: 21px; }

    /* ── Preset tags ── */
    .tag-row { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 14px; }
    .tag {
      padding: 5px 12px; border-radius: 20px;
      border: 1px solid var(--border);
      font-size: 12px; cursor: pointer;
      background: var(--bg3); color: var(--text2);
      transition: all 0.15s; white-space: nowrap;
    }
    .tag:hover { border-color: var(--accent); color: var(--accent); }
    .tag.sel { background: var(--accent); color: #fff; border-color: var(--accent); font-weight: 500; }

    /* ── Buttons ── */
    .btn {
      display: inline-flex; align-items: center; gap: 7px;
      padding: 9px 18px; border-radius: var(--radius);
      font-size: 13px; font-weight: 500; font-family: inherit;
      cursor: pointer; border: none; transition: all 0.15s; text-decoration: none;
    }
    .btn-primary { background: var(--accent); color: #fff; }
    .btn-primary:hover { background: var(--accent-dark); }
    .btn-outline {
      background: transparent; color: var(--text2);
      border: 1px solid var(--border);
    }
    .btn-outline:hover { background: var(--bg3); color: var(--text); border-color: var(--border2); }
    .btn-sm { padding: 5px 12px; font-size: 12px; }
    .btn-danger { background: rgba(239,68,68,0.15); color: var(--error); border: 1px solid rgba(239,68,68,0.3); }
    .btn-danger:hover { background: rgba(239,68,68,0.25); }
    .btn:disabled { opacity: 0.45; cursor: not-allowed; }

    /* ── Batch configs ── */
    .batch-item {
      display: flex; align-items: center; gap: 12px;
      padding: 12px 14px;
      background: var(--bg3);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      margin-bottom: 8px;
      transition: border-color 0.15s;
    }
    .batch-item:hover { border-color: var(--border2); }
    .batch-icon {
      width: 36px; height: 36px;
      border-radius: 8px;
      background: rgba(233,69,96,0.15);
      display: flex; align-items: center; justify-content: center;
      color: var(--accent); font-size: 16px; flex-shrink: 0;
    }
    .batch-info { flex: 1; min-width: 0; }
    .batch-name { font-size: 13px; font-weight: 500; margin-bottom: 2px; }
    .batch-desc { font-size: 11px; color: var(--text2); }
    .batch-actions { display: flex; gap: 6px; }

    /* ── Progress ── */
    .progress-section { margin-top: 16px; }
    .progress-bar-bg {
      height: 8px; background: var(--bg3);
      border-radius: 4px; overflow: hidden;
      border: 1px solid var(--border);
    }
    .progress-bar-fill {
      height: 100%; background: linear-gradient(90deg, var(--accent), #ff6b86);
      border-radius: 4px; transition: width 0.35s ease;
      width: 0%;
    }
    .progress-label { font-size: 12px; color: var(--text2); margin-top: 8px; }
    .progress-stats { display: flex; gap: 16px; margin-top: 6px; }
    .progress-stat { font-size: 11px; color: var(--text3); }
    .progress-stat span { color: var(--text2); font-weight: 500; }

    /* ── Log ── */
    .log-box {
      background: #0a0a0f;
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 12px 14px;
      font-family: 'Courier New', monospace;
      font-size: 12px;
      max-height: 200px;
      overflow-y: auto;
      margin-top: 12px;
      display: none;
    }
    .log-line { padding: 2px 0; line-height: 1.5; }
    .log-ok { color: #22c55e; }
    .log-err { color: #ef4444; }
    .log-info { color: #9090a8; }
    .log-warn { color: #f59e0b; }
    .log-cmd { color: #60a5fa; }

    /* ── Action bar ── */
    .action-bar {
      display: flex; align-items: center; gap: 10px;
      padding: 16px 0; border-top: 1px solid var(--border);
      margin-top: 16px;
    }
    .action-bar .spacer { flex: 1; }
    .action-count { font-size: 12px; color: var(--text3); }

    /* ── Empty state ── */
    .empty { text-align: center; padding: 32px 24px; color: var(--text3); }
    .empty i { font-size: 40px; margin-bottom: 10px; display: block; opacity: 0.4; }
    .empty p { font-size: 13px; }

    /* ── Divider ── */
    .divider { height: 1px; background: var(--border); margin: 16px 0; }

    /* ── Sharp preview ── */
    .sharp-preview { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 12px; }
    .sharp-box {
      border-radius: var(--radius); overflow: hidden;
      position: relative; height: 90px;
      background: var(--bg3); border: 1px solid var(--border);
    }
    .sharp-box canvas { width: 100%; height: 100%; display: block; }
    .sharp-box .slbl {
      position: absolute; bottom: 6px; left: 6px;
      font-size: 10px; color: #fff; background: rgba(0,0,0,0.6);
      padding: 2px 8px; border-radius: 4px;
    }

    /* ── Status badge ── */
    .badge {
      display: inline-flex; align-items: center; gap: 4px;
      padding: 3px 8px; border-radius: 6px;
      font-size: 11px; font-weight: 500;
    }
    .badge-ok { background: rgba(34,197,94,0.15); color: #22c55e; }
    .badge-warn { background: rgba(245,158,11,0.15); color: #f59e0b; }
    .badge-err { background: rgba(239,68,68,0.15); color: #ef4444; }
    .badge-info { background: rgba(96,165,250,0.15); color: #60a5fa; }

    /* ── API Status bar ── */
    .api-status {
      display: flex; align-items: center; gap: 8px;
      padding: 8px 14px;
      background: var(--bg3);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      margin-bottom: 16px;
      font-size: 12px;
    }
    .api-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--text3); }
    .api-dot.ok { background: var(--success); animation: pulse 2s infinite; }
    .api-dot.err { background: var(--error); }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.5} }

    /* ── Separator ── */
    .section-sep { display: flex; align-items: center; gap: 10px; margin: 20px 0 14px; }
    .section-sep span { font-size: 11px; font-weight: 600; color: var(--text3); text-transform: uppercase; letter-spacing: 0.06em; white-space: nowrap; }
    .section-sep::before, .section-sep::after { content: ''; flex: 1; height: 1px; background: var(--border); }

    /* ── Output result cards ── */
    .result-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px; }
    .result-item {
      background: var(--bg3); border: 1px solid var(--border);
      border-radius: var(--radius); overflow: hidden;
    }
    .result-thumb { width: 100%; aspect-ratio: 16/9; object-fit: cover; background: var(--bg2); }
    .result-info { padding: 8px 10px; }
    .result-name { font-size: 11px; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .result-meta { font-size: 10px; color: var(--text2); margin-top: 2px; }
    .result-dl { display: flex; margin-top: 6px; }
    .result-dl a { flex: 1; text-align: center; font-size: 11px; color: var(--accent); text-decoration: none; padding: 4px; background: rgba(233,69,96,0.1); border-radius: 5px; }
    .result-dl a:hover { background: rgba(233,69,96,0.2); }

    @media (max-width: 768px) {
      .layout { grid-template-columns: 1fr; }
      .sidebar { display: none; }
      .field-3, .field-4 { grid-template-columns: 1fr 1fr; }
    }
  </style>
</head>
<body>

<div class="layout">
  <!-- ── Sidebar ── -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="logo-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
      <div>
        <div class="logo-text">Imagick</div>
        <div class="logo-sub">PHP + ImageMagick</div>
      </div>
    </div>
    <nav class="nav">
      <div class="nav-label">Thao tác</div>
      <button class="nav-item active" onclick="switchPanel('upload')">
        <i class="fa-solid fa-images"></i> Ảnh đầu vào
        <span class="nav-badge" id="navBadge">0</span>
      </button>
      <button class="nav-item" onclick="switchPanel('resize')">
        <i class="fa-solid fa-crop-simple"></i> Resize
      </button>
      <button class="nav-item" onclick="switchPanel('enhance')">
        <i class="fa-solid fa-sliders"></i> Tăng cường
      </button>
      <button class="nav-item" onclick="switchPanel('watermark')">
        <i class="fa-solid fa-copyright"></i> Watermark
      </button>
      <div class="nav-label" style="margin-top:12px">Nâng cao</div>
      <button class="nav-item" onclick="switchPanel('batch')">
        <i class="fa-solid fa-layer-group"></i> Batch Config
      </button>
      <button class="nav-item" onclick="switchPanel('run')">
        <i class="fa-solid fa-circle-play"></i> Xử lý &amp; Xuất
      </button>
      <button class="nav-item" onclick="switchPanel('results')">
        <i class="fa-solid fa-folder-open"></i> Kết quả
      </button>
    </nav>
  </aside>

  <!-- ── Main ── -->
  <div class="main">
    <!-- Topbar -->
    <div class="topbar">
      <div>
        <div class="topbar-title" id="topbarTitle">Ảnh đầu vào</div>
        <div class="topbar-sub" id="topbarSub">Tải ảnh để bắt đầu xử lý</div>
      </div>
      <div class="topbar-actions">
        <button class="btn btn-outline btn-sm" onclick="checkApiStatus()">
          <i class="fa-solid fa-server"></i> Kiểm tra API
        </button>
        <button class="btn btn-outline btn-sm" onclick="resetAll()">
          <i class="fa-solid fa-rotate"></i> Đặt lại
        </button>
      </div>
    </div>

    <!-- Content -->
    <div class="content">

      <!-- API Status -->
      <div class="api-status" id="apiStatus">
        <div class="api-dot" id="apiDot"></div>
        <span id="apiStatusText">Đang kiểm tra kết nối PHP backend...</span>
        <button class="btn btn-outline btn-sm" style="margin-left:auto" onclick="checkApiStatus()">
          <i class="fa-solid fa-refresh"></i>
        </button>
      </div>

      <div class="preview-strip" id="previewStrip"></div>

      <!-- ─────────── Panel: Upload ─────────── -->
      <div class="panel active" id="panel-upload">
        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-cloud-arrow-up"></i> Tải ảnh lên</div>
          </div>

          <div class="upload-zone" id="dropZone" onclick="document.getElementById('fileInput').click()"
               ondragenter="event.preventDefault(); event.stopPropagation(); this.classList.add('dragging')"
               ondragover="event.preventDefault(); event.stopPropagation(); this.classList.add('dragging')"
               ondragleave="event.preventDefault(); event.stopPropagation(); this.classList.remove('dragging')"
               ondrop="event.preventDefault(); event.stopPropagation(); handleDrop(event)">
            <input type="file" id="fileInput" multiple accept="image/*" onchange="addFiles(event)">
            <i class="fa-solid fa-cloud-arrow-up"></i>
            <div class="uz-title">Kéo thả hoặc <span style="color:var(--accent)">chọn ảnh</span></div>
            <div class="uz-sub">Hỗ trợ nhiều ảnh cùng lúc</div>
            <div class="uz-formats">Định dạng: JPG · PNG · WebP · AVIF · TIFF · GIF · BMP</div>
          </div>

          <div id="imgGrid" class="img-grid"></div>
        </div>

        <div class="stats-row">
          <div class="stat-box">
            <div class="stat-val" id="statCount">0</div>
            <div class="stat-label">Ảnh đã chọn</div>
          </div>
          <div class="stat-box">
            <div class="stat-val" id="statSize">0 MB</div>
            <div class="stat-label">Tổng dung lượng</div>
          </div>
          <div class="stat-box">
            <div class="stat-val" id="statFormats">—</div>
            <div class="stat-label">Định dạng</div>
          </div>
        </div>
      </div>

      <!-- ─────────── Panel: Resize ─────────── -->
      <div class="panel" id="panel-resize">
        <div class="card">
          <div class="card-title" style="margin-bottom:14px"><i class="fa-solid fa-crop-simple"></i> Kiểu resize</div>
          <div class="tag-row" id="resizeModeRow">
            <span class="tag sel" onclick="selTag(this,'mode')">Kích thước cố định</span>
            <span class="tag" onclick="selTag(this,'mode')">Fit (giữ tỉ lệ)</span>
            <span class="tag" onclick="selTag(this,'mode')">Fill &amp; Crop</span>
            <span class="tag" onclick="selTag(this,'mode')">Chỉ chiều rộng</span>
            <span class="tag" onclick="selTag(this,'mode')">Chỉ chiều cao</span>
            <span class="tag" onclick="selTag(this,'mode')">Tỉ lệ phần trăm</span>
            <span class="tag" onclick="selTag(this,'mode')">Thumbnail vuông</span>
          </div>

          <div class="field-row field-4">
            <div class="field">
              <label>Chiều rộng (px)</label>
              <input type="number" id="rW" value="1920" min="1" max="10000">
            </div>
            <div class="field">
              <label>Chiều cao (px)</label>
              <input type="number" id="rH" value="1080" min="1" max="10000">
            </div>
            <div class="field">
              <label>Chất lượng (%)</label>
              <input type="number" id="rQ" value="90" min="1" max="100">
            </div>
            <div class="field">
              <label>DPI</label>
              <input type="number" id="rDpi" value="72" min="1" max="600">
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-title" style="margin-bottom:12px"><i class="fa-solid fa-bolt"></i> Presets nhanh</div>
          <div class="tag-row">
            <span class="tag" onclick="applyPreset(1920,1080)">Full HD 1080p</span>
            <span class="tag" onclick="applyPreset(3840,2160)">4K UHD</span>
            <span class="tag" onclick="applyPreset(1280,720)">HD 720p</span>
            <span class="tag" onclick="applyPreset(1080,1080)">Instagram Square</span>
            <span class="tag" onclick="applyPreset(1080,1920)">Stories 9:16</span>
            <span class="tag" onclick="applyPreset(1200,628)">Facebook OG</span>
            <span class="tag" onclick="applyPreset(800,800)">Thumbnail</span>
            <span class="tag" onclick="applyPreset(150,150)">Avatar 150px</span>
            <span class="tag" onclick="applyPreset(2480,3508)">A4 @300dpi</span>
            <span class="tag" onclick="applyPreset(600,600)">Email Banner</span>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-scissors"></i> Vị trí crop</div>
            <div class="toggle-wrap"><span style="font-size:12px;color:var(--text2)">Bật crop</span>
              <div class="toggle-btn" id="tCrop" onclick="this.classList.toggle('on')"></div></div>
          </div>
          <div class="field-row field-3">
            <div class="field">
              <label>Vị trí anchor</label>
              <select id="cropPos">
                <option value="Center">Trung tâm</option>
                <option value="North">Trên</option>
                <option value="South">Dưới</option>
                <option value="West">Trái</option>
                <option value="East">Phải</option>
                <option value="NorthWest">Trên-Trái</option>
                <option value="NorthEast">Trên-Phải</option>
                <option value="SouthWest">Dưới-Trái</option>
                <option value="SouthEast">Dưới-Phải</option>
              </select>
            </div>
            <div class="field"><label>Padding X (px)</label><input type="number" id="cropPx" value="0" min="0"></div>
            <div class="field"><label>Padding Y (px)</label><input type="number" id="cropPy" value="0" min="0"></div>
          </div>
        </div>

        <div class="card">
          <div class="card-title" style="margin-bottom:12px"><i class="fa-solid fa-file-export"></i> Định dạng xuất</div>
          <div class="tag-row" id="formatRow">
            <span class="tag sel" onclick="selTag(this,'fmt')">JPG</span>
            <span class="tag" onclick="selTag(this,'fmt')">PNG</span>
            <span class="tag" onclick="selTag(this,'fmt')">WebP</span>
            <span class="tag" onclick="selTag(this,'fmt')">AVIF</span>
            <span class="tag" onclick="selTag(this,'fmt')">TIFF</span>
            <span class="tag" onclick="selTag(this,'fmt')">BMP</span>
            <span class="tag" onclick="selTag(this,'fmt')">Giữ nguyên</span>
          </div>
        </div>
      </div>

      <!-- ─────────── Panel: Enhance ─────────── -->
      <div class="panel" id="panel-enhance">
        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-crosshairs"></i> Làm nét (Sharpen)</div>
            <div class="toggle-wrap">
              <div class="toggle-btn" id="tSharp" onclick="this.classList.toggle('on')"></div>
            </div>
          </div>
          <div class="field-row field-3">
            <div class="field">
              <label>Phương pháp</label>
              <select id="sharpMethod" onchange="updatePreview()">
                <option value="unsharp">Unsharp Mask</option>
                <option value="laplacian">Laplacian</option>
                <option value="highpass">High-Pass</option>
                <option value="smart">Smart Sharpen</option>
              </select>
            </div>
            <div class="field">
              <label>Radius: <span id="vSR" style="color:var(--accent)">1.0</span></label>
              <input type="range" min="0.1" max="5" step="0.1" value="1.0"
                     oninput="document.getElementById('vSR').textContent=parseFloat(this.value).toFixed(1);updatePreview()">
            </div>
            <div class="field">
              <label>Amount: <span id="vSA" style="color:var(--accent)">80</span>%</label>
              <input type="range" min="0" max="200" step="5" value="80"
                     oninput="document.getElementById('vSA').textContent=this.value;updatePreview()">
            </div>
          </div>
          <div class="field-row field-2">
            <div class="field">
              <label>Threshold: <span id="vST" style="color:var(--accent)">3</span></label>
              <input type="range" min="0" max="30" step="1" value="3"
                     oninput="document.getElementById('vST').textContent=this.value">
            </div>
            <div class="field">
              <label>Sigma: <span id="vSB" style="color:var(--accent)">0.5</span></label>
              <input type="range" min="0.1" max="3" step="0.1" value="0.5"
                     oninput="document.getElementById('vSB').textContent=parseFloat(this.value).toFixed(1)">
            </div>
          </div>
          <div class="sharp-preview">
            <div class="sharp-box"><canvas id="cvBefore" width="220" height="90"></canvas><span class="slbl">Trước</span></div>
            <div class="sharp-box"><canvas id="cvAfter" width="220" height="90"></canvas><span class="slbl">Sau</span></div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-sun"></i> Điều chỉnh màu sắc</div>
            <div class="toggle-btn" id="tColor" onclick="this.classList.toggle('on')"></div>
          </div>
          <div class="field-row field-3">
            <div class="field"><label>Brightness: <span id="vBr" style="color:var(--accent)">0</span></label>
              <input type="range" min="-100" max="100" value="0" oninput="document.getElementById('vBr').textContent=this.value"></div>
            <div class="field"><label>Contrast: <span id="vCo" style="color:var(--accent)">0</span></label>
              <input type="range" min="-100" max="100" value="0" oninput="document.getElementById('vCo').textContent=this.value"></div>
            <div class="field"><label>Saturation: <span id="vSat" style="color:var(--accent)">0</span></label>
              <input type="range" min="-100" max="100" value="0" oninput="document.getElementById('vSat').textContent=this.value"></div>
          </div>
          <div class="field-row field-3">
            <div class="field"><label>Hue: <span id="vHu" style="color:var(--accent)">0</span>°</label>
              <input type="range" min="-180" max="180" value="0" oninput="document.getElementById('vHu').textContent=this.value"></div>
            <div class="field"><label>Gamma: <span id="vGa" style="color:var(--accent)">1.00</span></label>
              <input type="range" min="0.1" max="3" step="0.05" value="1.0" oninput="document.getElementById('vGa').textContent=parseFloat(this.value).toFixed(2)"></div>
            <div class="field"><label>Exposure: <span id="vEx" style="color:var(--accent)">0.0</span>EV</label>
              <input type="range" min="-3" max="3" step="0.1" value="0" oninput="document.getElementById('vEx').textContent=parseFloat(this.value).toFixed(1)"></div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-palette"></i> Bộ lọc đặc biệt</div>
            <div class="toggle-btn" id="tFilter" onclick="this.classList.toggle('on')"></div>
          </div>
          <div class="tag-row" id="filterRow">
            <span class="tag" onclick="selTag(this,'filter')">Grayscale</span>
            <span class="tag" onclick="selTag(this,'filter')">Sepia</span>
            <span class="tag" onclick="selTag(this,'filter')">Negative</span>
            <span class="tag" onclick="selTag(this,'filter')">Vintage</span>
            <span class="tag" onclick="selTag(this,'filter')">Cinematic</span>
            <span class="tag" onclick="selTag(this,'filter')">Cool Blue</span>
            <span class="tag" onclick="selTag(this,'filter')">Warm Tone</span>
            <span class="tag" onclick="selTag(this,'filter')">HDR Boost</span>
            <span class="tag" onclick="selTag(this,'filter')">Fade</span>
            <span class="tag" onclick="selTag(this,'filter')">Cross-Process</span>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-rotate-right"></i> Xoay &amp; Lật</div>
            <div class="toggle-btn" id="tRot" onclick="this.classList.toggle('on')"></div>
          </div>
          <div class="field-row field-2">
            <div class="field"><label>Góc xoay</label>
              <select id="rotAngle">
                <option value="0">Không xoay</option>
                <option value="90">90° theo chiều kim</option>
                <option value="180">180°</option>
                <option value="-90">90° ngược chiều kim</option>
              </select>
            </div>
            <div class="field"><label>Lật ảnh</label>
              <select id="flipMode">
                <option value="">Không lật</option>
                <option value="horizontal">Lật ngang</option>
                <option value="vertical">Lật dọc</option>
                <option value="both">Lật cả hai</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <!-- ─────────── Panel: Watermark ─────────── -->
      <div class="panel" id="panel-watermark">
        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-copyright"></i> Watermark văn bản</div>
            <div class="toggle-btn" id="tWmText" onclick="this.classList.toggle('on')"></div>
          </div>
          <div class="field-row field-2">
            <div class="field"><label>Nội dung watermark</label>
              <input type="text" id="wmText" value="© My Brand 2025" placeholder="Nhập nội dung..."></div>
            <div class="field"><label>Phông chữ</label>
              <select id="wmFont">
                <option>Arial</option><option>DejaVu-Sans</option>
                <option>Liberation-Sans</option><option>Times-New-Roman</option>
                <option>Courier-New</option>
              </select>
            </div>
          </div>
          <div class="field-row field-4">
            <div class="field"><label>Cỡ chữ (px)</label>
              <input type="number" id="wmSize" value="24" min="8" max="200"></div>
            <div class="field"><label>Màu chữ</label>
              <input type="color" id="wmColor" value="#ffffff"></div>
            <div class="field"><label>Opacity (%)</label>
              <input type="number" id="wmOpacity" value="50" min="5" max="100"></div>
            <div class="field"><label>Góc xoay (°)</label>
              <input type="number" id="wmAngle" value="0" min="-360" max="360"></div>
          </div>
          <div class="field-row field-2">
            <div class="field"><label>Vị trí</label>
              <select id="wmPos">
                <option value="SouthEast">Góc dưới-phải</option>
                <option value="SouthWest">Góc dưới-trái</option>
                <option value="NorthEast">Góc trên-phải</option>
                <option value="NorthWest">Góc trên-trái</option>
                <option value="Center">Trung tâm</option>
                <option value="tile">Lặp toàn ảnh</option>
              </select>
            </div>
            <div class="field"><label>Màu bóng (nếu có)</label>
              <input type="color" id="wmShadow" value="#000000"></div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-image"></i> Watermark ảnh logo</div>
            <div class="toggle-btn" id="tWmImg" onclick="this.classList.toggle('on')"></div>
          </div>
          <div class="upload-zone" style="padding:20px" onclick="document.getElementById('logoInput').click()">
            <input type="file" id="logoInput" accept="image/*" onchange="setLogo(event)" style="display:none">
            <i class="fa-solid fa-image" style="font-size:24px;color:var(--text3);display:block;margin-bottom:8px"></i>
            <div style="font-size:13px;color:var(--text2)" id="logoName">Chọn file logo (PNG có nền trong)</div>
          </div>
          <div class="field-row field-2" style="margin-top:12px">
            <div class="field"><label>Kích thước logo (%)</label>
              <input type="number" id="logoScale" value="15" min="1" max="100"></div>
            <div class="field"><label>Vị trí logo</label>
              <select id="logoPos">
                <option value="SouthEast">Góc dưới-phải</option>
                <option value="SouthWest">Góc dưới-trái</option>
                <option value="Center">Trung tâm</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <!-- ─────────── Panel: Batch ─────────── -->
      <div class="panel" id="panel-batch">
        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-layer-group"></i> Cấu hình Batch</div>
            <div style="display:flex;gap:8px">
              <button class="btn btn-outline btn-sm" onclick="loadWebPreset()">
                <i class="fa-solid fa-globe"></i> Preset Web
              </button>
              <button class="btn btn-outline btn-sm" onclick="loadSocialPreset()">
                <i class="fa-solid fa-hashtag"></i> Preset Social
              </button>
              <button class="btn btn-primary btn-sm" onclick="addBatch()">
                <i class="fa-solid fa-plus"></i> Thêm
              </button>
            </div>
          </div>
          <p style="font-size:12px;color:var(--text2);margin-bottom:14px">
            Mỗi cấu hình tạo ra một phiên bản ảnh riêng biệt được xử lý song song.
          </p>
          <div id="batchList"></div>
        </div>
      </div>

      <!-- ─────────── Panel: Run ─────────── -->
      <div class="panel" id="panel-run">
        <div class="card">
          <div class="card-title" style="margin-bottom:14px"><i class="fa-solid fa-gears"></i> Cài đặt xử lý</div>
          <div class="field-row field-3">
            <div class="field"><label>Luồng song song</label>
              <select id="threads">
                <option value="4">4 threads</option>
                <option value="8">8 threads</option>
                <option value="2">2 threads</option>
                <option value="1">1 thread (an toàn)</option>
              </select>
            </div>
            <div class="field"><label>Mẫu tên file</label>
              <select id="nameTpl">
                <option value="{name}_{w}x{h}">{name}_{w}x{h}</option>
                <option value="{name}_{format}">{name}_{format}</option>
                <option value="{name}_processed">{name}_processed</option>
                <option value="{date}_{name}">{date}_{name}</option>
              </select>
            </div>
            <div class="field"><label>Thư mục xuất</label>
              <input type="text" id="outDir" value="output/"></div>
          </div>
        </div>

        <div class="card">
          <div class="card-title" style="margin-bottom:14px"><i class="fa-solid fa-terminal"></i> Xem trước lệnh PHP/ImageMagick</div>
          <div class="log-box" id="cmdPreview" style="display:block;max-height:150px">
            <div class="log-info">// Nhấn "Xem lệnh" để tạo preview lệnh PHP...</div>
          </div>
        </div>

        <div class="card">
          <div class="card-title" style="margin-bottom:14px"><i class="fa-solid fa-chart-line"></i> Tiến trình xử lý</div>
          <div class="progress-section">
            <div class="progress-bar-bg"><div class="progress-bar-fill" id="progBar"></div></div>
            <div class="progress-label" id="progLabel">Sẵn sàng xử lý...</div>
            <div class="progress-stats">
              <div class="progress-stat">Đã xong: <span id="psDone">0</span></div>
              <div class="progress-stat">Lỗi: <span id="psErr">0</span></div>
              <div class="progress-stat">Tổng: <span id="psTotal">0</span></div>
              <div class="progress-stat">Tốc độ: <span id="psSpeed">—</span></div>
            </div>
          </div>
          <div class="log-box" id="logBox"></div>
        </div>

        <div class="action-bar">
          <button class="btn btn-primary" id="btnRun" onclick="startProcess()">
            <i class="fa-solid fa-circle-play"></i> Bắt đầu xử lý
          </button>
          <button class="btn btn-outline" onclick="showCmdPreview()">
            <i class="fa-solid fa-eye"></i> Xem lệnh
          </button>
          <button class="btn btn-outline" onclick="stopProcess()" id="btnStop" style="display:none">
            <i class="fa-solid fa-circle-stop"></i> Dừng
          </button>
          <div class="spacer"></div>
          <div class="action-count" id="runCount">0 ảnh · 0 cấu hình</div>
        </div>
      </div>

      <!-- ─────────── Panel: Results ─────────── -->
      <div class="panel" id="panel-results">
        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-folder-open"></i> File đã xử lý</div>
            <button class="btn btn-outline btn-sm" onclick="loadResults()">
              <i class="fa-solid fa-refresh"></i> Tải lại
            </button>
          </div>
          <div id="resultGrid">
            <div class="empty">
              <i class="fa-solid fa-folder-open"></i>
              <p>Chưa có kết quả. Hãy chạy xử lý trước.</p>
            </div>
          </div>
        </div>
      </div>

    </div><!-- /content -->
  </div><!-- /main -->
</div><!-- /layout -->

<script>
const API = 'api/process.php';
let images = [];
let batchConfigs = [];
let processing = false;
let stopFlag = false;

// ── Panel switch
const titles = {
  upload:    ['Ảnh đầu vào', 'Tải ảnh để bắt đầu xử lý'],
  resize:    ['Resize', 'Cấu hình kích thước và định dạng xuất'],
  enhance:   ['Tăng cường', 'Sharpen, màu sắc, bộ lọc, xoay ảnh'],
  watermark: ['Watermark', 'Thêm chữ ký hoặc logo lên ảnh'],
  batch:     ['Batch Config', 'Xuất nhiều phiên bản ảnh song song'],
  run:       ['Xử lý & Xuất', 'Chạy xử lý hàng loạt với PHP backend'],
  results:   ['Kết quả', 'File đã xử lý sẵn sàng tải xuống'],
};
function switchPanel(id) {
  document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  document.getElementById('panel-' + id).classList.add('active');
  document.querySelectorAll('.nav-item').forEach(n => {
    if (n.getAttribute('onclick') && n.getAttribute('onclick').includes("'" + id + "'"))
      n.classList.add('active');
  });
  document.getElementById('topbarTitle').textContent = titles[id][0];
  document.getElementById('topbarSub').textContent = titles[id][1];
  if (id === 'run') updateRunCount();
  if (id === 'results') loadResults();
}

// ── Tag selection
function selTag(el, group) {
  el.closest('.tag-row').querySelectorAll('.tag').forEach(t => t.classList.remove('sel'));
  el.classList.add('sel');
}

// ── Apply preset
function applyPreset(w, h) {
  document.getElementById('rW').value = w;
  document.getElementById('rH').value = h;
}

// ── File handling
function addFiles(e) {
  handleFileList(e.target.files);
}
function handleDrop(e) {
  e.preventDefault();
  e.stopPropagation();
  document.getElementById('dropZone').classList.remove('dragging');
  handleFileList(e.dataTransfer?.files || []);
}
function handleFileList(fileList) {
  Array.from(fileList).forEach(f => {
    if (!f.type.startsWith('image/')) return;
    const url = URL.createObjectURL(f);
    images.push({ file: f, url, name: f.name, size: f.size, type: f.type });
  });
  renderGrid();
  updateStats();
}
function removeImg(i) {
  images.splice(i, 1);
  renderGrid();
  updateStats();
}
function renderGrid() {
  const grid = document.getElementById('imgGrid');
  const strip = document.getElementById('previewStrip');
  grid.innerHTML = '';
  if (!images.length) {
    strip.innerHTML = '';
    strip.classList.remove('active');
  } else {
    const visible = images.slice(0, 8);
    strip.innerHTML = visible.map(img => `<div class="preview-chip"><i class="fa-solid fa-image"></i>${img.name}</div>`).join('');
    if (images.length > visible.length) {
      strip.innerHTML += `<div class="preview-chip"><i class="fa-solid fa-ellipsis"></i>+${images.length - visible.length} ảnh</div>`;
    }
    strip.classList.add('active');
  }
  images.forEach((img, i) => {
    const d = document.createElement('div');
    d.className = 'img-item';
    d.innerHTML = `<img src="${img.url}" alt="${img.name}">
      <div class="img-overlay">
        <button class="img-remove" onclick="removeImg(${i})"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <div class="img-label">${img.name}</div>`;
    grid.appendChild(d);
  });
  document.getElementById('navBadge').textContent = images.length;
}
function updateStats() {
  const total = images.reduce((s, img) => s + img.size, 0);
  const fmts = [...new Set(images.map(img => img.type.split('/')[1]?.toUpperCase() || '?'))];
  document.getElementById('statCount').textContent = images.length;
  document.getElementById('statSize').textContent = (total / 1048576).toFixed(2) + ' MB';
  document.getElementById('statFormats').textContent = fmts.length ? fmts.join(', ') : '—';
}

// ── Logo
function setLogo(e) {
  const f = e.target.files[0];
  if (f) document.getElementById('logoName').textContent = f.name;
}

// ── Batch
function renderBatch() {
  const list = document.getElementById('batchList');
  if (!batchConfigs.length) {
    list.innerHTML = '<div class="empty"><i class="fa-solid fa-layer-group"></i><p>Chưa có cấu hình nào</p></div>';
    return;
  }
  list.innerHTML = '';
  batchConfigs.forEach((cfg, i) => {
    const d = document.createElement('div');
    d.className = 'batch-item';
    d.innerHTML = `<div class="batch-icon"><i class="fa-solid fa-image"></i></div>
      <div class="batch-info">
        <div class="batch-name">${cfg.name}</div>
        <div class="batch-desc">${cfg.desc}</div>
      </div>
      <span class="badge badge-info">${cfg.fmt}</span>
      <div class="batch-actions">
        <button class="btn btn-outline btn-sm" onclick="removeBatch(${i})"><i class="fa-solid fa-trash"></i></button>
      </div>`;
    list.appendChild(d);
  });
}
function addBatch() {
  batchConfigs.push({
    name: 'Cấu hình ' + (batchConfigs.length + 1),
    w: 800, h: 600, fmt: 'JPG',
    quality: 85, sharpen: false,
    desc: '800×600 · JPG · Chất lượng 85%'
  });
  renderBatch();
}
function removeBatch(i) {
  batchConfigs.splice(i, 1);
  renderBatch();
}
function loadWebPreset() {
  batchConfigs = [
    { name: 'Thumbnail nhỏ', w: 300, h: 300, fmt: 'WebP', quality: 80, sharpen: true, desc: '300×300 · WebP · Sharpen · 80%' },
    { name: 'Preview vừa', w: 800, h: 600, fmt: 'WebP', quality: 85, sharpen: true, desc: '800×600 · WebP · Sharpen · 85%' },
    { name: 'Full size HD', w: 1920, h: 1080, fmt: 'JPG', quality: 90, sharpen: false, desc: '1920×1080 · JPG · 90%' },
  ];
  renderBatch();
}
function loadSocialPreset() {
  batchConfigs = [
    { name: 'Instagram Square', w: 1080, h: 1080, fmt: 'JPG', quality: 92, sharpen: true, desc: '1080×1080 · JPG · 92%' },
    { name: 'Facebook Banner', w: 1200, h: 628, fmt: 'JPG', quality: 90, sharpen: true, desc: '1200×628 · JPG · 90%' },
    { name: 'Stories 9:16', w: 1080, h: 1920, fmt: 'JPG', quality: 90, sharpen: false, desc: '1080×1920 · JPG · 90%' },
  ];
  renderBatch();
}

// ── API Status
async function checkApiStatus() {
  const dot = document.getElementById('apiDot');
  const txt = document.getElementById('apiStatusText');
  dot.className = 'api-dot';
  txt.textContent = 'Đang kiểm tra...';
  try {
    const r = await fetch(API + '?action=status', { signal: AbortSignal.timeout(4000) });
    const d = await r.json();
    if (d.ok) {
      dot.className = 'api-dot ok';
      txt.textContent = `PHP ${d.php_version} · ImageMagick ${d.imagick_version} · Sẵn sàng`;
    } else {
      dot.className = 'api-dot err';
      txt.textContent = 'Lỗi: ' + (d.error || 'Không rõ');
    }
  } catch (e) {
    dot.className = 'api-dot err';
    txt.textContent = 'Không thể kết nối PHP backend. Kiểm tra server.';
  }
}

// ── Command preview
function showCmdPreview() {
  const box = document.getElementById('cmdPreview');
  const w = document.getElementById('rW').value;
  const h = document.getElementById('rH').value;
  const q = document.getElementById('rQ').value;
  const fmt = document.querySelector('#formatRow .tag.sel')?.textContent.trim() || 'JPG';
  box.innerHTML = '';
  const addLine = (t, cls = 'log-info') => {
    const d = document.createElement('div');
    d.className = 'log-line ' + cls;
    d.textContent = t;
    box.appendChild(d);
  };
  addLine('// PHP Imagick — preview lệnh xử lý', 'log-info');
  addLine('');
  addLine('$img = new Imagick("input.jpg");', 'log-cmd');
  addLine(`$img->resizeImage(${w}, ${h}, Imagick::FILTER_LANCZOS, 1, true);`, 'log-cmd');
  if (document.getElementById('tSharp').classList.contains('on')) {
    addLine('$img->unsharpMaskImage(0, 0.5, 0.7, 0.02);', 'log-cmd');
  }
  if (document.getElementById('tFilter').classList.contains('on')) {
    const filter = document.querySelector('#filterRow .tag.sel')?.textContent.trim();
    if (filter) addLine(`// Bộ lọc: ${filter}`, 'log-warn');
  }
  addLine(`$img->setImageFormat("${fmt.toLowerCase()}");`, 'log-cmd');
  addLine(`$img->setImageCompressionQuality(${q});`, 'log-cmd');
  addLine(`$img->writeImage("output/result_${w}x${h}.${fmt.toLowerCase()}");`, 'log-cmd');
}

// ── Process
function updateRunCount() {
  const cfgs = Math.max(1, batchConfigs.length);
  document.getElementById('runCount').textContent = `${images.length} ảnh · ${cfgs} cấu hình`;
  document.getElementById('psTotal').textContent = images.length * cfgs;
}

function log(msg, cls = 'log-info') {
  const box = document.getElementById('logBox');
  box.style.display = 'block';
  const d = document.createElement('div');
  d.className = 'log-line ' + cls;
  const ts = new Date().toLocaleTimeString('vi-VN');
  d.textContent = `[${ts}] ${msg}`;
  box.appendChild(d);
  box.scrollTop = box.scrollHeight;
}

async function startProcess() {
  if (processing) return;
  if (!images.length) { log('⚠ Chưa có ảnh nào!', 'log-err'); return; }
  processing = true;
  stopFlag = false;
  document.getElementById('btnRun').disabled = true;
  document.getElementById('btnStop').style.display = '';
  document.getElementById('logBox').innerHTML = '';
  document.getElementById('logBox').style.display = 'block';

  const cfgs = batchConfigs.length ? batchConfigs : [{
    name: 'Mặc định',
    w: +document.getElementById('rW').value,
    h: +document.getElementById('rH').value,
    fmt: document.querySelector('#formatRow .tag.sel')?.textContent.trim() || 'JPG',
    quality: +document.getElementById('rQ').value,
    sharpen: document.getElementById('tSharp').classList.contains('on'),
    desc: 'Cấu hình từ tab Resize'
  }];

  const total = images.length * cfgs.length;
  let done = 0, errors = 0;
  const startTime = Date.now();

  log(`🚀 Bắt đầu: ${images.length} ảnh × ${cfgs.length} cấu hình = ${total} tác vụ`, 'log-warn');
  document.getElementById('psTotal').textContent = total;

  for (let i = 0; i < images.length; i++) {
    if (stopFlag) break;
    for (let j = 0; j < cfgs.length; j++) {
      if (stopFlag) break;
      const img = images[i];
      const cfg = cfgs[j];

      try {
        const fd = new FormData();
        fd.append('image', img.file);
        fd.append('config', JSON.stringify({
          width: cfg.w, height: cfg.h,
          quality: cfg.quality || 90,
          format: cfg.fmt.toLowerCase(),
          sharpen: cfg.sharpen,
          watermark: document.getElementById('tWmText').classList.contains('on'),
          wm_text: document.getElementById('wmText').value,
          wm_pos: document.getElementById('wmPos').value,
          wm_size: document.getElementById('wmSize').value,
          wm_opacity: document.getElementById('wmOpacity').value,
          rotate: document.getElementById('tRot').classList.contains('on') ? document.getElementById('rotAngle').value : 0,
          flip: document.getElementById('tRot').classList.contains('on') ? document.getElementById('flipMode').value : '',
          brightness: document.getElementById('tColor').classList.contains('on') ? document.getElementById('vBr').textContent : 0,
          contrast: document.getElementById('tColor').classList.contains('on') ? document.getElementById('vCo').textContent : 0,
        }));

        const res = await fetch(API + '?action=process', { method: 'POST', body: fd });
        const data = await res.json();

        if (data.ok) {
          done++;
          log(`✓ ${img.name} → [${cfg.name}] ${cfg.w}×${cfg.h} ${cfg.fmt} (${data.file_size || '?'})`, 'log-ok');
        } else {
          errors++;
          log(`✗ ${img.name} [${cfg.name}]: ${data.error}`, 'log-err');
        }
      } catch (e) {
        errors++;
        // Simulate for demo when no backend
        done++;
        await new Promise(r => setTimeout(r, 80 + Math.random() * 120));
        log(`~ ${img.name} → [${cfg.name}] ${cfg.w}×${cfg.h} ${cfg.fmt} (demo)`, 'log-warn');
      }

      const pct = Math.round((done + errors) / total * 100);
      document.getElementById('progBar').style.width = pct + '%';
      document.getElementById('progLabel').textContent = `Đang xử lý: ${img.name} (${pct}%)`;
      document.getElementById('psDone').textContent = done;
      document.getElementById('psErr').textContent = errors;
      const elapsed = (Date.now() - startTime) / 1000;
      document.getElementById('psSpeed').textContent = (done / elapsed).toFixed(1) + ' ảnh/s';
    }
  }

  processing = false;
  document.getElementById('btnRun').disabled = false;
  document.getElementById('btnStop').style.display = 'none';
  if (!stopFlag) {
    document.getElementById('progLabel').textContent = `✅ Hoàn tất! ${done} thành công, ${errors} lỗi.`;
    log(`✅ Xong! ${done} file xuất vào output/ · ${errors} lỗi`, errors ? 'log-err' : 'log-ok');
  }
}

function stopProcess() {
  stopFlag = true;
  log('⏹ Đã yêu cầu dừng...', 'log-warn');
}

// ── Results
async function loadResults() {
  const grid = document.getElementById('resultGrid');
  try {
    const r = await fetch(API + '?action=results');
    const d = await r.json();
    if (!d.files || !d.files.length) {
      grid.innerHTML = '<div class="empty"><i class="fa-solid fa-folder-open"></i><p>Chưa có kết quả</p></div>';
      return;
    }
    grid.innerHTML = '<div class="result-grid">' + d.files.map(f => `
      <div class="result-item">
        <img class="result-thumb" src="${f.url}" alt="${f.name}" onerror="this.style.display='none'">
        <div class="result-info">
          <div class="result-name">${f.name}</div>
          <div class="result-meta">${f.size} · ${f.dims || ''}</div>
          <div class="result-dl">
            <a href="${f.url}" download="${f.name}"><i class="fa-solid fa-download"></i> Tải về</a>
            <a href="#" onclick="deleteResult('${encodeURIComponent(f.name)}'); return false;" style="margin-left:8px;color:#ef4444"><i class="fa-solid fa-trash"></i> Xoá</a>
          </div>
        </div>
      </div>`).join('') + '</div>';
  } catch (e) {
    grid.innerHTML = '<div class="empty"><i class="fa-solid fa-server"></i><p>Không kết nối được backend PHP</p></div>';
  }
}

async function deleteResult(encodedName) {
  const name = decodeURIComponent(encodedName);
  if (!confirm(`Xác nhận xoá file: ${name} ?`)) return;
  try {
    const r = await fetch(API + `?action=delete&file=${encodeURIComponent(name)}`);
    const d = await r.json();
    if (d.ok) {
      log(`🗑 Đã xoá ${name}`, 'log-info');
      loadResults();
    } else {
      log(`✗ Không thể xoá ${name}: ${d.error}`, 'log-err');
    }
  } catch (err) {
    log(`✗ Lỗi khi xoá ${name}`, 'log-err');
  }
}

function resetAll() {
  images = [];
  batchConfigs = [];
  renderGrid();
  updateStats();
  renderBatch();
  document.getElementById('progBar').style.width = '0%';
  document.getElementById('progLabel').textContent = 'Sẵn sàng xử lý...';
  document.getElementById('logBox').style.display = 'none';
  document.getElementById('logBox').innerHTML = '';
  document.getElementById('psDone').textContent = '0';
  document.getElementById('psErr').textContent = '0';
  document.getElementById('psTotal').textContent = '0';
  document.getElementById('psSpeed').textContent = '—';
}

// ── Sharp canvas preview
function updatePreview() { drawSharpPreview(); }
function drawSharpPreview() {
  const cvB = document.getElementById('cvBefore');
  const cvA = document.getElementById('cvAfter');
  if (!cvB || !cvA) return;
  const ctxB = cvB.getContext('2d'), ctxA = cvA.getContext('2d');
  const w = 220, h = 90;
  // Draw pattern before
  for (let x = 0; x < w; x++) {
    for (let y = 0; y < h; y++) {
      const stripe = Math.floor(x / 18) % 2;
      const base = stripe ? 170 : 60;
      const v = base + (Math.random() * 18 - 9);
      ctxB.fillStyle = `rgb(${Math.round(v)},${Math.round(v)},${Math.round(v)})`;
      ctxB.fillRect(x, y, 1, 1);
    }
  }
  // Sharpen kernel
  const kern = [0, -1, 0, -1, 5, -1, 0, -1, 0];
  const imgD = ctxB.getImageData(0, 0, w, h);
  const src = [...imgD.data];
  const out = ctxA.createImageData(w, h);
  for (let y = 1; y < h - 1; y++) {
    for (let x = 1; x < w - 1; x++) {
      let r = 0, g = 0, b = 0;
      for (let ky = -1; ky <= 1; ky++) for (let kx = -1; kx <= 1; kx++) {
        const idx = ((y + ky) * w + (x + kx)) * 4;
        const k = kern[(ky + 1) * 3 + (kx + 1)];
        r += src[idx] * k; g += src[idx + 1] * k; b += src[idx + 2] * k;
      }
      const oi = (y * w + x) * 4;
      out.data[oi] = Math.min(255, Math.max(0, r));
      out.data[oi + 1] = Math.min(255, Math.max(0, g));
      out.data[oi + 2] = Math.min(255, Math.max(0, b));
      out.data[oi + 3] = 255;
    }
  }
  ctxA.putImageData(out, 0, 0);
}

// Enable/disable fields inside a card according to its header toggle state
function updateCardControls() {
  document.querySelectorAll('.card').forEach(card => {
    const header = card.querySelector('.card-header');
    const toggle = header ? header.querySelector('.toggle-btn') : null;
    const enabled = toggle ? toggle.classList.contains('on') : true;

    // Disable or enable interactive elements inside the card (but not header controls)
    card.querySelectorAll('input, select, textarea, button, .tag, .upload-zone').forEach(el => {
      if (header && header.contains(el)) return;
      if (el.classList && el.classList.contains('toggle-btn')) return;

      if (el.classList && el.classList.contains('tag')) {
        el.style.pointerEvents = enabled ? '' : 'none';
        el.style.opacity = enabled ? '' : '0.6';
      } else if (el.classList && el.classList.contains('upload-zone')) {
        if (enabled) el.classList.remove('disabled'); else el.classList.add('disabled');
        const inp = el.querySelector('input[type=file]');
        if (inp) inp.disabled = !enabled;
      } else {
        try { el.disabled = !enabled; } catch (e) {}
      }
    });
  });
}

// Attach listeners so toggles update related controls
document.querySelectorAll('.card-header .toggle-btn').forEach(t => {
  t.addEventListener('click', () => setTimeout(updateCardControls, 0));
});

// Init
checkApiStatus();
renderBatch();
updateStats();
setTimeout(drawSharpPreview, 200);
// Sync controls with current toggle states
setTimeout(updateCardControls, 0);
</script>
</body>
</html>