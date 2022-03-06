<?php /** @noinspection UnusedFunctionResultInspection */

use App\Models\TeamClass;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        $builder = Schema::connection('');
        /** @see TeamClass */
        $builder->create('game_classes', function (Blueprint $table) {
            $table->id('class_id');
            $table->string('class_name', 200);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        $builder = Schema::connection('');
        $builder->dropIfExists('game_classes');
    }
};
