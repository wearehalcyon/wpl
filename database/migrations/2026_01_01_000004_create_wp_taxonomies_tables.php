<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $prefix = config('wp.table_prefix', 'wp_');

        Schema::create($prefix.'terms', function (Blueprint $table): void {
            $table->bigIncrements('term_id');
            $table->string('name', 200)->index();
            $table->string('slug', 200)->index();
            $table->bigInteger('term_group')->default(0);
        });

        Schema::create($prefix.'term_taxonomy', function (Blueprint $table) use ($prefix): void {
            $table->bigIncrements('term_taxonomy_id');
            $table->unsignedBigInteger('term_id');
            $table->string('taxonomy', 32)->index();
            $table->longText('description')->nullable();
            $table->unsignedBigInteger('parent')->default(0);
            $table->bigInteger('count')->default(0);

            $table->unique(['term_id', 'taxonomy'], 'term_id_taxonomy');
            $table->foreign('term_id')
                ->references('term_id')
                ->on($prefix.'terms')
                ->onDelete('cascade');
        });

        Schema::create($prefix.'term_relationships', function (Blueprint $table) use ($prefix): void {
            $table->unsignedBigInteger('object_id');
            $table->unsignedBigInteger('term_taxonomy_id')->index();
            $table->integer('term_order')->default(0);

            $table->primary(['object_id', 'term_taxonomy_id']);
            $table->foreign('term_taxonomy_id')
                ->references('term_taxonomy_id')
                ->on($prefix.'term_taxonomy')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        $prefix = config('wp.table_prefix', 'wp_');
        Schema::dropIfExists($prefix.'term_relationships');
        Schema::dropIfExists($prefix.'term_taxonomy');
        Schema::dropIfExists($prefix.'terms');
    }
};
