<?php
declare(strict_types=1);
return ['framework' => ['middlewares' => [
    GalacticShrine\Ender\Bridge\HttpSession\SessionMiddleware::class,
    GalacticShrine\Ender\Bridge\HttpSecurity\CsrfMiddleware::class,
]]];
