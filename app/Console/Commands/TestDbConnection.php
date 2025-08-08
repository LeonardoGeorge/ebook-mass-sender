<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TestDbConnection extends Command
{
    protected $signature = 'db:test';
    protected $description = 'Testar conexão com o banco de dados';

    public function handle()
    {
        try {
            DB::connection()->getPdo();
            $this->info('✅ Conexão com o PostgreSQL estabelecida com sucesso!');
            $this->line('📊 Database: ' . config('database.connections.pgsql.database'));
            $this->line('🔍 PostgreSQL version: ' . DB::select('SELECT version()')[0]->version);

            $tables = DB::select("SELECT table_name FROM information_schema.tables WHERE table_schema = 'public'");
            $this->line('🗂 Tables:');
            foreach ($tables as $table) {
                $this->line('- ' . $table->table_name);
            }

            return 0;
        } catch (\Exception $e) {
            $this->error('❌ Falha na conexão com o PostgreSQL: ' . $e->getMessage());
            return 1;
        }
    }
}