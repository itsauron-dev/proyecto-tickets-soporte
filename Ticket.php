<?php
class Ticket {
    public $id;
    public $titulo;
    public $estado;

    public function __construct($id, $titulo) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->estado = 'Abierto'; // Todo ticket nuevo inicia abierto
        // Comentario de prueba en la rama develop
    }

    public function resolverTicket() {
        $this->estado = 'Cerrado';
        return true;
    }
}
?>