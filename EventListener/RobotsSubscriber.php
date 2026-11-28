<?php

declare(strict_types=1);

namespace MauticPlugin\SaaSCityAiRobotsBundle\EventListener;

use Mautic\CoreBundle\Helper\CoreParametersHelper;
use MauticPlugin\SaaSCityAiRobotsBundle\Service\AiRobotsRuleset;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Intercepts /robots.txt requests on Mautic 5 instances to serve structured AI crawler directives.
 */
final class RobotsSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly CoreParametersHelper $coreParametersHelper,
        private readonly AiRobotsRuleset $ruleset
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest', 64],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        if (!in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            return;
        }

        if ($request->getPathInfo() !== '/robots.txt') {
            return;
        }

        $enabled = (bool) $this->coreParametersHelper->get('saascity_ai_robots_enabled', true);
        if (!$enabled) {
            return;
        }

        $preset = (string) $this->coreParametersHelper->get(
            'saascity_ai_robots_preset',
            AiRobotsRuleset::PRESET_ALLOW_SEARCH_BLOCK_TRAINING
        );

        $rawPaths = (string) $this->coreParametersHelper->get(
            'saascity_ai_robots_disallow_paths',
            '/s/,/api/,/mtc,/r/'
        );
        $disallowPaths = array_values(array_filter(
            array_map('trim', explode(',', $rawPaths)),
            static fn (string $path): bool => $path !== ''
        ));

        $sitemapUrl = (string) $this->coreParametersHelper->get('saascity_ai_robots_sitemap_url', '');
        $content = $this->ruleset->render($preset, $disallowPaths, $sitemapUrl);

        $response = new Response(
            $request->getMethod() === 'HEAD' ? '' : $content,
            Response::HTTP_OK,
            [
                'Content-Type' => 'text/plain; charset=utf-8',
                'Cache-Control' => 'public, max-age=3600',
                'X-Robots-Policy' => 'saascity-mautic-ai-robots',
            ]
        );

        $event->setResponse($response);
    }
}
