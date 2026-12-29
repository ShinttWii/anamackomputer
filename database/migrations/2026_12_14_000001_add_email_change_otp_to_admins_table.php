<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            if (!Schema::hasColumn('admins', 'email_change_otp')) {
                $table->string('email_change_otp', 6)->nullable()->after('email_verify_expires_at');
            }
            if (!Schema::hasColumn('admins', 'email_change_otp_expires_at')) {
                $table->timestamp('email_change_otp_expires_at')->nullable()->after('email_change_otp');
            }
        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['email_change_otp', 'email_change_otp_expires_at']);
        });
    }
};
