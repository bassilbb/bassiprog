<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ServiceController extends Controller
{
    public function show(string $service): View
    {
        $services = config('digital_services');

        abort_unless(isset($services[$service]), 404);

        $serviceDetails = $services[$service];

        return view('service.show', [
            'service' => $serviceDetails,
            'structuredData' => [
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                'name' => $serviceDetails['title'],
                'description' => $serviceDetails['description'],
                'provider' => [
                    '@type' => 'Organization',
                    'name' => 'BASSIPROG DIGITAL SOLUTIONS',
                    'url' => url('/'),
                ],
            ],
        ]);
    }
}
