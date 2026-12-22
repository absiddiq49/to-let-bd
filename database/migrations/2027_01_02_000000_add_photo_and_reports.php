<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('listings', fn (Blueprint $t) => $t->string('photo')->nullable());
        Schema::create('reports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unique(['listing_id', 'user_id']);
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('reports');
        Schema::table('listings',fn(Blueprint $t)=>$t->dropColumn('photo'));
    }
};
