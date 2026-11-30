<?php

declare(strict_types=1);

class PartidaRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(?string $juego): array
    {
        // TODO: SELECT id, alias_jugador, juego y puntos.
        // Filtro opcional por $juego; ordenar puntos DESC, id DESC; LIMIT 10.

        $stmt = $this->pdo->prepare('SELECT * FROM partida WHERE juego = ? ORDER BY puntos DESC, id DESC LIMIT 10');
        $stmt->execute([$juego]);
        return $partidas=$stmt->fetchAll();
    }

    public function guardar(string $alias, string $juego, int $puntos): void
    {
        // TODO: INSERT preparado; utilizar :alias, :juego y :puntos.
        $stmt=$this->pdo->prepare('INSERT INTO partida (alias_jugador, juego, puntos) VALUES (?,?,?)');
        $stmt->execute([$alias,$juego,$puntos]);
    }
}

// donde hacer la validacion, en el repositorio dentro de los metodos o en el index como hemos hecho siempre??
