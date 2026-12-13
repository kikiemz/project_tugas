#!/usr/bin/env python3
"""Uji end-to-end Arsip Surat terhadap server lokal (php -S) + MySQL seed.
Pakai: BASE=http://127.0.0.1:8000 python3 tests/e2e.py
"""
import os, re, sys, urllib.request, urllib.parse, http.cookiejar

BASE = os.environ.get('BASE', 'http://127.0.0.1:8000')

class Client:
    def __init__(self):
        self.jar = http.cookiejar.CookieJar()
        self.opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.jar))
    def get(self, path):
        try:
            with self.opener.open(BASE + path) as r:
                return r.status, r.read().decode('utf-8', 'ignore')
        except urllib.error.HTTPError as e:
            return e.code, e.read().decode('utf-8', 'ignore')
    def post(self, path, data):
        req = urllib.request.Request(BASE + path, data=urllib.parse.urlencode(data).encode())
        try:
            with self.opener.open(req) as r:
                return r.status, r.geturl(), r.read().decode('utf-8', 'ignore')
        except urllib.error.HTTPError as e:
            return e.code, e.geturl(), e.read().decode('utf-8', 'ignore')
    def csrf(self, html):
        m = re.search(r'name="_csrf" value="([a-f0-9]+)"', html)
        assert m, 'CSRF token tidak ditemukan'
        return m.group(1)
    def login(self, username, password='arsip123'):
        _, html = self.get('/login')
        status, url, html = self.post('/login', {'_csrf': self.csrf(html), 'username': username, 'password': password})
        assert 'Dashboard' in html, f'login {username} gagal -> {url}'
        return html

def check(name, cond):
    print(('PASS' if cond else 'FAIL'), name)
    if not cond: sys.exit(1)

tu = Client(); html = tu.login('siti.tu')
check('dashboard TU', 'Surat masuk bulan ini' in html and 'Catat Surat' in html)

_, html = tu.get('/surat/baru')
status, url, html = tu.post('/surat', {
    '_csrf': tu.csrf(html), 'jenis_surat': 'masuk', 'tgl_agenda': '2026-12-13',
    'no_surat': 'TEST/001/2026', 'tgl_surat': '2026-12-12', 'tgl_terima': '2026-12-13',
    'asal_surat': 'Dinas Pengujian', 'perihal': 'Surat Uji End-to-End', 'sifat_surat': 'penting',
    'id_kategori': '1', 'id_unit': '1', 'teruskan': '1', 'channel': 'whatsapp', 'id_penerima': '2',
})
m = re.search(r'/surat/(\d+)', url)
check('catat surat + teruskan ke KS', bool(m) and '045/SM/TU/XII/2026' in html)
id_surat = m.group(1)
check('status diteruskan + riwayat notifikasi', 'Diteruskan' in html and 'Riwayat Notifikasi' in html)

ks = Client(); ks.login('kepala.sekolah')
_, html = ks.get(f'/surat/{id_surat}/disposisi')
status, url, html = ks.post('/disposisi', {
    '_csrf': ks.csrf(html), 'id_surat': id_surat, 'id_penerima[]': '4',
    'instruksi': 'segera_tindak_lanjuti', 'catatan': 'Segera proses uji ini.',
    'batas_waktu': '2026-12-20', 'channel': 'email',
})
check('KS beri disposisi', 'Disposisi' in html and 'Budi Santoso' in html)

budi = Client(); budi.login('budi.kurikulum')
_, html = budi.get('/disposisi?tab=masuk')
check('disposisi masuk untuk penerima', 'Surat Uji End-to-End' in html)
m = re.search(r'/disposisi/(\d+)/status', html)
# detail panel default: ambil id dari link Buka baris uji
detail_id = max(int(x) for x in re.findall(r'detail=(\d+)', html))
_, html = budi.get(f"/disposisi?tab=masuk&detail={detail_id}")
m = re.search(r'/disposisi/(\d+)/status', html)
status, url, html = budi.post(f'/disposisi/{m.group(1)}/status', {
    '_csrf': budi.csrf(html), 'status_tindak_lanjut': 'selesai', 'catatan': 'Sudah diproses.',
})
check('penerima update status selesai', 'berhasil diperbarui' in html)

_, html = tu.get('/surat?q=End-to-End')
check('pencarian arsip', 'Surat Uji End-to-End' in html)
_, html = tu.get('/rekap?bulan=12&tahun=2026')
check('rekap bulanan', 'Laporan Rekapitulasi Surat Desember 2026' in html and 'Surat Uji End-to-End' in html)
_, html = tu.get('/master?tab=pengguna')
check('data master pengguna', 'Siti Rahmawati' in html)

penerima = Client(); penerima.login('hendra.rpl')
status, html = penerima.get('/master')
check('penerima ditolak data master', 'Akses Ditolak' in html)
status, html = penerima.get('/surat/baru')
check('penerima ditolak catat surat', 'Akses Ditolak' in html)

print('SEMUA PASS')
