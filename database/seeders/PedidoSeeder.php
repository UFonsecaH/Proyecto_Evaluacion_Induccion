<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cliente;
use App\Models\Pedido;
use Carbon\Carbon;

class PedidoSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $clientes = Cliente::all();
        
        if ($clientes->isEmpty()) {
            $this->command->info('No hay clientes disponibles. Ejecute primero el ClienteSeeder.');
            return;
        }

        $productos = [
            'Laptop Dell XPS 13',
            'iPhone 15 Pro',
            'Samsung Galaxy S24',
            'MacBook Pro M3',
            'iPad Air',
            'Sony WH-1000XM5',
            'Monitor LG 27" 4K',
            'Teclado Mecánico Logitech',
            'Mouse Gaming Razer',
            'Cámara Canon EOS R5'
        ];

        $estados = ['pendiente', 'procesando', 'completado', 'cancelado'];

        // Crear pedidos para el último mes
        for ($i = 0; $i < 50; $i++) {
            $cliente = $clientes->random();
            $producto = $productos[array_rand($productos)];
            $cantidad = rand(1, 5);
            $precio = rand(50, 2000);
            $total = $cantidad * $precio;
            $estado = $estados[array_rand($estados)];
            
            // Fecha aleatoria en el último mes
            $fechaPedido = Carbon::now()->subDays(rand(0, 30));
            
            Pedido::create([
                'cliente_id' => $cliente->id,
                'producto' => $producto,
                'precio' => $precio,
                'cantidad' => $cantidad,
                'total' => $total,
                'estado' => $estado,
                'fecha_pedido' => $fechaPedido,
            ]);
        }

        $this->command->info('Pedidos creados exitosamente.');
    }
}
