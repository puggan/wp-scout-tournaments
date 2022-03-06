<?php /** @noinspection UnusedFunctionResultInspection */

use App\Models\Field;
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
        /** @see Field */
        $builder->create('game_fields', function (Blueprint $table) {
            $table->id('field_id');
            $table->string('field_name', 200);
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
        $builder->dropIfExists('game_fields');
    }
};
