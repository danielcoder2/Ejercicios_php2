<?php

// Ejercicio 2: Patrón Adapter para compatibilidad entre Windows 7 y Windows 10

// Interfaz que Windows 10 espera
interface ArchivoWindows10 {
    public function abrirEnWindows10(): string;
}

// Clases de archivos de Windows 7 (sistema antiguo)
class WordWindows7 {
    private $contenido;
    
    public function __construct(string $contenido) {
        $this->contenido = $contenido;
    }
    
    public function leerDocumentoW7(): string {
        return "Documento Word Windows 7: {$this->contenido}";
    }
}

class ExcelWindows7 {
    private $datos;
    
    public function __construct(string $datos) {
        $this->datos = $datos;
    }
    
    public function leerHojaCalculoW7(): string {
        return "Hoja Excel Windows 7: {$this->datos}";
    }
}

class PowerPointWindows7 {
    private $presentacion;
    
    public function __construct(string $presentacion) {
        $this->presentacion = $presentacion;
    }
    
    public function leerPresentacionW7(): string {
        return "Presentación PowerPoint Windows 7: {$this->presentacion}";
    }
}

// Adapters: Convierten archivos W7 para que funcionen en W10
class WordAdapter implements ArchivoWindows10 {
    private $wordW7;
    
    public function __construct(WordWindows7 $wordW7) {
        $this->wordW7 = $wordW7;
    }
    
    public function abrirEnWindows10(): string {
        $contenidoW7 = $this->wordW7->leerDocumentoW7();
        return "✅ [Windows 10] Adaptando y abriendo: {$contenidoW7}";
    }
}

class ExcelAdapter implements ArchivoWindows10 {
    private $excelW7;
    
    public function __construct(ExcelWindows7 $excelW7) {
        $this->excelW7 = $excelW7;
    }
    
    public function abrirEnWindows10(): string {
        $contenidoW7 = $this->excelW7->leerHojaCalculoW7();
        return "✅ [Windows 10] Adaptando y abriendo: {$contenidoW7}";
    }
}

class PowerPointAdapter implements ArchivoWindows10 {
    private $pptW7;
    
    public function __construct(PowerPointWindows7 $pptW7) {
        $this->pptW7 = $pptW7;
    }
    
    public function abrirEnWindows10(): string {
        $contenidoW7 = $this->pptW7->leerPresentacionW7();
        return "✅ [Windows 10] Adaptando y abriendo: {$contenidoW7}";
    }
}

// Sistema Windows 10
class Windows10 {
    public function procesarArchivo(ArchivoWindows10 $archivo): void {
        echo $archivo->abrirEnWindows10() . "\n";
    }
}

// Ejemplo de uso
echo "=== PATRÓN ADAPTER: COMPATIBILIDAD WINDOWS 7 → WINDOWS 10 ===\n\n";

$windows10 = new Windows10();

// Archivos creados en Windows 7
$wordW7 = new WordWindows7("Informe anual 2024");
$excelW7 = new ExcelWindows7("Ventas Q1-Q4");
$pptW7 = new PowerPointWindows7("Presentación corporativa");

// Usar adapters para abrir archivos W7 en W10
echo "Abriendo archivos de Windows 7 en Windows 10:\n\n";

$windows10->procesarArchivo(new WordAdapter($wordW7));
$windows10->procesarArchivo(new ExcelAdapter($excelW7));
$windows10->procesarArchivo(new PowerPointAdapter($pptW7));

?>echo "\n";echo "Ataque: {$nivelFacil->atacar()}\n\n";
// Nivel difícil