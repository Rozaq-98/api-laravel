<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'id_cabang')) {
                $table->unsignedBigInteger('id_cabang')
                    ->nullable()
                    ->after('role_id');

                $table->foreign('id_cabang')
                    ->references('id')
                    ->on('branches')
                    ->restrictOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'id_cabang')) {
                $table->dropForeign(['id_cabang']);
                $table->dropColumn('id_cabang');
            }
        });
    }
};
