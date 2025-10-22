<?php

// Ejercicio 4: Patrón Strategy para diferentes tipos de salida de mensajes

// Interfaz Strategy
interface EstrategiaSalida {
    public function mostrar(string $mensaje): void;
}

// Estrategias concretas
class SalidaConsola implements EstrategiaSalida {
    public function mostrar(string $mensaje): void {
        echo "=== SALIDA POR CONSOLA ===\n";
        echo $mensaje . "\n";
        echo "==========================\n\n";
    }
}

class SalidaJSON implements EstrategiaSalida {
    public function mostrar(string $mensaje): void {
        echo "=== SALIDA EN FORMATO JSON ===\n";
        $datos = [
            'timestamp' => date('Y-m-d H:i:s'),
            'tipo' => 'mensaje',
            'contenido' => $mensaje
        ];
        echo json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
        echo "==============================\n\n";
    }
}

class SalidaTXT implements EstrategiaSalida {
    private $nombreArchivo;
    
    public function __construct(string $nombreArchivo = 'salida.txt') {
        $this->nombreArchivo = $nombreArchivo;
    }
    
    public function mostrar(string $mensaje): void {
        echo "=== SALIDA A ARCHIVO TXT ===\n";
        
        $contenido = "Fecha: " . date('Y-m-d H:i:s') . "\n";
        $contenido .= "Mensaje: " . $mensaje . "\n";
        $contenido .= str_repeat("-", 50) . "\n";
        
        // Simular escritura (en producción usarías file_put_contents)
        echo "Guardando en archivo '{$this->nombreArchivo}'...\n";
        echo "Contenido del archivo:\n";
        echo $contenido;
        echo "✅ Archivo guardado exitosamente\n";
        echo "============================\n\n";
        
        // Para uso real, descomentar:
        // file_put_contents($this->nombreArchivo, $contenido, FILE_APPEND);
    }
}

// Contexto: utiliza una estrategia
class SistemaMensajes {
    private $estrategia;
    
    public function setEstrategia(EstrategiaSalida $estrategia): void {
        $this->estrategia = $estrategia;
    }
    
    public function publicarMensaje(string $mensaje): void {
        if ($this->estrategia === null) {
            throw new Exception("No se ha definido una estrategia de salida");
        }
        $this->estrategia->mostrar($mensaje);
    }
}

// Ejemplo de uso
echo "=== PATRÓN STRATEGY: SISTEMA DE MENSAJES ===\n\n";

$sistema = new SistemaMensajes();
$mensaje = "¡Hola! Este es un mensaje de prueba del sistema";

// Usar estrategia de consola
echo "1️⃣ Usando estrategia CONSOLA:\n";
$sistema->setEstrategia(new SalidaConsola());
$sistema->publicarMensaje($mensaje);

// Cambiar a estrategia JSON
echo "2️⃣ Cambiando a estrategia JSON:\n";
$sistema->setEstrategia(new SalidaJSON());
$sistema->publicarMensaje($mensaje);

// Cambiar a estrategia TXT
echo "3️⃣ Cambiando a estrategia TXT:\n";
$sistema->setEstrategia(new SalidaTXT('logs.txt'));
$sistema->publicarMensaje($mensaje);

echo "✨ Sistema flexible: puedes cambiar la estrategia en tiempo de ejecución\n";

?>