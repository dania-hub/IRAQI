<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartItemsTable extends Migration
{
    public function up()
    {
        Schema::create('cart_items', function (Blueprint $table) {
            // مفتاح أساسي باسم item_id
            $table->id();

            // مفاتيح خارجية
            $table->foreignId('cart_id')
                  ->constrained('carts')
                  ->cascadeOnDelete();

            $table->foreignId('meal_id')
                  ->constrained('meals')
                  ->cascadeOnDelete();

            // الكمية
            $table->unsignedSmallInteger('quantity')->default(1);

            // خصائص/متغيرات الوجبة (مثلاً الحجم/الإضافات)
            $table->json('variant_attributes')->nullable();

            $table->timestamps();

            // فهارس لتحسين الأداء في الاستعلامات الشائعة
            $table->index(['cart_id', 'meal_id']);

            // منع تكرار نفس العنصر (نفس الوجبة + نفس المتغيرات) داخل نفس السلة
            // ملاحظة: MySQL قبل 8 لا يسمح بـ unique على JSON؛ لذلك نحول JSON إلى نص للفهرسة عبر generated column إذا احتجت.
            // لو أنت على MySQL 8+ أو لا تريد uniqueness حالياً، يمكنك الإبقاء على السطر التالي مُعلّق:
            // $table->unique(['cart_id', 'meal_id', 'variant_attributes']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('cart_items');
    }
}
