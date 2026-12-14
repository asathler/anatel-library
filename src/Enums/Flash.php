<?php

declare(strict_types=1);

namespace AnatelLibrary\Enums;

enum Flash: string
{
    case Tag = '__flash';
    Case Message = '__message';
    Case Type = '__type';
    Case Errors = '__errors';
}
