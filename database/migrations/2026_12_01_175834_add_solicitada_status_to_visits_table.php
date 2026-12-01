<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * O status 'solicitada' (visita pedida pelo site, aguardando confirmação) foi
     * adicionado no código em app/Http/Controllers/LeadController::scheduleVisit()
     * sem ampliar o ENUM da coluna no banco — no MySQL isso causa
     * "SQLSTATE[01000]: Data truncated for column 'status'" ao tentar salvar.
     * SQLite não aplica essa restrição, por isso não reproduzia localmente.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE visits MODIFY status ENUM('solicitada', 'agendada', 'realizada', 'cancelada') NOT NULL DEFAULT 'agendada'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("UPDATE visits SET status = 'agendada' WHERE status = 'solicitada'");
            DB::statement("ALTER TABLE visits MODIFY status ENUM('agendada', 'realizada', 'cancelada') NOT NULL DEFAULT 'agendada'");
        }
    }
};
