<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div role="group" class="fi-sc-fused-group guava-fi-cl-cluster">
        {{ $getChildSchema() }}
    </div>

    <div class="flex flex-col">
        @foreach($field->getChildComponents() as $child)
            @if ($child instanceof \Filament\Schemas\Components\Component && ($childStatePath = $child->getStatePath()))
                @if($errors->has($childStatePath) )
                    <p class="fi-fo-field-wrp-error-message" role="alert">
                        {{ $errors->first($childStatePath) }}
                    </p>
                @endif
            @endif
        @endforeach
    </div>
</x-dynamic-component>
