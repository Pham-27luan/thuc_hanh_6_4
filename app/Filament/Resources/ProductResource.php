<?php

namespace App\Filament\Resources;

use App\Enums\ProductStatus;
use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use App\Support\Mssv;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?int $navigationSort = 2;

    public static function getSlug(): string
    {
        return Mssv::slug('products');
    }

    public static function getNavigationLabel(): string
    {
        return 'San pham';
    }

    public static function getModelLabel(): string
    {
        return 'san pham';
    }

    public static function getPluralModelLabel(): string
    {
        return 'san pham';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(12)
                    ->schema([
                        Select::make('category_id')
                            ->label('Danh muc')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(4),
                        Select::make('status')
                            ->label('Trang thai')
                            ->options(ProductStatus::options())
                            ->default(ProductStatus::Draft->value)
                            ->required()
                            ->native(false)
                            ->columnSpan(4),
                        TextInput::make('stock_quantity')
                            ->label('So luong ton kho')
                            ->required()
                            ->integer()
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                if ((int) $state === 0) {
                                    $set('status', ProductStatus::OutOfStock->value);
                                }
                            })
                            ->columnSpan(4),
                        TextInput::make('name')
                            ->label('Ten san pham')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state): mixed => $set('slug', Str::slug((string) $state)))
                            ->columnSpan(8),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->columnSpan(4),
                        TextInput::make('price')
                            ->label('Gia ban')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->rule('gte:0')
                            ->default(0)
                            ->columnSpan(4),
                        TextInput::make('discount_percent')
                            ->label('Giam gia')
                            ->helperText('Truong sang tao: phan tram giam gia cho san pham.')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->maxValue(100)
                            ->default(0)
                            ->suffix('%')
                            ->live(onBlur: true)
                            ->columnSpan(4),
                        Placeholder::make('discounted_price_preview')
                            ->label('Gia sau giam')
                            ->content(fn (Get $get): string => static::formatVnd(
                                static::calculateDiscountedPrice($get('price'), $get('discount_percent'))
                            ))
                            ->columnSpan(4),
                        FileUpload::make('image_path')
                            ->label('Anh dai dien')
                            ->image()
                            ->required()
                            ->disk('public')
                            ->directory('products')
                            ->maxFiles(1)
                            ->imageEditor()
                            ->columnSpan(4),
                        RichEditor::make('description')
                            ->label('Mo ta')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Anh')
                    ->disk('public')
                    ->square(),
                TextColumn::make('name')
                    ->label('Ten san pham')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Danh muc')
                    ->badge()
                    ->sortable(),
                TextColumn::make('price')
                    ->label('Gia goc')
                    ->sortable()
                    ->formatStateUsing(fn (mixed $state): string => static::formatVnd($state)),
                TextColumn::make('discount_percent')
                    ->label('Giam gia')
                    ->badge()
                    ->suffix('%')
                    ->color(fn (int $state): string => $state > 0 ? 'success' : 'gray'),
                TextColumn::make('discounted_price')
                    ->label('Gia sau giam')
                    ->formatStateUsing(fn (mixed $state): string => static::formatVnd($state)),
                TextColumn::make('stock_quantity')
                    ->label('Ton kho')
                    ->badge()
                    ->color(fn (int $state): string => $state > 0 ? 'success' : 'danger'),
                TextColumn::make('status')
                    ->label('Trang thai')
                    ->badge(),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Danh muc')
                    ->relationship('category', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    protected static function calculateDiscountedPrice(mixed $price, mixed $discountPercent): float
    {
        $normalizedPrice = max(0, (float) ($price ?? 0));
        $normalizedDiscount = max(0, min(100, (int) ($discountPercent ?? 0)));

        return round($normalizedPrice * ((100 - $normalizedDiscount) / 100), 2);
    }

    protected static function formatVnd(mixed $amount): string
    {
        return number_format((float) ($amount ?? 0), 0, ',', '.') . ' VND';
    }
}
