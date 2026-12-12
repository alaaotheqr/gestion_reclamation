<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // hasColumn : fonctionne même si l'ancienne migration a déjà été lancée
        if (! Schema::hasColumn('categories', 'public_cible')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->enum('public_cible', ['employe', 'client', 'tous'])->default('tous')->after('nom');
            });
        }

        Schema::table('reclamations', function (Blueprint $table) {
            $table->string('type')->nullable()->after('titre');
        });

        DB::table('categories')->whereIn('nom', ['Administrative', 'Équipement'])->update(['public_cible' => 'employe']);
        DB::table('categories')->where('nom', 'Technique')->update(['public_cible' => 'tous']);
        DB::table('categories')->where('nom', 'Service')->update(['public_cible' => 'client']);

        // « Facturation » n'est pas dans le cahier des charges : on la retire
        $facturation = DB::table('categories')->where('nom', 'Facturation')->value('id');
        $service = DB::table('categories')->where('nom', 'Service')->value('id');

        if ($facturation && $service) {
            DB::table('reclamations')->where('categorie_id', $facturation)->update(['categorie_id' => $service]);
            DB::table('categories')->where('id', $facturation)->delete();
        }
    }

    public function down(): void
    {
        Schema::table('reclamations', function (Blueprint $table) {
            $table->dropColumn('type');
        });
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('public_cible');
        });
    }
};