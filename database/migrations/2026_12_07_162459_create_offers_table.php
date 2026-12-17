
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('banner_image')->nullable();

            $table->enum('discount_type', ['percent', 'fixed']);
            $table->decimal('discount_value', 10, 2);

            $table->enum('applies_to', [
                'all',
                'services',
                'packages'
            ])->default('all');

            $table->string('code')->nullable()->unique();
            $table->decimal('min_amount', 10, 2)->nullable();

            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);

            $table->dateTime('starts_at');
            $table->dateTime('ends_at');

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
