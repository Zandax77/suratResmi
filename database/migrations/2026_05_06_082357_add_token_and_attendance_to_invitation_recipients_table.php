<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invitation_recipients', function (Blueprint $table) {
            $table->uuid('token')->unique()->after('letter_number')->nullable();
            $table->timestamp('attended_at')->nullable()->after('token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invitation_recipients', function (Blueprint $table) {
            $table->dropUnique(['token']);
            $table->dropColumn(['token', 'attended_at']);
        });
    }
};
