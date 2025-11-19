<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoomsTable extends Migration
{
    public function up()
{
    Schema::create('rooms', function (Blueprint $table) {
        $table->id();
        $table->string('room_no')->unique();
        $table->string('type')->nullable();
        $table->decimal('price', 8, 2)->nullable();
        $table->enum('status', ['available', 'occupied'])->default('available');
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('rooms');
    }
}
