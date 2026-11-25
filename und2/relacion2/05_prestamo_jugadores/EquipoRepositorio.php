<?php

declare(strict_types=1);

class EquipoRepositorio
{
    public function __construct(private PDO $pdo) {}

    public function listarEquipos(): array
    {
        return $this->pdo
            ->query('SELECT * FROM equipo ORDER BY id DESC')
            ->fetchAll();
    }

    public function listarPrestamos(): array
    {
        // Completa la consulta con INNER JOIN.
        return $this->pdo->query('SELECT * FROM prestamo ORDER BY id ASC')->fetchAll();
    }

    public function prestar(int $equipoId, string $persona): void
    {
        // Comprueba equipo, disponibilidad y registra el préstamo.
    }

    public function devolver(int $prestamoId): bool
    {
        // Cambia el estado solamente si el préstamo sigue abierto.
        return false;
    }
}
