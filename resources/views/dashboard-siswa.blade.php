<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Smart School - Dashboard Siswa</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:ital,wght@0,400;0,500;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/dashboard-admin.css') }}">
</head>
<body>

  <aside class="sidebar">
    <div class="brand">
      <div class="brand-logo"><i class='bx bx-cube-alt'></i></div>
      <div class="brand-text">
        <div class="name">Smart School</div>
        <div class="sub">SMKN 2 Baleendah</div>
      </div>
    </div>

    <div class="account-section">
      <div class="account-card">
        <div class="acc-avatar">{{ substr(auth()->user()->name, 0, 2) }}</div>
        <div class="acc-info">
          <div class="acc-name">{{ auth()->user()->name }}</div>
          <div class="acc-role">Siswa</div>
          <div class="acc-status">
            <span class="online-dot" style="background: {{ auth()->user()->status_akun == 'banned' ? 'var(--red)' : 'var(--green)' }}; box-shadow: 0 0 6px {{ auth()->user()->status_akun == 'banned' ? 'var(--red)' : 'var(--green)' }};"></span>
            <span class="online-txt" style="color: {{ auth()->user()->status_akun == 'banned' ? 'var(--red)' : 'var(--green)' }};">
                {{ auth()->user()->status_akun == 'banned' ? 'Banned' : 'Online' }}
            </span>
          </div>
        </div>
      </div>
    </div>

    <nav class="nav">
      <div class="nav-section">
        <div class="nav-label">Utama</div>
        <div class="nav-item active" data-page="dashboard">
          <i class='bx bx-grid-alt nav-icon'></i><span class="nav-txt">Dashboard</span>
        </div>
      </div>

      <div class="nav-section">
        <div class="nav-label">Jadwal</div>
        <div class="nav-item" data-page="agenda">
          <i class='bx bx-calendar nav-icon'></i><span class="nav-txt">Agenda Kegiatan</span>
        </div>
        <div class="nav-item" data-page="jadwal-lab">
          <i class='bx bx-desktop nav-icon'></i><span class="nav-txt">Jadwal Lab</span>
        </div>
        <div class="nav-item" data-page="jadwal-jumsih">
          <i class='bx bx-trash nav-icon'></i><span class="nav-txt">Jadwal Jumsih</span>
        </div>
      </div>

      <div class="nav-section">
        <div class="nav-label">Fitur</div>
        <div class="nav-item" data-page="peminjaman">
          <i class='bx bx-laptop nav-icon'></i><span class="nav-txt">Peminjaman</span>
        </div>
        <div class="nav-item" data-page="peta">
          <i class='bx bx-map-pin nav-icon'></i><span class="nav-txt">Peta Sekolah</span>
        </div>
        <div class="nav-item" data-page="pengumuman">
          <i class='bx bx-bell nav-icon'></i><span class="nav-txt">Pengumuman</span>
        </div>
      </div>
    </nav>

    <div class="sidebar-footer">
      <div class="nav-item" style="display: flex; align-items: center; gap: 10px;">
        <i class='bx bx-log-out nav-icon'></i>
        <form action="/logout" method="POST" style="margin: 0; width: 100%;">
            @csrf
            <button type="submit" class="nav-txt" style="background: transparent; border: none; padding: 0; color: inherit; font-family: inherit; font-size: inherit; text-align: left; cursor: pointer; width: 100%;">Logout</button>
        </form>
      </div>
    </div>
  </aside>

  <main class="main">
    <header class="topbar">
      <div class="topbar-left">
        <div class="topbar-title" id="topbar-title">Dashboard</div>
        <div class="topbar-breadcrumb">Smart School / <span id="topbar-crumb">Dashboard</span></div>
      </div>
      <div class="topbar-right">
  <div class="topbar-date" id="topbar-date">--</div>

  <div class="topbar-btn" id="btn-bell-siswa" style="position: relative; cursor: pointer;">
    <i class='bx bx-bell' style="font-size: 20px;"></i>
    @if(($notifikasis ?? collect())->count() > 0)
        <div class="topbar-notif"></div>
    @endif

      <div id="history-dropdown" style="display: none; position: absolute; top: 45px; right: 0; background: #1e1e2f; border: 1px solid var(--border); width: 320px; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); padding: 12px; z-index: 9999; text-align: left;">      <div style="font-size: 12px; font-weight: bold; padding-bottom: 8px; border-bottom: 1px solid var(--border); color: var(--text-2); display: flex; justify-content: space-between;">
         <span>Pemberitahuan & Riwayat Akun</span>
         <span style="color: var(--accent); font-size: 10px;">{{ ($notifikasis ?? collect())->count() }} Log</span>
      </div>
          <ul style="list-style: none; padding: 0; margin: 8px 0 0 0; font-size: 11.5px; display: flex; flex-direction: column; gap: 8px; max-height: 220px; overflow-y: auto;">
            @forelse($notifikasis ?? [] as $notif)
                    <li style="border-bottom: 1px solid rgba(255,255,255,0.02); padding-bottom: 6px; line-height: 1.4; padding: 8px; border-radius: 6px; background: {{ $notif->tipe == 'peringatan' ? 'rgba(239, 68, 68, 0.05)' : 'rgba(59, 130, 246, 0.05)' }}">
                    <span style="font-weight: bold; display: block; margin-bottom: 2px; color: {{ $notif->tipe == 'peringatan' ? '#ef4444' : '#3b82f6' }}">
                        <i class='bx {{ $notif->tipe == 'peringatan' ? 'bx-error' : 'bx-info-circle' }}'></i> 
                        {{ strtoupper($notif->tipe) }}
                    </span>
                    <span style="color: var(--text-1);">{{ $notif->pesan }}</span>
                    <div style="font-size: 9px; color: var(--text-3); margin-top: 4px;">{{ $notif->created_at->diffForHumans() }}</div>
                </li>
            @empty
                <li style="color: var(--text-3); text-align: center; padding: 15px;"><i class='bx bx-check-shield' style="font-size: 20px; color: var(--green); display:block; margin-bottom:4px;"></i> Akun bersih dari pelanggaran.</li>
            @endforelse
          </ul>
        </div>
      </div>

      <div class="topbar-btn" onclick="switchPage('akun')" style="cursor:pointer">
        <i class='bx bx-user-circle'></i>
      </div>
    </div>
    </header>

    <div class="content">

      <div class="notif-center" style="margin-bottom: 20px;">
          @if(auth()->user()->status_akun == 'banned')
              <div style="background: rgba(248, 113, 113, 0.15); border: 1px solid var(--red); color: var(--red); padding: 16px; border-radius: var(--radius-md); display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                  <i class='bx bx-block' style="font-size: 24px;"></i>
                  <div>
                      <strong style="display: block; font-size: 14px; margin-bottom: 2px;">AKUN ANDA DI-BANNED!</strong>
                      <span style="font-size: 12px; opacity: 0.9;">Akun kamu ditangguhkan sementara karena keterlambatan pengembalian alat. Segera serahkan alat kembali ke petugas lab/admin gudang untuk unbanned.</span>
                  </div>
              </div>
          @endif

          @php
              $jumlahDipinjam = $peminjamans->where('status', 'Dipinjam')->count() ?? 0;
          @endphp

          @if($jumlahDipinjam >= 2 && auth()->user()->status_akun != 'banned')
              <div style="background: rgba(251, 191, 36, 0.15); border: 1px solid var(--amber); color: var(--amber); padding: 16px; border-radius: var(--radius-md); display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                  <i class='bx bx-error-circle' style="font-size: 24px;"></i>
                  <div>
                      <strong style="display: block; font-size: 14px; margin-bottom: 2px;">LIMIT PEMINJAMAN TERCAPAI</strong>
                      <span style="font-size: 12px; opacity: 0.9;">Kamu sedang meminjam {{ $jumlahDipinjam }} alat aktif. Kembalikan alat tersebut terlebih dahulu untuk dapat mengajukan peminjaman berikutnya.</span>
                  </div>
              </div>
          @endif
      </div>

      <div class="page active" id="page-dashboard">
        <div class="page-header">
          <div>
            <div class="page-title">Selamat datang, {{ auth()->user()->name }}! 👋</div>
            <div class="page-sub">Sistem monitoring aktivitas belajar & inventarisasi ruang lab TJKT.</div>
          </div>
        </div>

        <div class="stats-grid">
          <div class="stat-card blue">
            <div class="stat-icon-wrap"><i class='bx bx-laptop'></i></div>
            <div class="stat-num">{{ $peminjamans->count() ?? 0 }}</div>
            <div class="stat-lbl">Total Riwayat Pinjam</div>
          </div>
          <div class="stat-card amber">
            <div class="stat-icon-wrap"><i class='bx bx-time-five'></i></div>
            <div class="stat-num">{{ $jumlahDipinjam }}</div>
            <div class="stat-lbl">Alat Dipinjam Aktif</div>
          </div>
        </div>
      </div>

      <div class="page" id="page-agenda">
        <div class="page-header">
          <div>
            <div class="page-title">Agenda Kegiatan</div>
            <div class="page-sub">Daftar agenda kegiatan internal maupun eksternal sekolah.</div>
          </div>
        </div>
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>Tanggal Pelaksanaan</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($agendas ?? [] as $agenda)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td style="font-weight: 600; color: var(--text-1);">{{ $agenda->nama_kegiatan }}</td>
                  <td>{{ \Carbon\Carbon::parse($agenda->tanggal)->format('d M Y') }}</td>
                  <td>{{ $agenda->keterangan ?? '-' }}</td>
                </tr>
              @empty
                <tr><td colspan="4"><div class="empty-state"><i class='bx bx-calendar-event'></i><p>Tidak ada agenda kegiatan saat ini.</p></div></td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="page" id="page-jadwal-lab">
        <div class="page-header">
          <div>
            <div class="page-title">Jadwal Penggunaan Lab</div>
            <div class="page-sub">Informasi alokasi ruang praktikum lab komputer saat ini.</div>
          </div>
        </div>
        <div class="table-wrap" style="overflow-x: auto;">
          <table class="data-table" style="min-width: 1000px;">
            <thead>
              <tr>
                <th>Hari / Sesi</th>
                <th>Nama Lab</th>
                <th>Mata Pelajaran / Kelas</th>
                <th>Jam Pelaksanaan</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($jadwal_labs ?? [] as $jlab)
                <tr>
                  <td style="color: var(--accent); font-weight: bold;">{{ $jlab->hari }}</td>
                  <td><span class="room-tag a">{{ $jlab->nama_lab }}</span></td>
                  <td style="color: var(--text-1); font-weight: 600;">{{ $jlab->mapel_kelas }}</td>
                  <td style="font-family: 'DM Mono', monospace;">{{ $jlab->jam }}</td>
                </tr>
              @empty
                <tr><td colspan="4"><div class="empty-state"><i class='bx bx-desktop'></i><p>Tidak ada jadwal praktikum lab yang terdaftar.</p></div></td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="page" id="page-jadwal-jumsih">
        <div class="page-header">
          <div>
            <div class="page-title">Jadwal Piket Jumsih</div>
            <div class="page-sub">Pembagian daftar personil kebersihan ruang laboratorium kerja.</div>
          </div>
        </div>
        <div style="display: flex; flex-direction: column; gap: 14px;">
          @forelse ($jadwal_jumsihs ?? [] as $jumsih)
            <div class="card">
              <div class="card-head" style="margin-bottom: 8px;">
                <div class="card-title" style="color: var(--accent);"><i class='bx bx-calendar-check'></i> Periode: {{ \Carbon\Carbon::parse($jumsih->tanggal_periode)->format('d M Y') }}</div>
                <div class="j-badge s-ok">{{ $jumsih->nama_lab }}</div>
              </div>
              <p style="font-size: 12.5px; color: var(--text-2); line-height: 1.6;">
                <strong style="color: var(--text-1);">Daftar Anggota Tim:</strong><br>
                {{ $jumsih->daftar_nama }}
              </p>
            </div>
          @empty
            <div class="card"><div class="empty-state"><i class='bx bx-brush'></i><p>Belum ada rilis jadwal piket kebersihan lab.</p></div></div>
          @endforelse
        </div>
      </div>

      <div class="page" id="page-peminjaman">
        <div class="page-header">
          <div>
            <div class="page-title">Riwayat Peminjaman Alat</div>
            <div class="page-sub">Daftar inventaris sarana prasarana yang sedang dan pernah kamu pinjam.</div>
          </div>
        </div>
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Alat Inventaris</th>
                <th>Tanggal Pinjam</th>
                <th>Batas Pengembalian</th>
                <th>Status Transaksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($peminjamans as $pinjam)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td style="font-weight: 600; color: var(--text-1);">{{ $pinjam->alat }}</td>
                  <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }}</td>
                  <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') }}</td>
                  <td>
                      <span class="status-badge status-{{ strtolower($pinjam->status) }}">
                          {{ strtoupper($pinjam->status) }}
                      </span>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5"><div class="empty-state"><i class='bx bx-folder-open'></i><p>Kamu tidak memiliki catatan riwayat peminjaman alat.</p></div></td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="page" id="page-peta">
      <div class="page-header">
        <div>
          <div class="page-title">Peta Sekolah</div>
          <div class="page-sub">Denah lingkungan SMKN 2 Baleendah</div>
        </div>
      </div>

      <div class="peta-big" id="peta-wadah" style="position: relative; overflow: hidden; cursor: grab; border-radius: 12px; padding: 0; display: block; height: 500px;">
        <div id="peta-konten" style="position: relative; width: 1800px;">
          <img src="{{ asset('image/denah.png') }}" alt="Denah SMKN 2 Baleendah" style="width: 100%; height: auto; display: block; pointer-events: none;">
          </div>
      </div>

      <div style="margin-top:16px">
        <div class="card">
          <div class="card-head"><div class="card-title">Navigasi Ruangan (Klik untuk menuju lokasi)</div></div>
          <div class="room-tags" style="gap:8px">
            <span class="room-tag v" style="cursor: pointer;" onclick="goToRoom(58, 78)">R. Praktek Teknik Kimia Industri</span>
            <span class="room-tag a" style="cursor: pointer;" onclick="goToRoom(46, 72)">R. Praktek TJK &amp; Telekomunikasi</span>
            <span class="room-tag" style="background:rgba(80,80,110,0.25);color:#9090b0;border-color:rgba(100,100,130,0.3); cursor: pointer;" onclick="goToRoom(28, 48)">R. Praktek Kuliner</span>
            <span class="room-tag p" style="cursor: pointer;" onclick="goToRoom(22, 30)">R. Praktek Kecantikan &amp; Spa</span>
            <span class="room-tag" style="background:rgba(56,100,200,0.15);color:#7eb3ff;border-color:rgba(56,100,200,0.25); cursor: pointer;" onclick="goToRoom(76, 23)">R. Praktek Desain &amp; Produksi Busana</span>
            <span class="room-tag g" style="cursor: pointer;" onclick="goToRoom(58, 42)">Lapangan Upacara</span>
            <span class="room-tag" style="cursor: pointer;" onclick="goToRoom(22, 20)">Masjid Nurul Ulm</span>
            <span class="room-tag g" style="cursor: pointer;" onclick="goToRoom(16, 71)">Ruang Serba Guna</span>
            <span class="room-tag a" style="cursor: pointer;" onclick="goToRoom(14, 79)">Gudang</span>
            <span class="room-tag v" style="cursor: pointer;" onclick="goToRoom(48, 26)">Perpustakaan</span>
            <span class="room-tag" style="cursor: pointer;" onclick="goToRoom(76, 41)">OSIS</span>
            <span class="room-tag p" style="cursor: pointer;" onclick="goToRoom(66, 16)">Ruang Guru</span>
          </div>
        </div>
      </div>
    </div>

      <div class="page" id="page-pengumuman">
        <div class="page-header">
          <div>
            <div class="page-title">Papan Pengumuman</div>
            <div class="page-sub">Informasi maklumat, berita, serta instruksi resmi pihak sekolah.</div>
          </div>
        </div>
        <div style="display: flex; flex-direction: column; gap: 10px;">
          @forelse ($pengumumans ?? [] as $pengumuman)
            <div class="peng-item">
              <div class="peng-title">{{ $pengumuman->judul }}</div>
              <div class="peng-body">{{ $pengumuman->isi }}</div>
              <div class="peng-meta">
                <i class='bx bx-time'></i> {{ \Carbon\Carbon::parse($pengumuman->created_at)->format('d M Y - H:i') }} WIB 
                <span style="margin-left: 10px; color: var(--accent);">By: Admin Penyiaran</span>
              </div>
            </div>
          @empty
            <div class="card"><div class="empty-state"><i class='bx bx-bell-off'></i><p>Saat ini tidak ada info pengumuman baru.</p></div></div>
          @endforelse
        </div>
      </div>

    </div>
  </main>

  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>