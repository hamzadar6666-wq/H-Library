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
        Schema::create('books', function (Blueprint $table) {
            $table->char('ISBN', 13)->primary();
            $table->string('title', 50);
            $table->decimal('price', 4, 2);//* 4 digits {including} 2 decimal places ->0-99.99 */
            $table->decimal('mortgage', 5, 2);
            $table->date('authorship_date')->nullable();
            $table->foreignId('category_id'); //* create a  col of a foreign key and the relation 
            $table->foreign('category_id')->on('categories')->references('id'); //* create the relation in a col which is already existed
            //todo  we have 3 cases in the foreign key 1-the default case -> if we try to delete it we get Error
            //todo                                     2-casecadeOnDelete() -> if we delete it we delete all its children 
            //todo                                     3-nullODelete() -> if we delete the children takes Null value

            //?what does constriend do ? ->it takes the name of the col (category_id) -> remove id -> to plural (categories) ->gesses id(insted of reference)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
