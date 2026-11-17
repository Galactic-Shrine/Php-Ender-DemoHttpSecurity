<?php
declare(strict_types=1);
namespace App\Controller;
use GalacticShrine\Ender\Csrf\CsrfTokenManager;
use GalacticShrine\Ender\Session\Session;
use GalacticShrine\Ender\HttpFoundation\Request;
use GalacticShrine\Ender\HttpFoundation\Response;
final readonly class ProfileController
{
    public function __construct(private CsrfTokenManager $Tokens) {}
    public function Form(Request $Request): Response
    {
        $Token = $this->Tokens->Generate($Request->Attribute(Session::class), 'POST:/profile');
        return new Response('<form method="POST" action="/profile"><input type="hidden" name="_csrf_token" value="'
            . htmlspecialchars($Token, ENT_QUOTES, 'UTF-8') . '"><button>Valider</button></form>');
    }
    public function Submit(): Response { return new Response('Updated'); }
}
