@if (empty($events))
    @if (current_user_can('edit_modules'))
        @notice([
            'type' => 'info',
            'message' => [
                'title' => __('Timeline', 'modularity-timeline'),
                'text' => __('Add an event to display the timeline.', 'modularity-timeline'),
            ],
            'icon' => ['name' => 'info'],
        ])
        @endnotice
    @endif
    @php return; @endphp
@endif
<div class="{{ $classes }}" {!! $attributes !!}>
    @if (!$hideTitle && !empty($postTitle))
		@typography([
			'element' => 'h4',
			'variant' => 'h4'
		])
			{!! $postTitle !!}
		@endtypography
    @endif

	@timeline([
		'events' => $events,
		'sequential' => $sequential
	])
	@endtimeline
</div>
