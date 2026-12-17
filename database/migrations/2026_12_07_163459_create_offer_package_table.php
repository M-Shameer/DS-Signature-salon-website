
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offer_package', function (Blueprint $table) {
            $table->foreignId('offer_id')
                ->constrained('offers')
                ->cascadeOnDelete();

            $table->foreignId('package_id')
                ->constrained('packages')
                ->restrictOnDelete();

            $table->primary(['offer_id', 'package_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_package');
    }
};
