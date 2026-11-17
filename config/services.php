<?php
declare(strict_types=1);
use GalacticShrine\Ender\Application\Configuration;
use GalacticShrine\Ender\DependencyInjection\Container;
use GalacticShrine\Ender\Bridge\HttpSession\SessionMiddleware;
use GalacticShrine\Ender\Bridge\HttpSecurity\CsrfMiddleware;
use GalacticShrine\Ender\Csrf\CsrfTokenManager;
use GalacticShrine\Ender\Session\SessionManager;
use GalacticShrine\Ender\Session\Storage\FileSessionStorage;

return static function (Container $Services, Configuration $Configuration): void {
    $Services->Set(CsrfTokenManager::class, new CsrfTokenManager());
    $Services->Factory(SessionMiddleware::class, static fn () =>
        new SessionMiddleware(new SessionManager(new FileSessionStorage($Configuration->ProjectDirectory . '/var/storage/sessions'))));
    $Services->Factory(CsrfMiddleware::class, static fn (Container $C) => new CsrfMiddleware($C->Get(CsrfTokenManager::class)));
    $Services->Factory(App\Controller\ProfileController::class, static fn (Container $C) =>
        new App\Controller\ProfileController($C->Get(CsrfTokenManager::class)));
};
