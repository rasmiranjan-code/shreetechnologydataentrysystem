/* ============================================================
   Shree Technology — Main JavaScript
   ============================================================ */

// ── SIDEBAR TOGGLE ────────────────────────────────────────────
function toggleSidebar() {
    document.querySelector('.sidebar').classList.toggle('open');
}

// ── MODAL HELPERS ─────────────────────────────────────────────
function openModal(id) {
    document.getElementById(id).classList.add('active');
}
function closeModal(id) {
    document.getElementById(id).classList.remove('active');
}
// Close modal on overlay click
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('active');
    }
});

// ── ALERT AUTO-DISMISS ─────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    var alerts = document.querySelectorAll('.alert[data-dismiss]');
    alerts.forEach(function(a) {
        setTimeout(function() {
            a.style.opacity = '0';
            setTimeout(function() { a.style.display = 'none'; }, 400);
        }, parseInt(a.getAttribute('data-dismiss')) || 4000);
        a.style.transition = 'opacity 0.4s';
    });
});

// ── CONFIRM DIALOGS ─────────────────────────────────────────────
function confirmAction(msg, callback) {
    if (confirm(msg)) callback();
}

// ── TOAST ──────────────────────────────────────────────────────
function showToast(msg, type) {
    var old = document.getElementById('__toast');
    if (old) old.remove();
    var t = document.createElement('div');
    t.id = '__toast';
    var bg = type === 'success' ? 'linear-gradient(135deg,#28a745,#20c997)'
           : type === 'danger'  ? 'linear-gradient(135deg,#dc3545,#e83e8c)'
           : 'linear-gradient(135deg,#9b30c2,#c026a0)';
    t.style.cssText = 'position:fixed;bottom:28px;right:28px;z-index:9999;'
        + 'padding:13px 22px;border-radius:10px;color:#fff;font-family:Poppins,sans-serif;'
        + 'font-size:13px;font-weight:600;box-shadow:0 6px 24px rgba(0,0,0,0.25);'
        + 'background:' + bg + ';animation:stIn .3s ease;';
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(function() { if(t.parentNode) t.remove(); }, 3500);
}

// ── APPLICATION ID SEARCH ──────────────────────────────────────
function loadApplication() {
    var id = document.getElementById('appIdInput');
    if (!id) return;
    var val = id.value.trim();
    if (!val) { showToast('Please enter an Application ID', 'danger'); return; }
    window.location.href = 'application.php?app_id=' + encodeURIComponent(val);
}

document.addEventListener('DOMContentLoaded', function() {
    var inp = document.getElementById('appIdInput');
    if (inp) {
        inp.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') loadApplication();
        });
    }
});

// ── FORM VALIDATION ────────────────────────────────────────────
function validateForm(formId) {
    var form = document.getElementById(formId);
    if (!form) return true;
    var valid = true;
    form.querySelectorAll('[required]').forEach(function(el) {
        if (!el.value.trim()) {
            el.classList.add('is-invalid');
            valid = false;
        } else {
            el.classList.remove('is-invalid');
        }
    });
    if (!valid) showToast('Please fill all required fields.', 'danger');
    return valid;
}

// ── PDF VIEWER ─────────────────────────────────────────────────
function loadPdf(url) {
    var frame = document.getElementById('pdfFrame');
    if (frame && url) {
        // Convert Google Drive view link to embed link
        var embedUrl = url.replace('/view', '/preview').replace('/file/d/', '/file/d/');
        frame.src = embedUrl;
    }
}

// ── TABLE FILTER ───────────────────────────────────────────────
function filterTable(inputId, tableId) {
    var filter = document.getElementById(inputId).value.toLowerCase();
    var rows   = document.querySelectorAll('#' + tableId + ' tbody tr');
    rows.forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
    });
}

// ── CHARACTER COUNT ────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('textarea[maxlength]').forEach(function(ta) {
        var counter = document.createElement('div');
        counter.className = 'form-hint text-right';
        ta.parentNode.appendChild(counter);
        function upd() { counter.textContent = ta.value.length + ' / ' + ta.getAttribute('maxlength'); }
        ta.addEventListener('input', upd); upd();
    });
});

// CSS animation keyframe injection
var style = document.createElement('style');
style.textContent = '@keyframes stIn{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}';
document.head.appendChild(style);
