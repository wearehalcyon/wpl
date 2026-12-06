<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $prefix = config('wp.table_prefix', 'wp_');

        Schema::create($prefix.'posts', function (Blueprint $table): void {
            $table->bigIncrements('ID');
            $table->unsignedBigInteger('post_author')->default(0)->index();
            $table->dateTime('post_date');
            $table->dateTime('post_date_gmt');
            $table->longText('post_content');
            $table->text('post_title');
            $table->text('post_excerpt')->nullable();
            $table->string('post_status', 20)->default('draft')->index();
            $table->string('comment_status', 20)->default('open');
            $table->string('ping_status', 20)->default('open');
            $table->string('post_password', 255)->nullable();
            $table->string('post_name', 200)->default('')->index();
            $table->text('to_ping')->nullable();
            $table->text('pinged')->nullable();
            $table->dateTime('post_modified');
            $table->dateTime('post_modified_gmt');
            $table->longText('post_content_filtered')->nullable();
            $table->unsignedBigInteger('post_parent')->default(0)->index();
            $table->string('guid', 255)->default('');
            $table->integer('menu_order')->default(0);
            $table->string('post_type', 20)->default('post')->index();
            $table->string('post_mime_type', 100)->nullable();
            $table->bigInteger('comment_count')->default(0);

            $table->index(['post_type', 'post_status', 'post_date', 'ID'], 'type_status_date');
        });

        Schema::create($prefix.'postmeta', function (Blueprint $table) use ($prefix): void {
            $table->bigIncrements('meta_id');
            $table->unsignedBigInteger('post_id')->index();
            $table->string('meta_key', 255)->nullable()->index();
            $table->longText('meta_value')->nullable();

            $table->foreign('post_id')
                ->references('ID')
                ->on($prefix.'posts')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        $prefix = config('wp.table_prefix', 'wp_');
        Schema::dropIfExists($prefix.'postmeta');
        Schema::dropIfExists($prefix.'posts');
    }
};
