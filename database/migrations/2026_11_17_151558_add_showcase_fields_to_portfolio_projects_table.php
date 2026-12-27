<?php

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
        Schema::table('portfolio_projects', function (Blueprint $table) {
            $table->string('live_url', 2048)->nullable();
            $table->json('gallery_images')->nullable();
            $table->string('project_status', 32)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('display_order')->default(0);
            $table->index(
                ['is_published', 'is_featured', 'display_order', 'published_at'],
                'portfolio_showcase_order_index',
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            $table->dropIndex('portfolio_showcase_order_index');
            $table->dropColumn([
                'live_url',
                'gallery_images',
                'project_status',
                'is_featured',
                'display_order',
            ]);
        });
    }
};
