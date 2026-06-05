<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('doctors', 'password')) {
            Schema::table('doctors', function (Blueprint $table): void {
                $table->string('password')->after('consultation_fee');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('doctors', 'password')) {
            Schema::table('doctors', function (Blueprint $table): void {
                $table->dropColumn('password');
            });
        }
    }
};
