<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0999_party', function (Blueprint $table) {
            $table->id();
            $table->string('account_name');
            $table->string('phone_no');
            $table->decimal('open_balance', 12, 2)->default(0);
            $table->date('since_on')->nullable();
            $table->string('priority_band');
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0999_party');
    }
};
