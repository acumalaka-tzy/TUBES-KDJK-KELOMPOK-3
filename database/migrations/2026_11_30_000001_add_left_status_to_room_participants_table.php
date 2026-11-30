<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('room_participants', function (Blueprint $table) {
            $table->boolean('has_left')->default(false)->after('is_kicked')->index();
            $table->timestamp('left_at')->nullable()->after('has_left');
        });
    }

    public function down(): void
    {
        Schema::table('room_participants', function (Blueprint $table) {
            $table->dropColumn(['has_left', 'left_at']);
        });
    }
};
