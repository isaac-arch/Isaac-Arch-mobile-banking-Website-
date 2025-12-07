// script.js - shared simple helpers
async function postJSON(url, data) {
  const res = await fetch(url, {
    method:'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify(data)
  });
  return res.json();
}

function confirmAction(msg, cb) {
  if (confirm(msg)) cb();
}