<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('listings',function(Blueprint $t){
            $t->string('title',120)->nullable();
            $t->text('description')->nullable();
            $t->string('features',250)->nullable();
            $t->date('available_from')->nullable();
            $t->unsignedInteger('service_charge')->nullable();
            $t->unsignedTinyInteger('bedrooms')->nullable();
            $t->unsignedTinyInteger('bathrooms')->nullable();
            $t->unsignedInteger('size_sqft')->nullable();
            $t->string('moderation_note',500)->nullable();
        });
        Schema::table('reports',function(Blueprint $t){
            $t->string('reason',60)->default('other');
            $t->string('details',500)->nullable();
            $t->timestamp('resolved_at')->nullable()->index();
        });
        Schema::create('favorites',function(Blueprint $t){
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $t->timestamps();
            $t->primary(['user_id','listing_id']);
        });
        Schema::create('moderation_logs',function(Blueprint $t){
            $t->id();
            $t->foreignId('listing_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('action',30);
            $t->string('note',500)->nullable();
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('moderation_logs');
        Schema::dropIfExists('favorites');
        Schema::table('reports',fn(Blueprint $t)=>$t->dropColumn(['reason','details','resolved_at']));
        Schema::table('listings',fn(Blueprint $t)=>$t->dropColumn(['title','description','features','available_from','service_charge','bedrooms','bathrooms','size_sqft','moderation_note']));
    }
};
