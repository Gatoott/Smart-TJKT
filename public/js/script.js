// ─── 1. SET TANGGAL TOPBAR ───
const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
const now = new Date();
const topbarDateEl = document.getElementById('topbar-date');
if (topbarDateEl) {
    topbarDateEl.textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
}

// ─── 2. LOGIC SWITCH PAGE (NAVIGASI MENU) ───
const pages = {
    dashboard: 'Dashboard',
    agenda: 'Agenda Kegiatan',
    'jadwal-lab': 'Jadwal Lab',
    'jadwal-jumsih': 'Jadwal Jumsih',
    peminjaman: 'Peminjaman Alat',
    peta: 'Peta Sekolah',
    pengumuman: 'Pengumuman',
    // INI YANG TADI ILANG BANG:
    akun: 'Kelola Akun',
    pengguna: 'Manajemen Pengguna',
    pengaturan: 'Pengaturan Sistem'
};

function switchPage(key) {
    const pageEl = document.getElementById('page-' + key);
    const navItem = document.querySelector(`.nav-item[data-page="${key}"]`);
    const topbarTitle = document.getElementById('topbar-title');
    const topbarCrumb = document.getElementById('topbar-crumb');
    const contentEl = document.querySelector('.content');

    if (pageEl) {
        document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
        pageEl.classList.add('active');
    }
    if (navItem) {
        document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
        navItem.classList.add('active');
    }
    if (topbarTitle) topbarTitle.textContent = pages[key] || key;
    if (topbarCrumb) topbarCrumb.textContent = pages[key] || key;
    if (contentEl) contentEl.scrollTop = 0;
}

document.querySelectorAll('.nav-item[data-page]').forEach(item => {
    item.addEventListener('click', () => switchPage(item.dataset.page));
});

// ─── 3. LOGIC PETA (AUTO-AIM & DRAG MOUSE) ───
const wadahPeta = document.getElementById('peta-wadah');
const kontenPeta = document.getElementById('peta-konten');
let isDown = false;
let startX, startY, scrollLeft, scrollTop;

function goToRoom(xPercent, yPercent) {
    if (!wadahPeta || !kontenPeta) return; 
    
    const targetX = (xPercent / 100) * kontenPeta.offsetWidth;
    const targetY = (yPercent / 100) * kontenPeta.offsetHeight;

    const finalScrollX = targetX - (wadahPeta.clientWidth / 2);
    const finalScrollY = targetY - (wadahPeta.clientHeight / 2);

    wadahPeta.scrollTo({
        left: finalScrollX,
        top: finalScrollY,
        behavior: 'smooth' 
    });
}

// Posisi Peta di tengah saat baru dibuka
window.addEventListener('load', () => {
    if (wadahPeta) {
        wadahPeta.scrollLeft = (wadahPeta.scrollWidth - wadahPeta.clientWidth) / 2;
        wadahPeta.scrollTop = (wadahPeta.scrollHeight - wadahPeta.clientHeight) / 2;
    }
});

// Fungsi Geser manual pake Mouse
if (wadahPeta) {
    wadahPeta.addEventListener('mousedown', (e) => {
        isDown = true;
        wadahPeta.style.cursor = 'grabbing';
        startX = e.pageX - wadahPeta.offsetLeft;
        startY = e.pageY - wadahPeta.offsetTop;
        scrollLeft = wadahPeta.scrollLeft;
        scrollTop = wadahPeta.scrollTop;
    });

    wadahPeta.addEventListener('mouseleave', () => {
        isDown = false;
        wadahPeta.style.cursor = 'grab';
    });

    wadahPeta.addEventListener('mouseup', () => {
        isDown = false;
        wadahPeta.style.cursor = 'grab';
    });

    wadahPeta.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - wadahPeta.offsetLeft;
        const y = e.pageY - wadahPeta.offsetTop;
        const geserX = (x - startX) * 1.5; 
        const geserY = (y - startY) * 1.5;
        wadahPeta.scrollLeft = scrollLeft - geserX;
        wadahPeta.scrollTop = scrollTop - geserY;
    });
}

// ─── 4. LOGIC MODAL EDIT USER (KUNCIANNYA DI SINI) ───
function editUser(id, name, email, role, status) {
    const modal = document.getElementById('modalEditPengguna');
    const form = document.getElementById('formEditPengguna');
    
    if (modal && form) {
        modal.style.display = 'flex'; // Munculin modal ke layar
        form.action = '/pengguna/update/' + id; // Arahin rute ke ID yang bener
        
        // Tembakin datanya ke dalem kolom input
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_role').value = role;
        document.getElementById('edit_status').value = status;
    }
}