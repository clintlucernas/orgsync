<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('account_portal_credentials', function (Blueprint $table) {
            $table->id();
            $table->string('organization_name');
            $table->string('email')->unique();
            $table->string('password'); // Store hashed password only
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('account_portal_credentials');
    }
};
