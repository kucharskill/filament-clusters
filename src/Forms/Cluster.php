<?php

namespace Guava\FilamentClusters\Forms;

use Closure;
use Filament\Forms\Components\Concerns\CanBeAutofocused;
use Filament\Forms\Components\Concerns\CanBeMarkedAsRequired;
use Filament\Forms\Components\Concerns\CanBeValidated;
use Filament\Forms\Components\Concerns\HasHelperText;
use Filament\Forms\Components\Concerns\HasHint;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Concerns\HasLabel;
use Filament\Schemas\Components\Concerns\HasName;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Icon;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;

class Cluster extends Component
{
    use CanBeAutofocused;
    use CanBeMarkedAsRequired;
    use CanBeValidated;
    use Concerns\HasExtraFieldWrapperAttributes;
    use HasHelperText;
    use HasHint;
    use HasLabel;
    use HasName;

    protected string $viewIdentifier = 'field';

    protected string $view = 'filament-clusters::cluster';

    // The Filament 4 field wrapper reads these standard schema slots.
    public const ABOVE_LABEL_SCHEMA_KEY = FusedGroup::ABOVE_LABEL_SCHEMA_KEY;
    public const BELOW_LABEL_SCHEMA_KEY = FusedGroup::BELOW_LABEL_SCHEMA_KEY;
    public const BEFORE_LABEL_SCHEMA_KEY = FusedGroup::BEFORE_LABEL_SCHEMA_KEY;
    public const AFTER_LABEL_SCHEMA_KEY = FusedGroup::AFTER_LABEL_SCHEMA_KEY;
    public const ABOVE_CONTENT_SCHEMA_KEY = FusedGroup::ABOVE_CONTENT_SCHEMA_KEY;
    public const BELOW_CONTENT_SCHEMA_KEY = FusedGroup::BELOW_CONTENT_SCHEMA_KEY;
    public const BEFORE_CONTENT_SCHEMA_KEY = FusedGroup::BEFORE_CONTENT_SCHEMA_KEY;
    public const AFTER_CONTENT_SCHEMA_KEY = FusedGroup::AFTER_CONTENT_SCHEMA_KEY;
    public const ABOVE_ERROR_MESSAGE_SCHEMA_KEY = FusedGroup::ABOVE_ERROR_MESSAGE_SCHEMA_KEY;
    public const BELOW_ERROR_MESSAGE_SCHEMA_KEY = FusedGroup::BELOW_ERROR_MESSAGE_SCHEMA_KEY;

    public function __construct(string $name)
    {
        $this->name($name);
    }

    public function shouldRenderRequiredMarkDescription(): bool
    {
        return true;
    }

    public function columns(array | int | string | Closure | null $columns = 2): static
    {
        return parent::columns(is_string($columns) ? ['lg' => $columns] : $columns);
    }

    public function getColumnsConfig(): array
    {
        return $this->getAllColumns();
    }

    public function getResponsiveClasses(): array
    {
        $columns = $this->getColumnsConfig();

        return [
            'vertical' => data_get($columns, 'default', 1) === 1,
            'horizontal' => data_get($columns, 'default', 1) > 1,
            'sm:vertical' => data_get($columns, 'sm') === 1,
            'sm:horizontal' => data_get($columns, 'sm') > 1,
            'md:vertical' => data_get($columns, 'md') === 1,
            'md:horizontal' => data_get($columns, 'md') > 1,
            'lg:vertical' => data_get($columns, 'lg') === 1,
            'lg:horizontal' => data_get($columns, 'lg') > 1,
            'xl:vertical' => data_get($columns, 'xl') === 1,
            'xl:horizontal' => data_get($columns, 'xl') > 1,
            '2xl:vertical' => data_get($columns, '2xl') === 1,
            '2xl:horizontal' => data_get($columns, '2xl') > 1,
        ];
    }

    public static function make(array | Closure $schema = []): static
    {
        $component = app(static::class, ['name' => 'cluster'])
            ->schema($schema)
            ->columns(is_array($schema) ? count($schema) : fn (Cluster $component): int => count($component->getChildComponents()))
            ->required(fn (Cluster $component): bool => Arr::first(
                $component->getChildComponents(),
                fn ($child): bool => $child instanceof Field && $child->isRequired(),
            ) !== null);

        return $component->configure();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->gap(false);

        $this->childComponents(function (Cluster $component): array {
            $hint = $component->getHint();
            $icon = $component->getHintIcon();
            $color = $component->getHintColor();

            return [
                ...filled($hint) ? [Text::make($hint)->color($color)] : [],
                ...filled($icon) ? [Icon::make($icon)->color($color)->tooltip($component->getHintIconTooltip())] : [],
                ...$component->getHintActions(),
            ];
        }, static::AFTER_LABEL_SCHEMA_KEY);
    }

    protected function configureChildSchema(Schema $schema, string $key): Schema
    {
        if ($key === 'default') {
            $schema->fieldWrapperView('filament-forms::plain-field-wrapper');
        }

        if ($key === static::AFTER_LABEL_SCHEMA_KEY) {
            $schema->inline()->embeddedInParentComponent();
        }

        return parent::configureChildSchema($schema, $key);
    }
}
