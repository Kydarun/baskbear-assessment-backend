<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Outlet;
use App\Models\User;
use App\Models\Voucher;
use App\Models\Discount;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->index();
            $table->foreignIdFor(User::class)->constrained();
            $table->foreignIdFor(Outlet::class)->constrained();
            $table->foreignIdFor(Voucher::class)->nullable()->constrained();
            $table->foreignIdFor(Discount::class)->nullable()->constrained();
            $table->enum('order_type', ['delivery', 'pickup', 'dine_in'])->default('delivery');
            $table->foreignId('delivery_address_id')->nullable()->constrained('user_addresses')->nullOnDelete();
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->string('currency_code', 3)->default('MYR');
            $table->decimal('total_amount', 10, 2);
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'preparing', 'ready', 'out_for_delivery', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
