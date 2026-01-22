<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id(); // This is the primary auto-increment ID
            $table->string('employee_code')->unique()->nullable(); // Changed from employee_id to employee_code
            $table->string('name');
            $table->string('email')->unique();
            $table->string('mobile_number');
            $table->string('department');
            $table->decimal('stipend', 10, 2);
            $table->string('photo')->nullable();
            $table->timestamps();

            // Index for better performance
            $table->index('employee_code');
            $table->index('department');
        });
    }

    public function down()
    {
        Schema::dropIfExists('employees');
    }
};
