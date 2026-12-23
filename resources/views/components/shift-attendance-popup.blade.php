@auth
<style>
.wf-att-back{position:fixed;inset:0;background:rgba(5,9,18,.68);z-index:120;display:none;align-items:center;justify-content:center;padding:16px}
.wf-att-back.show{display:flex}
.wf-att-modal{width:min(420px,100%);border-radius:28px;background:radial-gradient(75% 55% at 88% 12%,rgba(99,102,241,.16),transparent 65%),radial-gradient(65% 55% at 22% 95%,rgba(79,70,229,.18),transparent 65%),rgba(18,22,42,.92);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.12);box-shadow:0 24px 60px rgba(0,0,0,.68);padding:28px;color:#f1f5f9;font-family:Inter,system-ui,sans-serif;text-align:center}
.wf-att-eyebrow{font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:#8e98b8;margin-bottom:8px}
.wf-att-title{font-size:22px;font-weight:600;letter-spacing:-.015em;color:#fff;margin:0 0 6px}
.wf-att-time{font-size:13.5px;color:#9aa5c4;margin:0 0 18px;padding-bottom:16px;border-bottom:1px solid rgba(255,255,255,.1)}
.wf-att-badge{display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:999px;font-size:12.5px;font-weight:600;margin-bottom:20px}
.wf-att-badge.ontime{background:rgba(16,185,129,.16);color:#34d399;border:1px solid rgba(16,185,129,.35)}
.wf-att-badge.late{background:rgba(245,158,11,.16);color:#fbbf24;border:1px solid rgba(245,158,11,.35)}
.wf-att-btn{width:100%;padding:12px 24px;border:0;border-radius:999px;font-size:14px;font-weight:600;cursor:pointer;transition:background-color .25s ease,transform .16s ease}
.wf-att-btn.ontime{background:#4f46e5;color:#ffffff}
.wf-att-btn.late{background:#f59e0b;color:#1c1917}
.wf-att-btn:hover{filter:brightness(1.08)}
.wf-att-btn:active{transform:scale(.97)}
.wf-att-btn:disabled{opacity:.6;cursor:wait}
.wf-att-toast-wrap{position:fixed;top:20px;right:20px;z-index:130;display:flex;flex-direction:column;gap:10px;max-width:340px}
.wf-att-toast{padding:14px 16px;border-radius:16px;background:rgba(17,24,39,.95);border:1px solid rgba(255,255,255,.12);box-shadow:0 14px 36px rgba(0,0,0,.55);color:#f1f5f9;font-size:13px;line-height:1.45;display:flex;align-items:flex-start;gap:10px}
.wf-att-toast.warn{border-color:rgba(245,158,11,.45)}
.wf-att-toast.err{border-color:rgba(239,68,68,.45)}
.wf-att-toast.ok{border-color:rgba(16,185,129,.45)}
.wf-att-toast b{display:block;font-size:13.5px;margin-bottom:2px}
.wf-att-toast button{margin-left:auto;background:none;border:0;color:#94a3b8;font-size:18px;line-height:1;cursor:pointer;padding:0 2px}
</style>

<div class="wf-att-toast-wrap" id="wfAttToasts"></div>

<div class="wf-att-back" id="wfAttBack" role="dialog" aria-modal="true" aria-labelledby="wfAttTitle">
  <div class="wf-att-modal">
    <div class="wf-att-eyebrow">Shift Attendance</div>
    <h3 class="wf-att-title" id="wfAttTitle">Your shift has started</h3>
    <p class="wf-att-time" id="wfAttTime"></p>
    <div class="wf-att-badge ontime" id="wfAttBadge">On Time</div>
    <button type="button" class="wf-att-btn ontime" id="wfAttBtn">Check In Now</button>
  </div>
</div>

<script>
(function(){
  const statusUrl = "{{ route('api.attendance.status') }}";
  const checkInUrl = "{{ route('api.attendance.check-in') }}";
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  const back = document.getElementById('wfAttBack');
  const titleEl = document.getElementById('wfAttTitle');
  const timeEl = document.getElementById('wfAttTime');
  const badgeEl = document.getElementById('wfAttBadge');
  const btnEl = document.getElementById('wfAttBtn');
  const toastWrap = document.getElementById('wfAttToasts');

  function showToast(title, msg, kind) {
    const el = document.createElement('div');
    el.className = 'wf-att-toast ' + (kind || '');
    el.innerHTML = '<div><b>' + title + '</b><span>' + msg + '</span></div><button type="button" aria-label="Close">&times;</button>';
    el.querySelector('button').onclick = () => el.remove();
    toastWrap.appendChild(el);
    setTimeout(() => { if (el.parentNode) el.remove(); }, 10000);
    window.dispatchEvent(new CustomEvent('wf:shift-notif', { detail: { title, msg, kind } }));
    if ('Notification' in window && Notification.permission === 'granted') {
      try { new Notification(title, { body: msg }); } catch(e) {}
    }
  }

  function onceKey(key) {
    try {
      if (localStorage.getItem(key)) return false;
      localStorage.setItem(key, '1');
      return true;
    } catch(e) { return true; }
  }

  async function pollAttendance() {
    try {
      const res = await fetch(statusUrl, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
      if (!res.ok) return;
      const d = await res.json();

      window.__wfAttendanceData = d;
      window.dispatchEvent(new CustomEvent('wf:attendance-loaded', { detail: d }));

      if (d.reminder_due && d.shift) {
        if (onceKey('wf-rem-' + d.today)) {
          const mins = Math.max(1, d.minutes_to_start || 10);
          showToast('Shift Reminder', `${d.shift.shift_name} starts in ${mins} min (${d.shift.time_in}).`, 'warn');
        }
      }

      if (d.today_attendance && d.today_attendance.status === 'missed' && d.shift) {
        if (onceKey('wf-miss-' + d.today)) {
          showToast('Missed Shift', `You missed ${d.shift.shift_name} (${d.shift.time_in} – ${d.shift.time_out}) today.`, 'err');
        }
      }

      if (d.popup_due && d.shift && !d.today_attendance) {
        titleEl.textContent = d.shift.shift_name || 'Your shift has started';
        timeEl.textContent = `Shift: ${d.shift.time_in} – ${d.shift.time_out}`;
        if (d.is_late_window) {
          badgeEl.className = 'wf-att-badge late';
          badgeEl.textContent = 'Late Attendance (> 10 min passed)';
          btnEl.className = 'wf-att-btn late';
          btnEl.textContent = 'Mark Late Attendance';
        } else {
          badgeEl.className = 'wf-att-badge ontime';
          badgeEl.textContent = 'On Time (Within 10 min)';
          btnEl.className = 'wf-att-btn ontime';
          btnEl.textContent = 'Mark On Time Attendance';
        }
        back.classList.add('show');
      } else {
        back.classList.remove('show');
      }
    } catch(e) {}
  }

  btnEl.onclick = async function() {
    btnEl.disabled = true;
    try {
      const res = await fetch(checkInUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
        credentials: 'same-origin',
        body: JSON.stringify({})
      });
      const out = await res.json();
      if (res.ok) {
        back.classList.remove('show');
        const label = out.status === 'on_time' ? 'On Time' : 'Late';
        showToast('Attendance Recorded', `Marked as ${label} at ${out.checked_in_at || ''}.`, out.status === 'on_time' ? 'ok' : 'warn');
        pollAttendance();
      } else {
        showToast('Error', out.error || 'Could not record attendance.', 'err');
      }
    } catch(e) {
      showToast('Network Error', 'Please check your connection and try again.', 'err');
    } finally {
      btnEl.disabled = false;
    }
  };

  function fmtMin12(m) {
    const h = Math.floor(m / 60), mm = String(m % 60).padStart(2, '0');
    return String(h % 12 || 12).padStart(2, '0') + ':' + mm + ' ' + (h >= 12 ? 'PM' : 'AM');
  }

  function checkCalendarEventNotifications() {
    try {
      const list = JSON.parse(localStorage.getItem('cal-planner') || '[]');
      if (!Array.isArray(list) || !list.length) return;
      const now = new Date();
      const todayKey = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
      const nowMin = now.getHours() * 60 + now.getMinutes();

      list.forEach(ev => {
        if (!ev || ev.x || ev.d !== todayKey || typeof ev.s !== 'number') return;
        const diff = ev.s - nowMin;
        if (diff > 0 && diff <= 10) {
          if (onceKey('wf-ev-pre-' + ev.id + '-' + ev.d + '-' + ev.s)) {
            showToast('Upcoming Event', `${ev.t} starts in ${diff} min (${fmtMin12(ev.s)}).`, 'warn');
          }
        } else if (diff <= 0 && diff >= -5) {
          if (onceKey('wf-ev-now-' + ev.id + '-' + ev.d + '-' + ev.s)) {
            showToast('Event Starting Now', `${ev.t} (${fmtMin12(ev.s)} – ${fmtMin12(ev.e || ev.s + 60)})`, 'ok');
          }
        }
      });
    } catch(e) {}
  }

  if ('Notification' in window && Notification.permission === 'default') {
    try { Notification.requestPermission(); } catch(e) {}
  }

  pollAttendance();
  checkCalendarEventNotifications();
  setInterval(pollAttendance, 30000);
  setInterval(checkCalendarEventNotifications, 15000);
})();
</script>
@endauth
