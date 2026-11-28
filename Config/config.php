<?php

declare(strict_types=1);

use MauticPlugin\SaaSCityAiRobotsBundle\Service\AiRobotsRuleset;

return [
    'name' => 'SaaSCity AI Robots.txt Manager',
    'description' => 'Serves configurable RFC 9309 robots.txt rules for AI crawlers (GPTBot, OAI-SearchBot, ClaudeBot, PerplexityBot) on Mautic 5 instances.',
    'version' => '1.0.0',
    'author' => 'SaaSCity',
    'parameters' => [
        'saascity_ai_robots_enabled' => true,
        'saascity_ai_robots_preset' => AiRobotsRuleset::PRESET_ALLOW_SEARCH_BLOCK_TRAINING,
        'saascity_ai_robots_disallow_paths' => '/s/,/api/,/mtc,/r/',
        'saascity_ai_robots_sitemap_url' => '',
    ],
];
