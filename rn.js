const fs = require('fs');

const files = [
    'admin/dashboard', 'admin/dokter-index', 'admin/pasien-index', 'admin/poli-index',
    'auth/login', 'auth/register', 'auth/logout',
    'dokter/dashboard', 'dokter/kunjungan-index',
    'pasien/dashboard', 'pasien/antrian-index',
    'queue/public-board'
];

files.forEach(f => {
    try {
        const w = `resources/views/livewire/${f}.wire.php`;
        const b = `resources/views/livewire/${f}.blade.php`;

        if (fs.existsSync(w)) {
            const content = fs.readFileSync(w, 'utf8');
            fs.writeFileSync(b, content, { mode: 0o666, flag: 'w' });
            fs.unlinkSync(w);
            console.log(`Success: Overshot locker and wrote ${b}`);
        } else {
            console.log(`Skip: ${w} not found.`);
        }
    } catch (e) {
        console.error(`Error on ${f}:`, e.message);
    }
});
