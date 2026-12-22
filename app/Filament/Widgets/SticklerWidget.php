<?php

namespace App\Filament\Widgets;

use Filament\Facades\Filament;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\View;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Unexposed;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Widget;

class SticklerWidget extends Widget implements HasSchemas
{
    use InteractsWithSchemas;

    protected static ?int $sort = -40;

    protected int|string|array $columnSpan = [
        'md' => 3,
        '2xl' => 2,
    ];

    protected static bool $isLazy = false;

    protected string $view = 'filament.widgets.stickler-widget';

    #[Unexposed]
    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(['default' => 1, 'sm' => 2])->schema([
                Grid::make(1)->dense()->schema([
                    View::make('filament.widgets.stickler-sitemap-form'),

                    View::make('filament.widgets.stickler-link')
                        ->viewData([
                            'color' => 'secondary',
                            'href' => route('filament.admin.manual.download'),
                            'icon' => Heroicon::ArrowDownTray,
                            'iconPosition' => IconPosition::Before,
                            'label' => __('Download manual'),
                        ]),
                ]),
                Grid::make(1)->dense()->schema([
                    View::make('filament.widgets.stickler-link')
                        ->viewData([
                            'color' => 'secondary',
                            'href' => route('brandbook.index'),
                            'icon' => Heroicon::ArrowTopRightOnSquare,
                            'iconPosition' => IconPosition::After,
                            'label' => __('Brandbook'),
                            'target' => '_blank',
                        ])->visible(auth()->user()->can('access brandbook')),
                    View::make('filament.widgets.stickler-link')
                        ->viewData([
                            'color' => 'gray',
                            'href' => 'https://github.com/voorhof/stickler',
                            'icon' => Heroicon::ArrowTopRightOnSquare,
                            'iconPosition' => IconPosition::After,
                            'label' => __('GitHub'),
                            'target' => '_blank',
                        ]),
                ]),
            ]),
        ]);
    }

    public static function canView(): bool
    {
        return Filament::auth()->check();
    }
}
