@if ($hasContent)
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
@elseif ($canEditModules ?? false)
    @notice([
        'type' => 'info',
        'message' => [
            'title' => $lang->configurationTitle,
            'text' => $lang->configurationMessage,
        ],
        'icon' => ['name' => 'info'],
    ])
    @endnotice
@endif
