<?php
use PHPUnit\Framework\TestCase;
require 'Ticket.php';

class TicketTest extends TestCase {
    // Objetivo: Validar que la función de cierre de tickets cambie el estado correctamente
    public function testResolverTicket() {
        $ticket = new Ticket(1, "Fallo en conexión de red");
        
        // Verificamos el estado inicial
        $this->assertEquals('Abierto', $ticket->estado);
        
        // Ejecutamos la acción
        $ticket->resolverTicket();
        
        // Verificamos el resultado esperado
        $this->assertEquals('Cerrado', $ticket->estado);
    }
}
?>