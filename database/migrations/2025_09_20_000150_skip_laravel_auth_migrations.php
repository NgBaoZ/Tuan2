<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Mark Laravel auth migrations as already run
        Schema::create('migrations', function ($table) {
            $table->id();
            $table->string('migration');
            $table->integer('batch');
        });

        // Insert fake records to skip these migrations
        DB::table('migrations')->insert([
            ['migration' => '2014_10_12_000000_create_users_table', 'batch' => 1],
            ['migration' => '2014_10_12_100000_create_password_reset_tokens_table', 'batch' => 1],
            ['migration' => '2019_08_19_000000_create_failed_jobs_table', 'batch' => 1],
            ['migration' => '2019_12_14_000001_create_personal_access_tokens_table', 'batch' => 1],
            ['migration' => '0001_01_01_000000_create_sessions_table', 'batch' => 1],  // Nếu cần
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('migrations');
    }
};