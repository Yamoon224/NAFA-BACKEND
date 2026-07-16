<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('notifications_email_actives')->default(true)->after('actif');
            $table->boolean('notifications_sms_actives')->default(false)->after('notifications_email_actives');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['notifications_email_actives', 'notifications_sms_actives']);
        });
    }
};
