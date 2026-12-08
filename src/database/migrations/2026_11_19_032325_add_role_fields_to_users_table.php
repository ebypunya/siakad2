<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nim_nip', 30)->unique()->nullable()->after('email');
            $table->string('role', 25)->default('mahasiswa')->after('nim_nip');
            $table->foreignId('fakultas_id')->nullable()->after('role')->constrained('fakultas')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['fakultas_id']);
            $table->dropColumn(['nim_nip', 'role', 'fakultas_id']);
        });
    }
};
