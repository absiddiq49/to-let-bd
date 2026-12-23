<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $t) {
            $t->string('owner_type', 20)->default('owner')->index();
            $t->string('tenant_preference', 30)->nullable()->index();
            $t->string('gas_type', 20)->nullable();
            $t->string('floor_level', 30)->nullable();
            $t->unsignedTinyInteger('advance_months')->nullable();
            $t->unsignedInteger('water_bill')->nullable();
            $t->string('electricity_type', 20)->nullable();
            $t->string('whatsapp', 15)->nullable();
            $t->json('amenities')->nullable();
            $t->boolean('is_verified')->default(false)->index();
            $t->boolean('is_featured')->default(false)->index();
            $t->unsignedInteger('views_count')->default(0);
        });

        Schema::create('visits', function (Blueprint $t) {
            $t->id();
            $t->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('preferred_date');
            $t->string('preferred_time', 40);
            $t->string('message', 400)->nullable();
            $t->string('status', 20)->default('pending')->index();
            $t->string('owner_note', 300)->nullable();
            $t->timestamps();
        });

        Schema::create('wanted_posts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('title', 120);
            $t->string('district', 40)->index();
            $t->string('area', 100);
            $t->string('type', 30)->index();
            $t->string('tenant_preference', 30)->nullable();
            $t->unsignedInteger('max_budget')->index();
            $t->unsignedTinyInteger('bedrooms')->nullable();
            $t->date('move_in_date')->nullable();
            $t->string('details', 1000)->nullable();
            $t->string('status', 15)->default('active')->index();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wanted_posts');
        Schema::dropIfExists('visits');
        Schema::table('listings', function (Blueprint $t) {
            $t->dropColumn([
                'owner_type',
                'tenant_preference',
                'gas_type',
                'floor_level',
                'advance_months',
                'water_bill',
                'electricity_type',
                'whatsapp',
                'amenities',
                'is_verified',
                'is_featured',
                'views_count',
            ]);
        });
    }
};
