<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Manager | PettyCash Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex">
    <div class="w-72 h-screen bg-[#001D3D] text-white p-8 sticky top-0 flex flex-col shadow-2xl">
        <div class="mb-10">
            <h1 class="text-2xl font-extrabold tracking-tighter text-blue-400">
                PettyCash<span class="text-white">Pro</span>
            </h1>
            <div class="mt-2 py-1 px-3 bg-white/5 rounded-lg border border-white/10 inline-block">
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Role: Manager</p>
            </div>
        </div>
        
        <nav class="space-y-3 flex-1">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mb-4">Menu Utama</p>
            
            <a href="#" 
               class="flex items-center space-x-3 bg-blue-600 text-white p-3 rounded-2xl shadow-lg shadow-blue-900/40 font-bold transition-all transform hover:scale-[1.02]">
                <div class="p-2 rounded-lg bg-white/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
                <span class="text-sm">Dashboard</span>
            </a>
        </nav>

        <div class="pt-6 border-t border-white/10">
            <a href="<?= base_url('auth/logout') ?>" class="flex items-center justify-center space-x-2 bg-rose-500/10 text-rose-400 py-3 rounded-2xl hover:bg-rose-500 hover:text-white transition-all">
                <span class="font-bold text-xs uppercase tracking-widest">Logout System</span>
            </a>
        </div>
    </div>

    <main class="flex-1 p-8">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-slate-800">Financial Overview</h2>
            <p class="text-slate-500">Selamat datang, <?= $this->session->userdata('nama') ?></p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                    <h3 class="font-bold text-slate-700 mb-4 text-lg">Recent Transactions</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="text-slate-400 border-b border-slate-100 uppercase tracking-tighter text-xs">
                                    <th class="py-3 px-2">ID</th>
                                    <th class="py-3 px-2">Keterangan</th>
                                    <th class="py-3 px-2">Nominal</th>
                                    <th class="py-3 px-2 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($pengajuan as $p): ?>
                                <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                                    <td class="py-4 px-2 font-medium text-slate-700"><?= $p->id_transaksi ?></td>
                                    <td class="py-4 px-2 text-slate-500"><?= $p->keterangan ?></td>
                                    <td class="py-4 px-2 font-bold text-slate-700">Rp <?= number_format($p->nominal_pengajuan, 0, ',', '.') ?></td>
                                    <td class="py-4 px-2 text-center">
                                        <?php if($p->status == 'proposed'): ?>
                                            <span class="bg-amber-100 text-amber-600 px-3 py-1 rounded-full text-[10px] font-bold uppercase">Pending</span>
                                        <?php elseif($p->status == 'approved'): ?>
                                            <span class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-bold uppercase">Approved</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
    <h3 class="font-bold text-slate-700 mb-6 uppercase tracking-widest text-xs">New Request</h3>
    <form action="<?= site_url('manager/submit_request') ?>" method="POST" class="space-y-5">
        <div>
            <label class="text-[10px] font-black text-slate-400 uppercase">Tanggal Penggunaan</label>
            <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>" 
                   class="w-full border-b border-slate-200 py-2 outline-none focus:border-blue-600 text-sm font-bold">
        </div>
        <div>
            <label class="text-[10px] font-black text-slate-400 uppercase">Keperluan</label>
            <input type="text" name="keterangan" required 
                   class="w-full border-b border-slate-200 py-2 outline-none focus:border-blue-600 text-sm" placeholder="Sewa Mobil/ATK..">
        </div>
        <div>
            <label class="text-[10px] font-black text-slate-400 uppercase">Nominal (Rp)</label>
            <input type="number" name="nominal" required 
                   class="w-full border-b border-slate-200 py-2 outline-none focus:border-blue-600 text-lg font-black text-blue-900" placeholder="0">
        </div>
        <button type="submit" class="w-full bg-[#001D3D] text-white py-4 rounded-xl font-bold hover:bg-black transition shadow-lg shadow-blue-900/20">
            KIRIM PENGAJUAN
        </button>
    </form>
</div>
        </div>
    </main>
</body>
</html>