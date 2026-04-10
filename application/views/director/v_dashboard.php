<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Direktur | PettyCash Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex">
    <div class="w-72 h-screen bg-[#001D3D] text-white p-8 sticky top-0 flex flex-col shadow-2xl">
        <div class="mb-10">
            <h1 class="text-2xl font-extrabold tracking-tighter text-blue-400">
                PettyCash<span class="text-white">Pro</span>
            </h1>
            <div class="mt-2 py-1 px-3 bg-white/5 rounded-lg border border-white/10 inline-block">
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Role: Direktur</p>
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
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-slate-800">Dashboard Direktur</h2>
            <span class="text-slate-500">Halo, <?= $this->session->userdata('nama') ?></span>
        </div>

        <div class="bg-[#001D3D] text-white p-8 rounded-2xl shadow-lg mb-8 relative overflow-hidden">
            <p class="text-slate-400 text-sm uppercase tracking-wider">Total Modal Tersedia</p>
            <h3 class="text-4xl font-bold mt-2">Rp <?= number_format($saldo->total_modal, 0, ',', '.') ?></h3>
            <div class="absolute right-8 top-1/2 -translate-y-1/2 opacity-10">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h4 class="font-bold text-slate-700 mb-4">Form Top-Up Modal</h4>
                <form action="<?= site_url('director/top_up') ?>" method="POST" class="space-y-4">
                    <div>
                        <label class="text-xs font-bold text-slate-400 uppercase">Tanggal Masuk</label>
                        <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>" 
                            class="w-full border-b-2 border-slate-100 py-2 focus:border-blue-600 outline-none text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-400 uppercase">Nominal (Rp)</label>
                        <input type="number" name="nominal" required 
                            class="w-full border-b-2 border-slate-100 py-2 focus:border-blue-600 outline-none text-sm" placeholder="0">
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 transition">
                        Proses Top-Up
                    </button>
                </form>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h4 class="font-bold text-slate-700 mb-4">Status Alokasi</h4>
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between"><span>Operational</span> <span class="font-bold">80%</span></div>
                    <div class="w-full bg-slate-100 h-2 rounded-full"><div class="bg-blue-500 h-2 rounded-full" style="width: 80%"></div></div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>