<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->string('phone')->nullable()->after('email');

            $table->unsignedSmallInteger('rating')->default(0)->after('city_id');

            $table->foreignId('city_id')->nullable()->after('phone')
                ->constrained('cities')->nullOnDelete();

            // пароль на хэш пароль
            $table->string('password_hash')->after('phone');

            // лишние поля чистим
            $table->dropColumn([
                'email_verified_at',
                'remember_token',
                'password',
                'updated_at',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->string('password');

            $table->timestamp('updated_at')->nullable();

            // удалить добавленные нами поля
            $table->dropForeign(['city_id']);
            $table->dropColumn([
                'city_id',
                'phone',
                'rating',
                'password_hash',
            ]);
        });
    }
};
