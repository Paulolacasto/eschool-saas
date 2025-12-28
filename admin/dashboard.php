<?php
session_start();
require_once "../includes/config.php";

// ✔ Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// ✔ Fetch user info
$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();

// ✔ Fetch student stats
$female = $conn->query("SELECT COUNT(*) AS total FROM students WHERE gender='Female'")->fetch_assoc()['total'];
$male   = $conn->query("SELECT COUNT(*) AS total FROM students WHERE gender='Male'")->fetch_assoc()['total'];
$all    = $conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc()['total'];

// ✔ Fetch classes into array
$classes_res = $conn->query("SELECT id, name FROM classrooms ORDER BY name ASC");
$classes = [];
if ($classes_res) {
    while ($r = $classes_res->fetch_assoc()) $classes[] = $r;
}

// ✔ Fetch academic sessions into array
$sessions_res = $conn->query("SELECT id, session_name, term FROM academic_sessions ORDER BY id DESC");
$sessions = [];
if ($sessions_res) {
    while ($r = $sessions_res->fetch_assoc()) $sessions[] = $r;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - SchoolMo</title>

<style>
/* ========================= BASIC LAYOUT ========================= */
body {
    margin: 0;
    background: #f5f6fa;
    font-family: Arial, sans-serif;
    -webkit-font-smoothing:antialiased;
    -moz-osx-font-smoothing:grayscale;
}

.layout { display:flex; }

/* ========================= SIDEBAR ========================= */
.sidebar {
    width: 180px;
    height: 100vh;
    background: #111827;
    color: white;
    padding: 15px;
    position: fixed;
    left: 0;
    top: 0;
    overflow-y: auto;
    overflow-x: hidden;
}

.sidebar::-webkit-scrollbar { width: 6px; }
.sidebar::-webkit-scrollbar-thumb { background: #374151; border-radius: 4px; }
.sidebar::-webkit-scrollbar-thumb:hover { background: #4b5563; }

.sidebar .brand { text-align:center; margin-bottom:20px; }
.sidebar .brand img { width:80px; }
.sidebar ul { list-style:none; padding:0; margin:0; }
.sidebar ul li { margin: 8px 0; }
.sidebar ul li a { color:#cdd3df; text-decoration:none; padding:10px; display:block; border-radius:5px; }
.sidebar ul li.active a, .sidebar ul li a:hover { background:#2563eb; color:white; }

/* ========================= MAIN AREA ========================= */
.main { margin-left:200px; width: calc(100% - 200px); }

/* ========================= TOPBAR ========================= */
.topbar {
    background:white;
    padding:15px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid #ddd;
}
.topbar .user { display:flex; align-items:center; }
.topbar .avatar { font-size:30px; margin-right:10px; }

/* ========================= PAGE HEADER ========================= */
.page-header {
    padding: 16px;
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    background:white;
    margin:20px;
    border-radius:8px;
    gap: 16px;
    flex-wrap:wrap;
}
.header-left h2 { margin:0; font-size:22px; color:#111827; }
.header-left p { margin:6px 0 0; color:#6b7280; }

/* ========================= FILTERS / MULTISELECT ========================= */
.filters { display:flex; gap:12px; align-items:flex-start; flex-wrap:wrap; }

/* Multi-select container */
.ms {
    position:relative;
    width: 260px;
    font-size:14px;
    user-select:none;
}

/* The visible select box (blue header) */
.ms .ms-toggle {
    background:#2563eb;
    color:white;
    padding:10px 14px;
    border-radius:4px;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:space-between;
    box-shadow: 0 1px 0 rgba(0,0,0,0.05);
}
.ms .ms-toggle .title { font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:185px; }
.ms .ms-toggle .caret { margin-left:10px; transform:rotate(0deg); transition:transform .15s ease; }
.ms.open .ms-toggle .caret { transform:rotate(180deg); }

/* Dropdown panel */
.ms .ms-panel {
    position:absolute;
    top: calc(100% + 6px);
    left:0;
    width: 100%;
    background:white;
    border-radius:6px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    border:1px solid rgba(16,24,40,0.06);
    z-index:1200;
    display:none;
    max-height: 320px;
    overflow:hidden;
}

/* Show panel when open */
.ms.open .ms-panel { display:block; }

/* Panel header (holds toggle + search) */
.ms .panel-head {
    display:flex;
    align-items:center;
    gap:8px;
    padding:8px;
    border-bottom:1px solid #eef2f7;
}
.ms .panel-head .select-multi {
    display:flex;
    gap:6px;
    align-items:center;
    font-weight:600;
    color:#374151;
}
.ms .panel-head input.search {
    flex:1;
    padding:8px 10px;
    border-radius:4px;
    border:1px solid #e6e9ee;
    outline:none;
    font-size:13px;
}

/* Panel list (scrollable) */
.ms .panel-list {
    max-height: 240px;
    overflow-y:auto;
    padding:6px;
}
.ms .panel-list::-webkit-scrollbar { width:8px; }
.ms .panel-list::-webkit-scrollbar-thumb { background:#e5e7eb; border-radius:6px; }

/* Single item row */
.ms .panel-item {
    display:flex;
    align-items:center;
    gap:8px;
    padding:8px;
    border-radius:4px;
    cursor:pointer;
}
.ms .panel-item:hover { background:#f8fafc; }
.ms .panel-item input[type="checkbox"] { width:16px; height:16px; }

/* A subtle divider for groups */
.ms .divider { height:1px; background:#f0f2f5; margin:6px 0; }

/* small helper */
.small-muted { font-size:12px; color:#6b7280; margin-left:6px; }

/* ========================= CARDS ========================= */
.cards { display:flex; padding:20px; gap:20px; flex-wrap:wrap; }
.card { background:white; padding:20px; width:250px; border-radius:8px; box-shadow:0 2px 6px rgba(2,6,23,0.06); text-align:center; }
.card .icon { font-size:40px; margin-bottom:10px; }
.card h4 { margin:5px 0; color:#374151; }
.card p { font-size:26px; font-weight:700; color:#111827; margin:8px 0 0; }
</style>
</head>

<body>
<div class="layout">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand">
        <img src="../assets/images/logo.png" alt="logo">
        <h3 style="margin:6px 0 0; font-size:16px;">SCHOOLMO</h3>
    </div>

    <ul>
        <li class="active"><a href="dashboard.php">🏠 Dashboard</a></li>
        <li><a href="students.php">👨‍🎓 Students</a></li>
        <li><a href="classrooms.php">🏫 Classrooms</a></li>
        <li><a href="teachers.php">👩‍🏫 Teachers</a></li>
        <li><a href="subjects.php">📘 Subjects</a></li>
        <li><a href="scoresheet.php">📊 Scoresheet</a></li>
        <li><a href="non_academics.php">🎭 Non-Academics</a></li>
        <li><a href="broadsheet.php">📄 Broadsheet</a></li>
        <li><a href="analysis.php">📈 Analysis</a></li>
        <li><a href="users.php">👥 Users</a></li>
        <li><a href="staff.php">🧑‍💼 Staff</a></li>
        <li><a href="elearning.php">💻 E-Learning</a></li>
        <li><a href="cbt.php">📝 CBT</a></li>
        <li><a href="reports.php">📑 Reports</a></li>
        <li><a href="finance.php">💰 Finance</a></li>
        <li><a href="../logout.php" class="logout">⬅ Logout</a></li>
    </ul>
</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="school-name"><h3 style="margin:0;">COLAB ACADEMY</h3></div>
        <div class="user">
            <div class="avatar">👤</div>
            <div class="info" style="margin-left:8px;">
                <strong><?= htmlspecialchars($user['email']) ?></strong><br>
                <span class="small-muted"><?= htmlspecialchars(ucfirst($user['role'])) ?></span>
            </div>
        </div>
    </div>

    <!-- PAGE HEADER WITH FILTERS -->
    <div class="page-header">
        <div class="header-left">
            <h2>Dashboard Module</h2>
            <p>View summary information about your school.</p>
        </div>

        <div class="filters">
            <!-- Classes multi-select -->
            <div class="ms" id="ms-classes" data-placeholder="Select Class">
                <div class="ms-toggle" tabindex="0">
                    <span class="title">Select Class</span>
                    <span class="caret">▾</span>
                </div>
                <div class="ms-panel">
                    <div class="panel-head">
                        <label class="select-multi"><input type="checkbox" class="ms-multitoggle"> Select Multiple</label>
                        <input class="search" type="text" placeholder="Find Classroom">
                    </div>

                    <div class="panel-list">
                        <label class="panel-item"><input type="checkbox" class="item-all" value="all"> <span>All Classrooms</span></label>
                        <div class="divider"></div>
                        <?php foreach($classes as $c): ?>
                            <label class="panel-item">
                                <input type="checkbox" class="item-checkbox" value="<?= htmlspecialchars($c['id']) ?>">
                                <span><?= htmlspecialchars($c['name']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Sessions multi-select -->
            <div class="ms" id="ms-sessions" data-placeholder="Select Academic Session">
                <div class="ms-toggle" tabindex="0">
                    <span class="title">Select Academic Session</span>
                    <span class="caret">▾</span>
                </div>
                <div class="ms-panel">
                    <div class="panel-head">
                        <label class="select-multi"><input type="checkbox" class="ms-multitoggle"> Select Multiple</label>
                        <input class="search" type="text" placeholder="Find Session">
                    </div>

                    <div class="panel-list">
                        <?php foreach($sessions as $s): ?>
                            <label class="panel-item">
                                <input type="checkbox" class="item-checkbox" value="<?= htmlspecialchars($s['id']) ?>">
                                <span><?= htmlspecialchars($s['session_name'] . ' - ' . $s['term']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CARDS -->
    <div class="cards">
        <div class="card">
            <div class="icon">👩</div>
            <h4>FEMALE STUDENT(S)</h4>
            <p><?= intval($female) ?></p>
        </div>

        <div class="card">
            <div class="icon">👨</div>
            <h4>MALE STUDENT(S)</h4>
            <p><?= intval($male) ?></p>
        </div>

        <div class="card">
            <div class="icon">🧑‍🤝‍🧑</div>
            <h4>ALL STUDENTS</h4>
            <p><?= intval($all) ?></p>
        </div>
    </div>

</div> <!-- end main -->
</div> <!-- end layout -->

<script>
/* Multi-select behavior for Option B (Select Multiple toggle) */

// Utility: close all ms panels
function closeAllMs(exceptId) {
    document.querySelectorAll('.ms').forEach(ms => {
        if(ms.id !== exceptId) ms.classList.remove('open');
    });
}

// Setup each ms component
document.querySelectorAll('.ms').forEach(function(ms) {
    const toggle = ms.querySelector('.ms-toggle');
    const panel = ms.querySelector('.ms-panel');
    const titleEl = ms.querySelector('.ms-toggle .title');
    const multitoggle = ms.querySelector('.ms-multitoggle');
    const searchInput = ms.querySelector('input.search');
    const itemCheckboxes = Array.from(ms.querySelectorAll('.item-checkbox'));
    const itemAll = ms.querySelector('.item-all'); // may be null

    // Open/close
    toggle.addEventListener('click', function(e) {
        e.stopPropagation();
        const opened = ms.classList.contains('open');
        closeAllMs(ms.id);
        ms.classList.toggle('open', !opened);
    });

    // Keyboard accessibility (Enter)
    toggle.addEventListener('keydown', function(e){
        if(e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle.click(); }
    });

    // Clicking an item behavior
    function updateTitle() {
        const checked = itemCheckboxes.filter(cb => cb.checked).map(cb => cb.parentElement.textContent.trim());
        if (checked.length === 0) {
            titleEl.textContent = ms.dataset.placeholder || 'Select';
        } else if (checked.length === 1) {
            titleEl.textContent = checked[0];
        } else {
            titleEl.textContent = checked.length + ' selected';
        }
    }

    // Single-select - if multitoggle not checked, clicking an item selects it and closes panel
    itemCheckboxes.forEach(cb => {
        cb.addEventListener('click', function(e) {
            e.stopPropagation();
            if (!multitoggle.checked) {
                // uncheck others
                itemCheckboxes.forEach(other => { if(other !== cb) other.checked = false; });
                cb.checked = true;
                updateTitle();
                ms.classList.remove('open');
            } else {
                // multiple mode: just toggle
                updateTitle();
            }
        });
    });

    // All checkbox behavior (if present)
    if (itemAll) {
        itemAll.addEventListener('click', function(e){
            e.stopPropagation();
            if (!multitoggle.checked) {
                // single: toggle all off/on as single selection
                const newVal = !itemAll.checked;
                itemCheckboxes.forEach(ch => ch.checked = false);
                itemAll.checked = true;
                updateTitle();
                ms.classList.remove('open');
            } else {
                // multiple: toggle all
                const setVal = itemAll.checked;
                itemCheckboxes.forEach(ch => ch.checked = setVal);
                updateTitle();
            }
        });
    }

    // Multitoggle enable/disable checkboxes
    multitoggle.addEventListener('change', function() {
        if (!multitoggle.checked) {
            // when turning off multi-select, ensure only one remains checked
            const checked = itemCheckboxes.filter(cb => cb.checked);
            if (checked.length > 1) {
                // keep first
                const first = checked[0];
                itemCheckboxes.forEach(cb => cb.checked = (cb === first));
            }
        }
    });

    // Search/filter inside panel
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const q = this.value.trim().toLowerCase();
            ms.querySelectorAll('.panel-item').forEach(function(label) {
                const text = label.textContent.trim().toLowerCase();
                label.style.display = text.indexOf(q) > -1 ? 'flex' : 'none';
            });
        });
    }
});

// Close open panels on outside click
document.addEventListener('click', function(e){
    if (!e.target.closest('.ms')) {
        closeAllMs(null);
    }
});
</script>
</body>
</html>
