<?php

declare(strict_types=1);

enum EstadoPrestamo
{
    case Activo;
    case Devuelto;
    case Vencido;

    public function etiqueta(): string
    {
        return match ($this) {
            self::Activo => 'Préstamo activo',
            self::Devuelto => 'Préstamo devuelto',
            self::Vencido => 'Préstamo vencido',
        };
    }
}
