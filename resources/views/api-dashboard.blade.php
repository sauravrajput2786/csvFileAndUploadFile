<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body { background: #f1f5f9; }
        .navbar-brand { font-weight: 700; }
        .card { border-radius: 12px; border: 1px solid #e5e7eb; }
        .card-header { background: #f9fafb; border-bottom: 1px solid #e5e7eb; }
        .table th { font-size: 11px; text-transform: uppercase;
                    letter-spacing: .06em; color: #6b7280;
                    font-weight: 600; background: #f9fafb; }
        .table td { vertical-align: middle; font-size: 13px; }
        .badge-admin  { background: #ede9fe; color: #5b21b6; }
        .badge-user   { background: #dbeafe; color: #1e40af; }
        .badge-active { background: #dcfce7; color: #15803d; }
        .badge-inactive { background: #fee2e2; color: #b91c1c; }
        .toast-container { position: fixed; top: 20px; right: 20px; z-index: 9999; }

        /* Modal overlay */
        .modal-overlay { display:none; position:fixed; inset:0;
            background:rgba(0,0,0,0.5); z-index:1050;
            align-items:center; justify-content:center; padding:16px; }
        .modal-overlay.active { display:flex; }
        .modal-box { background:white; border-radius:16px;
            width:100%; max-width:520px; max-height:90vh;
            overflow-y:auto; padding:28px; }

        /* Section tabs */
        .section { display:none; }
        .section.active { display:block; }

        /* Login screen */
        .login-screen { min-height: 100vh; display:flex;
            align-items:center; justify-content:center; }
        .login-card { width: 100%; max-width: 420px; }
    </style>
</head>
<body>

{{-- ══════════════════════════════════════════════ --}}
{{-- LOGIN SCREEN                                   --}}
{{-- ══════════════════════════════════════════════ --}}
<div id="login-screen" class="login-screen" style="display:none">
    <div class="login-card">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1">API Dashboard</h4>
                <p class="text-muted mb-4" style="font-size:13px">Login with your API credentials</p>

                <div id="login-error" class="alert alert-danger d-none"></div>

                <div class="mb-3">
                    <label class="form-label fw-medium" style="font-size:13px">Email</label>
                    <input type="email" id="login-email" class="form-control"
                           placeholder="admin@test.com">
                </div>
                <div class="mb-4">
                    <label class="form-label fw-medium" style="font-size:13px">Password</label>
                    <input type="password" id="login-password" class="form-control"
                           placeholder="••••••••">
                </div>
                <button onclick="apiLogin()" id="login-btn"
                        class="btn btn-primary w-100 fw-semibold">
                    Login
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════ --}}
{{-- MAIN DASHBOARD                                 --}}
{{-- ══════════════════════════════════════════════ --}}
<div id="main-dashboard" style="display:none">

    {{-- Navbar --}}
    <nav class="navbar navbar-dark" style="background:#4338CA">
        <div class="container-fluid px-4">
            <span class="navbar-brand">API Dashboard</span>
            <div class="d-flex align-items-center gap-3">
                <span id="logged-user" class="text-white opacity-75"
                      style="font-size:13px"></span>
                <button onclick="apiLogout()"
                        class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 py-4" style="max-width:1300px">

        {{-- Toast --}}
        <div class="toast-container">
            <div id="toast" class="toast align-items-center border-0"
                 role="alert" aria-live="assertive">
                <div class="d-flex">
                    <div class="toast-body fw-medium" id="toast-msg"></div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto"
                            data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>

        {{-- Tab Buttons --}}
        <div class="d-flex gap-2 mb-4 flex-wrap">
            <button onclick="showSection('students')"
                    class="btn btn-primary btn-sm" id="tab-students">
                Students
            </button>
            <button onclick="showSection('trash')"
                    class="btn btn-outline-secondary btn-sm" id="tab-trash">
                Trash
            </button>
        </div>

        {{-- ── STUDENTS SECTION ── --}}
        <div id="section-students" class="section active">
            <div class="card">
                <div class="card-header d-flex align-items-center
                            justify-content-between flex-wrap gap-2 p-3">
                    <h5 class="mb-0 fw-semibold">All Students</h5>
                    <div class="d-flex gap-2 flex-wrap">
                        {{-- Search --}}
                        <input type="text" id="search-input"
                               class="form-control form-control-sm"
                               style="width:200px" placeholder="Search..."
                               oninput="debounceSearch()">
                        {{-- Filters --}}
                        <select id="filter-role"
                                class="form-select form-select-sm"
                                style="width:110px" onchange="loadStudents()">
                            <option value="">All Roles</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                        <select id="filter-status"
                                class="form-select form-select-sm"
                                style="width:120px" onchange="loadStudents()">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        <button onclick="openCreateModal()"
                                class="btn btn-primary btn-sm">
                            + Add Student
                        </button>
                    </div>
                </div>

                {{-- Table --}}
                <div class="p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Course</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="students-tbody">
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Loading...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                <div class="card-footer d-flex align-items-center
                            justify-content-between flex-wrap gap-2">
                    <span id="pagination-info"
                          class="text-muted" style="font-size:12px"></span>
                    <div class="d-flex gap-2">
                        <button id="prev-btn" onclick="prevPage()"
                                class="btn btn-sm btn-outline-secondary"
                                disabled>← Prev</button>
                        <button id="next-btn" onclick="nextPage()"
                                class="btn btn-sm btn-outline-secondary"
                                disabled>Next →</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── TRASH SECTION ── --}}
        <div id="section-trash" class="section">
            <div class="card">
                <div class="card-header p-3">
                    <h5 class="mb-0 fw-semibold">Trashed Students</h5>
                </div>
                <div class="p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Course</th>
                                    <th>Deleted At</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="trash-tbody">
                                <tr>
                                    <td colspan="6" class="text-center
                                        py-4 text-muted">
                                        Loading...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center
                            justify-content-between flex-wrap gap-2">
                    <span id="trash-pagination-info"
                          class="text-muted" style="font-size:12px"></span>
                    <div class="d-flex gap-2">
                        <button id="trash-prev-btn" onclick="trashPrevPage()"
                                class="btn btn-sm btn-outline-secondary"
                                disabled>← Prev</button>
                        <button id="trash-next-btn" onclick="trashNextPage()"
                                class="btn btn-sm btn-outline-secondary"
                                disabled>Next →</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ══════════════════════════════════════════════ --}}
{{-- CREATE / EDIT MODAL                            --}}
{{-- ══════════════════════════════════════════════ --}}
<div id="student-modal" class="modal-overlay">
    <div class="modal-box">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 class="fw-semibold mb-0" id="modal-title">Add Student</h5>
            <button onclick="closeModal()"
                    class="btn btn-sm btn-light">✕</button>
        </div>

        <div id="modal-error" class="alert alert-danger d-none"></div>

        <div class="mb-3">
            <label class="form-label fw-medium" style="font-size:13px">
                Name <span class="text-danger">*</span>
            </label>
            <input type="text" id="f-name" class="form-control"
                   placeholder="Full name">
        </div>
        <div class="mb-3">
            <label class="form-label fw-medium" style="font-size:13px">
                Email <span class="text-danger">*</span>
            </label>
            <input type="email" id="f-email" class="form-control"
                   placeholder="email@example.com">
        </div>
        <div class="mb-3">
            <label class="form-label fw-medium" style="font-size:13px">
                Course <span class="text-danger">*</span>
            </label>
            <input type="text" id="f-course" class="form-control"
                   placeholder="Course name">
        </div>
        <div class="row g-3 mb-3">
            <div class="col-6">
                <label class="form-label fw-medium" style="font-size:13px">
                    Role
                </label>
                <select id="f-role" class="form-select">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="col-6">
                <label class="form-label fw-medium" style="font-size:13px">
                    Status
                </label>
                <select id="f-status" class="form-select">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="mb-4" id="password-field">
            <label class="form-label fw-medium" style="font-size:13px">
                Password <span class="text-danger" id="pwd-required">*</span>
                <span class="text-muted" id="pwd-optional"
                      style="display:none">(optional)</span>
            </label>
            <input type="password" id="f-password" class="form-control"
                   placeholder="Min 6 characters">
        </div>
        <div class="mb-4" id="password-confirm-field">
            <label class="form-label fw-medium" style="font-size:13px">
                Confirm Password
            </label>
            <input type="password" id="f-password-confirmation"
                   class="form-control" placeholder="Confirm password">
        </div>

        <div class="d-flex justify-content-between">
            <button onclick="closeModal()"
                    class="btn btn-light">Cancel</button>
            <button onclick="submitStudent()" id="submit-btn"
                    class="btn btn-primary fw-semibold">
                Save Student
            </button>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script>
const BASE_URL = '{{ url("") }}';
const API      = BASE_URL + '/api';

let token              = localStorage.getItem('api_token') || null;
let editingId          = null;
let nextCursor         = null;
let prevCursor         = null;
let cursorsHistory     = [];
let trashNextCursor    = null;
let trashCursorsHistory = [];
let searchTimeout      = null;

document.addEventListener('DOMContentLoaded', () => {
    if (token) {
        showDashboard();
        loadStudents();
    } else {
        showLoginScreen();
    }
});

function showLoginScreen() {
    document.getElementById('login-screen').style.display = 'flex';
    document.getElementById('main-dashboard').style.display = 'none';
}

function showDashboard() {
    document.getElementById('login-screen').style.display = 'none';
    document.getElementById('main-dashboard').style.display = 'block';
}

function showSection(name) {
    document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
    document.getElementById('section-' + name).classList.add('active');
    document.querySelectorAll('[id^="tab-"]').forEach(b => {
        b.className = 'btn btn-outline-secondary btn-sm';
    });
    document.getElementById('tab-' + name).className = 'btn btn-primary btn-sm';
    if (name === 'trash') loadTrash();
}

async function apiCall(method, url, body = null) {
    const headers = {
        'Accept':       'application/json',
        'Content-Type': 'application/json',
    };
    if (token) headers['Authorization'] = 'Bearer ' + token;
    const options = { method, headers };
    if (body && method !== 'GET') options.body = JSON.stringify(body);
    const res  = await fetch(url, options);
    const data = await res.json();
    if (res.status === 401) {
        localStorage.removeItem('api_token');
        token = null;
        showLoginScreen();
        showToast('Session expired. Please login again.', 'danger');
        return null;
    }
    return { status: res.status, data };
}

async function apiLogin() { // this async is a js function which is used for calling api we can use await method in it
// async :- use await :- for responsiveness when api call prevent browser frozen 
    const email    = document.getElementById('login-email').value.trim();
    const password = document.getElementById('login-password').value;
    const errDiv   = document.getElementById('login-error');
    const btn      = document.getElementById('login-btn');

    if (!email || !password) {
        errDiv.textContent = 'Email and password required.';
        errDiv.classList.remove('d-none');
        return;
    }

    btn.disabled    = true;
    btn.textContent = 'Logging in...';
    errDiv.classList.add('d-none');

    const res = await apiCall('POST', API + '/login', { email, password });
    btn.disabled    = false;
    btn.textContent = 'Login';

    if (!res) return;

    if (res.status === 200 && res.data.token) {
        token = res.data.token;
        localStorage.setItem('api_token', token);
        const name = res.data.user?.name || email;
        document.getElementById('logged-user').textContent = name;
        showDashboard();
        loadStudents();
        showToast('Logged in successfully!', 'success');
    } else {
        errDiv.textContent = res.data.message || 'Invalid credentials.';
        errDiv.classList.remove('d-none');
    }
}

async function apiLogout() {
    await apiCall('POST', API + '/logout');
    localStorage.removeItem('api_token');
    token = null;
    showLoginScreen();
    showToast('Logged out.', 'success');
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' &&
        document.getElementById('login-screen').style.display !== 'none') {
        apiLogin();
    }
});

