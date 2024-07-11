<?php

use App\Models\Family;
use App\Models\Staff;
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
        Schema::create('families', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->boolean('blocked_from_ordering')->default(0);
            $table->timestamps();
        });

        Schema::table('guardians', function (Blueprint $table) {
            $table->foreignIdFor(Family::class)->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('students', function (Blueprint $table) {
            $table->foreignIdFor(Family::class)->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('staff', function (Blueprint $table) {
            $table->foreignIdFor(Family::class)->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignIdFor(Family::class)->nullable()->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('families');
    }
};
