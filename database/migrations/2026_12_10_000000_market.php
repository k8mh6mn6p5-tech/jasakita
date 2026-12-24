<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->string('slug')->unique();
            $t->string('description');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('skills', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained();
            $t->string('name');
            $t->unique(['category_id', 'name']);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('worker_profiles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained();
            $t->text('bio');
            $t->text('experience')->nullable();
            $t->string('service_area')->index();
            $t->unsignedBigInteger('estimated_rate');
            $t->string('rate_unit');
            $t->boolean('available');
            $t->json('portfolio')->nullable();
            $t->timestamps();
        });
        Schema::create('worker_skills', function (Blueprint $t) {
            $t->id();
            $t->foreignId('worker_profile_id')->constrained()->cascadeOnDelete();
            $t->foreignId('skill_id')->constrained();
            $t->unique(['worker_profile_id', 'skill_id']);
        });
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('customer_id')->constrained('users');
            $t->foreignId('worker_id')->constrained('users');
            $t->foreignId('skill_id')->constrained();
            $t->string('service_area');
            $t->string('skill_name');
            $t->dateTime('scheduled_at');
            $t->text('address');
            $t->text('description');
            $t->unsignedBigInteger('estimated_amount');
            $t->string('rate_unit');
            $t->enum('status', ['PENDING', 'ACCEPTED', 'REJECTED', 'CANCELLED', 'COMPLETED'])->default('PENDING')->index();
            $t->text('reason')->nullable();
            $t->dateTime('completed_at')->nullable();
            $t->timestamps();
            $t->index(['worker_id', 'scheduled_at', 'status']);
        });
        Schema::create('booking_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('booking_id')->constrained();
            $t->foreignId('user_id')->constrained();
            $t->string('status');
            $t->timestamp('created_at');
        });
        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('booking_id')->unique()->constrained();
            $t->foreignId('customer_id')->constrained('users');
            $t->foreignId('worker_id')->constrained('users');
            $t->enum('rating', ['1', '2', '3', '4', '5']);
            $t->text('comment');
            $t->boolean('is_visible')->default(true);
            $t->string('moderation_note')->nullable();
            $t->softDeletes();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['reviews', 'booking_events', 'bookings', 'worker_skills', 'worker_profiles', 'skills', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
