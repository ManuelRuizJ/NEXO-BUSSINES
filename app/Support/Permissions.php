<?php

namespace App\Support;

final class Permissions
{
    public const PRODUCTS_VIEW = 'products.view';

    public const PRODUCTS_CREATE = 'products.create';

    public const PRODUCTS_EDIT = 'products.edit';

    public const PRODUCTS_DELETE = 'products.delete';

    public const INVENTORY_VIEW = 'inventory.view';

    public const INVENTORY_ADJUST = 'inventory.adjust';

    public const INVENTORY_OVERRIDE = 'inventory.override';

    public const SALES_VIEW = 'sales.view';

    public const SALES_CREATE = 'sales.create';

    public const SALES_CANCEL = 'sales.cancel';

    public const REPORTS_VIEW_DAY = 'reports.view_day';

    public const REPORTS_VIEW_ALL = 'reports.view_all';

    public const REPORTS_INVENTORY = 'reports.inventory';

    public const USERS_VIEW = 'users.view';

    public const USERS_MANAGE = 'users.manage';

    public const ROLES_VIEW = 'roles.view';

    public const ROLES_MANAGE = 'roles.manage';

    public const BUSINESS_CONFIGURE = 'business.configure';

    /** @return array<string, string> name => description */
    public static function all(): array
    {
        return [
            self::PRODUCTS_VIEW => 'Ver catálogo de productos',
            self::PRODUCTS_CREATE => 'Crear productos',
            self::PRODUCTS_EDIT => 'Editar productos',
            self::PRODUCTS_DELETE => 'Eliminar productos',
            self::INVENTORY_VIEW => 'Ver inventario',
            self::INVENTORY_ADJUST => 'Ajustar stock manualmente',
            self::INVENTORY_OVERRIDE => 'Vender sin stock suficiente',
            self::SALES_VIEW => 'Ver ventas',
            self::SALES_CREATE => 'Registrar ventas',
            self::SALES_CANCEL => 'Cancelar ventas',
            self::REPORTS_VIEW_DAY => 'Ver reporte de ventas del día',
            self::REPORTS_VIEW_ALL => 'Ver reportes históricos de ventas',
            self::REPORTS_INVENTORY => 'Ver reportes de inventario',
            self::USERS_VIEW => 'Ver usuarios del negocio',
            self::USERS_MANAGE => 'Invitar y administrar usuarios',
            self::ROLES_VIEW => 'Ver roles del negocio',
            self::ROLES_MANAGE => 'Crear, editar y borrar roles',
            self::BUSINESS_CONFIGURE => 'Configurar ajustes del negocio',
        ];
    }
}
