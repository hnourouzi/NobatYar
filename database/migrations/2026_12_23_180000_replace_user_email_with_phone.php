<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'email')) {
            return;
        }

        if (! Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('phone')->nullable();
            });
        }

        $users = DB::table('users')->orderBy('id')->get();

        foreach ($users as $index => $user) {
            DB::table('users')->where('id', $user->id)->update([
                'phone' => '09'.str_pad((string) ($index + 1), 9, '0', STR_PAD_LEFT),
            ]);
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique('users_email_unique');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['email', 'email_verified_at']);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->unique('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('users') || Schema::hasColumn('users', 'email')) {
            return;
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['phone']);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->string('email')->nullable();
            $table->timestamp('email_verified_at')->nullable();
        });

        $users = DB::table('users')->orderBy('id')->get();

        foreach ($users as $user) {
            DB::table('users')->where('id', $user->id)->update([
                'email' => 'user'.$user->id.'@example.com',
            ]);
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->unique('email');
            $table->dropColumn('phone');
        });
    }
};
