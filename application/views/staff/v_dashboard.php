<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Reporting | PettyCash Pro</title>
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
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Role: Staff</p>
            </div>
        </div>
        
        <nav class="space-y-3 flex-1">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mb-4">Reporting Menu</p>
            
            <a href="#" 
               class="flex items-center space-x-3 bg-blue-600 text-white p-3 rounded-2xl shadow-lg shadow-blue-900/40 font-bold transition-all transform hover:scale-[1.02]">
                <div class="p-2 rounded-lg bg-white/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="text-sm">Dana Cair</span>
            </a>
        </nav>

        <div class="pt-6 border-t border-white/10">
            <a href="<?= base_url('auth/logout') ?>" class="flex items-center justify-center space-x-2 bg-rose-500/10 text-rose-400 py-3 rounded-2xl hover:bg-rose-500 hover:text-white transition-all">
                <span class="font-bold text-xs uppercase tracking-widest">Logout System</span>
            </a>
        </div>
    </div>

    <main class="flex-1 p-10">
        <header class="mb-10">
            <h2 class="text-3xl font-black text-slate-900 tracking-tighter italic uppercase underline decoration-blue-500 decoration-4 underline-offset-8">Disbursement</h2>
            <p class="text-slate-500 text-sm mt-4 font-medium">Dana yang telah disetujui Admin. Silakan unggah bukti nota untuk menutup transaksi.</p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php if(empty($cair)): ?>
                <div class="col-span-2 py-20 bg-white rounded-[40px] border-2 border-dashed border-slate-200 text-center">
                    <p class="text-slate-400 font-bold italic">Belum ada dana cair untuk dilaporkan.</p>
                </div>
            <?php endif; ?>

            <?php foreach($cair as $c): ?>
            <div class="bg-white p-8 rounded-[40px] shadow-sm border border-slate-100 hover:shadow-xl transition-all group">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <span class="text-[10px] font-black bg-blue-100 text-blue-600 px-3 py-1 rounded-full uppercase italic"><?= $c->id_transaksi ?></span>
                        <h3 class="text-xl font-black text-slate-800 mt-2 uppercase tracking-tighter"><?= $c->keterangan ?></h3>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] text-slate-400 font-black uppercase">Approved Amount</p>
                        <p class="text-2xl font-black text-blue-900 italic">Rp <?= number_format($c->nominal_pengajuan, 0, ',', '.') ?></p>
                    </div>
                </div>

                <form action="<?= site_url('staff/upload_nota/'.$c->id_transaksi) ?>" method="POST" enctype="multipart/form-data" class="mt-6 pt-6 border-t border-slate-50">
                    <label class="block text-xs font-black text-slate-400 uppercase mb-3">Upload Bukti Nota (JPG/PNG)</label>
                    <div class="flex items-center space-x-3">
                        <input type="file" name="foto" required class="flex-1 text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                        <button type="submit" class="bg-[#001D3D] text-white px-6 py-2.5 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-black transition shadow-lg">Submit & Close</button>
                    </div>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>