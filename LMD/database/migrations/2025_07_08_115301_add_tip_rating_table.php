<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
    {
        Schema::table('deliveryboysrating', function (Blueprint $table) {
            $table->unsignedBigInteger('tip')->nullable()->after('rating_date');
        });
    }
    public function down(): void
    {
        Schema::table('deliveryboysrating', function (Blueprint $table) {
            $table->dropColumn('tip');
        });
    }
};
