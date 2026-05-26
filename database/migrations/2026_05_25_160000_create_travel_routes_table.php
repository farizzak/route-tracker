<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTravelRoutesTable extends Migration
{
    public function up()
    {
        Schema::create('travel_routes', function (Blueprint $table) {
            $table->id();
            $table->string('route_name')->nullable();
            $table->decimal('total_distance_km', 10, 3);
            $table->json('locations');
            $table->json('segments');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('travel_routes');
    }
}
