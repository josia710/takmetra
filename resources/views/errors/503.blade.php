@include('errors.partials.maintenance-document', [
    'title' => __('Service Unavailable').' — '.config('app.name'),
    'heading' => __('Service Unavailable'),
    'description' => __('The application is temporarily unavailable. Please try again shortly.'),
    'retryAfter' => null,
])
