<?php

use App\Models\SeragamItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seragam_items', function (Blueprint $table) {
            $table->string('pilihan_ukuran')->nullable()->default(SeragamItem::DEFAULT_UKURAN)->change();
        });

        DB::table('seragam_items')
            ->where('punya_ukuran', true)
            ->where(function ($query) {
                $query->where('pilihan_ukuran', 'S,M,L,XL,XXL,XXXL')
                    ->orWhereNull('pilihan_ukuran')
                    ->orWhere('pilihan_ukuran', '');
            })
            ->update(['pilihan_ukuran' => SeragamItem::DEFAULT_UKURAN]);
    }

    public function down(): void
    {
        Schema::table('seragam_items', function (Blueprint $table) {
            $table->string('pilihan_ukuran')->nullable()->default('S,M,L,XL,XXL,XXXL')->change();
        });

        DB::table('seragam_items')
            ->where('punya_ukuran', true)
            ->where('pilihan_ukuran', SeragamItem::DEFAULT_UKURAN)
            ->update(['pilihan_ukuran' => 'S,M,L,XL,XXL,XXXL']);
    }
};

