<textarea {{ $attributes->merge([
    'class' => 'block w-full rounded border-green-300 focus:border-green-400 focus:ring focus:ring-green-200 transition'
]) }}>{{ $slot }}</textarea>
