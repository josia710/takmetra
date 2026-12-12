<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class SitePageController extends Controller
{
    /**
     * @var array<string, string>
     */
    private array $map = [
        'home' => 'index.html',
        'about' => 'about.html',
        'services' => 'service.html',
        'services/data-science-analytics' => 'service-data-science.html',
        'services/research-policy-advisory' => 'service-research.html',
        'services/education-training' => 'service-training.html',
        'services/business-development' => 'service-business.html',
        'insights' => 'blog-grid.html',
        'insights/five-questions-before-you-build-a-dashboard' => 'insights-dashboards.html',
        'insights/from-survey-to-decision' => 'insights-survey.html',
        'insights/why-data-training-fails' => 'insights-training.html',
        'faq' => 'faq.html',
        'privacy-policy' => 'privacy-policy.html',
        'team/placeholder' => 'team-details.html',
    ];

    public function __invoke(?string $page = null): BinaryFileResponse
    {
        $key = $page === null || $page === '' ? 'home' : trim($page, '/');
        $file = $this->map[$key] ?? null;

        if ($file === null) {
            throw new NotFoundHttpException;
        }

        $path = public_path('site/'.$file);

        if (! is_file($path)) {
            throw new NotFoundHttpException;
        }

        return response()->file($path, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }
}
