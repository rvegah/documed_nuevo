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
        Schema::table('company_document', function (Blueprint $table) {
            // 1. Eliminar la clave foránea 'document_id'
            $table->dropForeign(['document_id']);

            // 2. Eliminar la clave primaria compuesta
            $table->dropPrimary(['company_id', 'document_id']);

            // 3. Eliminar el índice único, ahora que no tiene dependencias
            $table->dropUnique('company_document_unique');

            // 4. Agregar un nuevo ID de fila, o lo que necesites
            $table->id();

            // 5. Agregar el nuevo índice único que permite múltiples archivos
            $table->unique(['company_id', 'document_id', 'file_index'], 'company_document_unique');

            // 6. Volver a crear la clave foránea
            $table->foreign('document_id')
                ->references('id')
                ->on('documents')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_document', function (Blueprint $table) {
            // Revertir los cambios en el orden inverso
            $table->dropForeign(['document_id']);
            $table->dropUnique('company_document_unique');
            $table->dropColumn('id');

            $table->primary(['company_id', 'document_id']);

            $table->foreign('document_id')
                ->references('id')
                ->on('documents')
                ->onDelete('cascade');
        });
    }
};
