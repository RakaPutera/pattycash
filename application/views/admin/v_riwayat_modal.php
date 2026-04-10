<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Modal | PettyCash Pro</title>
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
    

    <main class="flex-1 p-10">
        <header class="flex justify-between items-end mb-10">
            <div>
                <nav class="text-xs font-bold text-blue-600 uppercase tracking-widest mb-2">Laporan Keuangan</nav>
                <h2 class="text-4xl font-black text-slate-900">Riwayat Modal Masuk</h2>
                <p class="text-slate-500 mt-2">Memantau aliran dana masuk yang diinput oleh Direktur secara real-time.</p>
            </div>
            <div class="bg-white px-6 py-4 rounded-3xl shadow-sm border border-slate-100 text-right">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Log Terdeteksi</p>
                <p class="text-2xl font-black text-blue-900"><?= count($logs) ?> Transaksi</p>
            </div>
        </header>

        <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="py-5 px-8 text-[11px] font-black text-slate-400 uppercase tracking-widest">Tanggal Input</th>
                        <th class="py-5 px-8 text-[11px] font-black text-slate-400 uppercase tracking-widest">Keterangan Sumber</th>
                        <th class="py-5 px-8 text-[11px] font-black text-slate-400 uppercase tracking-widest text-right">Nominal Masuk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php if(empty($logs)): ?>
                        <tr>
                            <td colspan="3" class="py-20 text-center text-slate-400 italic">Belum ada data uang masuk yang tercatat.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach($logs as $l): ?>
                    <tr class="group hover:bg-blue-50/30 transition-all cursor-default">
                        <td class="py-6 px-8">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span class="font-bold text-slate-700"><?= date('d F Y', strtotime($l->tanggal_masuk)) ?></span>
                            </div>
                        </td>
                        <td class="py-6 px-8">
                            <p class="font-semibold text-slate-800"><?= $l->keterangan ?></p>
                            <p class="text-xs text-slate-400">Tercatat pada: <?= date('H:i', strtotime($l->created_at)) ?> WIB</p>
                        </td>
                        <td class="py-6 px-8 text-right">
                            <span class="inline-block px-4 py-2 bg-emerald-50 text-emerald-700 rounded-2xl font-black text-lg">
                                + Rp <?= number_format($l->nominal, 0, ',', '.') ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <footer class="mt-10 text-center text-slate-400 text-xs font-medium">
            &copy; 2026 PettyCash Pro System • Automated Financial Auditing
        </footer>
    </main>

</body>
</html>