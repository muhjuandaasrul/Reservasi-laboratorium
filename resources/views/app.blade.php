<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>SIRELAB</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700&display=swap" rel="stylesheet">
<style>
body{font-family:'Space Grotesk',system-ui,sans-serif;background:radial-gradient(circle at 0 0,#3b1d7a,transparent 55%),radial-gradient(circle at 100% 40%,#0b5566,transparent 50%),#0f0b1f!important;background-attachment:fixed!important;color:#fff;min-height:100vh}
.hero h1{font-weight:700;font-size:2.6rem;margin:0;background:linear-gradient(90deg,#c6ff3d,#3df5ff,#ff6ad5);-webkit-background-clip:text;color:transparent}
.hero p{color:#cfc8ee}
.card{background:#fff;color:#15102b;border:2px solid #15102b;border-radius:20px;box-shadow:6px 6px 0 #8b5cf6}
#list .card:nth-child(even){box-shadow:6px 6px 0 #3df5ff}
.form-control,.form-select{border:2px solid #15102b;border-radius:12px;padding:.7rem .9rem;min-width:0}
.form-select{padding-right:2.5rem;text-overflow:ellipsis}
#who~button{background:#fff}
.btn{border-radius:99px;font-weight:700}
.btn-primary,.btn-secondary{background:#c6ff3d;color:#15102b;border:2px solid #15102b;padding:.65rem}
.btn-primary:hover,.btn-secondary:hover{background:#3df5ff;color:#15102b;border-color:#15102b}
.btn-outline-primary{color:#15102b;border:2px solid #15102b}
.btn-outline-primary:hover{background:#15102b;color:#c6ff3d;border-color:#15102b}
.btn-link{color:#6d28d9}
.pill{color:#15102b;align-self:flex-start;border-radius:99px;padding:.15rem .8rem;font-size:.8rem;font-weight:700;margin-bottom:.4rem;background:#e5e7eb}
.pending{background:#ffe566}.approved{background:#c6ff3d}.rejected{background:#ffb3c7}.completed{background:#a5f3fc}
</style></head>
<body><main class="container py-3" style="max-width:760px">
<header class="hero mb-3"><h1>SIRELAB 🧪</h1><p>Booking lab anti bentrok. Pilih jadwal, ajukan, gas praktikum! ⚡</p></header><div id="msg"></div>
<form id="auth" class="card card-body d-none">
 <input class="form-control mb-2 reg d-none" name="name" placeholder="Nama">
 <input class="form-control mb-2 reg d-none" name="nim" placeholder="NIM">
 <input class="form-control mb-2" name="email" type="email" placeholder="Email" required>
 <input class="form-control mb-2" name="password" type="password" placeholder="Password" required>
 <input class="form-control mb-2 reg d-none" name="password_confirmation" type="password" placeholder="Ulangi password">
 <button class="btn btn-primary">Masuk</button><button type="button" id="toggle" class="btn btn-link">Daftar akun mahasiswa</button>
</form>
<section id="app" class="d-none">
 <p><span id="who"></span> <button id="out" class="btn btn-sm btn-outline-danger">Logout</button></p>
 <form id="sched" class="card card-body mb-3 d-none"><b class="mb-2">🗓️ Tambah jadwal</b>
  <select name="laboratory_id" class="form-select mb-2"></select><input type="date" name="tanggal" class="form-control mb-2" required>
  <div class="d-flex gap-2 mb-2"><input type="time" name="jam_mulai" class="form-control" required><input type="time" name="jam_selesai" class="form-control" required></div>
  <button class="btn btn-secondary">Simpan jadwal</button></form>
 <form id="book" class="card card-body mb-3 d-none"><b class="mb-2">🚀 Ajukan reservasi</b>
  <select name="schedule_id" class="form-select mb-2" required></select><input name="keperluan" class="form-control mb-2" placeholder="Keperluan" required>
  <div id="alat" class="mb-2"></div><button class="btn btn-primary">Ajukan</button></form>
 <div id="kelola" class="d-none"></div>
 <div class="d-grid gap-2 mb-3"><input id="q" class="form-control" placeholder="Cari nomor / keperluan">
  <select id="status" class="form-select"><option value="">Semua status</option><option value="pending">⏳ Menunggu</option><option value="approved">✅ Disetujui</option><option value="rejected">❌ Ditolak</option><option value="cancelled">🚫 Dibatalkan</option><option value="completed">🏁 Selesai</option></select></div>
 <div id="rekap" class="d-flex flex-wrap gap-2 mb-3"></div>
 <div id="list"></div>
</section></main>
<script>
const $ = s => document.querySelector(s);
let token = sessionStorage.getItem('t'), me, reg = false;
const el = (tag, text, cls) => Object.assign(document.createElement(tag), {textContent: text ?? '', className: cls ?? ''});
const note = (t, ok) => $('#msg').replaceChildren(el('div', t, 'alert alert-' + (ok ? 'success' : 'danger')));
async function api(method, url, body) {
  document.querySelectorAll('.err').forEach(x => x.remove());
  const r = await fetch('/api/' + url, {method, headers: {Accept: 'application/json', 'Content-Type': 'application/json', ...(token && {Authorization: 'Bearer ' + token})}, body: body && JSON.stringify(body)});
  const d = r.status === 204 ? {} : await r.json().catch(() => ({}));
  if (!r.ok) {
    if (r.status === 401 && me) reset();
    const m = d.errors ? Object.values(d.errors).flat().join(' ') : r.status >= 500 ? 'Terjadi kesalahan server.' : d.message;
    note(m); fieldErrors(method, url, r.status, d); throw new Error(m);
  }
  return d;
}
let labs = [], sch = [], alat = [];
function fieldErrors(method, url, status, d) {
  const form = {reservations: '#book', schedules: '#sched', register: '#auth', login: '#auth'}[url] ?? (method !== 'GET' && '#kelola');
  if (!form) return;
  const errors = d.errors ?? (status === 409 ? {[url === 'schedules' ? 'jam_mulai' : 'schedule_id']: [d.message]} : {});
  for (const [k, msg] of Object.entries(errors)) {
    let input = $(`${form} [name="${k}"]`);
    if (k.startsWith('equipment.')) input = $('#alat');
    input?.after(el('small', msg.join(' '), 'err d-block text-danger mb-2'));
  }
}
function pickEquipment() {
  const lab = sch.find(s => s.id == $('#book select').value)?.laboratory_id;
  $('#alat').replaceChildren(...alat.filter(a => a.laboratory_id === lab).map(a => {
    const row = el('label', `${a.nama} (stok ${a.jumlah})`, 'd-block mb-1');
    const i = Object.assign(el('input', '', 'form-control'), {type: 'number', min: 0, max: a.jumlah, placeholder: 'Jumlah dipinjam (opsional)'});
    i.dataset.id = a.id; row.append(i); return row;
  }));
}
function manage(title, url, fields, rows, label) {
  const box = el('details', '', 'card card-body mb-3'), f = el('form');
  box.append(el('summary', title, 'fw-bold'), f);
  let id = null;
  for (const [name, text, type] of fields) {
    const i = Object.assign(el(type === 'lab' ? 'select' : 'input', '', type === 'lab' ? 'form-select mb-2' : 'form-control mb-2'), {name});
    if (type === 'lab') i.append(...labs.map(l => new Option(l.nama, l.id)));
    else Object.assign(i, {type, placeholder: text, required: name !== 'deskripsi'});
    f.append(i);
  }
  f.append(el('button', 'Simpan', 'btn btn-primary w-100 mb-2'));
  const done = async () => { note('Berhasil.', true); await options(); };
  f.onsubmit = async e => { e.preventDefault(); try { await api(id ? 'PUT' : 'POST', id ? `${url}/${id}` : url, Object.fromEntries(new FormData(f))); await done(); } catch {} };
  for (const r of rows) {
    const line = el('div', label(r) + ' ', 'border-top py-2');
    const edit = el('button', 'Ubah', 'btn btn-sm btn-outline-primary me-1'), del = el('button', 'Hapus', 'btn btn-sm btn-outline-primary');
    edit.type = del.type = 'button';
    edit.onclick = () => { id = r.id; fields.forEach(([n]) => f.elements[n].value = r[n] ?? ''); };
    del.onclick = async () => { if (!confirm('Hapus data ini?')) return; try { await api('DELETE', `${url}/${r.id}`); await done(); } catch {} };
    line.append(edit, del); box.append(line);
  }
  return box;
}
function reset() { token = me = null; sessionStorage.removeItem('t'); $('#app').classList.add('d-none'); $('#auth').classList.remove('d-none'); }
const slot = s => `${s.laboratory.nama} | ${s.tanggal.slice(0, 10)} ${s.jam_mulai.slice(0, 5)}-${s.jam_selesai.slice(0, 5)}`;
async function options() {
  [labs, sch, alat] = (await Promise.all(['laboratories', 'schedules', 'equipment'].map(u => api('GET', u)))).map(d => d.data);
  $('#sched select').replaceChildren(...labs.map(l => new Option(l.nama, l.id)));
  $('#book select').replaceChildren(...sch.map(s => new Option(slot(s), s.id)));
  $('#book select').onchange = pickEquipment; pickEquipment();
  $('#kelola').replaceChildren(
    manage('🏫 Kelola laboratorium', 'laboratories', [['kode', 'Kode', 'text'], ['nama', 'Nama', 'text'], ['lokasi', 'Lokasi', 'text'], ['kapasitas', 'Kapasitas', 'number'], ['deskripsi', 'Deskripsi', 'text']], labs, l => l.nama),
    manage('🔧 Kelola peralatan', 'equipment', [['laboratory_id', 'Lab', 'lab'], ['nama', 'Nama alat', 'text'], ['jumlah', 'Jumlah', 'number']], alat, a => `${a.nama} (${a.jumlah})`));
}
async function load() {
  $('#list').replaceChildren(el('p', 'Memuat...'));
  const {data, rekap} = await api('GET', 'reservations?' + new URLSearchParams({q: $('#q').value, status: $('#status').value}));
  $('#rekap').replaceChildren(...Object.entries(rekap).map(([k, n]) => el('span', `${$(`#status [value=${k}]`).text}: ${n}`, 'pill ' + k)));
  $('#list').replaceChildren(...(data.length ? data.map(card) : [el('p', 'Belum ada reservasi nih 👀', 'text-center')]));
}
function card(r) {
  const c = el('div', '', 'card card-body mb-2');
  c.append(el('span', $(`#status [value=${r.status}]`).text, 'pill ' + r.status), el('b', `#${r.id} ${r.keperluan}`), el('span', `${r.user.name} | ${slot(r.schedule)}`));
  if (r.equipment.length) c.append(el('small', 'Alat: ' + r.equipment.map(a => `${a.nama} x${a.pivot.jumlah}`).join(', ')));
  if (r.catatan_admin) c.append(el('small', 'Catatan: ' + r.catatan_admin));
  const btn = (label, fn) => { const b = el('button', label, 'btn btn-sm btn-outline-primary mt-1');
    b.onclick = async () => { b.disabled = true; try { await fn(); note('Berhasil.', true); await load(); } catch { b.disabled = false; } }; c.append(b); };
  const admin = me.role === 'admin';
  if (r.status === 'pending' && admin) {
    btn('Setujui', () => api('PATCH', `reservations/${r.id}/approve`));
    btn('Tolak', async () => { const i = prompt('Alasan penolakan:'); if (!i) throw 0; await api('PATCH', `reservations/${r.id}/reject`, {catatan_admin: i}); });
  }
  if (r.status === 'pending') btn('Batalkan', () => api('DELETE', 'reservations/' + r.id));
  if (r.status === 'approved' && !r.usage_log) btn('Mulai pakai', () => api('POST', 'usage-logs', {reservation_id: r.id}));
  if (r.status === 'approved' && r.usage_log) btn('Selesai pakai', () => api('PATCH', `usage-logs/${r.usage_log.id}/finish`));
  return c;
}
async function start() {
  me = (await api('GET', 'me')).data;
  $('#auth').classList.add('d-none'); $('#app').classList.remove('d-none');
  $('#who').textContent = `${me.name} (${me.role})`;
  $('#sched').classList.toggle('d-none', me.role !== 'admin'); $('#book').classList.toggle('d-none', me.role === 'admin'); $('#kelola').classList.toggle('d-none', me.role !== 'admin');
  await options(); await load();
}
const submit = (id, fn) => $(id).onsubmit = async e => { e.preventDefault(); const f = e.target; try { await fn(Object.fromEntries(new FormData(f)), f); } catch {} };
submit('#auth', async (v, f) => { const d = await api('POST', reg ? 'register' : 'login', v); token = d.token; sessionStorage.setItem('t', token); f.reset(); $('#msg').replaceChildren(); await start(); });
submit('#book', async (v, f) => { v.equipment = [...document.querySelectorAll('#alat input')].filter(i => +i.value > 0).map(i => ({id: +i.dataset.id, jumlah: +i.value})); const d = await api('POST', 'reservations', v); f.reset(); pickEquipment(); note(`Pengajuan #${d.data.id} menunggu persetujuan.`, true); await load(); });
submit('#sched', async v => { await api('POST', 'schedules', v); note('Jadwal dibuat.', true); await options(); });
$('#toggle').onclick = () => { reg = !reg; document.querySelectorAll('.reg').forEach(i => { i.classList.toggle('d-none', !reg); i.required = reg; }); };
$('#out').onclick = async () => { await api('POST', 'logout'); reset(); };
$('#q').oninput = $('#status').onchange = () => load();
token ? start().catch(reset) : reset();
</script></body></html>
