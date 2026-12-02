<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla de auditoría de tickets (HU-050).
     *
     * La llenan los eventos created/updated/deleted del modelo Ticket.
     */
    public function up(): void
    {
        Schema::create('ticket_audits', function (Blueprint $table) {
            $table->id('audit_id');
            // Sin llave foránea: la auditoría "deleted" se inserta después de borrar el ticket
            // y debe conservarse como historial.
            $table->unsignedBigInteger('ticket_id')->index();
            $table->foreignId('user_id')->nullable()
                ->constrained('users', 'user_id')->nullOnDelete();
            $table->string('action', 20);
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_audits');
    }
};
