<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            $table->string('number');           // หมายเลขห้อง
            $table->string('floor')->nullable();
            $table->decimal('area', 8, 2)->nullable();   // ตร.ม.
            $table->decimal('price', 12, 2)->nullable(); // ราคา

            // สถานะห้อง: available / unavailable / other
            $table->enum('status', ['available', 'unavailable', 'other'])->default('available');

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['project_id', 'number']); // หมายเลขห้องไม่ซ้ำในโครงการเดียวกัน
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
