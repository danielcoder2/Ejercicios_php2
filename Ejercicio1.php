<?php

// Ejercicio 1: Patrón Factory para creación de personajes


interface Personaje {
    public function atacar(): string;
    public function getVelocidad(): int;
    public function getNombre(): string;
}

// Clase Esqueleto
class Esqueleto implements Personaje {
    public function atacar(): string {
        return "💀 El Esqueleto lanza flechas a distancia!";
    }
    
    public function getVelocidad(): int {
        return 8; // Velocidad alta
    }
    
    public function getNombre(): string {
        return "Esqueleto";
    }
}

// Clase Zombi
class Zombi implements Personaje {
    public function atacar(): string {
        return "🧟 El Zombi ataca con mordidas lentas pero poderosas!";
    }
    
    public function getVelocidad(): int {
        return 3; // Velocidad baja
    }
    
    public function getNombre(): string {
        return "Zombi";
    }
}

// Factory: Crea personajes según el nivel
class PersonajeFactory {
    public static function crearPersonaje(string $nivel): Personaje {
        switch(strtolower($nivel)) {
            case 'facil':
                return new Esqueleto();
            case 'dificil':
                return new Zombi();
            default:
                throw new Exception("Nivel no válido. Use 'facil' o 'dificil'");
        }
    }
}

// Ejemplo de uso
echo "=== PATRÓN FACTORY: CREACIÓN DE PERSONAJES ===\n\n";

// Nivel fácil
$nivelFacil = PersonajeFactory::crearPersonaje('facil');
echo "Nivel FÁCIL:\n";
echo "Personaje: {$nivelFacil->getNombre()}\n";
echo "Velocidad: {$nivelFacil->getVelocidad()}/10\n";
echo "{$nivelFacil->atacar()}\n\n";

// Nivel difícil
$nivelDificil = PersonajeFactory::crearPersonaje('dificil');
echo "Nivel DIFÍCIL:\n";
echo "Personaje: {$nivelDificil->getNombre()}\n";
echo "Velocidad: {$nivelDificil->getVelocidad()}/10\n";
echo "{$nivelDificil->atacar()}\n";

?>