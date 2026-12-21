<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (! Schema::hasColumn('products', 'quantity')) {
                    $table->unsignedInteger('quantity')->default(10)->after('price');
                }
                if (! Schema::hasColumn('products', 'sale_price')) {
                    $table->decimal('sale_price', 15, 2)->nullable()->after('price');
                }
                if (! Schema::hasColumn('products', 'thumbnail')) {
                    $table->string('thumbnail', 255)->nullable()->after('slug');
                }
            });
        }

        if (Schema::hasTable('carts')) {
            Schema::table('carts', function (Blueprint $table) {
                if (Schema::hasColumn('carts', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->nullable()->change();
                }
                if (! Schema::hasColumn('carts', 'member_id')) {
                    $table->unsignedBigInteger('member_id')->nullable()->index()->after('id');
                }
                if (! Schema::hasColumn('carts', 'session_id')) {
                    $table->string('session_id', 100)->nullable()->index()->after('member_id');
                }
            });
        }

        if (Schema::hasTable('cart_items')) {
            Schema::table('cart_items', function (Blueprint $table) {
                if (Schema::hasColumn('cart_items', 'variant_id')) {
                    $table->unsignedBigInteger('variant_id')->nullable()->change();
                }
                if (! Schema::hasColumn('cart_items', 'product_id')) {
                    $table->unsignedBigInteger('product_id')->nullable()->index()->after('cart_id');
                }
                if (! Schema::hasColumn('cart_items', 'price')) {
                    $table->decimal('price', 15, 2)->default(0)->after('quantity');
                }
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (! Schema::hasColumn('orders', 'member_id')) {
                    $table->unsignedBigInteger('member_id')->nullable()->index()->after('order_code');
                }
                if (! Schema::hasColumn('orders', 'receiver_name')) {
                    $table->string('receiver_name', 150)->nullable()->after('member_id');
                }
                if (! Schema::hasColumn('orders', 'receiver_phone')) {
                    $table->string('receiver_phone', 20)->nullable()->after('receiver_name');
                }
                if (! Schema::hasColumn('orders', 'receiver_email')) {
                    $table->string('receiver_email', 191)->nullable()->after('receiver_phone');
                }
                if (! Schema::hasColumn('orders', 'receiver_address')) {
                    $table->string('receiver_address', 500)->nullable()->after('receiver_email');
                }
                if (! Schema::hasColumn('orders', 'promotion_id')) {
                    $table->unsignedBigInteger('promotion_id')->nullable()->after('subtotal');
                }
                if (! Schema::hasColumn('orders', 'discount')) {
                    $table->decimal('discount', 15, 2)->default(0)->after('promotion_id');
                }
                if (! Schema::hasColumn('orders', 'total')) {
                    $table->decimal('total', 15, 2)->default(0)->after('shipping_fee');
                }
                if (! Schema::hasColumn('orders', 'status')) {
                    $table->tinyInteger('status')->default(0)->after('payment_status');
                }
            });
        }

        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $table) {
                if (Schema::hasColumn('order_items', 'variant_id')) {
                    $table->unsignedBigInteger('variant_id')->nullable()->change();
                }
                if (! Schema::hasColumn('order_items', 'product_id')) {
                    $table->unsignedBigInteger('product_id')->nullable()->index()->after('order_id');
                }
                if (! Schema::hasColumn('order_items', 'product_name')) {
                    $table->string('product_name', 255)->nullable()->after('product_id');
                }
                if (! Schema::hasColumn('order_items', 'price')) {
                    $table->decimal('price', 15, 2)->default(0)->after('product_name');
                }
                if (! Schema::hasColumn('order_items', 'subtotal')) {
                    $table->decimal('subtotal', 15, 2)->default(0)->after('quantity');
                }
            });
        }

        if (! Schema::hasTable('order_status_history')) {
            Schema::create('order_status_history', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id')->index();
                $table->tinyInteger('status');
                $table->text('note')->nullable();
                $table->unsignedBigInteger('changed_by')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (Schema::hasTable('promotions')) {
            Schema::table('promotions', function (Blueprint $table) {
                if (! Schema::hasColumn('promotions', 'name')) {
                    $table->string('name', 150)->nullable()->after('code');
                }
                if (! Schema::hasColumn('promotions', 'min_order_value')) {
                    $table->decimal('min_order_value', 15, 2)->default(0)->after('discount_value');
                }
                if (! Schema::hasColumn('promotions', 'max_discount')) {
                    $table->decimal('max_discount', 15, 2)->nullable()->after('min_order_value');
                }
                if (! Schema::hasColumn('promotions', 'quantity')) {
                    $table->unsignedInteger('quantity')->nullable()->after('max_discount');
                }
                if (! Schema::hasColumn('promotions', 'used_count')) {
                    $table->unsignedInteger('used_count')->default(0)->after('quantity');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_history');
    }
};
