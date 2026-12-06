<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $prefix = config('wp.table_prefix', 'wp_');

        Schema::create($prefix.'options', function (Blueprint $table): void {
            $table->bigIncrements('option_id');
            $table->string('option_name', 191)->unique()->index();
            $table->longText('option_value')->nullable();
            $table->string('autoload', 20)->default('yes')->index();
        });
    }

    public function down(): void
    {
        $prefix = config('wp.table_prefix', 'wp_');
        Schema::dropIfExists($prefix.'options');
    }
};
