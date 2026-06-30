<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table("cash_flow_transactions", function (Blueprint $table) {
            $table->dropForeign(["category_id"]);
            $table->dropColumn("category_id");
        });
        Schema::dropIfExists("cash_flow_categories");
    }

    public function down(): void
    {
        Schema::create("cash_flow_categories", function (Blueprint $table) {
            $table->id();
            $table->string("name", 100);
            $table->enum("type", ["income", "expense"]);
            $table->text("description")->nullable();
            $table->boolean("is_active")->default(true);
            $table->timestamps();
        });
        Schema::table("cash_flow_transactions", function (Blueprint $table) {
            $table->foreignId("category_id")->nullable()->constrained("cash_flow_categories")->nullOnDelete();
        });
    }
};