// ── LOAD STUDENTS ─────────────────────────────────────
async function loadStudents(cursor = null) {
    const tbody  = document.getElementById('students-tbody');
    const search = document.getElementById('search-input').value.trim();
    const role   = document.getElementById('filter-role').value;
    const status = document.getElementById('filter-status').value;

    tbody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-muted">
        <div class="spinner-border spinner-border-sm me-2"></div>Loading...
    </td></tr>`;

    let url = API + '/students?per_page=15';
    if (cursor)  url += '&cursor=' + encodeURIComponent(cursor);
    if (search)  url += '&search=' + encodeURIComponent(search);
    if (role)    url += '&role='   + role;
    if (status)  url += '&status=' + status;

    const res = await apiCall('GET', url);
    if (!res) return;

    const response = res.data;

    // ✅ meta ke andar hai
    nextCursor = response.meta?.next_cursor || null;
    prevCursor = response.meta?.prev_cursor || null;

    document.getElementById('next-btn').disabled = !nextCursor;
    document.getElementById('prev-btn').disabled = cursorsHistory.length === 0;

    const count = response.data?.length || 0;
    document.getElementById('pagination-info').textContent =
        `Showing ${count} students per page`;

    if (!response.data || response.data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-muted">
            No students found.</td></tr>`;
        return;
    }

    tbody.innerHTML = response.data.map((s, i) => `
        <tr>
            <td class="ps-4">${cursorsHistory.length * 15 + i + 1}</td>
            <td><div class="fw-medium">${escHtml(s.name)}</div></td>
            <td class="text-muted">${escHtml(s.email)}</td>
            <td>${escHtml(s.course)}</td>
            <td><span class="badge badge-${s.role}">${s.role}</span></td>
            <td><span class="badge badge-${s.status}">${s.status}</span></td>
            <td class="text-center">
                <button onclick="openEditModal(${s.id})"
                        class="btn btn-sm btn-outline-primary me-1">Edit</button>
                <button onclick="deleteStudent(${s.id}, '${escHtml(s.name)}')"
                        class="btn btn-sm btn-outline-danger">Delete</button>
            </td>
        </tr>
    `).join('');
}

