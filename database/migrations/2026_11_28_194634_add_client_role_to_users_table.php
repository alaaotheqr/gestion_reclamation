
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN role
            ENUM('employe', 'agent', 'admin', 'client')
            NOT NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Vérifier qu'aucun compte client n'existe
        if (DB::table('users')->where('role', 'client')->exists()) {
            throw new \RuntimeException(
                'Impossible de supprimer le rôle : des comptes clients existent.'
            );
        }

        // Restaurer la structure initiale
        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN role
            ENUM('employe', 'agent', 'admin')
            NOT NULL DEFAULT 'employe'
        ");
    }
};
