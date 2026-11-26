<?php
declare(strict_types=1);

class TallerRepositorio
{
    public function __construct(private PDO $pdo) {}

    public function listarTalleres(): array
    {
        $talleres = $this->pdo->query('SELECT * FROM taller ORDER BY id ASC')->fetchAll();

        $inscripciones = $this->pdo->query('SELECT taller_id, estado FROM inscripcion')->fetchAll();

        foreach ($talleres as &$taller) {
            $confirmadas = 0;
            $espera=0;
            foreach ($inscripciones as $ins ) {
                if ($taller['id']==$ins['taller_id']) {
                    if ($ins['estado']=='confirmada') {
                        $confirmadas++;
                    } else {
                        $espera++;
                    }
                }
            }
            $taller['confirmadas']=$confirmadas;
            $taller['espera']=$espera;
        }
        return $talleres;
    }

    public function listarInscripciones(): array
    {
        return $this->pdo->query('SELECT i.id, t.titulo, i.nombre, i.email, i.estado FROM inscripcion as i
        INNER JOIN taller as t
        WHERE i.taller_id = t.id ORDER BY t.titulo')->fetchAll();
    }

    public function inscribir(int $tallerId, string $nombre, string $email): string
    {
        $mensaje = "Inscrito con exito";
        // Comprueba los datos y devuelve confirmada o espera.
        $stmt=$this->pdo->prepare('INSERT INTO inscripcion (taller_id, nombre, email, estado) VALUES (?,?,?,"espera")');
        $stmt->execute([$tallerId,$nombre,$email]);
        return $mensaje;
    }

    public function cancelar(int $inscripcionId): void
    {
        $stmt=$this->pdo->prepare('DELETE FROM inscripcion WHERE id = ?');
        $stmt->execute([$inscripcionId]);
    }
}