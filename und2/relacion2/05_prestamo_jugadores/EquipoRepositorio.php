<?php

declare(strict_types=1);

class EquipoRepositorio
{
    public function __construct(private PDO $pdo) {}

    public function listarEquipos(): array
    {
        $equipos = $this->pdo
            ->query('SELECT * FROM equipo ORDER BY id DESC')
            ->fetchAll();

        $prestamos = $this ->pdo->query('SELECT equipo_id FROM prestamo WHERE devuelto=0')
        ->fetchAll();

        foreach ($equipos as &$equipo) {
            $contador=0;
            foreach ($prestamos as $prestamo) {
                if ($equipo['id']==$prestamo['equipo_id']) {
                    $contador++;
                }
            }
            $equipo['disponibles']=$equipo['unidades']-$contador;
        }

        return $equipos;
    }

    public function listarPrestamos(): array
    {
        // Completa la consulta con INNER JOIN.
        return $this->pdo->query('SELECT p.id, e.nombre AS equipo, p.persona, p.devuelto
                FROM prestamo p INNER JOIN equipo e ON p.equipo_id = e.id
                ORDER BY p.id DESC')->fetchAll();
    }

    public function prestar(int $equipoId, string $persona): void
    {
        $stmt = $this->pdo
            ->prepare('INSERT INTO prestamo (equipo_id, persona, devuelto) VALUES (?, ?,0)');
        $stmt->execute([$equipoId, $persona]);
    }

    public function devolver(int $prestamoId): bool
    {
        // Cambia el estado solamente si el préstamo sigue abierto.
        return false;
    }
}
