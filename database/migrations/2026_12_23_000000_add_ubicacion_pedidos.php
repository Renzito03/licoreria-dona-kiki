<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('pedidos', function (Blueprint $t) {
            $t->decimal('lat', 10, 7)->nullable()->after('direccion');
            $t->decimal('lng', 10, 7)->nullable()->after('lat');
        });
    }
};
