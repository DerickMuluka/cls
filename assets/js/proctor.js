(function () {
  'use strict';
  const E = window.EXAM || {};
  const sendEvent = (type, detail, snapshot) => {
    const fd = new FormData();
    fd.append('csrf_token', E.csrf);
    fd.append('attempt_id', E.attemptId);
    fd.append('event_type', type);
    fd.append('detail', detail || '');
    if (snapshot) fd.append('snapshot', snapshot);
    return fetch(E.snapUrl, { method: 'POST', body: fd }).then(r => r.json()).catch(() => ({}));
  };

  // Camera
  const video = document.getElementById('webcam');
  const camStatus = document.getElementById('camStatus');
  let stream = null;
  if (navigator.mediaDevices && video) {
    navigator.mediaDevices.getUserMedia({ video: true, audio: false }).then(s => {
      stream = s;
      video.srcObject = s;
      camStatus.textContent = 'Camera active.';
      setInterval(() => {
        try {
          const c = document.createElement('canvas');
          c.width = video.videoWidth || 320;
          c.height = video.videoHeight || 240;
          c.getContext('2d').drawImage(video, 0, 0, c.width, c.height);
          sendEvent('webcam_snapshot', 'periodic', c.toDataURL('image/png'));
        } catch (e) {}
      }, 30000);
    }).catch(() => {
      camStatus.textContent = 'Camera access denied - exam flagged.';
      sendEvent('blur', 'camera_denied');
    });
  }

  // Tab switch detection
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      const c = document.createElement('canvas');
      if (video && video.videoWidth) {
        c.width = video.videoWidth; c.height = video.videoHeight;
        c.getContext('2d').drawImage(video, 0, 0);
      }
      const snap = c.width ? c.toDataURL('image/png') : null;
      sendEvent('tab_switch', 'Student switched tabs', snap).then(r => {
        if (r.flagged) {
          alert('Exam terminated: multiple cheating violations detected.');
          window.location.href = E.finishUrl + '?attempt=' + E.attemptId;
        }
      });
    }
  });
  window.addEventListener('blur', () => sendEvent('blur', 'Window lost focus'));

  // Copy / paste
  document.addEventListener('copy', e => { e.preventDefault(); sendEvent('copy', 'Copy attempted'); });
  document.addEventListener('paste', e => { e.preventDefault(); sendEvent('paste', 'Paste attempted'); });
  document.addEventListener('cut', e => { e.preventDefault(); });

  // Right click blocked
  document.addEventListener('contextmenu', e => e.preventDefault());

  // Devtools heuristic (window size delta)
  setInterval(() => {
    if (window.outerWidth - window.innerWidth > 160 || window.outerHeight - window.innerHeight > 160) {
      sendEvent('devtools', 'Possible devtools open');
    }
  }, 4000);

  // Timer
  let remaining = E.durationSec;
  const timerEl = document.getElementById('timer');
  const tick = () => {
    if (remaining <= 0) {
      // Auto-submit
      const form = document.getElementById('examForm');
      const fd = new FormData(form);
      fd.append('attempt_id', E.attemptId);
      fd.append('auto_submitted', '1');
      fetch(E.finishUrl, { method: 'POST', body: fd }).then(() => {
        window.location.href = E.finishUrl.replace('exam-finish.php', 'exams.php');
      });
      return;
    }
    const m = Math.floor(remaining / 60);
    const s = remaining % 60;
    timerEl.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
    remaining--;
  };
  tick();
  setInterval(tick, 1000);
})();