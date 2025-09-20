<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Tạo bảng migrations
        Schema::create('migrations', function (Blueprint $table) {
            $table->id();
            $table->string('migration');
            $table->integer('batch');
            $table->timestamps();
        });

        // Danh sách tất cả migrations Laravel auth cần skip
        $skipMigrations = [
            // Laravel 11+
            '0001_01_01_000000_create_users_table',
            '0001_01_01_000001_create_personal_access_tokens_table',
            
            // Laravel cũ
            '2014_10_12_000000_create_users_table',
            '2014_10_12_100000_create_password_reset_tokens_table',
            '2019_08_19_000000_create_failed_jobs_table',
            '2019_12_14_000001_create_personal_access_tokens_table',
            
            // Sessions (nếu cần)
            '0001_01_01_000002_create_sessions_table',
        ];

        foreach ($skipMigrations as $migration) {
            DB::table('migrations')->insertOrIgnore([
                'migration' => $migration,
                'batch' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        echo "Skipped " . count($skipMigrations) . " auth migrations successfully!\n";
    }

    public function down()
    {
        Schema::dropIfExists('migrations');
    }
};