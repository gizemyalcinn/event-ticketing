<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Demo venues whose invented names came too close to real places. */
    private const RENAMED = [
        'Sahne Kadıköy' => 'Mavi Kapı Sahne',
        'Kültürpark Açıkhava' => 'Yakamoz Açıkhava',
    ];

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // When this person agreed to the terms and said they are 18; null for older accounts.
            $table->timestamp('terms_accepted_at')->nullable();
        });

        foreach (self::RENAMED as $old => $new) {
            DB::table('venues')->where('name', $old)->update(['name' => $new]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('terms_accepted_at');
        });
    }
};
