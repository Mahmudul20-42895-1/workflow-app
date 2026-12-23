{{--
  Per-user client storage isolation.
  - Every localStorage key (except the global theme) is transparently namespaced as "wf:u{id}:key".
  - The server (user_data table, owner = session user) is the source of truth: data is seeded
    from the server on each page load and every write is synced back via /api/user-data/{key}.
  - Other users' cached keys and legacy un-namespaced keys are wiped from this device.
  - On logout all of this user's cached keys and sessionStorage are cleared.
--}}
@auth
@php($wfUserData = auth()->user()->userData()->pluck('value', 'key'))
<script>
(function () {
  try {
    var ls = window.localStorage, S = Storage.prototype;
    var g = S.getItem, s = S.setItem, r = S.removeItem, kk = S.key;
    var UID = @json((string) auth()->id()), P = 'wf:u' + UID + ':';
    var GLOBAL = { 'wf-theme': 1 };
    var SRV = @json($wfUserData);
    var TOKEN = @json(csrf_token());

    // 1. Wipe legacy un-namespaced keys, other users' caches and stale own cache.
    var all = [];
    for (var i = 0; i < ls.length; i++) all.push(kk.call(ls, i));
    all.forEach(function (k) { if (!GLOBAL[k]) r.call(ls, k); });

    // 2. Seed this user's cache from the server.
    Object.keys(SRV || {}).forEach(function (k) { if (SRV[k] != null) s.call(ls, P + k, SRV[k]); });

    // 3. Sync writes to the server (debounced, keepalive on page hide).
    var dirty = {}, timer = null;
    function flush() {
      clearTimeout(timer); timer = null;
      Object.keys(dirty).forEach(function (k) {
        var v = dirty[k]; delete dirty[k];
        try {
          fetch('/api/user-data/' + encodeURIComponent(k), {
            method: 'PUT', credentials: 'same-origin', keepalive: true,
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': TOKEN, 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ value: v })
          }).catch(function () {});
        } catch (e) {}
      });
    }
    function queue(k, v) { dirty[k] = v; if (!timer) timer = setTimeout(flush, 400); }
    window.wfFlushUserData = flush;
    addEventListener('pagehide', flush);
    document.addEventListener('visibilitychange', function () { if (document.visibilityState === 'hidden') flush(); });

    // 4. Transparent namespacing for every script on the page (and same-origin iframes using parent.localStorage).
    S.getItem = function (k) { if (this !== ls || GLOBAL[k]) return g.call(this, k); return g.call(this, P + k); };
    S.setItem = function (k, v) {
      if (this !== ls || GLOBAL[k]) return s.call(this, k, v);
      v = String(v); s.call(this, P + k, v); queue(k, v);
    };
    S.removeItem = function (k) {
      if (this !== ls || GLOBAL[k]) return r.call(this, k);
      r.call(this, P + k); queue(k, null);
    };

    // 5. Logout: push pending writes, then clear all in-device state for this user.
    document.addEventListener('submit', function (e) {
      var f = e.target;
      if (!f || !f.action || !/\/logout$/.test(f.action.split('?')[0])) return;
      flush();
      try {
        var mine = [];
        for (var j = 0; j < ls.length; j++) { var key = kk.call(ls, j); if (key && key.indexOf(P) === 0) mine.push(key); }
        mine.forEach(function (key) { r.call(ls, key); });
        sessionStorage.clear();
      } catch (err) {}
    }, true);
  } catch (e) {}
})();
</script>
@endauth
