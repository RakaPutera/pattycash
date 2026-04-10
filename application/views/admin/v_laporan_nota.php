<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Nota | PettyCash Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-50 flex font-[Inter]">

    <div class="w-72 h-screen bg-[#001D3D] text-white p-8 sticky top-0 flex flex-col shadow-2xl">
        <div class="mb-10">
            <h1 class="text-2xl font-extrabold tracking-tighter text-blue-400">
                PettyCash<span class="text-white">Pro</span>
            </h1>
            <div class="mt-2 py-1 px-3 bg-white/5 rounded-lg border border-white/10 inline-block">
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Role: Admin Utama</p>
            </div>
        </div>
        
        <nav class="space-y-3 flex-1">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mb-4">Menu Utama</p>
            
            <a href="<?= site_url('admin/dashboard') ?>" 
               class="flex items-center space-x-3 p-3 rounded-2xl transition-all duration-300 group <?= ($this->uri->segment(2) == 'dashboard' || $this->uri->segment(2) == '') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40 font-bold transform hover:scale-[1.02]' : 'text-slate-400 hover:bg-white/5 hover:text-white' ?>">
                <div class="p-2 rounded-xl <?= ($this->uri->segment(2) == 'dashboard' || $this->uri->segment(2) == '') ? 'bg-white/20' : 'bg-slate-800 group-hover:bg-blue-600' ?> transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <span class="<?= ($this->uri->segment(2) == 'dashboard' || $this->uri->segment(2) == '') ? 'font-bold' : 'font-semibold' ?> text-sm tracking-tight">Validasi Pengajuan</span>
            </a>

            <a href="<?= site_url('admin/riwayat_modal') ?>" 
               class="flex items-center space-x-3 p-3 rounded-2xl transition-all duration-300 group <?= ($this->uri->segment(2) == 'riwayat_modal') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40 font-bold transform hover:scale-[1.02]' : 'text-slate-400 hover:bg-white/5 hover:text-white' ?>">
                <div class="p-2 rounded-xl <?= ($this->uri->segment(2) == 'riwayat_modal') ? 'bg-white/20' : 'bg-slate-800 group-hover:bg-blue-600' ?> transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="<?= ($this->uri->segment(2) == 'riwayat_modal') ? 'font-bold' : 'font-semibold' ?> text-sm tracking-tight">Log Uang Masuk</span>
            </a>
        
            <a href="<?= site_url('admin/history_pengajuan') ?>" 
               class="flex items-center space-x-3 p-3 rounded-2xl transition-all duration-300 group <?= ($this->uri->segment(2) == 'history_pengajuan') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40 font-bold transform hover:scale-[1.02]' : 'text-slate-400 hover:bg-white/5 hover:text-white' ?>">
                <div class="p-2 rounded-xl <?= ($this->uri->segment(2) == 'history_pengajuan') ? 'bg-white/20' : 'bg-slate-800 group-hover:bg-blue-600' ?> transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="<?= ($this->uri->segment(2) == 'history_pengajuan') ? 'font-bold' : 'font-semibold' ?> text-sm tracking-tight">History ACC</span>
            </a>

            <a href="<?= site_url('admin/laporan_nota') ?>" 
               class="flex items-center space-x-3 p-3 rounded-2xl transition-all duration-300 group <?= ($this->uri->segment(2) == 'laporan_nota') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40 font-bold transform hover:scale-[1.02]' : 'text-slate-400 hover:bg-white/5 hover:text-white' ?>">
                <div class="p-2 rounded-xl <?= ($this->uri->segment(2) == 'laporan_nota') ? 'bg-white/20' : 'bg-slate-800 group-hover:bg-blue-600' ?> transition-colors">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                     </svg>
                </div>
                <span class="<?= ($this->uri->segment(2) == 'laporan_nota') ? 'font-bold' : 'font-semibold' ?> text-sm tracking-tight">Laporan Nota</span>
             </a>
        </nav>

        <div class="pt-6 border-t border-white/10">
            <a href="<?= base_url('auth/logout') ?>" class="flex items-center justify-center space-x-2 bg-rose-500/10 text-rose-400 py-3 rounded-2xl hover:bg-rose-500 hover:text-white transition-all">
                <span class="font-bold text-xs uppercase tracking-widest">Logout System</span>
            </a>
        </div>
    </div>

    <main class="flex-1 p-10">
        <header class="mb-10 flex justify-between items-end">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter italic uppercase">Final Reports</h2>
                <p class="text-slate-500 text-sm mt-2">Verifikasi bukti fisik nota belanja dari staff.</p>
            </div>
            <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-full font-black text-[10px] uppercase tracking-widest">
                Total: <?= count($laporan) ?> Berkas
            </span>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php if(empty($laporan)): ?>
                <div class="col-span-3 py-20 bg-white rounded-[40px] border-2 border-dashed border-slate-200 text-center">
                    <p class="text-slate-400 font-bold italic">Belum ada nota yang diunggah oleh staff.</p>
                </div>
            <?php endif; ?>

            <?php foreach($laporan as $l): ?>
            <div class="bg-white rounded-[32px] overflow-hidden shadow-sm border border-slate-100 hover:shadow-xl transition-all">
                <div class="h-48 bg-slate-200 overflow-hidden relative group">
                    <img src="<?= base_url('uploads/nota/'.$l->foto_nota) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <a href="<?= base_url('uploads/nota/'.$l->foto_nota) ?>" target="_blank" class="bg-white text-black px-4 py-2 rounded-xl font-bold text-xs uppercase">Lihat Full</a>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="font-black text-slate-800 uppercase text-sm tracking-tight"><?= $l->keterangan ?></h3>
                        <p class="font-black text-blue-600 italic">Rp <?= number_format($l->nominal_pengajuan, 0, ',', '.') ?></p>
                    </div>
                    
                    <div class="space-y-2 border-t pt-4">
                        <div class="flex justify-between text-[10px]">
                            <span class="text-slate-400 font-bold uppercase">Manager</span>
                            <span class="font-bold text-slate-700"><?= $l->nama_manager ?></span>
                        </div>
                        <div class="flex justify-between text-[10px]">
                            <span class="text-slate-400 font-bold uppercase">Tanggal ACC</span>
                            <span class="font-bold text-slate-700"><?= date('d M Y', strtotime($l->tgl_acc)) ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>