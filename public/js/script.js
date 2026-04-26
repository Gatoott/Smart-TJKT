
  const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
  const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
  const now = new Date();
  document.getElementById('topbar-date').textContent =
    `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;

  const mapDeco = document.getElementById('map-deco');
  if (mapDeco) {
    for (let i = 0; i < 24; i++) {
      const d = document.createElement('div');
      d.style.opacity = Math.random() > 0.4 ? '1' : '0';
      mapDeco.appendChild(d);
    }
  }

  const petaGrid = document.getElementById('peta-grid');
  if (petaGrid) {
    for (let i = 0; i < 70; i++) {
      const d = document.createElement('div');
      d.style.opacity = Math.random() > 0.35 ? '1' : '0';
      petaGrid.appendChild(d);
    }
  }

  const pages = {
  dashboard: 'Dashboard',
  agenda: 'Agenda Kegiatan',
  'jadwal-lab': 'Jadwal Lab',
  'jadwal-jumsih': 'Jadwal Jumsih',
  peminjaman: 'Peminjaman Alat',
  peta: 'Peta Sekolah',
  pengumuman: 'Pengumuman',
  akun: 'Kelola Akun',
  pengguna: 'Pengguna',
  pengaturan: 'Pengaturan'
};

  function switchPage(key) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    document.getElementById('page-' + key).classList.add('active');
    const navItem = document.querySelector(`.nav-item[data-page="${key}"]`);
    if (navItem) navItem.classList.add('active');
    document.getElementById('topbar-title').textContent = pages[key] || key;
    document.getElementById('topbar-crumb').textContent = pages[key] || key;
    document.querySelector('.content').scrollTop = 0;
  }

  document.querySelectorAll('.nav-item[data-page]').forEach(item => {
    item.addEventListener('click', () => switchPage(item.dataset.page));
  });