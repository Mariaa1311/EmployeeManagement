
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salaries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                  ->constrained('employees')
                  ->restrictOnDelete();

            $table->decimal('basic_salary', 10, 2);
            $table->decimal('allowance', 10, 2)->default(0);
            $table->decimal('deduction', 10, 2)->default(0);

            $table->date('payment_date')->nullable();
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');

            $table->enum('status', [
                'Paid',
                'Pending'
            ])->default('Pending');

            $table->timestamps();

            $table->unique([
                'employee_id',
                'month',
                'year'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salaries');
    }
};
