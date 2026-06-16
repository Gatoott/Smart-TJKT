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
    <div id="toast-error" style="position: fixed; bottom: 24px; right: 24px; background: #ef4444; color: white; padding: 16px 24px; border-radius: 12px; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3); z-index: 99999; display: flex; align-items: flex-start; gap: 12px; font-weight: 500; font-size: 14px; max-width: 350px; border: 1px solid #dc2626;">
        <i class='bx bx-error-circle' style="font-size: 24px; margin-top: 2px;"></i>
        <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 4px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    <script>
        setTimeout(() => {
            const toastErr = document.getElementById('toast-error');
            if(toastErr) { toastErr.style.transition = 'opacity 0.5s, transform 0.5s'; toastErr.style.opacity = '0'; toastErr.style.transform = 'translateY(20px)'; setTimeout(() => toastErr.remove(), 500); }
        }, 5000);
    </script>
@endif

@if (session('success'))
    <div id="toast-success" style="position: fixed; bottom: 24px; right: 24px; background: #10b981; color: white; padding: 16px 24px; border-radius: 12px; box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3); z-index: 99999; display: flex; align-items: center; gap: 12px; font-weight: 600; font-size: 14px; border: 1px solid #059669;">
        <i class='bx bx-check-circle' style="font-size: 24px;"></i>
        <span>{{ session('success') }}</span>
    </div>
    <script>
        setTimeout(() => {
            const toastSucc = document.getElementById('toast-success');
            if(toastSucc) { toastSucc.style.transition = 'opacity 0.5s, transform 0.5s'; toastSucc.style.opacity = '0'; toastSucc.style.transform = 'translateY(20px)'; setTimeout(() => toastSucc.remove(), 500); }
        }, 3000);
    </script>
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
      <div class="acc-avatar">{{ substr(auth()->user()->name, 0, 2) }}</div>
      <div class="acc-info">
        <div class="acc-name">{{ auth()->user()->name }}</div>
        <div class="acc-role" style="text-transform: capitalize;">{{ auth()->user()->role }}</div>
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
      <div class="nav-item" data-page="barang">
        <i class='bx bx-box nav-icon'></i>
        <span class="nav-txt">Data Barang</span>
      </div>
      <div class="nav-item" data-page="peminjaman">
        <i class='bx bx-package nav-icon'></i>
        <span class="nav-txt">Peminjaman</span>
      </div>
      <div class="nav-item" data-page="peta">
        <i class='bx bx-map nav-icon'></i>
        <span class="nav-txt">Peta Sekolah</span>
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
  <div class="topbar">
    <div class="topbar-left">
      <div class="topbar-title" id="topbar-title">Dashboard</div>
      <div class="topbar-breadcrumb">Smart School / <span id="topbar-crumb">Dashboard</span></div>
    </div>
    <div class="topbar-right">
      <div class="topbar-date" id="topbar-date">--</div>

      <div class="topbar-btn" id="btn-history-admin" style="position: relative; cursor: pointer;">
        <i class='bx bx-history' style="font-size: 20px;"></i>
        
        @if($peminjamansLog->count() > 0)
            <div class="topbar-notif"></div>
        @endif
        
        <div id="history-dropdown" style="display: none; position: absolute; top: 45px; right: 0; background: #1e1e2f; border: 1px solid var(--border); width: 340px; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); padding: 12px; z-index: 9999; text-align: left;">
          <ul style="list-style: none; padding: 0; margin: 8px 0 0 0; font-size: 11.5px; display: flex; flex-direction: column; gap: 8px; max-height: 250px; overflow-y: auto;">
             @forelse($peminjamansLog->take(6) as $log)
                 <li style="color: var(--text-1); border-bottom: 1px solid rgba(255,255,255,0.02); padding-bottom: 6px; line-height: 1.4;">
                    <span style="color: var(--accent);">[{{ $log->user->name ?? 'Admin Sistem' }}]</span> 
                    
                    @if($log->status == 'Dipinjam')
                        mengajukan pinjaman alat <b style="color: var(--amber);">{{ $log->alat }}</b>
                    @elseif($log->status == 'Dipakai')
                        menggunakan barang <b style="color: var(--orange);">{{ $log->alat }}</b>
                    @elseif($log->status == 'Dikembalikan')
                        berhasil mengembalikan <b style="color: var(--green);">{{ $log->alat }}</b>
                    @elseif(in_array($log->status, ['Habis/Selesai', 'Dikembalikan/Selesai']))
                        telah selesai menggunakan <b style="color: var(--blue);">{{ $log->alat }}</b>
                    @elseif(in_array($log->status, ['Agenda', 'Jadwal Lab', 'Jumsih']))
                        menambahkan data baru: <b style="color: var(--purple);">{{ $log->alat }}</b>
                    @elseif(in_array($log->status, ['User Baru', 'Edit User', 'Edit Data']))
                        memodifikasi data: <b style="color: var(--accent);">{{ $log->alat }}</b>
                    @elseif(str_contains($log->status, 'Hapus') || $log->status == 'Hapus Data')
                        menghapus data: <b style="color: var(--red);">{{ $log->alat }}</b>
                    @else
                        melakukan aktivitas: <b>{{ $log->alat }}</b>
                    @endif
                    
                    <div style="font-size: 9.5px; color: var(--text-3); margin-top: 2px;">{{ $log->updated_at->diffForHumans() }}</div>
                 </li>
             @empty
                 <li style="color: var(--text-3); text-align: center; padding: 10px;">Belum ada log aktivitas admin</li>
             @endforelse
          </ul>
        </div>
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
          <div class="stat-num">{{ count($agendas ?? []) }}</div>
          <div class="stat-lbl">Agenda Kegiatan</div>
          <div class="stat-trend up"><i class='bx bx-check-circle'></i> Tercatat di sistem</div>
        </div>
        <div class="stat-card amber">
          <div class="stat-icon-wrap"><i class='bx bx-package'></i></div>
          <div class="stat-num">{{ collect($peminjamansUtama ?? [])->whereIn('status', ['Dipinjam', 'Dipakai'])->count() }}</div>
          <div class="stat-lbl">Peminjaman Aktif</div>
          <div class="stat-trend down"><i class='bx bx-info-circle'></i> Sedang aktif di siswa</div>
        </div>
        <div class="stat-card green">
          <div class="stat-icon-wrap"><i class='bx bx-desktop'></i></div>
          <div class="stat-num">9</div>
          <div class="stat-lbl">Lab Tersedia</div>
          <div class="stat-trend up"><i class='bx bx-check-circle'></i> Lab 1,2,3,4,5,7,8,9,MIPA</div>
        </div>
        <div class="stat-card purple">
          <div class="stat-icon-wrap"><i class='bx bx-box'></i></div>
          <div class="stat-num">{{ count($barangs ?? []) }}</div>
          <div class="stat-lbl">Total Barang</div>
          <div class="stat-trend up"><i class='bx bx-check-circle'></i> Inventaris & Habis Pakai</div>
        </div>
      </div>

      <div class="card" style="margin-top: 20px; padding: 20px;">
          <div class="card-head">
              <div class="card-title"><i class='bx bx-pie-chart-alt-2' style="color: var(--accent); margin-right: 5px;"></i> Statistik Peminjaman Alat</div>
          </div>
          <div style="height: 250px; display: flex; justify-content: center; align-items: center;">
              <canvas id="grafikPeminjaman"></canvas>
          </div>
      </div>
      
      <div class="bot-row" style="margin-top: 20px;">
        <div class="card">
          <div class="card-head">
            <div class="card-title">Agenda Terdekat</div>
            <div class="card-link" onclick="switchPage('agenda')">Kelola <i class='bx bx-chevron-right'></i></div>
          </div>
          @if(count($agendas ?? []) > 0)
            <ul style="list-style: none; padding: 0; font-size: 13px; display: flex; flex-direction: column; gap: 10px;">
                @foreach(collect($agendas)->take(3) as $agd)
                    <li style="display: flex; gap: 10px; align-items: center;"><i class='bx bx-calendar-check' style="color: var(--accent); font-size: 18px;"></i> <b>{{ $agd->nama_kegiatan }}</b> - {{ \Carbon\Carbon::parse($agd->tanggal)->format('d M Y') }}</li>
                @endforeach
            </ul>
          @else
            <div class="empty-state"><i class='bx bx-calendar-x'></i><p>Belum ada agenda tersedia</p></div>
          @endif
        </div>
        <div class="card">
          <div class="card-head">
            <div class="card-title">Peta Sekolah</div>
            <div class="card-link" onclick="switchPage('peta')">Lihat detail <i class='bx bx-chevron-right'></i></div>
          </div>
          <div class="map-visual" onclick="switchPage('peta')" style="cursor:pointer">
            <img src="{{ asset('image/denah.png') }}" alt="Denah SMKN 2" style="width:100%;height:100px;object-fit:cover;border-radius:8px;opacity:0.85;">
          </div>
        </div>
      </div>
    </div>

    <div class="page" id="page-barang">
      <div class="page-header">
        <div>
          <div class="page-title">Master Data Barang</div>
          <div class="page-sub">Kelola stok inventaris dan alat habis pakai</div>
        </div>
      </div>

      <div class="form-card">
        <div class="card-title" style="margin-bottom:16px">Tambah Barang Baru</div>
        <form action="/barang" method="post" class="form-grid">
          @csrf
          <div class="form-group full"><label class="form-label">Nama Barang/Alat</label><input name="nama_barang" class="form-input" type="text" placeholder="Contoh: Tang Krimping / Kabel UTP..." required></div>
          <div class="form-group"><label class="form-label">Merek (Opsional)</label><input name="merek" class="form-input" type="text" placeholder="Merek..."></div>
          <div class="form-group"><label class="form-label">Stok Awal</label><input name="stok" class="form-input" type="number" min="0" placeholder="0" required></div>
          <div class="form-group full"><label class="form-label">Tipe Barang</label>
            <select name="tipe_barang" class="form-input" required>
              <option value="reusable">Alat Awet (Bisa dipinjam & dikembalikan)</option>
              <option value="consumable">Habis Pakai (Sekali pakai/consumable)</option>
            </select>
          </div>
          <div style="margin-top:14px"><button type="submit" class="btn-primary"><i class='bx bx-save'></i> Simpan Barang</button></div>
        </form>
      </div>

      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>No</th><th>Nama Barang</th><th>Merek</th><th>Tipe</th><th>Stok</th><th>Aksi</th></tr></thead>
          <tbody>
            @forelse ($barangs ?? [] as $brg)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td style="font-weight: 600; color: var(--text-1);">{{ $brg->nama_barang }}</td>
                <td>{{ $brg->merek ?? '-' }}</td>
                <td>
                    <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; background-color: {{ $brg->tipe_barang == 'reusable' ? 'rgba(56, 189, 248, 0.2)' : 'rgba(244, 63, 94, 0.2)' }}; color: {{ $brg->tipe_barang == 'reusable' ? '#38bdf8' : '#f43f5e' }};">
                        {{ strtoupper($brg->tipe_barang) }}
                    </span>
                </td>
                <td style="font-weight: bold; color: {{ $brg->stok > 0 ? 'var(--green)' : 'var(--red)' }};">{{ $brg->stok }}</td>
                <td>
                  <div class="aksi">
                      <button type="button" onclick="editDataBarang({{ $brg->id }}, '{{ addslashes($brg->nama_barang) }}', '{{ addslashes($brg->merek) }}', {{ $brg->stok }}, '{{ $brg->tipe_barang }}')" class="btn-primary" style="background-color: #f59e0b; padding: 5px 10px; font-size: 12px; margin-right: 5px;" title="Edit Data">
                          <i class='bx bx-edit'></i>
                      </button>
                      <form action="/barang/delete/{{ $brg->id }}" method="post" style="display:inline;" onsubmit="return confirm('Hapus barang ini?');">
                        @csrf
                        <button type="submit" class="btn-primary" style="background-color: #ef4444; padding: 5px 10px; font-size: 12px;" title="Hapus">
                          <i class='bx bx-trash'></i>
                        </button>
                      </form>
                    </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="6"><div class="empty-state"><i class='bx bx-box'></i><p>Belum ada data master barang</p></div></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="page" id="page-agenda">
      <div class="page-header">
        <div>
          <div class="page-title">Agenda Kegiatan</div>
          <div class="page-sub">Kelola seluruh agenda kegiatan sekolah</div>
        </div>
      </div>

      <div class="form-card">
        <div class="card-title" style="margin-bottom:16px">Tambah Agenda Baru</div>
        <form action="/agenda" method="post" class="form-grid">
          @csrf
          <div class="form-group">
            <label class="form-label">Nama Kegiatan</label>
            <input class="form-input" type="text" placeholder="Nama kegiatan..." name="nama_kegiatan" required>
          </div>
          <div class="form-group">
            <label class="form-label">Tanggal</label>
            <input class="form-input" type="date" name="tanggal" required>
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
            <tr><th>No</th><th>Nama Agenda</th><th>Tanggal</th><th>Keterangan</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            @forelse ($agendas ?? [] as $agenda)
              <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td style="font-weight: bold; color: var(--text-1);">{{ $agenda->nama_kegiatan }}</td>
                  <td>{{ \Carbon\Carbon::parse($agenda->tanggal)->format('d M Y') }}</td>
                  <td>{{ $agenda->keterangan ?? '-' }}</td>
                  <td>
                    <div class="aksi">
                      <form action="{{ route('agenda_delete', $agenda->id) }}" method="post" style="display:inline;" onsubmit="return confirm('Hapus agenda ini?');">
                        @csrf
                        <button type="submit" class="btn-primary" style="background-color: #ef4444; padding: 5px 10px; font-size: 12px;" title="Hapus">
                          <i class='bx bx-trash'></i>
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
      </div>
      
      <style>
        .lab-grid-custom {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .lab-card-custom {
            background: #252538; 
            padding: 20px 10px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #33334b;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .lab-card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            border-color: #6366f1;
        }
        .lab-icon-custom {
            font-size: 32px;
            color: #6366f1;
            margin-bottom: 12px;
            background: rgba(99, 102, 241, 0.1);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .lab-name-custom {
            font-weight: 700;
            font-size: 15px;
            color: #e8ecff;
            margin-bottom: 8px;
        }
        .lab-status-custom {
            font-size: 11px;
            font-weight: 700;
            color: #10b981;
            background: rgba(16, 185, 129, 0.15);
            padding: 4px 12px;
            border-radius: 20px;
            letter-spacing: 0.5px;
        }
      </style>

      <div class="lab-grid-custom">
        <div class="lab-card-custom"><div class="lab-icon-custom"><i class='bx bx-desktop'></i></div><div class="lab-name-custom">Lab 1</div><div class="lab-status-custom">Tersedia</div></div>
        <div class="lab-card-custom"><div class="lab-icon-custom"><i class='bx bx-desktop'></i></div><div class="lab-name-custom">Lab 2</div><div class="lab-status-custom">Tersedia</div></div>
        <div class="lab-card-custom"><div class="lab-icon-custom"><i class='bx bx-desktop'></i></div><div class="lab-name-custom">Lab 3</div><div class="lab-status-custom">Tersedia</div></div>
        <div class="lab-card-custom"><div class="lab-icon-custom"><i class='bx bx-desktop'></i></div><div class="lab-name-custom">Lab 4</div><div class="lab-status-custom">Tersedia</div></div>
        <div class="lab-card-custom"><div class="lab-icon-custom"><i class='bx bx-desktop'></i></div><div class="lab-name-custom">Lab 5</div><div class="lab-status-custom">Tersedia</div></div>
        <div class="lab-card-custom"><div class="lab-icon-custom"><i class='bx bx-desktop'></i></div><div class="lab-name-custom">Lab 7</div><div class="lab-status-custom">Tersedia</div></div>
        <div class="lab-card-custom"><div class="lab-icon-custom"><i class='bx bx-desktop'></i></div><div class="lab-name-custom">Lab 8</div><div class="lab-status-custom">Tersedia</div></div>
        <div class="lab-card-custom"><div class="lab-icon-custom"><i class='bx bx-desktop'></i></div><div class="lab-name-custom">Lab 9</div><div class="lab-status-custom">Tersedia</div></div>
      </div>

      <form action="/jadwal-lab" method="POST" class="form-card" style="margin-top:18px">
        @csrf
        <div class="card-title" style="margin-bottom:16px">Tambah Jadwal Lab</div>
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Lab</label>
            <select name="nama_lab" class="form-input" required>
              <option value="" disabled selected>Pilih lab...</option>
              <option value="Lab 1">Lab 1</option><option value="Lab 2">Lab 2</option>
              <option value="Lab 3">Lab 3</option><option value="Lab 4">Lab 4</option>
              <option value="Lab 5">Lab 5</option><option value="Lab 7">Lab 7</option>
              <option value="Lab 8">Lab 8</option>
              <option value="Lab 9">Lab 9</option> <option value="Lab MIPA">Lab MIPA</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Hari</label>
            <select name="hari" class="form-input" required>
              <option value="" disabled selected>Pilih hari...</option>
              <option value="Senin">Senin</option><option value="Selasa">Selasa</option>
              <option value="Rabu">Rabu</option><option value="Kamis">Kamis</option>
              <option value="Jumat">Jumat</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Mata Pelajaran</label>
            <input name="mapel" class="form-input" type="text" placeholder="Nama mapel (Ex: Kamjar)..." required>
          </div>
          <div class="form-group">
            <label class="form-label">Kelas</label>
            <input name="kelas" class="form-input" type="text" placeholder="Contoh: XI TJKT 1" required>
          </div>
          <div class="form-group">
            <label class="form-label">Jam Mulai</label>
            <input name="jam_mulai" class="form-input" type="time" required>
          </div>
          <div class="form-group">
            <label class="form-label">Jam Selesai</label>
            <input name="jam_selesai" class="form-input" type="time" required>
          </div>
        </div>
        <div style="margin-top:14px"><button type="submit" class="btn-primary"><i class='bx bx-check'></i> Simpan Jadwal</button></div>
      </form>

      <div class="table-wrap" style="margin-top: 20px;">
        <table class="data-table">
          <thead><tr><th>No</th><th>Hari</th><th>Lab</th><th>Mata Pelajaran & Kelas</th><th>Jam</th><th>Aksi</th></tr></thead>
          <tbody>
            @forelse ($jadwal_labs ?? [] as $jlab)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td style="color: var(--accent); font-weight: bold;">{{ $jlab->hari }}</td>
                  <td><span class="room-tag a">{{ $jlab->nama_lab }}</span></td>
                  <td style="color: var(--text-1); font-weight: 600;">{{ $jlab->mapel_kelas }}</td>
                  <td style="font-family: 'DM Mono', monospace;">{{ $jlab->jam }}</td>
                  <td>
                      <form action="/jadwal-lab/delete/{{ $jlab->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus jadwal lab ini?');">
                          @csrf
                          <button type="submit" class="btn-primary" style="background-color: #ef4444; padding: 5px 10px; font-size: 12px;" title="Hapus">
                              <i class='bx bx-trash'></i>
                          </button>
                      </form>
                  </td>
                </tr>
            @empty
                <tr><td colspan="6"><div class="empty-state"><i class='bx bx-desktop'></i><p>Tidak ada jadwal praktikum lab yang terdaftar.</p></div></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="page" id="page-jadwal-jumsih">
      <div class="page-header">
        <div>
          <div class="page-title">Jadwal Piket Jumsih</div>
          <div class="page-sub">Jadwal kebersihan Jumat bersih Lab TJKT</div>
        </div>
      </div>
      
      <form action="/jadwal-jumsih" method="POST" class="form-card">
        @csrf
        <div class="card-title" style="margin-bottom:16px">Tambah Jadwal Piket</div>
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Tanggal Piket</label>
            <input name="tanggal_periode" class="form-input" type="date" required>
          </div>
          <div class="form-group">
            <label class="form-label">Lab</label>
            <select name="nama_lab" class="form-input" required>
              <option value="" disabled selected>Pilih lab...</option>
              <option value="Lab 1">Lab 1</option><option value="Lab 2">Lab 2</option>
              <option value="Lab 3">Lab 3</option><option value="Lab 4">Lab 4</option>
              <option value="Lab 5">Lab 5</option><option value="Lab 7">Lab 7</option>
              <option value="Lab 8">Lab 8</option>
              <option value="Lab 9">Lab 9</option> 
            </select>
          </div>
          <div class="form-group full">
            <label class="form-label">Daftar Petugas Piket (Nama Siswa)</label>
            <input name="daftar_nama" class="form-input" type="text" placeholder="Masukkan nama-nama siswa, pisahkan dengan koma..." required>
          </div>
        </div>
        <div style="margin-top:14px"><button type="submit" class="btn-primary"><i class='bx bx-check'></i> Simpan Jadwal</button></div>
      </form>

      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>No</th><th>Tanggal Periode</th><th>Lab</th><th>Daftar Petugas Piket</th><th>Aksi</th></tr></thead>
          <tbody>
            @forelse ($jadwal_jumsihs ?? [] as $jumsih)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="font-weight: bold; color: var(--text-1);">{{ \Carbon\Carbon::parse($jumsih->tanggal_periode)->format('d M Y') }}</td>
                    <td><span class="j-badge s-ok">{{ $jumsih->nama_lab }}</span></td>
                    <td style="font-size: 12px; line-height: 1.5; max-width: 400px; white-space: normal;">{{ $jumsih->daftar_nama }}</td>
                    <td>
                      <form action="/jadwal-jumsih/delete/{{ $jumsih->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus jadwal jumsih ini?');">
                          @csrf
                          <button type="submit" class="btn-primary" style="background-color: #ef4444; padding: 5px 10px; font-size: 12px;" title="Hapus">
                              <i class='bx bx-trash'></i>
                          </button>
                      </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty-state"><i class='bx bx-brush'></i><p>Belum ada jadwal piket jumsih</p></div></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="page" id="page-peminjaman">
      <div class="page-header">
        <div>
          <div class="page-title">Peminjaman Alat</div>
          <div class="page-sub">Manajemen peminjaman peralatan sekolah</div>
        </div>
      </div>

      <div style="margin-bottom: 15px; display: flex; gap: 10px;">
        <a href="/export/pdf/peminjaman" target="_blank" style="background: #ef4444; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; display: flex; align-items: center; gap: 5px;">
            <i class='bx bxs-file-pdf'></i> Export PDF
        </a>
        <a href="/export/excel/peminjaman" style="background: #10b981; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; display: flex; align-items: center; gap: 5px;">
            <i class='bx bxs-spreadsheet'></i> Export Excel
        </a>
      </div>

      <form action="/peminjaman" method="post" class="form-card">
        @csrf
        <div class="card-title" style="margin-bottom:16px">Form Peminjaman & Pemakaian</div>
        <div class="form-grid">
          <div class="form-group full"><label class="form-label">Pilih Siswa Peminjam</label>
            <select class="form-input" name="user_id" required>
                <option value="" disabled selected>Pilih Siswa...</option>
                @foreach($dataSiswa ?? [] as $siswa)
                    <option value="{{ $siswa->id }}">{{ $siswa->name }} ({{ $siswa->username }})</option>
                @endforeach
            </select>
          </div>
          
          <div class="form-group full"><label class="form-label">Pilih Alat/Barang</label>
            <select name="barang_id" class="form-input" required>
              <option value="" disabled selected>Pilih Barang (Pastikan stok tersedia)...</option>
              @foreach($barangs ?? [] as $brg)
                <option value="{{ $brg->id }}" {{ $brg->stok < 1 ? 'disabled' : '' }}>
                   {{ $brg->nama_barang }} {{ $brg->merek ? '('.$brg->merek.')' : '' }} - Stok: {{ $brg->stok }} 
                   [{{ $brg->tipe_barang == 'reusable' ? 'Bisa Dipinjam' : 'Sekali Pakai' }}]
                </option>
              @endforeach
            </select>
          </div>
          <div class="form-group"><label class="form-label">Tanggal Keluar</label>
            <input name="tanggal_pinjam" class="form-input" type="date" required>
          </div>
          <div class="form-group"><label class="form-label">Tanggal Estimasi Kembali/Selesai</label>
            <input name="tanggal_kembali" class="form-input" type="date" required>
          </div>
        </div>
        <div style="margin-top:14px"><button type="submit" class="btn-primary"><i class='bx bx-check'></i> Konfirmasi Transaksi</button></div>
      </form>

      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>No</th><th>Nama Siswa</th><th>Alat/Barang</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            @forelse ($peminjamansUtama ?? [] as $pinjam)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td style="font-weight: 600; color: var(--text-1);">{{ $pinjam->user->name ?? 'User Dihapus' }}</td>
                <td>{{ $pinjam->alat }}</td>
                <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') }}</td>
                <td>
                    @php
                        $bgStat = 'rgba(234, 179, 8, 0.2)'; $colStat = '#ca8a04';
                        if($pinjam->status == 'Dikembalikan') { $bgStat = 'rgba(34, 197, 94, 0.2)'; $colStat = '#16a34a'; }
                        elseif($pinjam->status == 'Dipakai') { $bgStat = 'rgba(249, 115, 22, 0.2)'; $colStat = '#ea580c'; }
                        elseif(in_array($pinjam->status, ['Habis/Selesai', 'Dikembalikan/Selesai'])) { $bgStat = 'rgba(59, 130, 246, 0.2)'; $colStat = '#3b82f6'; }
                        elseif($pinjam->status == 'Telat') { $bgStat = 'rgba(239, 68, 68, 0.2)'; $colStat = '#dc2626'; }
                    @endphp
                    <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; background-color: {{ $bgStat }}; color: {{ $colStat }};">
                        {{ strtoupper($pinjam->status) }}
                    </span>
                </td>
                <td>
                  <div class="aksi">
                    @if(in_array($pinjam->status, ['Dipinjam', 'Dipakai']))
                        <form action="/peminjaman/kembalikan/{{ $pinjam->id }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-primary" style="background-color: #16a34a; padding: 5px 10px; font-size: 12px;" title="{{ $pinjam->status == 'Dipinjam' ? 'Tandai Dikembalikan' : 'Tandai Habis/Selesai' }}">
                                <i class='bx bx-check-double'></i>
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('peminjaman_delete', $pinjam->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus riwayat ini?');">
                        @csrf
                        <button type="submit" class="btn-primary" style="background-color: red; padding: 5px 10px; font-size: 12px;" title="Hapus Data">
                            <i class='bx bx-trash'></i>
                        </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="7"><div class="empty-state"><i class='bx bx-folder-open'></i><p>Belum ada data peminjaman</p></div></td></tr>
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
          <img src="{{ asset('image/denah.png') }}" alt="Denah SMKN 2" style="width: 100%; height: auto; display: block; pointer-events: none;">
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

    <div class="page" id="page-akun">
      <div class="page-header">
        <div>
          <div class="page-title">Kelola Profil Admin</div>
          <div class="page-sub">Pengaturan profil dan keamanan akun Anda</div>
        </div>
      </div>
      <div class="akun-layout">
        <div class="akun-left">
          <div class="form-card" style="text-align:center;padding:28px 24px">
            <div class="akun-avatar-big">{{ substr(auth()->user()->name, 0, 2) }}</div>
            <div style="font-size:15px;font-weight:800;color:var(--text-1);margin-top:14px">{{ auth()->user()->name }}</div>
            <div style="font-size:11px;color:var(--text-3);margin-top:3px; text-transform: capitalize;">{{ auth()->user()->role }}</div>
            <div style="display:flex;align-items:center;justify-content:center;gap:5px;margin-top:8px">
              <span class="online-dot"></span><span class="online-txt">Online</span>
            </div>
            <div style="margin-top:18px;padding-top:16px;border-top:1px solid var(--border)">
              <div class="akun-info-row"><i class='bx bx-envelope'></i><span>{{ auth()->user()->email }}</span></div>
              <div class="akun-info-row"><i class='bx bx-shield'></i><span style="text-transform: capitalize;">{{ auth()->user()->role }} Sistem</span></div>
            </div>
          </div>
        </div>
        <div class="akun-right">
          <div class="form-card">
            <div class="card-title" style="margin-bottom:16px;display:flex;align-items:center;gap:8px">
              <i class='bx bx-user-edit' style="color:var(--accent);font-size:18px"></i> Info Profil
            </div>
            <div class="form-grid">
              <div class="form-group"><label class="form-label">Nama Lengkap</label><input class="form-input" type="text" value="{{ auth()->user()->name }}" disabled></div>
              <div class="form-group"><label class="form-label">Username</label><input class="form-input" type="text" value="{{ auth()->user()->username }}" disabled></div>
              <div class="form-group full"><label class="form-label">Email</label><input class="form-input" type="email" value="{{ auth()->user()->email }}" disabled></div>
            </div>
            <p style="font-size: 11px; color: var(--text-3); margin-top: 10px;"><i>*Perubahan data diri dapat dilakukan melalui menu Pengguna</i></p>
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
      </div>
      <div class="form-card">
        <div class="card-title" style="margin-bottom:16px">Tambah Pengguna Baru</div>
        
        <form action="/pengguna" method="POST">
          @csrf
          <div class="form-grid">
            <div class="form-group"><label class="form-label">Nama Lengkap</label>
              <input name="name" class="form-input" type="text" placeholder="Nama lengkap..." required>
            </div>
            <div class="form-group"><label class="form-label">Username</label>
              <input name="username" class="form-input" type="text" placeholder="Username..." required>
            </div>
            <div class="form-group"><label class="form-label">Email</label>
              <input name="email" class="form-input" type="email" placeholder="Email..." required>
            </div>
            <div class="form-group"><label class="form-label">Role</label>
              <select name="role" class="form-input" required>
                <option value="" disabled selected>Pilih role...</option>
                <option value="admin">Admin</option>
                <option value="siswa">Siswa</option>
              </select>
            </div>
            <div class="form-group full"><label class="form-label">Password</label>
              <input name="password" class="form-input" type="password" placeholder="Password awal..." required>
            </div>
          </div>
          <div style="margin-top:14px">
            <button type="submit" class="btn-primary"><i class='bx bx-user-plus'></i> Tambah Pengguna</button>
          </div>
        </form>
      </div>
      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>No</th><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            @forelse ($users ?? [] as $user)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->email }}</td>
                <td style="text-transform: capitalize;">{{ $user->role }}</td>
                <td>
                    <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; 
                        background-color: {{ $user->status_akun == 'aktif' ? 'rgba(34, 197, 94, 0.2)' : ($user->status_akun == 'pending' ? 'rgba(245, 158, 11, 0.2)' : 'rgba(239, 68, 68, 0.2)') }};
                        color: {{ $user->status_akun == 'aktif' ? '#16a34a' : ($user->status_akun == 'pending' ? '#f59e0b' : '#dc2626') }};">
                        {{ strtoupper($user->status_akun ?? 'AKTIF') }}
                    </span>
                </td>
                <td>
                  <div class="aksi">
                    
                    @if($user->status_akun == 'pending')
                        <form action="/pengguna/approve/{{ $user->id }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-primary" style="background-color: #10b981; padding: 5px 10px; font-size: 12px;" title="Konfirmasi Akun (ACC)">
                                <i class='bx bx-check-double'></i>
                            </button>
                        </form>
                    @endif

                    <button type="button" onclick="editUser({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}', '{{ $user->role }}', '{{ $user->status_akun ?? 'aktif' }}')" 
                            class="btn-primary" style="background-color: #f59e0b; padding: 5px 10px; font-size: 12px;" title="Edit Pengguna">
                        <i class='bx bx-edit'></i>
                    </button>

                    @if(auth()->id() != $user->id)
                      <form action="/pengguna/delete/{{ $user->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin mau hapus user?');">
                          @csrf
                          <button type="submit" class="btn-primary" style="background-color: #ef4444; padding: 5px 10px; font-size: 12px;" title="Hapus Pengguna">
                              <i class='bx bx-trash'></i>
                          </button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="7"><div class="empty-state"><i class='bx bx-group'></i><p>Belum ada data pengguna</p></div></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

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
        <div style="margin-top:14px"><button type="button" class="btn-primary" onclick="alert('Pengaturan berhasil disimpan!')"><i class='bx bx-save'></i> Simpan Pengaturan</button></div>
      </div>
    </div>

  </div>

  <div id="modalEditPengguna" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:9999; align-items:center; justify-content:center; backdrop-filter: blur(5px);">
        <div class="form-card" style="width: 100%; max-width: 450px; position: relative;">
            <div class="card-title" style="margin-bottom:15px; font-size: 16px;">Edit Data Pengguna</div>
            
            <form id="formEditPengguna" method="POST" action="">
                @csrf
                <div class="form-group" style="margin-bottom:12px;">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" id="edit_name" name="name" class="form-input" required>
                </div>
                
                <div class="form-group" style="margin-bottom:12px;">
                    <label class="form-label">Email</label>
                    <input type="email" id="edit_email" name="email" class="form-input" required>
                </div>

                <div class="form-grid" style="margin-bottom:12px;">
                    <div class="form-group">
                        <label class="form-label">Role</label>
                        <select id="edit_role" name="role" class="form-input">
                            <option value="siswa">Siswa</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status Akun</label>
                        <select id="edit_status" name="status_akun" class="form-input">
                            <option value="aktif">Aktif</option>
                            <option value="banned">Banned</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:24px;">
                    <label class="form-label">Password Baru (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" class="form-input" placeholder="Ketik password baru...">
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px;">
                    <button type="button" onclick="document.getElementById('modalEditPengguna').style.display='none'" class="btn-primary" style="background:#4b5563; padding: 8px 16px;">Batal</button>
                    <button type="submit" class="btn-primary" style="padding: 8px 16px;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
  </div>

  <div id="modalEditBarang" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:9999; align-items:center; justify-content:center; backdrop-filter: blur(5px);">
      <div class="form-card" style="width: 100%; max-width: 450px; position: relative;">
          <div class="card-title" style="margin-bottom:15px; font-size: 16px;">Update Data Barang</div>
          <form id="formEditBarang" method="POST" action="">
              @csrf
              <div class="form-group full" style="margin-bottom:12px;">
                  <label class="form-label">Nama Barang/Alat</label>
                  <input type="text" id="edit_nama_barang" name="nama_barang" class="form-input" required>
              </div>
              
              <div class="form-group" style="margin-bottom:12px;">
                  <label class="form-label">Merek</label>
                  <input type="text" id="edit_merek_barang" name="merek" class="form-input">
              </div>

              <div class="form-group" style="margin-bottom:12px;">
                  <label class="form-label">Sisa Stok</label>
                  <input type="number" id="edit_stok_barang" name="stok" class="form-input" min="0" required>
              </div>

              <div class="form-group full" style="margin-bottom:24px;">
                  <label class="form-label">Tipe Barang</label>
                  <select name="tipe_barang" id="edit_tipe_barang" class="form-input" required>
                      <option value="reusable">Alat Awet (Bisa dipinjam)</option>
                      <option value="consumable">Habis Pakai (Sekali pakai)</option>
                  </select>
              </div>

              <div style="display:flex; justify-content:flex-end; gap:10px;">
                  <button type="button" onclick="document.getElementById('modalEditBarang').style.display='none'" class="btn-primary" style="background:#4b5563; padding: 8px 16px;">Batal</button>
                  <button type="submit" class="btn-primary" style="padding: 8px 16px;">Simpan Perubahan</button>
              </div>
          </form>
      </div>
  </div>

</main>

<script src="{{ asset('js/script.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dipinjam = {{ collect($peminjamansUtama ?? [])->whereIn('status', ['Dipinjam', 'Dipakai'])->count() }};
        const dikembalikan = {{ collect($peminjamansUtama ?? [])->whereIn('status', ['Dikembalikan', 'Habis/Selesai'])->count() }};
        const telat = {{ collect($peminjamansUtama ?? [])->where('status', 'Telat')->count() }};

        const ctx = document.getElementById('grafikPeminjaman').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Sedang Dipinjam/Dipakai', 'Sudah Dikembalikan/Habis', 'Telat/Bermasalah'],
                datasets: [{
                    data: [dipinjam, dikembalikan, telat],
                    backgroundColor: ['#fbbf24', '#34d399', '#ef4444'],
                    borderColor: '#111a45',
                    borderWidth: 4,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { color: '#e8ecff', font: { family: "'Plus Jakarta Sans', sans-serif", size: 12 } }
                    }
                },
                cutout: '65%'
            }
        });
    });
</script>

</body>
</html>