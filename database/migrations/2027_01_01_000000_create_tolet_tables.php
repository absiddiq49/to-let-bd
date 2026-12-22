<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone', 11)->nullable()->unique();
            $t->string('role', 10)->default('user');
            $t->string('email')->nullable()->change();
            $t->string('password')->nullable()->change();
        });
        Schema::create('listings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('district', 40)->index();
            $t->string('type', 30)->index();
            $t->string('area', 100);
            $t->unsignedInteger('rent')->index();
            $t->string('status', 10)->default('pending')->index();
            $t->timestamp('expires_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void {
        // The users table remains compatible with existing installations.
        Schema::dropIfExists('listings');
        Schema::table('users', function (Blueprint $t) {
            $t->dropUnique(['phone']);
            $t->dropColumn(['phone','role']);
        });
    }
};
