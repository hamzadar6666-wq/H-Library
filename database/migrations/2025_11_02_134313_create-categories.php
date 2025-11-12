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
        Schema::create('categories', function (Blueprint $table) { //todo Schema is an obj to deal with the DB structuer and it doesnt deal with data but the structuer
            $table->id();
            //todo id() is known in laravel so just by typing id it makes some addition like pk,++,uniqe,unsigned
            $table->string('name', 50)->unique();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('categories'); //* dropIfExists is better than drop(might return an error in case there is nothing to drop!)
    }
};
