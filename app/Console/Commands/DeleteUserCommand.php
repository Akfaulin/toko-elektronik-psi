<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DeleteUserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:delete {name} {--force : Hapus tanpa konfirmasi}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hapus user berdasarkan nama';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        
        $user = User::where('name', $name)->first();
        
        if (!$user) {
            $this->error("User dengan nama '{$name}' tidak ditemukan.");
            return 1;
        }
        
        if ($this->option('force') || $this->confirm("Yakin ingin menghapus user '{$name}' (Email: {$user->email})?", true)) {
            DB::transaction(function () use ($user) {
                // Update foreign key di tabel terkait menjadi null
                DB::table('penjualan')
                    ->where('pengguna_id', $user->id)
                    ->update(['pengguna_id' => null]);
                
                DB::table('barang_masuk')
                    ->where('pengguna_id', $user->id)
                    ->update(['pengguna_id' => null]);
                
                // Hapus user
                $user->delete();
            });
            
            $this->info("User '{$name}' berhasil dihapus.");
            return 0;
        }
        
        $this->info("Penghapusan dibatalkan.");
        return 0;
    }
}
