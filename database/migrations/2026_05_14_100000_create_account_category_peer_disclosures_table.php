<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('account_category_peer_disclosures');

        Schema::create('account_category_peer_disclosures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->string('type', 8);
            $table->string('peer_name', 120);
            $table->string('peer_key', 120);
            $table->timestamps();

            $table->unique(['account_id', 'type', 'peer_key'], 'acct_cat_peer_discl_uq');
            $table->index(['account_id', 'type'], 'acct_cat_peer_discl_acc_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_category_peer_disclosures');
    }
};
