# LuzMart (StockUTN) — Prototipo Etapa P

Sistema administrativo de inventario, ventas y caja para la Tienda de Víveres de Caluquí.

## Instalación local
1. composer install
2. npm ci
3. cp .env.example .env
4. php artisan key:generate
5. Configurar PostgreSQL en .env
6. php artisan migrate --seed
7. npm run build
8. php artisan serve

## Usuarios de prueba (clave: 12345678)
- propietaria@stockutn.ec
- vendedora@stockutn.ec
- admin@stockutn.ec
