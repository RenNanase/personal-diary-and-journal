<textarea {{ $attributes->merge([
    'class' => 'block w-full rounded border-pink-300 focus:border-pink-400 focus:ring focus:ring-pink-200 transition'
]) }}>{{ $slot }}</textarea>
