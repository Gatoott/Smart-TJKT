<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart School — Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/dashboard-admin.css') }}">
</head>
<body>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<aside class="sidebar">
  <div class="brand">
    <div class="brand-logo"><i class='bx bx-layer'></i></div>
    <div class="brand-text">
      <div class="name">Smart School</div>
      <div class="sub">SMKN 2 Baleendah</div>
    </div>
  </div>

  <div class="account-section">
    <div class="account-card" onclick="switchPage('akun')" style="cursor:pointer">
      <div class="acc-avatar">AD</div>
      <div class="acc-info">
        <div class="acc-name">Admin Sekolah</div>
        <div class="acc-role">Super Administrator</div>
        <div class="acc-status">
          <span class="online-dot"></span>
          <span class="online-txt">Online</span>
        </div>
      </div>
      <div class="acc-dot-menu"><span></span><span></span><span></span></div>
    </div>
  </div>

  <nav class="nav">
    <div class="nav-section">
      <div class="nav-label">Utama</div>
      <div class="nav-item active" data-page="dashboard">
        <i class='bx bxs-dashboard nav-icon'></i>
        <span class="nav-txt">Dashboard</span>
      </div>
    </div>
    <div class="nav-section">
      <div class="nav-label">Jadwal</div>
      <div class="nav-item" data-page="agenda">
        <i class='bx bx-calendar-event nav-icon'></i>
        <span class="nav-txt">Agenda Kegiatan</span>
      </div>
      <div class="nav-item" data-page="jadwal-lab">
        <i class='bx bx-desktop nav-icon'></i>
        <span class="nav-txt">Jadwal Lab</span>
      </div>
      <div class="nav-item" data-page="jadwal-jumsih">
        <i class='bx bx-brush nav-icon'></i>
        <span class="nav-txt">Jadwal Jumsih</span>
      </div>
    </div>
    <div class="nav-section">
      <div class="nav-label">Fitur</div>
      <div class="nav-item" data-page="peminjaman">
        <i class='bx bx-package nav-icon'></i>
        <span class="nav-txt">Peminjaman</span>
      </div>
      <div class="nav-item" data-page="peta">
        <i class='bx bx-map nav-icon'></i>
        <span class="nav-txt">Peta Sekolah</span>
      </div>
      <div class="nav-item" data-page="pengumuman">
        <i class='bx bx-announcement nav-icon'></i>
        <span class="nav-txt">Pengumuman</span>
      </div>
    </div>
    <div class="nav-section">
      <div class="nav-label">Sistem</div>
      <div class="nav-item" data-page="akun">
        <i class='bx bx-user-circle nav-icon'></i>
        <span class="nav-txt">Kelola Akun</span>
      </div>
      <div class="nav-item" data-page="pengguna">
        <i class='bx bx-group nav-icon'></i>
        <span class="nav-txt">Pengguna</span>
      </div>
      <div class="nav-item" data-page="pengaturan">
        <i class='bx bx-cog nav-icon'></i>
        <span class="nav-txt">Pengaturan</span>
      </div>
    </div>
  </nav>

  <div class="sidebar-footer">
    <div class="nav-item">
      <i class='bx bx-log-out nav-icon'></i>
      <form action="/logout" method="POST">
          @csrf
          <button class="nav-txt">Logout</button>
      </form>
    </div>
  </div>
</aside>

