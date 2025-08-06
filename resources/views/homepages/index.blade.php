<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50">
    <div class="max-w-4xl mx-auto py-10 px-4">
        @foreach($homepages as $section)
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $section->title }}</h2>
                @if($section->subtitle)
                    <h4 class="text-lg text-gray-500 mb-4">{{ $section->subtitle }}</h4>
                @endif
                @if($section->image)
                    <img src="{{ asset('storage/' . $section->image) }}" alt="{{ $section->title }}" class="w-full h-auto rounded mb-4">
                @endif
                <div class="text-gray-700 mb-4">
                    {!! nl2br(e($section->content)) !!}
                </div>
                @if($section->cta_button_text && $section->cta_button_url)
                    <a href="{{ $section->cta_button_url }}" class="inline-block bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition">
                        {{ $section->cta_button_text }}
                    </a>
                @endif
            </div>
        @endforeach
    </div>
</body>
</html>

