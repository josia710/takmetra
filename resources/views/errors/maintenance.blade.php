@include('errors.partials.maintenance-document', [
    'title' => __('Maintenance').' — '.config('app.name'),
    'heading' => __("We'll be back soon"),
    'description' => __('This application is temporarily unavailable while we work on improvements. Thank you for your patience.'),
    'retryAfter' => $retryAfter ?? null,
])
