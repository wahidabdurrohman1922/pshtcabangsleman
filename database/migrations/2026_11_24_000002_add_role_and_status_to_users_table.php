
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')
                ->constrained('roles')
                ->restrictOnDelete();

            $table->string('username', 60)
                ->unique();

            $table->string('display_name', 150)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('photo_path')->nullable();

            $table->string('status', 20)
                ->default('pending')
                ->index();

            $table->unsignedSmallInteger('login_count')->default(0);
            $table->timestampTz('last_login_at')->nullable();
            $table->timestampTz('approved_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
            $table->dropUnique(['username']);

            $table->dropColumn([
                'username',
                'display_name',
                'phone',
                'photo_path',
                'status',
                'login_count',
                'last_login_at',
                'approved_at',
            ]);
        });
    }
};
