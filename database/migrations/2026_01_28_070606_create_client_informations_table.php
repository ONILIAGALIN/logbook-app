<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Constraint\Constraint;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('client_informations', function (Blueprint $table) {
            $table->id();
            $table->foreignId("gender_id")->constrained('gender_options')->onDelete('cascade');
            $table->foreignId("client_type_id")->constained('client_type_options')->onDelete('cascade');
            $table->string("fname");
            $table->string("mname")->nullable();
            $table->string('lname');
            $table->text("email_address");
            $table->string("region_address");
            $table->string("province_address");
            $table->string("municipality_address");
            $table->string("barangay_address");
            $table->text("birth_date");
            $table->string("contact_number");
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_informations');
    }
};
