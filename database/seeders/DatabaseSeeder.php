<?php
namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Existencia;
use App\Models\Permiso;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $listaPermisos = [
            ['codigo' => 'dashboard.ver', 'descripcion' => 'Ver panel principal'],
            ['codigo' => 'usuarios.gestionar', 'descripcion' => 'Crear, editar y desactivar usuarios'],
            ['codigo' => 'productos.ver', 'descripcion' => 'Consultar catálogo de productos'],
            ['codigo' => 'productos.gestionar', 'descripcion' => 'Crear y editar productos'],
            ['codigo' => 'precios.editar', 'descripcion' => 'Modificar precios de venta y ver costos'],
            ['codigo' => 'inventario.ver', 'descripcion' => 'Consultar existencias en bodega y estante'],
            ['codigo' => 'proveedores.gestionar', 'descripcion' => 'Gestionar proveedores'],
            ['codigo' => 'ventas.crear', 'descripcion' => 'Acceder a pantalla de ventas'],
            ['codigo' => 'caja.ver', 'descripcion' => 'Acceder a pantalla de caja'],
            ['codigo' => 'reportes.ver', 'descripcion' => 'Ver reportes e indicadores'],
            ['codigo' => 'auditoria.ver', 'descripcion' => 'Consultar bitácora'],
        ];

        $permisos = [];
        foreach ($listaPermisos as $p) {
            $permisos[$p['codigo']] = Permiso::create($p);
        }

        $rolPropietaria = Rol::create(['codigo' => 'propietaria', 'nombre' => 'Propietaria']);
        $rolVendedora = Rol::create(['codigo' => 'vendedora', 'nombre' => 'Vendedora']);
        $rolAdmin = Rol::create(['codigo' => 'admin_seguridad', 'nombre' => 'Administrador de Seguridad']);

        $rolPropietaria->permisos()->sync(collect($permisos)->except('usuarios.gestionar')->pluck('id'));
        $rolVendedora->permisos()->sync([
            $permisos['dashboard.ver']->id,
            $permisos['productos.ver']->id,
            $permisos['inventario.ver']->id,
            $permisos['ventas.crear']->id,
            $permisos['caja.ver']->id,
        ]);
        $rolAdmin->permisos()->sync([
            $permisos['dashboard.ver']->id,
            $permisos['usuarios.gestionar']->id,
            $permisos['auditoria.ver']->id,
        ]);

        $propietaria = User::create([
            'name' => 'María Propietaria',
            'email' => 'propietaria@stockutn.ec',
            'password' => Hash::make('12345678'),
            'activo' => true,
        ]);
        $propietaria->roles()->attach($rolPropietaria->id);

        $vendedora = User::create([
            'name' => 'Ana Vendedora',
            'email' => 'vendedora@stockutn.ec',
            'password' => Hash::make('12345678'),
            'activo' => true,
        ]);
        $vendedora->roles()->attach($rolVendedora->id);

        $admin = User::create([
            'name' => 'Carlos Admin Seguridad',
            'email' => 'admin@stockutn.ec',
            'password' => Hash::make('12345678'),
            'activo' => true,
        ]);
        $admin->roles()->attach($rolAdmin->id);

        $nombresCat = ['Bebidas', 'Cervezas', 'Lácteos', 'Abarrotes', 'Frutas y Verduras', 'Limpieza', 'Snacks'];
        $categorias = [];
        foreach ($nombresCat as $cat) {
            $categorias[$cat] = Categoria::create(['nombre' => $cat]);
        }

        $proveedores = [
            Proveedor::create(['nombre' => 'Distribuidora Imbabura S.A.', 'ruc' => '1090123456001', 'telefono' => '0991112233', 'contacto' => 'Luis Andrade']),
            Proveedor::create(['nombre' => 'Lácteos del Norte Cía. Ltda.', 'ruc' => '1090654321001', 'telefono' => '0984445566', 'contacto' => 'Rosa Méndez']),
            Proveedor::create(['nombre' => 'Embotelladora Andina', 'ruc' => '1790112233001', 'telefono' => '0997778899', 'contacto' => 'Pedro Viteri']),
            Proveedor::create(['nombre' => 'Mayorista Otavalo', 'ruc' => '1002345678001', 'telefono' => '0981234567', 'contacto' => 'Elena Chávez']),
            Proveedor::create(['nombre' => 'Cervecería Nacional Dist.', 'ruc' => '0990012345001', 'telefono' => '0999876543', 'contacto' => 'Marco Torres']),
        ];

        $catalogoBase = [
            ['Bebidas', 'Cola Negra 500ml', 'Botella', 0.42, 0.60],
            ['Bebidas', 'Cola Negra 1.5L', 'Botella', 1.15, 1.50],
            ['Bebidas', 'Cola Negra 3L', 'Botella', 2.20, 2.75],
            ['Bebidas', 'Jugo Naranja 500ml', 'Botella', 0.50, 0.75],
            ['Bebidas', 'Agua Sin Gas 600ml', 'Botella', 0.25, 0.50],
            ['Bebidas', 'Agua Con Gas 600ml', 'Botella', 0.30, 0.55],
            ['Bebidas', 'Energizante 250ml', 'Lata', 0.70, 1.00],
            ['Bebidas', 'Té Helado Limón 500ml', 'Botella', 0.48, 0.70],
            ['Bebidas', 'Gaseosa Manzana 1L', 'Botella', 0.85, 1.15],
            ['Bebidas', 'Hidratante Mora 500ml', 'Botella', 0.60, 0.85],
            ['Cervezas', 'Cerveza Rubia Retornable 600ml', 'Botella', 1.10, 1.50],
            ['Cervezas', 'Cerveza Rubia Lata 330ml', 'Lata', 0.85, 1.25],
            ['Cervezas', 'Cerveza Ligera Botella 330ml', 'Botella', 0.90, 1.30],
            ['Cervezas', 'Cerveza Negra Botella 330ml', 'Botella', 1.05, 1.50],
            ['Cervezas', 'Cerveza Rubia Jaba x12', 'Jaba', 12.80, 17.50],
            ['Cervezas', 'Cerveza Lata Sixpack', 'Pack', 4.90, 7.00],
            ['Cervezas', 'Malta Bebida 330ml', 'Botella', 0.55, 0.80],
            ['Cervezas', 'Cerveza Artesanal Miel 330ml', 'Botella', 1.80, 2.50],
            ['Cervezas', 'Cerveza Rubia 1L Retornable', 'Botella', 1.65, 2.25],
            ['Cervezas', 'Cerveza Sin Alcohol 330ml', 'Lata', 0.80, 1.15],
            ['Lácteos', 'Leche Entera Funda 1L', 'Funda', 0.78, 1.00],
            ['Lácteos', 'Leche Descremada Cartón 1L', 'Caja', 0.95, 1.25],
            ['Lácteos', 'Yogurt Fresa 1L', 'Botella', 1.60, 2.10],
            ['Lácteos', 'Yogurt Durazno 200ml', 'Vaso', 0.45, 0.65],
            ['Lácteos', 'Queso Fresco 500g', 'Paquete', 2.10, 2.75],
            ['Lácteos', 'Mantequilla con Sal 250g', 'Tarrina', 1.35, 1.75],
            ['Lácteos', 'Crema de Leche 200ml', 'Funda', 0.85, 1.15],
            ['Lácteos', 'Leche Chocolatada 200ml', 'Caja', 0.40, 0.60],
            ['Lácteos', 'Queso Mozzarella 250g', 'Paquete', 1.75, 2.25],
            ['Lácteos', 'Avena Polaca 250ml', 'Vaso', 0.42, 0.60],
            ['Abarrotes', 'Arroz Blanco 1kg', 'Funda', 0.95, 1.25],
            ['Abarrotes', 'Arroz Blanco 5kg', 'Saco', 4.60, 5.75],
            ['Abarrotes', 'Azúcar Blanca 1kg', 'Funda', 0.90, 1.15],
            ['Abarrotes', 'Aceite Vegetal 900ml', 'Botella', 1.70, 2.20],
            ['Abarrotes', 'Fideo Tallarín 400g', 'Paquete', 0.65, 0.90],
            ['Abarrotes', 'Atún en Aceite 140g', 'Lata', 1.05, 1.40],
            ['Abarrotes', 'Sardina en Salsa Tomate 155g', 'Lata', 0.75, 1.05],
            ['Abarrotes', 'Sal Yodada 1kg', 'Funda', 0.35, 0.55],
            ['Abarrotes', 'Café Soluble 50g', 'Frasco', 1.50, 2.00],
            ['Abarrotes', 'Harina de Trigo 1kg', 'Funda', 0.85, 1.15],
            ['Frutas y Verduras', 'Plátano Verde', 'Unidad', 0.12, 0.20],
            ['Frutas y Verduras', 'Guineo Maduro', 'Unidad', 0.08, 0.15],
            ['Frutas y Verduras', 'Tomate Riñón 1lb', 'Libra', 0.35, 0.55],
            ['Frutas y Verduras', 'Cebolla Paiteña 1lb', 'Libra', 0.40, 0.60],
            ['Frutas y Verduras', 'Papa Chola 1lb', 'Libra', 0.30, 0.45],
            ['Frutas y Verduras', 'Limón Sutil Bolsa 10u', 'Bolsa', 0.45, 0.75],
            ['Frutas y Verduras', 'Manzana Roja', 'Unidad', 0.25, 0.40],
            ['Frutas y Verduras', 'Naranja Jugo Malla', 'Malla', 1.10, 1.50],
            ['Frutas y Verduras', 'Zanahoria Amarilla 1lb', 'Libra', 0.25, 0.40],
            ['Frutas y Verduras', 'Aguacate Nacional', 'Unidad', 0.45, 0.70],
            ['Limpieza', 'Detergente en Polvo 500g', 'Funda', 1.10, 1.45],
            ['Limpieza', 'Jabón en Barra Azul', 'Unidad', 0.65, 0.90],
            ['Limpieza', 'Cloro Desinfectante 1L', 'Botella', 0.75, 1.05],
            ['Limpieza', 'Lavavajillas Pasta 400g', 'Tarrina', 1.15, 1.50],
            ['Limpieza', 'Papel Higiénico Rollo Doble', 'Unidad', 0.35, 0.55],
            ['Limpieza', 'Papel Higiénico Pack x4', 'Pack', 1.30, 1.75],
            ['Limpieza', 'Desinfectante Pisos Lavanda 900ml', 'Botella', 1.05, 1.40],
            ['Limpieza', 'Esponja Multiusos', 'Unidad', 0.30, 0.50],
            ['Limpieza', 'Jabón Tocador 110g', 'Unidad', 0.55, 0.80],
            ['Limpieza', 'Funda Basura Negra x10', 'Paquete', 0.70, 1.00],
            ['Snacks', 'Papas Fritas Clásicas 45g', 'Funda', 0.35, 0.50],
            ['Snacks', 'Papas Fritas Familiares 150g', 'Funda', 1.10, 1.50],
            ['Snacks', 'Chifles Salados 50g', 'Funda', 0.35, 0.50],
            ['Snacks', 'Galletas Vainilla Paquete', 'Paquete', 0.30, 0.45],
            ['Snacks', 'Galletas Chocolate Rellenas', 'Paquete', 0.40, 0.60],
            ['Snacks', 'Chocolate en Barra 30g', 'Unidad', 0.45, 0.65],
            ['Snacks', 'Caramelos Surtidos Bolsa', 'Funda', 0.85, 1.20],
            ['Snacks', 'Maní Salado 50g', 'Funda', 0.35, 0.50],
            ['Snacks', 'Nachos Queso 60g', 'Funda', 0.42, 0.60],
            ['Snacks', 'Tostitos Picantes 55g', 'Funda', 0.42, 0.60],
        ];

        foreach ($catalogoBase as $index => $item) {
            $numero = str_pad($index + 1, 3, '0', STR_PAD_LEFT);
            $producto = Producto::create([
                'categoria_id' => $categorias[$item[0]]->id,
                'proveedor_id' => $proveedores[$index % count($proveedores)]->id,
                'sku' => "SKU-{$numero}",
                'codigo_barras' => "786100000{$numero}",
                'nombre' => $item[1],
                'unidad_base' => 'Unidad',
                'presentacion' => $item[2],
                'costo_unitario' => $item[3],
                'precio_venta' => $item[4],
                'stock_minimo' => 8,
                'activo' => true,
            ]);

            Existencia::create([
                'producto_id' => $producto->id,
                'ubicacion' => 'BODEGA',
                'cantidad' => rand(10, 40),
                'fecha_caducidad' => now()->addMonths(rand(2, 10)),
            ]);

            Existencia::create([
                'producto_id' => $producto->id,
                'ubicacion' => 'ESTANTE',
                'cantidad' => ($index % 9 === 0) ? 3 : rand(6, 20),
                'fecha_caducidad' => now()->addMonths(rand(1, 6)),
            ]);
        }
    }
}
