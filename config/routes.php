<?php
declare(strict_types=1);
return [
    'profile_form' => ['path' => '/profile', 'methods' => ['GET'], 'controller' => [App\Controller\ProfileController::class, 'Form']],
    'profile_submit' => ['path' => '/profile', 'methods' => ['POST'], 'controller' => [App\Controller\ProfileController::class, 'Submit']],
];