<main class="main">
  <div class="topbar">
    <div class="topbar-left">
      <div class="topbar-title" id="topbar-title">Dashboard</div>
      <div class="topbar-breadcrumb">Smart School / <span id="topbar-crumb">Dashboard</span></div>
    </div>
    <div class="topbar-right">
      <div class="search-bar">
        <i class='bx bx-search'></i>
        <span>Cari sesuatu...</span>
      </div>
      <div class="topbar-date" id="topbar-date">--</div>
      <div class="topbar-btn">
        <i class='bx bx-bell'></i>
        <div class="topbar-notif"></div>
      </div>
      <div class="topbar-btn" onclick="switchPage('akun')" style="cursor:pointer">
        <i class='bx bx-user-circle'></i>
      </div>
    </div>
  </div>

  <div class="content">

    <div class="page active" id="page-dashboard">
      <div class="stats-grid">
        <div class="stat-card blue">
          <div class="stat-icon-wrap"><i class='bx bx-calendar-event'></i></div>
          <div class="stat-num">--</div>
          <div class="stat-lbl">Agenda Kegiatan</div>
          <div class="stat-trend up"><i class='bx bx-info-circle'></i> Data belum tersedia</div>
        </div>
        <div class="stat-card amber">
          <div class="stat-icon-wrap"><i class='bx bx-package'></i></div>
          <div class="stat-num">--</div>
          <div class="stat-lbl">Peminjaman Aktif</div>
          <div class="stat-trend down"><i class='bx bx-info-circle'></i> Data belum tersedia</div>
        </div>
        <div class="stat-card green">
          <div class="stat-icon-wrap"><i class='bx bx-desktop'></i></div>
          <div class="stat-num">7</div>
          <div class="stat-lbl">Lab Tersedia</div>
          <div class="stat-trend up"><i class='bx bx-check-circle'></i> Lab 1,2,3,5,7,8,MIPA</div>
        </div>
        <div class="stat-card purple">
          <div class="stat-icon-wrap"><i class='bx bx-megaphone'></i></div>
          <div class="stat-num">--</div>
          <div class="stat-lbl">Pengumuman</div>
          <div class="stat-trend up"><i class='bx bx-info-circle'></i> Data belum tersedia</div>
        </div>
      </div>
      <div class="mid-row">
        <div class="card">
          <div class="card-head">
            <div class="card-title">Agenda Kegiatan</div>
            <div class="card-link" onclick="switchPage('agenda')">Lihat semua <i class='bx bx-chevron-right'></i></div>
          </div>
          <div class="empty-state"><i class='bx bx-calendar-x'></i><p>Belum ada agenda tersedia</p></div>
        </div>
        <div class="card">
          <div class="card-head">
            <div class="card-title">Peminjaman Terbaru</div>
            <div class="card-link" onclick="switchPage('peminjaman')">Kelola <i class='bx bx-chevron-right'></i></div>
          </div>
          <div class="empty-state"><i class='bx bx-inbox'></i><p>Belum ada peminjaman</p></div>
        </div>
      </div>
      <div class="bot-row">
        <div class="card">
          <div class="card-head">
            <div class="card-title">Pengumuman Sekolah</div>
            <div class="card-link" onclick="switchPage('pengumuman')">Tambah <i class='bx bx-plus'></i></div>
          </div>
          <div class="empty-state"><i class='bx bx-megaphone'></i><p>Belum ada pengumuman</p></div>
        </div>
        <div class="card">
          <div class="card-head">
            <div class="card-title">Peta Sekolah</div>
            <div class="card-link" onclick="switchPage('peta')">Lihat detail <i class='bx bx-chevron-right'></i></div>
          </div>
          <div class="map-visual" onclick="switchPage('peta')" style="cursor:pointer">
            <img src="{{ asset('image/denah.png') }}" alt="Denah SMKN 2 Baleendah" style="width:100%;height:100%;object-fit:cover;border-radius:8px;opacity:0.85;">
          </div>
          <div class="room-tags" style="margin-top:10px">
            <span class="room-tag">Masjid</span>
            <span class="room-tag g">Lapangan</span>
            <span class="room-tag a">Dapur Kuliner</span>
            <span class="room-tag p">Praktik KK</span>
            <span class="room-tag v">Perpustakaan</span>
          </div>
        </div>
      </div>
    </div>

    <div class="page" id="page-agenda">
      <div class="page-header">
        <div>
          <div class="page-title">Agenda Kegiatan</div>
          <div class="page-sub">Kelola seluruh agenda kegiatan sekolah</div>
        </div>
        <button class="btn-primary"><i class='bx bx-plus'></i> Tambah Agenda</button>
      </div>

      <div class="form-card">
        <div class="card-title" style="margin-bottom:16px">Tambah Agenda Baru</div>
        <form action="/agenda" method="post" class="form-grid">
          @csrf
          <div class="form-group">
            <label class="form-label">Nama Kegiatan</label>
            <input class="form-input" type="text" placeholder="Nama kegiatan..." name="nama_agenda">
          </div>
          <div class="form-group">
            <label class="form-label">Tanggal</label>
            <input class="form-input" type="date" name="tanggal">
          </div>
         
          <div class="form-group full">
            <label class="form-label">Keterangan</label>
            <input class="form-input" type="text" placeholder="Keterangan tambahan (opsional)..." name="keterangan">
          </div>
          <div style="margin-top:14px"><button type="submit" class="btn-primary"><i class='bx bx-check'></i> Simpan</button></div>
        </form>
      </div>

      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Agenda</th>
              <th>Tanggal</th>
              <th>Keterangan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($agendas as $agenda)
              <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $agenda->nama_agenda }}</td>
                  <td>{{ $agenda->tanggal }}</td>
                  <td>{{ $agenda->keterangan }}</td>
                  <td>
                    <div class="aksi">
                      <form action="">
                        <button class="btn-primary">
                          <i class='bx bx-edit'></i><span> Edit</span>
                        </button>
                      </form>
                      <form action="{{ route('agenda_delete', $agenda->id) }}" method="post">
                        @csrf
                        <button type="submit" class="btn-primary" style="background-color: red;">
                          <i class='bx bx-trash'><span> Hapus</span></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
            @empty
              <tr><td colspan="5"><div class="empty-state"><i class='bx bx-calendar-x'></i><p>Belum ada data agenda</p></div></td></tr>
            @endforelse
           
          </tbody>
        </table>
      </div>
    </div>

    <div class="page" id="page-jadwal-lab">
      <div class="page-header">
        <div>
          <div class="page-title">Jadwal Penggunaan Lab TKJ</div>
          <div class="page-sub">Manajemen jadwal penggunaan laboratorium komputer</div>
        </div>
        <button class="btn-primary"><i class='bx bx-plus'></i> Tambah Jadwal</button>
      </div>
      <div class="lab-grid">
        <div class="lab-card"><div class="lab-icon"><i class='bx bx-desktop'></i></div><div class="lab-name">Lab 1</div><div class="lab-status free">Tersedia</div></div>
        <div class="lab-card"><div class="lab-icon"><i class='bx bx-desktop'></i></div><div class="lab-name">Lab 2</div><div class="lab-status free">Tersedia</div></div>
        <div class="lab-card"><div class="lab-icon"><i class='bx bx-desktop'></i></div><div class="lab-name">Lab 3</div><div class="lab-status free">Tersedia</div></div>
        <div class="lab-card"><div class="lab-icon"><i class='bx bx-desktop'></i></div><div class="lab-name">Lab 5</div><div class="lab-status free">Tersedia</div></div>
        <div class="lab-card"><div class="lab-icon"><i class='bx bx-desktop'></i></div><div class="lab-name">Lab 7</div><div class="lab-status free">Tersedia</div></div>
        <div class="lab-card"><div class="lab-icon"><i class='bx bx-desktop'></i></div><div class="lab-name">Lab 8</div><div class="lab-status free">Tersedia</div></div>
        <div class="lab-card"><div class="lab-icon"><i class='bx bx-desktop'></i></div><div class="lab-name">Lab MIPA</div><div class="lab-status free">Tersedia</div></div>
      </div>
      <div class="form-card" style="margin-top:18px">
        <div class="card-title" style="margin-bottom:16px">Tambah Jadwal Lab</div>
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Lab</label>
            <select class="form-input">
              <option value="">Pilih lab...</option>
              <option>Lab 1</option><option>Lab 2</option><option>Lab 3</option>
              <option>Lab 5</option><option>Lab 7</option><option>Lab 8</option><option>Lab MIPA</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Hari</label>
            <select class="form-input">
              <option value="">Pilih hari...</option>
              <option>Senin</option><option>Selasa</option><option>Rabu</option>
              <option>Kamis</option><option>Jumat</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Mata Pelajaran</label>
            <input class="form-input" type="text" placeholder="Nama mapel...">
          </div>
          <div class="form-group">
            <label class="form-label">Kelas</label>
            <input class="form-input" type="text" placeholder="Contoh: XI TJKT 1">
          </div>
          <div class="form-group">
            <label class="form-label">Jam Mulai</label>
            <input class="form-input" type="time">
          </div>
          <div class="form-group">
            <label class="form-label">Jam Selesai</label>
            <input class="form-input" type="time">
          </div>
        </div>
        <div style="margin-top:14px"><button class="btn-primary"><i class='bx bx-check'></i> Simpan</button></div>
      </div>
      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>No</th><th>Lab</th><th>Hari</th><th>Mata Pelajaran</th><th>Kelas</th><th>Jam</th><th>Aksi</th></tr></thead>
          <tbody><tr><td colspan="7"><div class="empty-state"><i class='bx bx-desktop'></i><p>Belum ada jadwal lab</p></div></td></tr></tbody>
        </table>
      </div>
    </div>

    <div class="page" id="page-jadwal-jumsih">
      <div class="page-header">
        <div>
          <div class="page-title">Jadwal Piket Jumsih</div>
          <div class="page-sub">Jadwal kebersihan Jumat bersih Lab TJKT</div>
        </div>
        <button class="btn-primary"><i class='bx bx-plus'></i> Tambah Jadwal</button>
      </div>
      <div class="form-card">
        <div class="card-title" style="margin-bottom:16px">Tambah Jadwal Piket</div>
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Tanggal Piket</label>
            <input class="form-input" type="date">
          </div>
          <div class="form-group">
            <label class="form-label">Lab</label>
            <select class="form-input">
              <option value="">Pilih lab...</option>
              <option>Lab 1</option><option>Lab 2</option><option>Lab 7</option><option>Lab 8</option>
            </select>
          </div>
          <div class="form-group full">
            <label class="form-label">Nama Petugas</label>
            <input class="form-input" type="text" placeholder="Nama siswa petugas piket...">
          </div>
          <div class="form-group">
            <label class="form-label">Kelas</label>
            <input class="form-input" type="text" placeholder="Contoh: XI TJKT 2">
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select class="form-input">
              <option value="">Pilih status...</option>
              <option>Belum</option><option>Selesai</option>
            </select>
          </div>
        </div>
        <div style="margin-top:14px"><button class="btn-primary"><i class='bx bx-check'></i> Simpan</button></div>
      </div>
      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>No</th><th>Tanggal</th><th>Lab</th><th>Petugas</th><th>Kelas</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody><tr><td colspan="7"><div class="empty-state"><i class='bx bx-brush'></i><p>Belum ada jadwal piket jumsih</p></div></td></tr></tbody>
        </table>
      </div>
    </div>

    <div class="page" id="page-peminjaman">
      <div class="page-header">
        <div>
          <div class="page-title">Peminjaman Alat</div>
          <div class="page-sub">Manajemen peminjaman peralatan sekolah</div>
        </div>
        <button class="btn-primary" type="button"><i class='bx bx-plus'></i> Tambah Peminjaman</button>
      </div>

      <form action="/peminjaman" method="post" class="form-card">
        @csrf
        <div class="card-title" style="margin-bottom:16px">Form Peminjaman</div>
        <div class="form-grid">
          <div class="form-group"><label class="form-label">Nama Peminjam</label><input name="nama_peminjam" class="form-input" type="text" placeholder="Nama lengkap..."></div>
          <div class="form-group"><label class="form-label">Kelas</label>
            <select class="form-input" name="kelas">
                <option value="" disabled selected>Pilih kelas...</option>
                <option value="X">X</option><option value="XI">XI</option><option value="XII">XII</option>
            </select>
          </div>  
          <div class="form-group"><label class="form-label">Jurusan</label>
          <input name="jurusan" class="form-input" type="text" placeholder="Nama jurusan..."></div>
          <div class="form-group"><label class="form-label">Nama Alat</label><input name="alat" class="form-input" type="text" placeholder="Alat yang dipinjam..."></div>
          <div class="form-group"><label class="form-label">Tanggal Pinjam</label><input name="tanggal_pinjam" class="form-input" type="date"></div>
          <div class="form-group"><label class="form-label">Tanggal Kembali</label><input name="tanggal_kembali" class="form-input" type="date"></div>
        </div>
        <div style="margin-top:14px"><button type="submit" class="btn-primary"><i class='bx bx-check'></i> Pinjam</button></div>
      </form>

      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>No</th><th>Nama</th><th>Kelas</th><th>Jurusan</th><th>Alat</th><th>Tanggal Pinjam</th><th>Tanggal Kembali</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            @forelse ($peminjamans as $peminjaman)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $peminjaman->siswa->nama_siswa }}</td>
                <td>{{ $peminjaman->siswa->kelas }}</td>
                <td>{{ $peminjaman->siswa->jurusan }}</td>
                <td>{{ $peminjaman->alat }}</td>
                <td>{{ $peminjaman->tanggal_pinjam }}</td>
                <td>{{ $peminjaman->tanggal_kembali }}</td>
                <td>
                    <span class="status-badge
                        @if($peminjaman->status == 'Dipinjam') status-dipinjam
                        @elseif($peminjaman->status == 'Dikembalikan') status-dikembalikan
                        @elseif($peminjaman->status == 'Telat') status-telat
                        @endif">
                        {{ $peminjaman->status }}
                    </span>
                </td>
                <td>
                  <div class="aksi">
                      <form action="">
                        <button class="btn-primary">
                          <i class='bx bx-edit'></i><span> Edit</span>
                        </button>
                      </form>
                      <form action="{{ route('peminjaman_delete', $peminjaman->id) }}" method="post">
                        @csrf
                        <button type="submit" class="btn-primary" style="background-color: red;">
                          <i class='bx bx-trash'><span> Hapus</span></i>
                        </button>
                      </form>
                    </div>
                </td>
              </tr>
              @empty
                <tr>
                  <td colspan="9"><div class="empty-state"><i class='bx bx-inbox'></i><p>Belum ada data peminjaman</p></div></td>
                </tr>  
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
      <div class="peta-big">
        <img src="{{ asset('image/denah.png') }}" alt="Denah SMKN 2 Baleendah" style="width:100%;height:100%;object-fit:contain;border-radius:12px;">
      </div>
      <div style="margin-top:16px">
        <div class="card">
          <div class="card-head"><div class="card-title">Keterangan Ruangan</div></div>
          <div class="room-tags" style="gap:8px">
            <span class="room-tag v">R. Praktek Teknik Kimia Industri</span>
            <span class="room-tag a">R. Praktek TJK &amp; Telekomunikasi</span>
            <span class="room-tag" style="background:rgba(80,80,110,0.25);color:#9090b0;border-color:rgba(100,100,130,0.3)">R. Praktek Kuliner</span>
            <span class="room-tag p">R. Praktek Kecantikan &amp; Spa</span>
            <span class="room-tag" style="background:rgba(56,100,200,0.15);color:#7eb3ff;border-color:rgba(56,100,200,0.25)">R. Praktek Desain &amp; Produksi Busana</span>
            <span class="room-tag g">Lapangan Upacara</span>
            <span class="room-tag">Masjid Nurul Ulm</span>
            <span class="room-tag g">Ruang Serba Guna</span>
            <span class="room-tag a">Gudang</span>
            <span class="room-tag v">Perpustakaan</span>
            <span class="room-tag">OSIS</span>
            <span class="room-tag p">Ruang Guru</span>
          </div>
        </div>
      </div>
    </div>

    <div class="page" id="page-pengumuman">
      <div class="page-header">
        <div>
          <div class="page-title">Pengumuman Sekolah</div>
          <div class="page-sub">Buat dan kelola pengumuman kegiatan</div>
        </div>
        <button class="btn-primary"><i class='bx bx-send'></i> Kirim Pengumuman</button>
      </div>
      <div class="form-card">
        <div class="card-title" style="margin-bottom:16px">Buat Pengumuman</div>
        <form action="/pengumuman" method="post">
          @csrf
          <div class="form-grid">
            <div class="form-group full"><label class="form-label">Judul Pengumuman</label><input name="judul" class="form-input" type="text" placeholder="Judul pengumuman..."></div>
            <div class="form-group full"><label class="form-label">Isi Pengumuman</label><textarea name="isi_pengumuman" class="form-input" placeholder="Tulis isi pengumuman di sini..."></textarea></div>
            <div class="form-group full"><label class="form-label">Tanggal</label><input name="tanggal" class="form-input" type="date"></div>
          </div>
          <div style="margin-top:14px"><button type="submit" class="btn-primary"><i class='bx bx-send'></i> Kirim</button></div>
        </form>
      </div>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>No</th>
              <th>Judul</th>
              <th>Isi Pengumuman</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($pengumumans as $pengumuman)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pengumuman->judul }}</td>
                <td>{{ $pengumuman->isi_pengumuman }}</td>
                <td>{{ $pengumuman->tanggal }}</td>
                <td>
                  <div class="aksi">
                      <form action="">
                        <button class="btn-primary">
                          <i class='bx bx-edit'></i><span> Edit</span>
                        </button>
                      </form>
                      <form action="{{ route('pengumuman_delete', $pengumuman->id) }}" method="post">
                        @csrf
                        <button type="submit" class="btn-primary" style="background-color: red;">
                          <i class='bx bx-trash'><span> Hapus</span></i>
                        </button>
                      </form>
                    </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5"><div class="empty-state"><i class='bx bx-megaphone'></i><p>Belum ada pengumuman</p></div></td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="page" id="page-akun">
      <div class="page-header">
        <div>
          <div class="page-title">Kelola Akun</div>
          <div class="page-sub">Pengaturan profil dan keamanan akun Anda</div>
        </div>
      </div>
      <div class="akun-layout">
        <div class="akun-left">
          <div class="form-card" style="text-align:center;padding:28px 24px">
            <div class="akun-avatar-big">AD</div>
            <div style="font-size:15px;font-weight:800;color:var(--text-1);margin-top:14px">Admin Sekolah</div>
            <div style="font-size:11px;color:var(--text-3);margin-top:3px">Super Administrator</div>
            <div style="display:flex;align-items:center;justify-content:center;gap:5px;margin-top:8px">
              <span class="online-dot"></span><span class="online-txt">Online</span>
            </div>
            <div style="margin-top:18px;padding-top:16px;border-top:1px solid var(--border)">
              <div class="akun-info-row"><i class='bx bx-envelope'></i><span>admin@smkn2baleendah.sch.id</span></div>
              <div class="akun-info-row"><i class='bx bx-calendar'></i><span>Bergabung: 2024</span></div>
              <div class="akun-info-row"><i class='bx bx-shield'></i><span>Super Administrator</span></div>
            </div>
            <button class="btn-primary" style="width:100%;margin-top:18px;justify-content:center">
              <i class='bx bx-image-add'></i> Ubah Foto
            </button>
          </div>
        </div>
        <div class="akun-right">
          <div class="form-card">
            <div class="card-title" style="margin-bottom:16px;display:flex;align-items:center;gap:8px">
              <i class='bx bx-user-edit' style="color:var(--accent);font-size:18px"></i> Edit Profil
            </div>
            <div class="form-grid">
              <div class="form-group"><label class="form-label">Nama Lengkap</label><input class="form-input" type="text" value="Admin Sekolah"></div>
              <div class="form-group"><label class="form-label">Username</label><input class="form-input" type="text" value="admin"></div>
              <div class="form-group full"><label class="form-label">Email</label><input class="form-input" type="email" value="admin@smkn2baleendah.sch.id"></div>
              <div class="form-group"><label class="form-label">No. Telepon</label><input class="form-input" type="text" placeholder="No. telepon..."></div>
              <div class="form-group"><label class="form-label">Role</label><input class="form-input" type="text" value="Super Administrator" disabled style="opacity:0.5;cursor:not-allowed"></div>
            </div>
            <div style="margin-top:14px"><button class="btn-primary"><i class='bx bx-save'></i> Simpan Perubahan</button></div>
          </div>
          <div class="form-card" style="margin-top:14px">
            <div class="card-title" style="margin-bottom:16px;display:flex;align-items:center;gap:8px">
              <i class='bx bx-lock-alt' style="color:var(--amber);font-size:18px"></i> Ganti Password
            </div>
            <div class="form-grid">
              <div class="form-group full"><label class="form-label">Password Saat Ini</label><input class="form-input" type="password" placeholder="Password saat ini..."></div>
              <div class="form-group"><label class="form-label">Password Baru</label><input class="form-input" type="password" placeholder="Password baru..."></div>
              <div class="form-group"><label class="form-label">Konfirmasi Password</label><input class="form-input" type="password" placeholder="Ulangi password baru..."></div>
            </div>
            <div style="margin-top:14px">
              <button class="btn-primary" style="background:rgba(251,191,36,0.15);color:var(--amber);border:1px solid rgba(251,191,36,0.3)">
                <i class='bx bx-lock-open-alt'></i> Update Password
              </button>
            </div>
          </div>
          <div class="form-card" style="margin-top:14px">
            <div class="card-title" style="margin-bottom:16px;display:flex;align-items:center;gap:8px">
              <i class='bx bx-devices' style="color:var(--green);font-size:18px"></i> Sesi Aktif
            </div>
            <div class="sesi-item">
              <div style="display:flex;align-items:center;gap:10px">
                <i class='bx bx-desktop' style="font-size:22px;color:var(--accent)"></i>
                <div>
                  <div style="font-size:12.5px;font-weight:600;color:var(--text-1)">Sesi ini</div>
                  <div style="font-size:10.5px;color:var(--text-3)">Browser &bull; Bandung, Indonesia</div>
                </div>
              </div>
              <span class="p-status s-ok">Aktif</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="page" id="page-pengguna">
      <div class="page-header">
        <div>
          <div class="page-title">Manajemen Pengguna</div>
          <div class="page-sub">Kelola akun admin dan pengguna sistem</div>
        </div>
        <button class="btn-primary"><i class='bx bx-user-plus'></i> Tambah Pengguna</button>
      </div>
      <div class="form-card">
        <div class="card-title" style="margin-bottom:16px">Tambah Pengguna Baru</div>
        <div class="form-grid">
          <div class="form-group"><label class="form-label">Nama Lengkap</label><input class="form-input" type="text" placeholder="Nama lengkap..."></div>
          <div class="form-group"><label class="form-label">Username</label><input class="form-input" type="text" placeholder="Username..."></div>
          <div class="form-group"><label class="form-label">Email</label><input class="form-input" type="email" placeholder="Email..."></div>
          <div class="form-group"><label class="form-label">Role</label>
            <select class="form-input">
              <option value="">Pilih role...</option>
              <option>Super Administrator</option><option>Admin</option><option>Guru</option><option>Siswa</option>
            </select>
          </div>
          <div class="form-group full"><label class="form-label">Password</label><input class="form-input" type="password" placeholder="Password awal..."></div>
        </div>
        <div style="margin-top:14px"><button class="btn-primary"><i class='bx bx-user-plus'></i> Tambah</button></div>
      </div>
      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>No</th><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody><tr><td colspan="7"><div class="empty-state"><i class='bx bx-group'></i><p>Belum ada data pengguna</p></div></td></tr></tbody>
        </table>
      </div>
    </div>

    <!-- PENGATURAN -->
    <div class="page" id="page-pengaturan">
      <div class="page-header">
        <div>
          <div class="page-title">Pengaturan Sistem</div>
          <div class="page-sub">Konfigurasi Smart School System</div>
        </div>
      </div>
      <div class="form-card">
        <div class="card-title" style="margin-bottom:16px">Informasi Sekolah</div>
        <div class="form-grid">
          <div class="form-group full"><label class="form-label">Nama Sekolah</label><input class="form-input" type="text" value="SMKN 2 Baleendah"></div>
          <div class="form-group"><label class="form-label">Kepala Sekolah</label><input class="form-input" type="text" placeholder="Nama kepala sekolah..."></div>
          <div class="form-group"><label class="form-label">Tahun Ajaran</label><input class="form-input" type="text" value="2025/2026"></div>
          <div class="form-group full"><label class="form-label">Alamat Sekolah</label><input class="form-input" type="text" placeholder="Alamat lengkap sekolah..."></div>
        </div>
        <div style="margin-top:14px"><button class="btn-primary"><i class='bx bx-save'></i> Simpan Pengaturan</button></div>
      </div>
    </div>

  </div>
</main>

<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>