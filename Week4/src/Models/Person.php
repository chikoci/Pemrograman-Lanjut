<?php

namespace App\Models;

use App\Interfaces\HasIdentity;
use App\Traits\CanIntroduce;

class Person implements HasIdentity {
    use CanIntroduce;

    private string $id;
    private string $nama;

    private static int $counter = 0;

    public function __construct(string $id, string $nama) {
        $this->id = $id;
        $this->nama = $nama;
        self::$counter++;
    }

    public function getId(): string {
        return $this->id;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function getRole(): string {
        return "Person";
    }

    public static function getJumlah(): int {
        return self::$counter;
    }
}
