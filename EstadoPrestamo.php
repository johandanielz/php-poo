<?php

declare(strict_types=1);

enum EstadoPrestamo
{
    case Activo;
    case Devuelto;
    case Vencido;
}
