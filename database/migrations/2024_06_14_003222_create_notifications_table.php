<?php

use App\Models\Notification;
use App\Models\User;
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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('staff')->default(0);
            $table->boolean('guardian')->default(0);
            $table->boolean('caterer')->default(0);
            $table->boolean('student')->default(0);
        });

        Schema::create('user_notifications', function (Blueprint $table) {
            $table->foreignIdFor(User::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(Notification::class)->constrained()->onDelete('cascade');

            $table->primary(['user_id', 'notification_id'], 'user_notifications_primary');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
