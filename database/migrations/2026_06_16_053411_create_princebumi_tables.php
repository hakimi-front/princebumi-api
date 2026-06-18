<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Users
        |--------------------------------------------------------------------------
        */
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'vendor', 'customer'])
                ->default('customer');
            $table->rememberToken();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Categories
        |--------------------------------------------------------------------------
        */
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('emoji')->nullable();
            $table->string('slug')->unique();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Promos
        |--------------------------------------------------------------------------
        */
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('emoji')->nullable();
            $table->text('description')->nullable();
            $table->string('season');
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Vendors
        |--------------------------------------------------------------------------
        */
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('slug')->unique();
            $table->string('name');
            $table->longText('description')->nullable();

            $table->string('state');
            $table->string('city');
            $table->text('address');

            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('instagram')->nullable();

            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();

            $table->string('price_range')->nullable();

            $table->enum('plan', [
                'free',
                'featured',
                'premium'
            ])->default('free');

            $table->timestamp('featured_until')->nullable();

            $table->timestamps();

            $table->index('state');
            $table->index('city');
            $table->index('plan');
        });

        /*
        |--------------------------------------------------------------------------
        | Vendor Images
        |--------------------------------------------------------------------------
        */
        Schema::create('vendor_images', function (Blueprint $table) {
            $table->id();

            $table->foreignId('vendor_id')
                ->constrained('vendors')
                ->cascadeOnDelete();

            $table->string('url');
            $table->boolean('is_cover')->default(false);

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Category Vendor Pivot
        |--------------------------------------------------------------------------
        */
        Schema::create('category_vendor', function (Blueprint $table) {

            $table->foreignId('vendor_id')
                ->constrained('vendors')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->primary([
                'vendor_id',
                'category_id'
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | Coupons
        |--------------------------------------------------------------------------
        */
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();

            $table->foreignId('vendor_id')
                ->constrained('vendors')
                ->cascadeOnDelete();

            $table->string('code')->unique();
            $table->string('title');
            $table->string('discount');
            $table->string('promo_type');

            $table->timestamp('expires_at');

            $table->timestamps();

            $table->index('promo_type');
        });

        /*
        |--------------------------------------------------------------------------
        | Reviews
        |--------------------------------------------------------------------------
        */
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('vendor_id')
                ->constrained('vendors')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('rating');

            $table->text('comment')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('category_vendor');
        Schema::dropIfExists('vendor_images');
        Schema::dropIfExists('vendors');
        Schema::dropIfExists('promos');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('users');
    }
};