<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('guest_reviews') && !Schema::hasColumn('guest_reviews', 'rating')) {
            Schema::table('guest_reviews', function (Blueprint $table) {
                $table->unsignedTinyInteger('rating')->default(5)->after('body');
                $table->index(['rating', 'created_at', 'id']);
            });

            if (Schema::hasColumn('guest_reviews', 'sentiment')) {
                DB::table('guest_reviews')
                    ->where('sentiment', 'negative')
                    ->update(['rating' => 2]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('guest_reviews') && Schema::hasColumn('guest_reviews', 'rating')) {
            Schema::table('guest_reviews', function (Blueprint $table) {
                $table->dropIndex(['rating', 'created_at', 'id']);
                $table->dropColumn('rating');
            });
        }
    }
};
