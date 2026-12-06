<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $prefix = config('wp.table_prefix', 'wp_');

        Schema::create($prefix.'users', function (Blueprint $table): void {
            $table->bigIncrements('ID');
            $table->string('user_login', 60)->unique()->index();
            $table->string('user_pass', 255);
            $table->string('user_nicename', 50)->default('')->index();
            $table->string('user_email', 100)->unique()->index();
            $table->string('user_url', 100)->default('');
            $table->dateTime('user_registered')->useCurrent();
            $table->string('user_activation_key', 255)->default('');
            $table->integer('user_status')->default(0);
            $table->string('display_name', 250)->default('');
            $table->rememberToken();
        });

        Schema::create($prefix.'usermeta', function (Blueprint $table) use ($prefix): void {
            $table->bigIncrements('umeta_id');
            $table->unsignedBigInteger('user_id')->index();
            $table->string('meta_key', 255)->nullable()->index();
            $table->longText('meta_value')->nullable();

            $table->foreign('user_id')
                ->references('ID')
                ->on($prefix.'users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        $prefix = config('wp.table_prefix', 'wp_');
        Schema::dropIfExists($prefix.'usermeta');
        Schema::dropIfExists($prefix.'users');
    }
};
