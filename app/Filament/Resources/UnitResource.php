<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UnitResource\Pages;
use App\Models\Unit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class UnitResource extends Resource
{
    protected static ?string $model = Unit::class;
    protected static ?string $navigationIcon = 'heroicon-o-radio';
    protected static ?string $navigationLabel = 'Katalog Unit';
    protected static ?string $modelLabel = 'Unit Sewa';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Unit')->columns(2)->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama Unit')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', Str::slug($state))),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Forms\Components\Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'ht' => 'Handy Talky (HT)',
                        'intercom' => 'Wireless Intercom',
                        'aksesoris' => 'Aksesoris',
                    ])
                    ->default('ht')
                    ->required(),
                Forms\Components\TextInput::make('price_per_day')
                    ->label('Harga Sewa / Hari (Rp)')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),
                Forms\Components\TextInput::make('tagline')
                    ->label('Tagline Singkat')
                    ->placeholder('Contoh: Ringkas, jernih & hemat untuk panitia event')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('range_spec')
                    ->label('Jangkauan')
                    ->placeholder('Contoh: Hingga 1–3 Km'),
                Forms\Components\TextInput::make('battery_spec')
                    ->label('Daya Tahan Baterai')
                    ->placeholder('Contoh: 8–12 Jam'),
                Forms\Components\TextInput::make('inclusions_1day')
                    ->label('Kelengkapan Sewa 1 Hari')
                    ->default('Unit + Earset (Charger +Rp 2.000/unit)'),
                Forms\Components\TextInput::make('inclusions_2day')
                    ->label('Kelengkapan Sewa ≥ 2 Hari')
                    ->default('Unit + Earset + Gratis Charger'),
                Forms\Components\RichEditor::make('description')
                    ->label('Deskripsi Lengkap')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('image')
                    ->label('Foto Unit')
                    ->image()
                    ->directory('units'),
                Forms\Components\Grid::make(3)->schema([
                    Forms\Components\TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                    Forms\Components\Toggle::make('is_featured')->label('Tampil di Beranda')->default(true),
                    Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
                ]),
            ]),
            Forms\Components\Section::make('SEO Meta')->collapsed()->schema([
                Forms\Components\TextInput::make('meta_title')->label('Meta Title'),
                Forms\Components\Textarea::make('meta_description')->label('Meta Description')->rows(2),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('Foto')->square(),
                Tables\Columns\TextColumn::make('name')->label('Unit')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category')->label('Kategori')->badge(),
                Tables\Columns\TextColumn::make('price_per_day')->label('Harga/Hari')->money('IDR', locale: 'id')->sortable(),
                Tables\Columns\IconColumn::make('is_featured')->label('Beranda')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
                Tables\Columns\TextColumn::make('sort_order')->label('Urutan')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUnits::route('/'),
            'create' => Pages\CreateUnit::route('/create'),
            'edit' => Pages\EditUnit::route('/{record}/edit'),
        ];
    }
}
