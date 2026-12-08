<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->string('badge_text', 24)->nullable()->after('title');
        });

        // A motorcycle may belong to one promotion only. Keep the newest link
        // for any motorcycle that is currently attached to more than one.
        $duplicates = DB::table('promotion_motorcycle')
            ->select('motorcycle_id', DB::raw('MAX(id) as keep_id'))
            ->groupBy('motorcycle_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $row) {
            DB::table('promotion_motorcycle')
                ->where('motorcycle_id', $row->motorcycle_id)
                ->where('id', '!=', $row->keep_id)
                ->delete();
        }

        Schema::table('promotion_motorcycle', function (Blueprint $table) {
            $table->unique('motorcycle_id', 'promotion_motorcycle_motorcycle_unique');
        });
    }

    public function down(): void
    {
        Schema::table('promotion_motorcycle', function (Blueprint $table) {
            $table->dropUnique('promotion_motorcycle_motorcycle_unique');
        });

        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn('badge_text');
        });
    }
};
