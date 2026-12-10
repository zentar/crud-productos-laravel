<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ProductoRequestTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_a_product_can_be_created_and_updated(): void
    {
        $categoria = Categoria::factory()->create();
        $data = [
            'categoria_id' => $categoria->id,
            'nombre' => 'Producto de prueba',
            'precio' => '12.50',
            'stock' => 3,
        ];

        $this->post(route('productos.store'), $data)
            ->assertRedirect(route('productos.index'));
        $this->assertDatabaseHas('productos', $data);

        $producto = Producto::where('nombre', $data['nombre'])->firstOrFail();
        $data['nombre'] = 'Producto actualizado';

        $this->put(route('productos.update', $producto), $data)
            ->assertRedirect(route('productos.index'));
        $this->assertDatabaseHas('productos', ['id' => $producto->id, ...$data]);
    }

    public function test_product_creation_validates_required_fields(): void
    {
        $this->post(route('productos.store'), [])
            ->assertInvalid(['categoria_id', 'nombre', 'precio', 'stock']);
    }
}
