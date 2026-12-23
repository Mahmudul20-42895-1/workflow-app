<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>WorkFlow — Phone View</title>
<link rel="icon" type="image/png" href="{{ asset('images/workflow-logo.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/workflow-logo.png') }}">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    min-height: 100vh;
    background: #0a0f14;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    padding: 16px;
    gap: 12px;
  }
  .bar {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #94a3b8;
    font-size: 13px;
  }
  .bar button {
    background: #16202a;
    color: #e2e8f0;
    border: 1px solid #263544;
    border-radius: 999px;
    padding: 5px 12px;
    font-size: 12px;
    cursor: pointer;
  }
  .bar button.active {
    background: #14b8a6;
    color: #042f2e;
    border-color: #14b8a6;
    font-weight: 600;
  }
  .phone-shell {
    background: #111820;
    padding: 12px;
    border-radius: 44px;
    border: 2px solid #263240;
    box-shadow: 0 24px 70px rgba(0, 0, 0, 0.65);
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  .notch {
    width: 110px;
    height: 22px;
    background: #090d12;
    border-radius: 999px;
    margin-bottom: 10px;
  }
  iframe {
    width: 390px;
    height: 844px;
    max-height: calc(100vh - 110px);
    border: none;
    border-radius: 32px;
    background: #0b1116;
    display: block;
  }
</style>
</head>
<body>
  <div class="bar">
    <span>Phone View:</span>
    <button class="active" onclick="setSize(390, 844, this)">iPhone (390×844)</button>
    <button onclick="setSize(360, 800, this)">Android (360×800)</button>
    <button id="reloadBtn" onclick="reloadFrame(this)">Reload</button>
  </div>
  <div class="phone-shell">
    <div class="notch"></div>
    <iframe id="wfFrame" src="{{ request('url', '/dashboard') }}"></iframe>
  </div>
  <script>
    function setSize(w, h, btn) {
      const f = document.getElementById('wfFrame');
      f.style.width = w + 'px';
      f.style.height = h + 'px';
      document.querySelectorAll('.bar button').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
    }
    function reloadFrame(btn) {
      const f = document.getElementById('wfFrame');
      btn.textContent = 'Reloading...';
      try {
        const u = new URL(f.contentWindow.location.href);
        u.searchParams.set('_r', Date.now());
        f.src = u.toString();
      } catch (e) {
        f.src = f.src;
      }
      setTimeout(() => { btn.textContent = 'Reload'; }, 500);
    }
  </script>
</body>
</html>
