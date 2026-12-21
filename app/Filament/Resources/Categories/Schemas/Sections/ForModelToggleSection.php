<?php

namespace App\Filament\Resources\Categories\Schemas\Sections;

use App\Models\Category;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\Operation;
use Filament\Support\Icons\Heroicon;

class ForModelToggleSection
{
    public static function make(): Section
    {
        return Section::make(__('Information'))
            ->icon(Heroicon::OutlinedInformationCircle)
            ->collapsible()
            ->persistCollapsed(function ($operation): bool {
                return $operation !== Operation::Create->value;
            })
            ->schema([
                Grid::make()->schema([
                    Toggle::make('for_pages')
                        ->label(__('For :model', ['model' => __('Pages')]))
                        ->visible(config('stickler.options.enable_page_management'))
                        ->columnSpanFull(),
                    Toggle::make('for_posts')
                        ->label(__('For :model', ['model' => __('Blogposts')]))
                        ->visible(config('stickler.options.enable_blog_management'))
                        ->columnSpanFull(),
                    Toggle::make('for_products')
                        ->label(__('For :model', ['model' => __('Products')]))
                        ->visible(config('stickler.options.enable_shop_management'))
                        ->columnSpanFull(),
                    Toggle::make('for_projects')
                        ->label(__('For :model', ['model' => __('Projects')]))
                        ->visible(config('stickler.options.enable_project_management'))
                        ->columnSpanFull(),
                    Select::make('parent_id')
                        ->label(__('Parent category'))
                        ->options(function ($get): array {
                            $recordId = $get('recordId');
                            $query = Category::whereNull('parent_id');
                            if ($recordId) {
                                $query->where('id', '!=', $recordId);
                            }

                            return $query->pluck('title', 'id')->toArray();
                        })
                        ->searchable()
                        ->nullable()
                        ->columnSpanFull(),
                ]),
            ]);
    }
}
