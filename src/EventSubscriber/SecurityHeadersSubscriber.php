<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Ajoute les en-têtes de sécurité HTTP à chaque réponse.
 * Protège contre XSS, clickjacking, MIME sniffing, et enforce HTTPS.
 */
class SecurityHeadersSubscriber implements EventSubscriberInterface
{
    public function __construct(private readonly string $appEnv)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::RESPONSE => 'onKernelResponse',
        ];
    }

    public function onKernelResponse(ResponseEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $response = $event->getResponse();

        // Empêche le clickjacking
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Empêche le MIME sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Protection XSS basique (navigateurs anciens)
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // Contrôle les informations transmises dans le Referer
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Limite les permissions du navigateur
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=(), payment=()');

        // Content Security Policy
        $response->headers->set('Content-Security-Policy', implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline'",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            "font-src 'self' https://fonts.gstatic.com data:",
            "img-src 'self' data: blob:",
            "connect-src 'self'",
            "frame-ancestors 'none'",
            "base-uri 'self'",
            "form-action 'self'",
        ]));

        // HSTS uniquement en production (HTTPS obligatoire)
        if ($this->appEnv === 'prod') {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains; preload'
            );
        }

        // Supprimer les en-têtes révélant des informations serveur
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');
    }
}
