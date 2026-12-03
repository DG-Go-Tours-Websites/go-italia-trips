{{-- Plain pages. Expects: $title (the page H1), optional $crumbs [[name,url]], $lead, $quiz --}}
@include('partials.it-hero', ['quiz' => $quiz ?? false, 'highlight' => null])
