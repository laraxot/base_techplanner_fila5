<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Employee\Models\Employee;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Colonne del dipendente sulla tabella `users` (ADR Employee 0002: `Employee` e' un figlio Parental di User e i suoi
 * dati di lavoro stanno sulla stessa riga).
 *
 * Il modello, la factory e `TimeClock` scrivono `employee_code`, `personal_data`, `contact_data`, ... ma nessuna
 * migrazione le aveva mai create: ogni `Employee::create()` falliva con "table users has no column named user_id".
 *
 * Gli id che puntano a un utente (`user_id`, `manager_id`) sono stringhe da 36 senza FK (ADR Employee 0003: UUID intero,
 * `users` puo' stare su un'altra connessione). `department_id` e `position_id` puntano a `departments`/`positions`,
 * che hanno id interi, sulla connessione del modulo: anche qui nessuna FK tra connessioni.
 *
 * Additiva e idempotente: `hasColumn` prima di aggiungere, nessuna colonna esistente toccata.
 */
return new class() extends XotBaseMigration
{
    protected ?string $model_class = Employee::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('user_id')) {
                $table->string('user_id', 36)->nullable()->index();
            }
            if (! $this->hasColumn('employee_code')) {
                $table->string('employee_code', 50)->nullable()->index();
            }
            foreach (['personal_data', 'contact_data', 'work_data', 'documents', 'salary_data'] as $jsonColumn) {
                if (! $this->hasColumn($jsonColumn)) {
                    $table->json($jsonColumn)->nullable();
                }
            }
            if (! $this->hasColumn('photo_url')) {
                $table->string('photo_url', 2048)->nullable();
            }
            if (! $this->hasColumn('status')) {
                $table->string('status', 50)->nullable()->index();
            }
            if (! $this->hasColumn('department_id')) {
                $table->unsignedBigInteger('department_id')->nullable()->index();
            }
            if (! $this->hasColumn('position_id')) {
                $table->unsignedBigInteger('position_id')->nullable()->index();
            }
            if (! $this->hasColumn('manager_id')) {
                $table->string('manager_id', 36)->nullable()->index();
            }
        });
    }
};
