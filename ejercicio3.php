<?php

// Ejercicio 3: Patrón Decorator para añadir armas a personajes

// Componente base
interface PersonajeJuego {
    public function getDescripcion(): string;
    public function getPoder(): int;
}

// Personajes concretos
class Guerrero implements PersonajeJuego {
    public function getDescripcion(): string {
        return "Guerrero";
    }
    
    public function getPoder(): int {
        return 50; // Poder base
    }
}

class Mago implements PersonajeJuego {
    public function getDescripcion(): string {
        return "Mago";
    }
    
    public function getPoder(): int {
        return 40; // Poder base
    }
}

// Decorator abstracto
abstract class ArmaDecorator implements PersonajeJuego {
    protected $personaje;
    
    public function __construct(PersonajeJuego $personaje) {
        $this->personaje = $personaje;
    }
    
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion();
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder();
    }
}

// Decoradores concretos (Armas)
class Espada extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " + Espada ⚔️";
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder() + 25;
    }
}

class Arco extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " + Arco 🏹";
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder() + 20;
    }
}

class BastonMagico extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " + Bastón Mágico 🪄";
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder() + 30;
    }
}

class Escudo extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " + Escudo 🛡️";
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder() + 15;
    }
}

// Ejemplo de uso
echo "=== PATRÓN DECORATOR: EQUIPAMIENTO DE PERSONAJES ===\n\n";

// Guerrero básico
$guerrero = new Guerrero();
echo "{$guerrero->getDescripcion()}\n";
echo "Poder: {$guerrero->getPoder()}\n\n";

// Guerrero con espada
$guerreroConEspada = new Espada($guerrero);
echo "{$guerreroConEspada->getDescripcion()}\n";
echo "Poder: {$guerreroConEspada->getPoder()}\n\n";

// Guerrero con espada y escudo (decoradores apilados)
$guerreroCompleto = new Escudo(new Espada($guerrero));
echo "{$guerreroCompleto->getDescripcion()}\n";
echo "Poder: {$guerreroCompleto->getPoder()}\n\n";

echo "---\n\n";

// Mago básico
$mago = new Mago();
echo "{$mago->getDescripcion()}\n";
echo "Poder: {$mago->getPoder()}\n\n";

// Mago con bastón mágico
$magoConBaston = new BastonMagico($mago);
echo "{$magoConBaston->getDescripcion()}\n";
echo "Poder: {$magoConBaston->getPoder()}\n\n";

// Mago con bastón mágico y arco
$magoCompleto = new Arco(new BastonMagico($mago));
echo "{$magoCompleto->getDescripcion()}\n";
echo "Poder: {$magoCompleto->getPoder()}\n";

?>