function nextPage() {
    if (!nextCursor) return;
    cursorsHistory.push(nextCursor);
    loadStudents(nextCursor);
}

function prevPage() {
    if (cursorsHistory.length === 0) return;
    cursorsHistory.pop();
    const cursor = cursorsHistory[cursorsHistory.length - 1] || null;
    loadStudents(cursor);
}

function debounceSearch() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        cursorsHistory = [];
        loadStudents();
    }, 400);
}

// ── LOAD TRASH ────────────────────────────────────────
async function loadTrash(cursor = null) {
    const tbody = document.getElementById('trash-tbody');
    tbody.innerHTML = `<tr><td colspan="6" class="text-center py-4 text-muted">
        <div class="spinner-border spinner-border-sm me-2"></div>Loading...
    </td></tr>`;

    let url = API + '/students/trashed/list?per_page=15';
    if (cursor) url += '&cursor=' + encodeURIComponent(cursor);

    const res = await apiCall('GET', url);
    if (!res) return;

    const response = res.data;

    // ✅ meta ke andar hai
    trashNextCursor = response.meta?.next_cursor || null;
    document.getElementById('trash-next-btn').disabled = !trashNextCursor;
    document.getElementById('trash-prev-btn').disabled =
        trashCursorsHistory.length === 0;

    const count = response.data?.length || 0;
    document.getElementById('trash-pagination-info').textContent =
        `Showing ${count} trashed students`;

    if (!response.data || response.data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-center py-4 text-muted">
            No trashed students.</td></tr>`;
        return; 
    }

    tbody.innerHTML = response.data.map((s, i) => `
        <tr>
            <td class="ps-4">${trashCursorsHistory.length * 15 + i + 1}</td>
            <td class="fw-medium">${escHtml(s.name)}</td>
            <td class="text-muted">${escHtml(s.email)}</td>
            <td>${escHtml(s.course)}</td>
            <td class="text-muted" style="font-size:12px">${s.deleted_at || '-'}</td>
            <td class="text-center">
                <button onclick="restoreStudent(${s.id}, '${escHtml(s.name)}')"
                        class="btn btn-sm btn-outline-success me-1">Restore</button>
                <button onclick="forceDeleteStudent(${s.id}, '${escHtml(s.name)}')"
                        class="btn btn-sm btn-outline-danger">Force Delete</button>
            </td>
        </tr>
    `).join('');
}

function trashNextPage() {
    if (!trashNextCursor) return;
    trashCursorsHistory.push(trashNextCursor);
    loadTrash(trashNextCursor);
}

function trashPrevPage() {
    if (trashCursorsHistory.length === 0) return;
    trashCursorsHistory.pop();
    const cursor = trashCursorsHistory[trashCursorsHistory.length - 1] || null;
    loadTrash(cursor);
}

// ── CREATE / EDIT MODAL ───────────────────────────────
function openCreateModal() {
    editingId = null;
    document.getElementById('modal-title').textContent    = 'Add Student';
    document.getElementById('submit-btn').textContent     = 'Save Student';
    document.getElementById('pwd-required').style.display = 'inline';
    document.getElementById('pwd-optional').style.display = 'none';
    clearForm();
    openModal();
}

async function openEditModal(id) {
    editingId = id;
    document.getElementById('modal-title').textContent    = 'Edit Student';
    document.getElementById('submit-btn').textContent     = 'Update Student';
    document.getElementById('pwd-required').style.display = 'none';
    document.getElementById('pwd-optional').style.display = 'inline';
    clearForm();
    openModal();

    const res = await apiCall('GET', API + '/students/' + id);
    if (!res || res.status !== 200) {
        showToast('Failed to load student.', 'danger');
        return;
    }

    const s = res.data.data;
    document.getElementById('f-name').value   = s.name   || '';
    document.getElementById('f-email').value  = s.email  || '';
    document.getElementById('f-course').value = s.course || '';
    document.getElementById('f-role').value   = s.role   || 'user';
    document.getElementById('f-status').value = s.status || 'active';
}

async function submitStudent() {
    const btn    = document.getElementById('submit-btn');
    const errDiv = document.getElementById('modal-error');
    errDiv.classList.add('d-none');

    const name     = document.getElementById('f-name').value.trim();
    const email    = document.getElementById('f-email').value.trim();
    const course   = document.getElementById('f-course').value.trim();
    const role     = document.getElementById('f-role').value;
    const status   = document.getElementById('f-status').value;
    const password = document.getElementById('f-password').value;
    const passwordConfirmation =
        document.getElementById('f-password-confirmation').value;

    if (!name || !email || !course) {
        errDiv.textContent = 'Name, email and course are required.';
        errDiv.classList.remove('d-none');
        return;
    }

    const payload = { name, email, course, role, status };

    if (editingId) {
        if (password) {
            payload.password              = password;
            payload.password_confirmation = passwordConfirmation;
        }
    } else {
        if (!password) {
            errDiv.textContent = 'Password is required.';
            errDiv.classList.remove('d-none');
            return;
        }
        payload.password              = password;
        payload.password_confirmation = passwordConfirmation;
    }

    btn.disabled    = true;
    btn.textContent = 'Saving...';

    let res;
    if (editingId) {
        res = await apiCall('PUT', API + '/students/' + editingId, payload);
    } else {
        res = await apiCall('POST', API + '/students', payload);
    }

    btn.disabled    = false;
    btn.textContent = editingId ? 'Update Student' : 'Save Student';

    if (!res) return;

    if (res.status === 200 || res.status === 201) {
        closeModal();
        loadStudents();
        showToast(editingId ? 'Student updated!' : 'Student created!', 'success');
    } else {
        if (res.data.errors) {
            const msgs = Object.values(res.data.errors).flat().join(' | ');
            errDiv.textContent = msgs;
        } else {
            errDiv.textContent = res.data.message || 'Something went wrong.';
        }
        errDiv.classList.remove('d-none');
    }
}

// ── DELETE ────────────────────────────────────────────
async function deleteStudent(id, name) {
    if (!confirm(`Delete "${name}"? This will move to trash.`)) return;
    const res = await apiCall('DELETE', API + '/students/' + id);
    if (!res) return;
    if (res.status === 200) {
        loadStudents();
        showToast(`"${name}" moved to trash.`, 'success');
    } else {
        showToast('Delete failed.', 'danger');
    }
}

// ── RESTORE / FORCE DELETE ────────────────────────────
async function restoreStudent(id, name) {
    const res = await apiCall('POST', API + '/students/' + id + '/restore');
    if (!res) return;
    if (res.status === 200) {
        loadTrash();
        showToast(`"${name}" restored!`, 'success');
    } else {
        showToast('Restore failed.', 'danger');
    }
}

async function forceDeleteStudent(id, name) {
    if (!confirm(`Permanently delete "${name}"? Cannot be undone!`)) return;
    const res = await apiCall('DELETE', API + '/students/' + id + '/force-delete');
    if (!res) return;
    if (res.status === 200) {
        loadTrash();
        showToast(`"${name}" permanently deleted.`, 'success');
    } else {
        showToast('Force delete failed.', 'danger');
    }
}

// ── MODAL HELPERS ─────────────────────────────────────
function openModal() {
    document.getElementById('student-modal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('student-modal').classList.remove('active');
    document.body.style.overflow = '';
    document.getElementById('modal-error').classList.add('d-none');
}

function clearForm() {
    ['f-name','f-email','f-course','f-password','f-password-confirmation']
        .forEach(id => { document.getElementById(id).value = ''; });
    document.getElementById('f-role').value   = 'user';
    document.getElementById('f-status').value = 'active';
}

document.getElementById('student-modal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

// ── TOAST ─────────────────────────────────────────────
function showToast(msg, type = 'success') {
    const toast    = document.getElementById('toast');
    const toastMsg = document.getElementById('toast-msg');
    toast.className = `toast align-items-center border-0 text-white bg-${type}`;
    toastMsg.textContent = msg;
    const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
    bsToast.show();
}

// ── UTILS ─────────────────────────────────────────────
function escHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}
</script>

</body>
</html>