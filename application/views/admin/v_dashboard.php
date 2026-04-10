<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | PettyCash Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 flex text-slate-800">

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

    <main class="flex-1 p-10 overflow-y-auto">
        
        <header class="mb-10">
            <h2 class="text-3xl font-black text-slate-900 italic tracking-tighter">FINANCIAL VALIDATION</h2>
            <p class="text-slate-500 text-sm font-medium">Monitoring saldo utama dan kelayakan pengajuan dana kas kecil.</p>
        </header>

        <div class="bg-[#001D3D] text-white p-10 rounded-[40px] shadow-2xl shadow-blue-900/30 mb-12 relative overflow-hidden border border-white/5">
            <div class="relative z-10">
                <div class="flex items-center space-x-2 mb-3">
                    <span class="w-8 h-[2px] bg-blue-500"></span>
                    <p class="text-blue-400 text-xs font-bold uppercase tracking-[0.3em]">Total Modal Tersedia</p>
                </div>
                <h3 class="text-5xl font-black tracking-tight italic">
                    Rp <?= number_format($saldo->total_modal, 0, ',', '.') ?>
                </h3>
                <p class="mt-4 text-slate-400 text-xs font-medium italic">*Saldo ini merupakan dana operasional yang belum terpakai.</p>
            </div>
            
            <div class="absolute right-[-20px] top-[-30px] opacity-10 rotate-12">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-64 w-64 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center space-x-3">
                <div class="w-2 h-8 bg-blue-600 rounded-full"></div>
                <h3 class="font-black text-xl text-slate-800 uppercase tracking-tight">Antrean Pengajuan</h3>
            </div>
            <span class="bg-blue-100 text-blue-700 px-4 py-1.5 rounded-full text-xs font-bold uppercase">
                <?= count($antrean) ?> Perlu Validasi
            </span>
        </div>

        <div class="space-y-4">
            <?php if(empty($antrean)): ?>
                <div class="bg-white p-20 rounded-[32px] border-2 border-dashed border-slate-200 text-center">
                    <p class="text-slate-400 font-medium">Semua pengajuan telah diproses. Belum ada antrean baru.</p>
                </div>
            <?php endif; ?>

            <?php foreach($antrean as $a): ?>
            <div class="bg-white p-8 rounded-[32px] shadow-sm border border-slate-100 flex items-center justify-between hover:shadow-xl hover:scale-[1.01] transition-all duration-300">
                <div class="flex items-center space-x-6">
                    <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center font-black text-2xl shadow-inner">
                        <?= substr($a->nama_manager, 0, 1) ?>
                    </div>
                    <div>
                        <div class="flex items-center space-x-2 mb-1">
                            <h4 class="font-extrabold text-lg text-slate-800 tracking-tight"><?= $a->nama_manager ?></h4>
                            <span class="text-[10px] bg-slate-100 px-2 py-0.5 rounded text-slate-500 font-bold uppercase tracking-tighter italic"><?= $a->id_transaksi ?></span>
                        </div>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed max-w-xs"><?= $a->keterangan ?></p>
                    </div>
                </div>

                <div class="flex items-center space-x-10">
                    <div class="text-right">
                        <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest mb-1">Nominal Diajukan</p>
                        <p class="text-2xl font-black text-blue-900 tracking-tighter">Rp <?= number_format($a->nominal_pengajuan, 0, ',', '.') ?></p>
                    </div>
                    
                    <div class="flex flex-col space-y-2">
                        <a href="<?= site_url('admin/proses_validasi/'.$a->id_transaksi.'/setuju') ?>" 
                           class="bg-emerald-500 hover:bg-emerald-600 text-white px-8 py-3 rounded-2xl font-bold text-sm shadow-lg shadow-emerald-200 transition-all text-center">
                           SETUJU
                        </a>
                        <a href="<?= site_url('admin/proses_validasi/'.$a->id_transaksi.'/tolak') ?>" 
                           class="bg-white border-2 border-rose-100 text-rose-500 hover:bg-rose-500 hover:text-white px-8 py-3 rounded-2xl font-bold text-sm transition-all text-center">
                           TOLAK
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

</body>
</html>