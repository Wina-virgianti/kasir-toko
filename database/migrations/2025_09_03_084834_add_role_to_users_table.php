<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // kalau mau enum:
            $table->enum('role', ['admin', 'petugas', 'kasir'])->after('username');
            
            // atau kalau lebih fleksibel, bisa VARCHAR:
            // $table->string('role', 50)->after('username');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
