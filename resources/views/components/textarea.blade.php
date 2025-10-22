<div>
    <textarea {{ $attributes->merge(['class' => 'form-control']) }}>{{ trim(old($attributes->get('name'))) }}</textarea>
</div>
